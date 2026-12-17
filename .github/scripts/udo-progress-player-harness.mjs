import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';

const bundlePath = process.argv[2] || 'plugins/local/udo_progress/amd/build/player.min.js';
const bundle = fs.readFileSync(bundlePath, 'utf8');
const filename = 'udo_a1_u01_dialogue.mp3';
const storageKey = 'udo:audio-progress:v2:7:72:' + filename;
const hashA = 'a'.repeat(40);
const hashB = 'b'.repeat(40);
const hashC = 'c'.repeat(40);
const hashD = 'd'.repeat(40);

const settle = async() => {
    for (let index = 0; index < 8; index++) {
        await Promise.resolve();
    }
};

const makeResponse = (overrides = {}) => ({
    position: 0,
    furthestposition: 0,
    duration: 300,
    reportedplaybackseconds: 0,
    timemodified: 100,
    revision: 0,
    filehash: hashA,
    ...overrides,
});

const createHarness = ({stored = {}, getResponse, deferGet = false, saveResponder} = {}) => {
    const events = Object.create(null);
    const storage = new Map(Object.entries(stored));
    const saves = [];
    const timers = [];
    let resolveGet;
    const getPromise = new Promise(resolve => {
        resolveGet = resolve;
    });

    const Ajax = {
        call: calls => {
            const request = calls[0];
            if (request.methodname === 'local_udo_progress_get_progress') {
                return [deferGet ? getPromise : Promise.resolve(getResponse || makeResponse())];
            }
            if (request.methodname === 'local_udo_progress_save_progress') {
                saves.push(request.args);
                const response = saveResponder
                    ? saveResponder(request.args, saves.length)
                    : Promise.resolve({
                        saved: true,
                        conflict: false,
                        position: request.args.position,
                        revision: request.args.baserevision + 1,
                        timemodified: 200,
                    });
                return [response];
            }
            throw new Error('Unexpected Moodle AJAX method: ' + request.methodname);
        },
    };

    const audio = {
        dataset: {},
        currentTime: 0,
        duration: 300,
        paused: true,
        seeking: false,
        currentSrc: 'https://campus.test/pluginfile.php/5/mod_page/content/0/' + filename,
        querySelector: () => ({
            getAttribute: () => 'https://campus.test/pluginfile.php/5/mod_page/content/0/' + filename,
        }),
        addEventListener: (name, callback) => {
            events[name] = callback;
        },
        insertAdjacentElement: () => {},
    };

    const status = {
        setAttribute: () => {},
        textContent: '',
    };

    const documentMock = {
        querySelectorAll: () => [audio],
        createElement: () => status,
        addEventListener: () => {},
        hidden: false,
    };

    const windowMock = {
        localStorage: {
            getItem: key => storage.has(key) ? storage.get(key) : null,
            setItem: (key, value) => storage.set(key, value),
            removeItem: key => storage.delete(key),
        },
        setTimeout: callback => {
            timers.push(callback);
            return timers.length;
        },
        addEventListener: () => {},
    };

    let playerModule;
    const define = (name, dependencies, factory) => {
        assert.equal(name, 'local_udo_progress/player');
        assert.deepEqual(dependencies, ['exports', 'core/ajax']);
        const exports = {};
        factory(exports, Ajax);
        playerModule = exports;
    };

    new Function('define', 'window', 'document', 'navigator', bundle)(
        define,
        windowMock,
        documentMock,
        {onLine: true},
    );
    playerModule.init(72, 7, hashA);

    return {
        audio,
        events,
        status,
        storage,
        saves,
        timers,
        resolveGet,
        storageKey,
    };
};

const testDelayedInitialRead = async() => {
    const h = createHarness({deferGet: true});
    h.events.loadedmetadata();
    h.audio.paused = false;
    h.events.play();
    h.audio.currentTime = 8;
    h.events.timeupdate();

    h.resolveGet(makeResponse({position: 125, furthestposition: 130, revision: 4}));
    await settle();
    assert.equal(h.audio.currentTime, 125, 'late server read must restore the confirmed position');

    h.audio.paused = true;
    h.events.pause();
    await settle();
    assert.equal(h.saves[0].position, 125);
    assert.equal(h.saves[0].baserevision, 4);
};

const testMatchingOfflineRetry = async() => {
    const h = createHarness({
        stored: {
            [storageKey]: JSON.stringify({
                position: 145,
                duration: 300,
                playedseconds: 8,
                updatedAt: 1000,
                filehash: hashA,
                baserevision: 3,
            }),
        },
        getResponse: makeResponse({position: 100, revision: 3}),
    });
    h.events.loadedmetadata();
    await settle();
    assert.equal(h.audio.currentTime, 145);
    assert.equal(h.saves[0].position, 145);
    assert.equal(h.saves[0].baserevision, 3);
};

const testOfflineRetryAndPlayBeforeFirstServerRead = async() => {
    const h = createHarness({
        stored: {
            [storageKey]: JSON.stringify({
                position: 145,
                duration: 300,
                playedseconds: 8,
                updatedAt: 1000,
                filehash: hashA,
                baserevision: 3,
            }),
        },
        deferGet: true,
    });

    h.events.loadedmetadata();
    assert.equal(h.audio.currentTime, 145, 'local retry point should be restored before awaiting Moodle');
    h.events.seeked();
    assert.equal(h.saves.length, 0, 'restoring a local retry must not queue a redundant seek write');

    h.audio.paused = false;
    h.events.play();
    h.audio.currentTime = 150;
    h.events.timeupdate();

    h.resolveGet(makeResponse({position: 100, revision: 3}));
    await settle();

    assert.equal(h.saves[0].position, 150, 'new playback should continue from the restored local point');
    assert.equal(h.saves[0].baserevision, 3);
    assert.equal(h.audio.currentTime, 150);
};

const testIncompleteOfflineRetryIsDiscarded = async() => {
    const h = createHarness({
        stored: {
            [storageKey]: JSON.stringify({
                position: 155,
                duration: 300,
                playedseconds: 8,
                updatedAt: 1000,
                baserevision: 3,
                // Missing filehash: this record cannot safely be tied to the current MP3 version.
            }),
        },
        getResponse: makeResponse({position: 50, revision: 1}),
    });

    h.events.loadedmetadata();
    await settle();
    assert.equal(h.audio.currentTime, 50,
        'an incomplete offline retry must not override the server-saved position');
    assert.equal(h.storage.has(storageKey), false,
        'an offline retry without a verified media hash must be discarded');
    h.events.seeked();
    await settle();
    assert.equal(h.saves.length, 0);
};

const testProgrammaticResumeDoesNotQueueWrite = async() => {
    const h = createHarness({
        getResponse: makeResponse({position: 100, revision: 1}),
    });

    h.events.loadedmetadata();
    await settle();
    assert.equal(h.audio.currentTime, 100, 'server position should be restored');
    h.events.seeked();
    await settle();

    assert.equal(h.saves.length, 0,
        'the browser seeked event caused by a programmatic restore must not write a duplicate row');
};

const testStaleLocalRetryIsRewoundToNewerServerRevision = async() => {
    const h = createHarness({
        stored: {
            [storageKey]: JSON.stringify({
                position: 145,
                duration: 300,
                playedseconds: 8,
                updatedAt: 1000,
                filehash: hashA,
                baserevision: 2,
            }),
        },
        getResponse: makeResponse({position: 75, revision: 3}),
    });

    h.events.loadedmetadata();
    assert.equal(h.audio.currentTime, 145, 'old local retry should restore while awaiting the server');
    h.events.seeked();

    h.audio.paused = false;
    h.events.play();
    h.audio.currentTime = 150;
    h.events.timeupdate();
    await settle();

    assert.equal(h.audio.currentTime, 75,
        'a server revision newer than the offline retry must rewind the player to the confirmed point');
    h.events.seeked();
    await settle();
    assert.equal(h.saves.length, 0,
        'a programmatic rewind must not create a redundant save after the stale retry is removed');
    assert.equal(h.storage.has(storageKey), false, 'the stale local retry must be removed');
    assert.match(h.status.textContent, /punto del servidor/);
};

const testStaleDeviceConflict = async() => {
    const h = createHarness({
        getResponse: makeResponse({position: 100, revision: 4}),
        saveResponder: () => Promise.resolve({
            saved: false,
            conflict: true,
            position: 220,
            revision: 5,
            timemodified: 300,
        }),
    });
    h.events.loadedmetadata();
    await settle();
    h.audio.currentTime = 150;
    h.events.pause();
    await settle();
    assert.equal(h.saves[0].baserevision, 4);
    assert.equal(h.audio.currentTime, 220, 'conflicting browser must return to server-authoritative position');
    assert.match(h.status.textContent, /Otro dispositivo/);
};

const testReplacedMediaInvalidatesRetry = async() => {
    const h = createHarness({
        stored: {
            [storageKey]: JSON.stringify({
                position: 150,
                duration: 300,
                playedseconds: 8,
                updatedAt: 1000,
                filehash: hashA,
                baserevision: 2,
            }),
        },
        getResponse: makeResponse({position: 0, revision: 0, filehash: hashB}),
    });
    h.events.loadedmetadata();
    await settle();
    assert.equal(h.saves.length, 0, 'old media retry must not be written for replacement media');
    assert.equal(h.storage.has(storageKey), false, 'old retry should be discarded');
    assert.match(h.status.textContent, /Recarga la lección/);
};

const testQueuedWriteUsesReturnedRevision = async() => {
    const originalNow = Date.now;
    Date.now = () => 123456789;
    const pendingSaves = [];
    const h = createHarness({
        getResponse: makeResponse({position: 0, revision: 4}),
        saveResponder: args => new Promise(resolve => {
            pendingSaves.push({args, resolve});
        }),
    });

    h.events.loadedmetadata();
    await settle();

    h.audio.currentTime = 5;
    h.events.pause();
    assert.equal(h.saves.length, 1);

    h.audio.currentTime = 12;
    h.events.seeked();
    assert.equal(h.saves.length, 1, 'second write waits for first write to finish');

    pendingSaves[0].resolve({
        saved: true,
        conflict: false,
        position: 5,
        revision: 5,
        timemodified: 400,
    });
    await settle();

    assert.equal(h.timers.length, 1, 'newer queued position should schedule another write');
    h.timers.shift()();
    await settle();

    assert.equal(h.saves.length, 2);
    assert.equal(h.saves[0].position, 5);
    assert.equal(h.saves[0].baserevision, 4);
    assert.equal(h.saves[1].position, 12);
    assert.equal(h.saves[1].baserevision, 5);
    Date.now = originalNow;
};

await testDelayedInitialRead();
await testMatchingOfflineRetry();
await testOfflineRetryAndPlayBeforeFirstServerRead();
await testIncompleteOfflineRetryIsDiscarded();
await testProgrammaticResumeDoesNotQueueWrite();
await testStaleLocalRetryIsRewoundToNewerServerRevision();
await testStaleDeviceConflict();
await testReplacedMediaInvalidatesRetry();
await testQueuedWriteUsesReturnedRevision();

console.log('PASS: compiled Moodle AMD bundle passed 9 deterministic resume/concurrency scenarios.');
