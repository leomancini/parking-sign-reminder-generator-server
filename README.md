# Parking Sign Reminder Generator Server

Reads a photo of a parking sign with Claude and returns a calendar reminder. POST `{"base64Image": "..."}` to `/generate-reminder`.

## How it runs

Plain PHP inside Apache. There is no Node server, port or pm2 process, and no packages to update.

- Apache settings: `apache.conf`. After changing it, copy it to `/etc/apache2/php-apps/parking-sign-reminder-generator-server.conf` on the server and reload Apache.
- Settings in `.env` (not in git): `ANTHROPIC_API_KEY`
- Deploy: push to `main`.
- Errors: `/var/log/apache2/` on the server.
- Try it locally: `php -S localhost:8000 public/index.php`.

The Claude model is set in `lib/claude.php`.

Created: Mon 02 Sep 2024 03:09:47 PM EDT
