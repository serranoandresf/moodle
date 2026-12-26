# Plugins

Everything in this folder is copied into Moodle's `public/` directory when the image is built. Put each plugin at the path Moodle expects, the same path its install instructions give relative to the Moodle root:

    plugins/mod/attendance/          -> public/mod/attendance
    plugins/theme/moove/             -> public/theme/moove
    plugins/local/staticpage/        -> public/local/staticpage

The local `udogradeguard` plugin is included at `plugins/local/udogradeguard/` and installs as `public/local/udogradeguard`. It enforces independent, authorised academic approval for the six UDO certificate gates and observes Assignment grading and Gradebook changes. Manual edits are checked against the real actor; system/CLI regrades are preserved only when the Assignment record identifies a distinct, authorised reviewer. Its PHP files are linted during the image build. It is not production-active until an approved image containing it is deployed and Moodle completes the plugin upgrade.

The image also pins CustomCert to commit `0bb261441e65cb020e2361aea234482f0850409e` and runs `scripts/patch-customcert-automatic-issuance.php`. That fail-closed patch makes the scheduled issuer include `issueautomatically=1` certificates even when email notifications are disabled, and enforces the target learner's availability conditions inside the central issue-creation service. It therefore protects both the scheduled issuance path and direct `downloadown` requests made by a site administrator. The Docker build lints both patched PHP files. Keep the upstream pin and patch expectations in sync; the build intentionally fails if the pinned source no longer matches the known patterns.

Commit, push and redeploy: the next start finds the new plugin and installs it, or upgrades it when you replace it with a newer version. Check each plugin supports Moodle 5.2 before adding it.
