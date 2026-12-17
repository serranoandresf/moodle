import Ajax from 'core/ajax';

    const SELECTOR = [
        '.udo-a1-listening-practice audio',
        '.udo-a2-listening-practice audio',
        '.udo-b1-listening-practice audio',
        '.udo-b2-listening-practice audio',
        '.udo-c1-listening-practice audio',
        '.udo-c2-listening-practice audio'
    ].join(', ');

    const FILENAME_PATTERN = /(?:^|\/)(udo_(?:a1|a2|b1|b2|c1|c2)_u[0-9]{2}_dialogue\.mp3)(?:[?#]|$)/i;
    const FILEHASH_PATTERN = /^[a-f0-9]{40}$/i;

    const request = (methodname, args) => Ajax.call([{methodname, args}])[0];

    const formatTime = (seconds) => {
        const value = Math.max(0, Math.floor(Number(seconds) || 0));
        const minutes = Math.floor(value / 60);
        const remainder = value % 60;
        return minutes + ':' + String(remainder).padStart(2, '0');
    };

    const readPending = (key) => {
        try {
            const raw = window.localStorage.getItem(key);
            if (!raw) {
                return null;
            }
            const data = JSON.parse(raw);
            const baserevision = Number(data?.baserevision);
            const filehash = String(data?.filehash || '');
            if (!data || !Number.isFinite(Number(data.position)) ||
                    !Number.isFinite(Number(data.duration)) ||
                    Number(data.duration) < 0.1 || Number(data.duration) > 7200 ||
                    !Number.isFinite(Number(data.updatedAt)) ||
                    !Number.isInteger(baserevision) || baserevision < 0 ||
                    !FILEHASH_PATTERN.test(filehash)) {
                window.localStorage.removeItem(key);
                return null;
            }
            return {
                position: Math.max(0, Number(data.position)),
                duration: Math.max(0, Number(data.duration)),
                playedseconds: Math.max(0, Math.min(86400, Number(data.playedseconds) || 0)),
                updatedAt: Number(data.updatedAt),
                filehash,
                baserevision
            };
        } catch (error) {
            return null;
        }
    };

    const initPlayer = (audio, cmid, userid, expectedFilehash) => {
        if (audio.dataset.udoProgressAttached === '1' || !FILEHASH_PATTERN.test(expectedFilehash)) {
            return;
        }

        const source = audio.querySelector('source[src]');
        const sourceUrl = source ? source.getAttribute('src') : (audio.currentSrc || '');
        const match = String(sourceUrl).match(FILENAME_PATTERN);
        if (!match) {
            return;
        }

        const filename = match[1];
        const storageKey = 'udo:audio-progress:v2:' + userid + ':' + cmid + ':' + filename;
        const localPending = readPending(storageKey);

        if (localPending && localPending.filehash !== expectedFilehash) {
            try {
                window.localStorage.removeItem(storageKey);
            } catch (error) {
                // Ignore unavailable browser storage.
            }
        }

        const usablePending = localPending && localPending.filehash === expectedFilehash ?
            localPending : null;

        let pendingPosition = usablePending ? usablePending.position : 0;
        let pendingDuration = usablePending ? usablePending.duration : 0;
        let pendingUpdatedAt = usablePending ? usablePending.updatedAt : 0;
        let pendingFilehash = expectedFilehash;
        let pendingBaseRevision = usablePending ? usablePending.baserevision : 0;
        let pendingSequence = 0;
        let unsentSeconds = usablePending ? usablePending.playedseconds : 0;
        let dirty = Boolean(usablePending);
        let inFlight = false;
        let serverChecked = false;
        let serverRevision = 0;
        let serverCheckInFlight = false;
        let lastRequestFailed = false;
        let previousMediaTime = null;
        let lastQueueTime = 0;
        let userHasStarted = false;
        let programmaticSeekTarget = null;

        audio.dataset.udoProgressAttached = '1';

        const status = document.createElement('p');
        status.className = 'udo-audio-progress-status';
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        status.textContent = 'El punto de reproducción se sincroniza con tu cuenta. Esto no marca la actividad como aprobada.';
        audio.insertAdjacentElement('afterend', status);

        // Restoring a saved point is a programmatic seek, not a learner action.
        // Remember its target so the browser's seeked event does not create a
        // redundant progress write or increment the server revision.
        const seekProgrammatically = (position) => {
            programmaticSeekTarget = position;
            audio.currentTime = position;
            previousMediaTime = position;
        };

        const persistPending = () => {
            try {
                if (dirty) {
                    window.localStorage.setItem(storageKey, JSON.stringify({
                        position: pendingPosition,
                        duration: pendingDuration,
                        playedseconds: unsentSeconds,
                        updatedAt: pendingUpdatedAt,
                        filehash: pendingFilehash,
                        baserevision: pendingBaseRevision
                    }));
                } else {
                    window.localStorage.removeItem(storageKey);
                }
            } catch (error) {
                // Browser storage is only an offline retry buffer. Moodle remains authoritative.
            }
        };

        const flush = async() => {
            if (!serverChecked || inFlight || !dirty || !Number.isFinite(pendingDuration) ||
                    pendingDuration < 0.1 || pendingDuration > 7200) {
                return;
            }

            const secondsToSend = Math.min(10, Math.floor(unsentSeconds));
            const payload = {
                cmid: Number(cmid),
                filename,
                filehash: expectedFilehash,
                baserevision: pendingBaseRevision,
                position: Math.max(0, Math.min(pendingDuration, pendingPosition)),
                duration: pendingDuration,
                playedseconds: secondsToSend
            };
            const sentSequence = pendingSequence;

            // Keep the retry item until the server confirms the write.
            unsentSeconds = Math.max(0, unsentSeconds - secondsToSend);
            dirty = true;
            persistPending();
            inFlight = true;
            lastRequestFailed = false;

            try {
                const response = await request('local_udo_progress_save_progress', payload);
                serverRevision = Number(response.revision || serverRevision);

                if (response.conflict || !response.saved) {
                    // Another browser has already stored a newer server revision.
                    // Keep the server as authoritative rather than overwriting it
                    // with an offline or stale retry from this browser.
                    pendingPosition = Number(response.position || 0);
                    unsentSeconds = 0;
                    dirty = false;
                    pendingUpdatedAt = Date.now();
                    pendingBaseRevision = serverRevision;
                    persistPending();

                    // Move this player to the server-authoritative point so a still-open
                    // older session cannot immediately submit an earlier position.
                    if (Number.isFinite(pendingPosition) && pendingPosition >= 0 &&
                            pendingPosition <= audio.duration) {
                        seekProgrammatically(Math.min(pendingPosition, audio.duration));
                    }
                    status.textContent = 'Otro dispositivo guardó un avance más reciente. ' +
                        'Se ha recuperado ese punto para evitar retroceder.';
                } else {
                    if (pendingSequence === sentSequence && unsentSeconds < 1) {
                        unsentSeconds = 0;
                        dirty = false;
                    } else {
                        // Any newer playback sampled while this write was in flight
                        // follows the revision just committed by the server.
                        pendingBaseRevision = serverRevision;
                    }
                    persistPending();

                    if (!dirty) {
                        status.textContent = 'Posición sincronizada con tu cuenta. Puedes continuar desde ' +
                            formatTime(payload.position) + '.';
                    }
                }
            } catch (error) {
                unsentSeconds = Math.min(86400, unsentSeconds + secondsToSend);
                dirty = true;
                lastRequestFailed = true;
                persistPending();
                status.textContent = 'No se pudo sincronizar ahora. El avance pendiente se conservará ' +
                    'en este navegador y se enviará cuando vuelva la conexión.';
            } finally {
                inFlight = false;
                if (dirty && navigator.onLine && !lastRequestFailed) {
                    window.setTimeout(flush, 500);
                }
            }
        };

        const queuePosition = (playbackDelta = 0) => {
            if (!Number.isFinite(audio.currentTime) || !Number.isFinite(audio.duration) ||
                    audio.duration < 0.1 || audio.duration > 7200) {
                return;
            }

            if (playbackDelta > 0 && playbackDelta <= 1.5) {
                unsentSeconds = Math.min(86400, unsentSeconds + playbackDelta);
            }

            pendingPosition = audio.currentTime;
            pendingDuration = audio.duration;
            pendingUpdatedAt = Date.now();
            pendingSequence += 1;
            pendingFilehash = expectedFilehash;
            // Before the first server read, preserve the baseline attached to an
            // existing offline retry. A default zero here could discard valid work
            // or obscure why a stale retry conflicts with the current server row.
            if (serverChecked) {
                pendingBaseRevision = serverRevision;
            }
            dirty = true;
            persistPending();
            flush();
        };

        const checkServer = async() => {
            if (serverCheckInFlight) {
                return;
            }

            serverCheckInFlight = true;
            try {
                // A browser-local retry is the only copy of unsent progress during
                // an outage. Restore it immediately, before waiting for Moodle, so
                // a learner who presses Play during a slow first read cannot replace
                // that older retry point with playback from the beginning.
                if (dirty && pendingFilehash === expectedFilehash && pendingPosition > 1 &&
                        Number.isFinite(audio.duration) && audio.duration > 0.1) {
                    const pendingTarget = Math.min(pendingPosition, Math.max(0, audio.duration - 0.25));
                    if (pendingTarget > audio.currentTime + 1) {
                        seekProgrammatically(pendingTarget);
                        status.textContent = 'Se recuperó el avance pendiente de este navegador: ' +
                            formatTime(pendingTarget) + '.';
                    }
                }

                const saved = await request('local_udo_progress_get_progress', {
                    cmid: Number(cmid),
                    filename
                });
                serverCheckInFlight = false;

                const serverFilehash = String(saved.filehash || '');
                if (serverFilehash !== expectedFilehash) {
                    serverChecked = false;
                    dirty = false;
                    unsentSeconds = 0;
                    persistPending();
                    status.textContent = 'El audio cambió desde que se abrió esta página. ' +
                        'Recarga la lección para usar la versión vigente.';
                    return;
                }

                serverChecked = true;
                serverRevision = Math.max(0, Number(saved.revision || 0));
                const localIsNewer = dirty && pendingFilehash === expectedFilehash &&
                    pendingBaseRevision === serverRevision;
                const serverSupersedesLocal = dirty && !localIsNewer;
                let resumePosition = Number(saved.position || 0);

                if (localIsNewer) {
                    resumePosition = pendingPosition;
                    status.textContent = 'Se encontró avance pendiente de sincronizar desde este dispositivo.';
                    flush();
                } else if (dirty) {
                    // The server has a newer confirmed position for the same audio revision.
                    dirty = false;
                    unsentSeconds = 0;
                    persistPending();
                }

                // The first server read can arrive after the learner has pressed Play
                // (for example, after a temporary network outage). Never let that
                // late response be followed by a lower-position save that erases the
                // already-confirmed server resume point.
                if (Number.isFinite(resumePosition) && resumePosition >= 0 &&
                        Number.isFinite(audio.duration) && audio.duration > 0.1) {
                    const resumeTarget = Math.min(resumePosition, Math.max(0, audio.duration - 0.25));
                    const needsServerRewind = serverSupersedesLocal &&
                        Math.abs(resumeTarget - audio.currentTime) > 1;
                    const needsResumeForward = !serverSupersedesLocal &&
                        resumeTarget > audio.currentTime + 1;
                    if (needsServerRewind || needsResumeForward) {
                        seekProgrammatically(resumeTarget);
                        if (serverSupersedesLocal) {
                            status.textContent = 'Otro dispositivo guardó un avance confirmado. ' +
                                'Se descartó la cola antigua y se recuperó el punto del servidor: ' +
                                formatTime(resumeTarget) + '.';
                        } else {
                            status.textContent = 'Se recuperó el último avance guardado: ' +
                                formatTime(resumeTarget) + '. Puedes continuar desde allí.';
                        }
                    }
                }
            } catch (error) {
                serverCheckInFlight = false;
                serverChecked = false;
                if (!userHasStarted && pendingPosition > 1 &&
                        pendingPosition < audio.duration - 2) {
                    seekProgrammatically(Math.min(pendingPosition, audio.duration - 1));
                }
                status.textContent = 'No se pudo consultar el servidor. Se conservará el avance pendiente ' +
                    'de este dispositivo hasta recuperar la conexión.';
            }
        };

        audio.addEventListener('loadedmetadata', checkServer, {once: true});

        audio.addEventListener('play', () => {
            userHasStarted = true;
            previousMediaTime = audio.currentTime;
        });

        audio.addEventListener('timeupdate', () => {
            let delta = 0;
            if (!audio.paused && !audio.seeking && previousMediaTime !== null) {
                const candidate = audio.currentTime - previousMediaTime;
                if (candidate > 0 && candidate <= 1.5) {
                    delta = candidate;
                }
            }
            previousMediaTime = audio.currentTime;

            const now = Date.now();
            if (now - lastQueueTime >= 5000) {
                lastQueueTime = now;
                queuePosition(delta);
            } else if (delta > 0) {
                unsentSeconds = Math.min(86400, unsentSeconds + delta);
            }
        });

        audio.addEventListener('seeking', () => {
            previousMediaTime = null;
        });

        audio.addEventListener('seeked', () => {
            previousMediaTime = audio.currentTime;
            if (programmaticSeekTarget !== null &&
                    Math.abs(audio.currentTime - programmaticSeekTarget) <= 1) {
                programmaticSeekTarget = null;
                return;
            }
            programmaticSeekTarget = null;
            queuePosition(0);
        });

        audio.addEventListener('pause', () => {
            previousMediaTime = audio.currentTime;
            queuePosition(0);
        });

        audio.addEventListener('ended', () => {
            previousMediaTime = audio.currentTime;
            queuePosition(0);
        });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden && !audio.paused) {
                queuePosition(0);
            }
        });

        window.addEventListener('pagehide', () => {
            if (!audio.paused) {
                queuePosition(0);
            }
        });

        window.addEventListener('online', () => {
            if (!serverChecked) {
                checkServer();
            } else if (dirty) {
                flush();
            }
        });
    };

export const init = (cmid, userid, filehash) => {
    document.querySelectorAll(SELECTOR).forEach((audio) => {
        initPlayer(audio, cmid, userid, String(filehash || ''));
    });
};
