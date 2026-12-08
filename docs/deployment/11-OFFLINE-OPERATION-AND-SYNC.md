# Offline operation and synchronization

The current implementation supports offline-friendly interface assets, not full offline database access.

## Supported

- Local CSS, JavaScript, fonts, GraphTick logo, manifest and service worker.
- An offline fallback page and online/offline indicator.
- Local LAN operation during an internet outage when the local server and database remain reachable.

## Not supported

- A hosted kiosk cannot read or write the remote database while disconnected.
- No offline attendance queue is enabled in this release. A scan is not confirmed until the server accepts it.
- Authenticated API responses, private photos, reports, login responses and settings are intentionally not cached by the service worker.

After reconnecting, reload the page and perform a fresh server-backed check. Do not clear browser data on a shared kiosk unless you have recorded the configuration and understand the effect on the session.

