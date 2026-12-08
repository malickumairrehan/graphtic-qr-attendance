# Public hosted kiosk

Use this mode when the kiosk and administrators connect through the internet.

1. Confirm the application has a validated HTTPS domain/subdomain.
2. In protected System Settings, select hosted/online mode and confirm the application and kiosk URLs.
3. Enable the public kiosk only after the login, API health and HTTPS checks pass.
4. Copy the generated kiosk URL; do not manually replace it with an old private IP.
5. Open it on the kiosk device, grant camera permission for that hostname, and test Time In, duplicate handling and Time Out.

The kiosk uses the existing server-side QR validation and attendance processing. It does not connect directly to MySQL. If the remote server is unreachable, no scan is permanently saved until the server confirms it; an offline attendance queue is not implemented in this release.
