# Domain, subdomain, DNS and HTTPS

`https://graphtick.com/` is the intended brand website, not proof that the application may overwrite its current content. If it already hosts a website, use a dedicated subdomain or subdirectory and configure its own document root.

1. Choose the final hostname and confirm the hosting provider's server target. The provider supplies the A/AAAA/CNAME value; do not invent one.
2. Create the DNS record at the domain provider and wait for propagation.
3. Configure the web-server document root to this application's `public` directory.
4. Set `APP_URL` or the existing application URL setting to the validated scheme, host and installation path. Keep local and hosted URLs separate.
5. Issue an HTTPS certificate and verify the login, asset, API and kiosk URLs. Camera access on phones generally requires HTTPS.
6. Configure secure cookies and trusted-proxy settings according to the actual proxy. Do not trust arbitrary forwarded hosts.

DNS success only proves name resolution. Separately verify HTTPS, application health, database connection and kiosk processing. Never put database credentials in DNS, URLs or frontend code.
