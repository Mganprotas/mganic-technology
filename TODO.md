# Deployment readiness checklist (Namecheap)

- [x] Add base-path/url helper to avoid hardcoded `/blog/...`

- [x] Replace hardcoded links/assets in templates + CSS
  - [x] header.php
  - [x] footer.php
  - [x] style.css

- [x] Update `app/config.php` to support production DB via env vars

- [x] Update `README.md` with Namecheap upload + DB setup steps

- [x] Final search to confirm no hardcoded `/blog/...` remains

- [ ] Optional: add `.htaccess` instructions if clean URLs are desired


