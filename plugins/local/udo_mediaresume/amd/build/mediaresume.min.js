define(['core/ajax', 'core/str'], function(Ajax, Str) {
    'use strict';

    const component = 'local_udo_mediaresume';
    const saveIntervalMs = 15000;
    const getString = (key, param) => Str.get_string(key, component, param);

    const formatTime = (milliseconds) => {
        const totalSeconds = Math.max(0, Math.floor(milliseconds / 1000));
        const minutes = Math.floor(totalSeconds / 60);
        const seconds = totalSeconds % 60;
        return minutes + ':' + String(seconds).padStart(2, '0');
    };

    const callService = (methodname, args) => Ajax.call([{methodname, args}])[0];

    const getFilenameFromMediaUrl = (rawUrl, expectedContextId) => {
        try {
            const url = new URL(rawUrl, window.location.href);
            // Only track files delivered by this Moodle origin; external media URLs are ignored.
            if (url.origin !== window.location.origin) {
                return null;
            }
            let parts;

            // Moodle may serve file URLs as slash arguments or as a ?file= query.
            if (url.searchParams.has('file')) {
                parts = url.searchParams.get('file').split('/').filter(Boolean);
            } else {
                parts = url.pathname.split('/').filter(Boolean).map((part) => decodeURIComponent(part));
            }

            const moduleIndex = parts.indexOf('mod_page');
            if (moduleIndex < 1 || parts[moduleIndex + 1] !== 'content' || parts[moduleIndex + 2] !== '0') {
                return null;
            }

            // A same-named file in another Page context must never share resume state.
            const urlContextId = Number(parts[moduleIndex - 1]);
            if (!Number.isSafeInteger(urlContextId) || urlContextId !== Number(expectedContextId)) {
                return null;
            }

            // UDO Page resources currently store media files at the root of the file area.
            if (parts.length !== moduleIndex + 4) {
                return null;
            }
            return parts[moduleIndex + 3] || null;
        } catch (error) {
            return null;
        }
    };

    const makeStatus = (media) => {
        const status = document.createElement('p');
        status.className = 'udo-mediaresume-status';
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        media.insertAdjacentElement('afterend', status);
        return status;
    };

    const makeButton = (label, action) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-secondary btn-sm udo-mediaresume-button';
        button.textContent = label;
        button.addEventListener('click', action);
        return button;
    };

    const setupMedia = async(cmId, contextId, media) => {
        const sourceElement = media.querySelector('source');
        const source = media.currentSrc || (sourceElement && sourceElement.src) || media.src;
        const filename = getFilenameFromMediaUrl(source, contextId);
        if (!filename || media.dataset.udoMediaresumeReady === '1') {
            return;
        }
        media.dataset.udoMediaresumeReady = '1';

        const status = makeStatus(media);
        let version = 0;
        let contenthash = '';
        let lastConfirmedPosition = 0;
        let lastSaveAttempt = 0;
        let hasStarted = false;
        let saving = false;
        let savePending = false;
        let remoteConflict = null;
        let progressLoaded = false;
        let progressLoading = false;
        let lastLoadAttempt = 0;
        let awaitingResumeChoice = false;

        const setStatus = (message) => status.replaceChildren(document.createTextNode(message));

        const applyResumePosition = (positionms) => {
            const requested = Math.max(0, positionms);
            if (Number.isFinite(media.duration) && media.duration > 0) {
                const durationms = Math.floor(media.duration * 1000);
                // A saved position at the very end is more useful as a replay-from-start action.
                if (requested >= durationms - 1500) {
                    media.currentTime = 0;
                    return;
                }
                media.currentTime = Math.min(requested, Math.max(0, durationms - 1000)) / 1000;
                return;
            }
            media.currentTime = requested / 1000;
        };

        const load = async(force) => {
            if (progressLoaded || progressLoading) {
                return;
            }
            const now = Date.now();
            if (!force && now - lastLoadAttempt < saveIntervalMs) {
                return;
            }
            lastLoadAttempt = now;
            progressLoading = true;
            try {
                const progress = await callService('local_udo_mediaresume_get_progress', {
                    cmid: cmId,
                    filename,
                });
                version = progress.version;
                contenthash = progress.contenthash;
                lastConfirmedPosition = progress.positionms;
                progressLoaded = true;
                if (progress.found && progress.positionms > 3000) {
                    awaitingResumeChoice = true;
                    if (hasStarted) {
                        media.pause();
                    }
                    const durationms = Number.isFinite(media.duration) ? Math.floor(media.duration * 1000) : 0;
                    const nearEnd = durationms > 0 && progress.positionms >= durationms - 1500;
                    const label = nearEnd
                        ? await getString('resume_near_end')
                        : await getString('resume_from', formatTime(progress.positionms));
                    const restartButton = makeButton(await getString('start_over_button'), () => {
                        awaitingResumeChoice = false;
                        hasStarted = true;
                        media.currentTime = 0;
                        setStatus('');
                        save(true);
                    });
                    if (nearEnd) {
                        // A position at the end is not useful to resume; offer replay from zero.
                        status.replaceChildren(document.createTextNode(label + ' '), restartButton);
                    } else {
                        const resumeButton = makeButton(await getString('resume_button'), () => {
                            awaitingResumeChoice = false;
                            applyResumePosition(progress.positionms);
                            setStatus('');
                        });
                        status.replaceChildren(
                            document.createTextNode(label + ' '),
                            resumeButton,
                            document.createTextNode(' '),
                            restartButton
                        );
                    }
                } else {
                    setStatus(await getString('ready_to_track'));
                    if (hasStarted) {
                        save(true);
                    }
                }
            } catch (error) {
                // Keep progressLoaded false so playback can retry the server lookup.
                setStatus(await getString('progress_unavailable'));
            } finally {
                progressLoading = false;
            }
        };

        const applyRemoteProgress = () => {
            if (!remoteConflict) {
                return;
            }
            applyResumePosition(remoteConflict.positionms);
            version = remoteConflict.version;
            lastConfirmedPosition = remoteConflict.positionms;
            remoteConflict = null;
            setStatus('');
        };

        const save = async(force) => {
            if (!hasStarted || awaitingResumeChoice || !contenthash || !Number.isFinite(media.duration) || media.duration <= 0 || remoteConflict) {
                return;
            }
            if (saving) {
                // Only forced events (pause/seeked/ended/pagehide) queue a flush.
                // Frequent timeupdate events are covered by the next 15-second save.
                if (force) {
                    savePending = true;
                }
                return;
            }
            const now = Date.now();
            if (!force && now - lastSaveAttempt < saveIntervalMs) {
                return;
            }
            lastSaveAttempt = now;
            saving = true;
            const positionms = Math.max(0, Math.min(Math.floor(media.currentTime * 1000), Math.floor(media.duration * 1000)));
            const durationms = Math.floor(media.duration * 1000);
            try {
                const result = await callService('local_udo_mediaresume_save_progress', {
                    cmid: cmId,
                    filename,
                    contenthash,
                    positionms,
                    durationms,
                    version,
                });
                if (result.saved) {
                    version = result.version;
                    lastConfirmedPosition = result.positionms;
                    setStatus(await getString('progress_saved', formatTime(lastConfirmedPosition)));
                } else if (result.conflict) {
                    remoteConflict = result;
                    media.pause();
                    status.replaceChildren(
                        document.createTextNode(await getString('newer_server_progress') + ' '),
                        makeButton(await getString('use_server_position', formatTime(result.positionms)), applyRemoteProgress)
                    );
                }
            } catch (error) {
                setStatus(await getString('progress_not_confirmed', formatTime(lastConfirmedPosition)));
            } finally {
                saving = false;
                if (savePending) {
                    savePending = false;
                    // Flush one final position update after the current request settles.
                    // A detected conflict or unavailable server never triggers an endless retry.
                    if (!remoteConflict) {
                        save(true);
                    }
                }
            }
        };

        media.addEventListener('play', () => {
            if (awaitingResumeChoice) {
                media.pause();
                return;
            }
            hasStarted = true;
            if (!progressLoaded && !progressLoading) {
                load();
            }
        });
        window.addEventListener('online', () => {
            if (!progressLoaded && !progressLoading) {
                load(true);
            }
        });
        media.addEventListener('timeupdate', () => {
            if (!progressLoaded && !progressLoading) {
                load(false);
            }
            save(false);
        });
        media.addEventListener('pause', () => save(true));
        // Persist an intentional seek while paused; this is resume preference only, not Listening evidence.
        media.addEventListener('seeked', () => save(true));
        media.addEventListener('ended', () => save(true));
        window.addEventListener('pagehide', () => {
            // Best-effort only. The last server acknowledgement remains authoritative.
            save(true);
        });

        if (media.readyState >= 1) {
            load();
        } else {
            media.addEventListener('loadedmetadata', () => load(true), {once: true});
        }
    };

    const init = ({cmid, contextid}) => {
        if (!cmid || !contextid || !document.querySelector('audio, video')) {
            return;
        }
        document.querySelectorAll('audio, video').forEach((media) => setupMedia(cmid, contextid, media));
    };

    return {init};
});
