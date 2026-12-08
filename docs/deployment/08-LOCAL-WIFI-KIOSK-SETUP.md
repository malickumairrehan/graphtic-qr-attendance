# Local Wi-Fi/LAN kiosk

The server computer runs PHP and the database. The kiosk phone/tablet/PC connects to the server over the same trusted LAN.

1. Start Apache/PHP and MySQL on the server.
2. In System Settings, select Local Wi-Fi/LAN and use **Refresh Network Configuration**. Choose the verified server interface if more than one appears.
3. Confirm the generated kiosk URL uses the server's reachable LAN address and the correct application path. Do not use `localhost` on a phone.
4. Prefer a DHCP reservation for a fixed server address. Automatic detection cannot change the router's DHCP settings.
5. Open the generated kiosk URL on the attendance device, allow camera permission, and test a real QR scan.
6. Confirm the attendance record appears from another authorized device using the server-backed logs.

If the address changes, refresh and validate it; the last working endpoint is retained when detection fails. A local LAN can continue during an internet outage if the server and Wi-Fi remain operational.
