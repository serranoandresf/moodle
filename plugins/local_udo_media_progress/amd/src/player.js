define(['core/ajax'], function(Ajax) {
    'use strict';

    var maximumDurationMs = 86400000;

    var formatTime = function(milliseconds) {
        var totalSeconds = Math.floor(Math.max(0, milliseconds) / 1000);
        var minutes = Math.floor(totalSeconds / 60);
        var seconds = totalSeconds % 60;
        return minutes + ':' + String(seconds).padStart(2, '0');
    };

    var createCheckpointId = function() {
        if (window.crypto && typeof window.crypto.randomUUID === 'function') {
            return window.crypto.randomUUID();
        }
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function(character) {
            var random = Math.random() * 16 | 0;
            var value = character === 'x' ? random : (random & 0x3 | 0x8);
            return value.toString(16);
        });
    };

    var callGet = function(cmid, resourcekey, contenthash) {
        return Ajax.call([{
            methodname: 'local_udo_media_progress_get_progress',
            args: {cmid: cmid, resourcekey: resourcekey, contenthash: contenthash}
        }])[0];
    };

    var callSave = function(payload) {
        return Ajax.call([{
            methodname: 'local_udo_media_progress_save_progress',
            args: payload
        }])[0];
    };

    var storageKey = function(userid, cmid, resourcekey, contenthash) {
        return 'udo-media-progress:' + userid + ':' + cmid + ':' + resourcekey + ':' + contenthash;
    };

    var readQueue = function(key) {
        try {
            var raw = window.localStorage.getItem(key);
            return raw ? JSON.parse(raw) : null;
        } catch (error) {
            return null;
        }
    };

    var writeQueue = function(key, payload) {
        try {
            window.localStorage.setItem(key, JSON.stringify(payload));
        } catch (error) {
            // Server-side storage remains authoritative; local storage is only an offline queue.
        }
    };

    var clearQueue = function(key) {
        try {
            window.localStorage.removeItem(key);
        } catch (error) {
            // No action required.
        }
    };

    var addStatus = function(media) {
        var status = document.createElement('div');
        status.className = 'udo-media-progress-status small mt-2';
        status.setAttribute('role', 'status');
        status.setAttribute('aria-live', 'polite');
        media.insertAdjacentElement('afterend', status);
        return status;
    };

    var addResumeControls = function(media, status, serverState) {
        var wrapper = document.createElement('div');
        wrapper.className = 'udo-media-progress-controls mt-2';

        var resume = document.createElement('button');
        resume.type = 'button';
        resume.className = 'btn btn-secondary btn-sm mr-2';
        resume.textContent = 'Continuar desde ' + formatTime(serverState.positionms);

        var restart = document.createElement('button');
        restart.type = 'button';
        restart.className = 'btn btn-outline-secondary btn-sm';
        restart.textContent = 'Empezar de nuevo';

        resume.addEventListener('click', function() {
            if (media.duration && serverState.positionms / 1000 < media.duration) {
                media.currentTime = serverState.positionms / 1000;
            }
            wrapper.remove();
            media.focus();
        });

        restart.addEventListener('click', function() {
            media.currentTime = 0;
            wrapper.remove();
            media.focus();
        });

        wrapper.appendChild(resume);
        wrapper.appendChild(restart);
        media.insertAdjacentElement('afterend', wrapper);
        status.textContent = 'Se encontró progreso guardado en Moodle.';
    };

    var initPlayer = function(media, cmid, userid) {
        if (media.dataset.udoMediaAttached === '1') {
            return;
        }
        var resourcekey = media.dataset.udoMediaResource || '';
        var contenthash = media.dataset.udoMediaContenthash || '';
        if (!resourcekey || !/^[a-f0-9]{40}$/.test(contenthash)) {
            return;
        }

        media.dataset.udoMediaAttached = '1';
        var key = storageKey(userid, cmid, resourcekey, contenthash);
        var status = addStatus(media);
        var state = null;
        var saving = false;
        var queued = false;
        var lastSavedPosition = 0;
        var maxPosition = 0;
        var lastSaveAt = 0;
        var metadataReady = false;

        var applyServerState = function(result) {
            state = result;
            maxPosition = Math.max(maxPosition, Number(result.maxpositionms || 0));
            lastSavedPosition = Number(result.positionms || 0);
        };

        var saveNow = function() {
            if (!metadataReady || !state || !navigator.onLine) {
                return;
            }
            var positionms = Math.floor(Math.max(0, media.currentTime || 0) * 1000);
            var durationms = isFinite(media.duration) ? Math.floor(media.duration * 1000) : 0;
            if (durationms > maximumDurationMs) {
                durationms = maximumDurationMs;
            }
            positionms = Math.min(positionms, durationms || maximumDurationMs);
            maxPosition = Math.max(maxPosition, positionms);
            var payload = {
                cmid: cmid,
                resourcekey: resourcekey,
                contenthash: contenthash,
                positionms: positionms,
                maxpositionms: Math.min(maxPosition, durationms || maximumDurationMs),
                durationms: durationms,
                expectedrevision: Number(state.revision || 0),
                checkpointid: createCheckpointId()
            };

            if (saving) {
                queued = true;
                return;
            }
            if (positionms === lastSavedPosition && durationms === Number(state.durationms || 0)) {
                return;
            }

            saving = true;
            writeQueue(key, payload);
            callSave(payload).then(function(result) {
                saving = false;
                lastSaveAt = Date.now();
                if (result.accepted) {
                    applyServerState(result);
                    clearQueue(key);
                    status.textContent = 'Progreso guardado en Moodle.';
                } else {
                    applyServerState(result);
                    clearQueue(key);
                    status.textContent = 'Moodle conservó un checkpoint más reciente de otro dispositivo. Puedes continuar desde ese punto.';
                }
                if (queued) {
                    queued = false;
                    saveNow();
                }
            }).catch(function() {
                saving = false;
                status.textContent = 'Sin conexión: el último checkpoint quedó en cola temporal y se sincronizará al volver la conexión.';
            });
        };

        var load = function() {
            callGet(cmid, resourcekey, contenthash).then(function(result) {
                applyServerState(result);
                metadataReady = true;
                if (result.hasprogress && result.positionms > 1500) {
                    addResumeControls(media, status, result);
                } else {
                    status.textContent = 'El progreso de reproducción se guarda en tu cuenta Moodle.';
                }

                var queuedPayload = readQueue(key);
                if (queuedPayload && navigator.onLine) {
                    queuedPayload.expectedrevision = Number(state.revision || 0);
                    callSave(queuedPayload).then(function(saved) {
                        applyServerState(saved);
                        clearQueue(key);
                        if (!saved.accepted) {
                            status.textContent = 'Se recuperó el último checkpoint confirmado por Moodle; un registro pendiente de otro dispositivo no lo sobrescribió.';
                        }
                    }).catch(function() {
                        // Keep pending data until the next online event.
                    });
                }
            }).catch(function() {
                status.textContent = 'No fue posible consultar el progreso guardado. La reproducción sigue disponible; sincronizaremos cuando haya conexión.';
            });
        };

        media.addEventListener('loadedmetadata', load, {once: true});
        media.addEventListener('timeupdate', function() {
            var current = Math.floor(Math.max(0, media.currentTime || 0) * 1000);
            maxPosition = Math.max(maxPosition, current);
            if (Date.now() - lastSaveAt >= 10000 && current > 0) {
                saveNow();
            }
        });
        media.addEventListener('pause', saveNow);
        media.addEventListener('seeked', saveNow);
        media.addEventListener('ended', saveNow);
        document.addEventListener('visibilitychange', function() {
            if (document.hidden) {
                saveNow();
            }
        });
        window.addEventListener('pagehide', saveNow);
        window.addEventListener('online', function() {
            var pending = readQueue(key);
            if (pending && state) {
                pending.expectedrevision = Number(state.revision || 0);
                callSave(pending).then(function(result) {
                    applyServerState(result);
                    clearQueue(key);
                    status.textContent = result.accepted ?
                        'Progreso sincronizado con Moodle.' :
                        'Moodle conservó el checkpoint más reciente del servidor.';
                }).catch(function() {
                    // Preserve the queue for the next connection.
                });
            }
        });
    };

    var init = function(cmid, userid) {
        var attach = function() {
            var players = document.querySelectorAll(
                'audio[data-udo-media-progress="1"], video[data-udo-media-progress="1"]'
            );
            players.forEach(function(media) {
                initPlayer(media, Number(cmid), Number(userid));
            });
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', attach, {once: true});
        } else {
            attach();
        }
    };

    return {init: init};
});
