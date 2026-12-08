# Local Kiosk Network Guide

## What the detector can do

The local setup wizard and protected System Settings detector run on the PHP server. They can report the server hostname, private IPv4 addresses, detected interface labels where the operating system provides them, gateway when available, server port, and a recommended URL.

The detector cannot enumerate every phone or Wi-Fi adapter from a normal browser. It does not scan unrelated networks, change router settings, configure DHCP, open firewall ports, or control a kiosk computer's operating system.

## Configure a kiosk

1. Connect the kiosk phone/tablet/computer to the same Wi-Fi/LAN as the PHP server.
2. On the server, open **System Settings â†’ Deployment & Network Configuration**.
3. Select **Refresh Network Configuration**.
4. Confirm the private address and port. Select the appropriate interface if several are present.
5. Save the verified LAN URL and deployment settings.
6. Open the generated kiosk URL on the attendance device.
7. Grant camera permission and scan a test QR card.

For the current XAMPP project, a typical URL has this shape:

`http://SERVER-LAN-IP/seakumb_qr_attendance/public/kiosk.php`

Use the actual detected server address; never copy an example IP into source code.

## Stability recommendations

- Reserve the server address in DHCP for a permanently installed kiosk.
- Use a trusted internal HTTPS certificate where mobile camera policy requires it.
- Keep the server and kiosk on the intended private network.
- Ensure Windows Firewall permits the Apache port only from required networks.
- Do not expose port 3306 to the internet.
- If the server changes address, refresh detection, validate the URL, and then save it. Failed detection keeps the previous working setting.

## Hybrid mode

In Hybrid mode the hosted application remains the central source of truth. A local kiosk does not receive database access and cannot change the hosted server's network configuration. It only opens the configured HTTPS kiosk URL and submits QR attendance through the authenticated/public kiosk API rules already implemented by the application.

## Troubleshooting

- **No private address:** check that the server is connected to Wi-Fi/LAN and that PHP can read the interface information.
- **Phone cannot open the URL:** replace `localhost` with the server LAN address, check firewall rules, and confirm both devices are on the same network.
- **Camera blocked:** use HTTPS on hosted deployments, trust the certificate, grant camera permission for the exact origin, and reload.
- **QR rejected:** confirm the person is active, the QR is current, a schedule is assigned, and the scan is inside the attendance window.
- **Address changed:** run detection again and use a DHCP reservation to prevent repeated changes.

