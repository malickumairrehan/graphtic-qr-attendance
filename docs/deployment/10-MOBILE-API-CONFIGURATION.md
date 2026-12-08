# Mobile and API configuration

Mobile browsers use the same authenticated PHP application and central database. They must use the reachable application URL: a LAN URL for local mode, or the HTTPS domain for hosted mode. `localhost` on a phone means the phone itself.

Existing route responsibilities include:

- `GET index.php?route=api/attendance/records` — authenticated, authorized attendance retrieval with existing filters/pagination.
- `POST index.php?route=api/attendance/scan` — authenticated attendance action with the existing CSRF and business rules.
- `POST index.php?route=api/kiosk/scan` — public kiosk scan path subject to the existing kiosk key/throttling/validation rules.
- `GET index.php?route=api/network/detect` — protected administrator network diagnostics.

Do not expose MySQL or invent a second API. Keep sessions, CSRF tokens, roles and server-side permission checks intact. Use HTTPS for hosted access and test an authorized and unauthorized request separately. The kiosk and mobile pages should show server connection state; they must not claim that a queued scan is saved.
