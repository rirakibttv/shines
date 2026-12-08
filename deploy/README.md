# Namecheap cPanel deployment

The cPanel cron job runs `cpanel-pull.sh` once per minute. It fetches the public
`main` branch and only deploys when the commit changes. The application stays in
`/home/amigo/shines-app`; `public_html` contains only Laravel's public files.

Before the first run, keep the existing production `.env` outside `public_html`
at `/home/amigo/shines-app/.env` and confirm its database settings and app URL.
The script preserves this untracked file, installs production dependencies,
runs migrations, rebuilds Laravel caches, and copies the Vite build already
tracked in Git. It never seeds products or resets the database on updates.

Use this cron command with a one-minute interval:

```sh
bash /home/amigo/shines-app/deploy/cpanel-pull.sh >> /home/amigo/shines-deploy.log 2>&1
```

The deployment uses PHP 8.4 for CLI and the per-directory LiteSpeed handler,
and copies Namecheap's PHP 8.4 extension configuration into the web root.
