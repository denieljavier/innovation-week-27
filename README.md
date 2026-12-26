# Innovation Week 2027

Native PHP 8.4 site for Innovation Week 2027, using HTML, CSS, vanilla JavaScript, and server-rendered PHP templates. It has no database or third-party PHP dependencies.

## Requirements

- PHP 8.4 or later in the PHP 8.4 series for production parity.
- Laragon with Apache for local virtual-host use, or PHP CLI for the built-in server.
- Docker Desktop only if you want to verify the FrankenPHP image locally.
- Composer 2 is included as a minimal manifest/lockfile workflow; no packages are required by the application.

## Run locally with Laragon

The project is at `C:\laragon\www\innovation-week`. Set the Laragon Apache virtual host's document root to:

```text
C:\laragon\www\innovation-week\public
```

Then restart Apache and open the Laragon host for the project. The public document root is important: `app/`, `config/`, and Composer files stay outside the web root.

You can also run PHP's development server from the project root:

```powershell
php -S 127.0.0.1:8000 -t public public/router.php
```

Open `http://127.0.0.1:8000/`. The health route is `http://127.0.0.1:8000/health`.

## Google Forms

Add the official URLs for each competition in `config/registration_forms.php`:

```php
'Algorithm' => [
    'form_url' => '', // paste the official external form URL here
    'embed_url' => '', // optionally paste the official Google embed URL here
],
```

Use the real URLs supplied by the committee. External links accept `docs.google.com` and `forms.gle`; embed URLs must use `docs.google.com`. The site displays a pending message for a competition without configured URLs.

Competition titles and available descriptions live in `config/competitions.php`. Add each exact title to `config/registration_forms.php`. PhotoWalk's official rules and rubric live in `config/photowalk_guidelines.php`; its event card links to the dedicated guidelines section. The original `Photo Walk` category remains in the list separately.

## Competition guidelines

Guidelines and mechanics are intentionally left as draft placeholders for later, as requested. Add approved content to the competition data and views when the committee has finalized it. No rules or eligibility details are fabricated here.

## Composer

The project currently has no package dependencies. The `composer.json` and `composer.lock` files record the PHP 8.4 platform requirement, and the Docker build runs Composer in a dedicated dependency stage. When adding a package, run `composer require vendor/package` and commit both files.

## Build and run the Docker image

From the project root with Docker Desktop running:

```powershell
docker build -t innovation-week-2027 .
docker run --rm -p 8000:80 -e PORT=80 innovation-week-2027
```

Visit `http://127.0.0.1:8000/` and check `http://127.0.0.1:8000/health`. The container uses FrankenPHP with PHP 8.4, Caddy, and `public/` as its document root. It does not require MySQL.

## Deploy to Vercel

The root `Dockerfile` is the deployment source. [Vercel's PHP Docker guide](https://changelog.vercel.com/kb/guide/deploy-php-on-vercel-with-docker) says Vercel detects a root Dockerfile and selects the Container preset when no other framework is detected. The Caddyfile listens on the `PORT` environment variable and defaults to port 80. No `vercel.json` is included because this project has no additional framework configuration. See the [Vercel Container runtime documentation](https://vercel.com/docs/functions/runtimes/container) for current availability and limits.

1. Push the project to GitHub and import that repository into Vercel.
2. If Vercel selects another framework preset, select the **Container** preset for the project.
3. Enable the Vercel Container Runtime prerequisites shown for your project; the current beta guidance requires Fluid Compute with Active CPU pricing.
4. Deploy and check `/health` on the deployment URL.

The site needs no application secrets or production environment variables. `APP_ENV` and `APP_DEBUG` are set safely in the image. If a future integration needs secrets, add them in Vercel Project Settings and read them with `getenv()`; do not commit `.env` files.

## Project layout

```text
app/
  controllers/       Request handling and health response
  views/layouts/     Server-rendered page layout
  views/partials/    Shared header, footer, and dialog
  views/sections/    Homepage sections
  helpers.php        Output escaping and form URL validation
config/              Competition names and form URLs, outside the web root
docker/php.ini       Production PHP settings
public/              Web document root, front controller, CSS, and JavaScript
Dockerfile           FrankenPHP/PHP 8.4 container
Caddyfile            HTTP routing and PORT configuration
```
