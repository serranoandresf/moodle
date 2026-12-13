# Plugins

Everything in this folder is copied into Moodle's `public/` directory when the image is built. Put each plugin at the path Moodle expects, the same path its install instructions give relative to the Moodle root:

    plugins/mod/attendance/          -> public/mod/attendance
    plugins/theme/moove/             -> public/theme/moove
    plugins/local/staticpage/        -> public/local/staticpage

The local `udogradeguard` plugin is included at `plugins/local/udogradeguard/` and installs as `public/local/udogradeguard`. It enforces independent, authorised academic approval for the six UDO certificate gates and observes both Assignment grading and direct Gradebook edits. Its PHP files are linted during the image build. It is not production-active until an approved image containing it is deployed and Moodle completes the plugin upgrade.

Commit, push and redeploy: the next start finds the new plugin and installs it, or upgrades it when you replace it with a newer version. Check each plugin supports Moodle 5.2 before adding it.
