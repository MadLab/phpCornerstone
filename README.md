# PHP Cornerstone

**Clean URLs for simple PHP sites.**

Your files become clean URLs. Write ordinary PHP and HTML, share a header and footer,
and organize the rest your way. This website is the starter: explanations, real source
code, and working examples are all included.

Version 1.0 is a fresh start for small PHP websites. It replaces the previous
controller/Smarty framework and is not backward compatible with 0.x.

## Run the download

PHP 8.3 or newer is the only requirement. The downloadable ZIP includes the core;
no Composer install, Node dependency, database, or frontend build step is required.
You can use a database, Composer packages, or frontend tools when your site needs them.

```sh
cd phpcornerstone
php -S localhost:3000 -t public tools/server.php
```

Visit `http://localhost:3000`. Edit `pages/index.php`. Add `pages/about.php` to create
`/about`. Read `/docs` or `/examples` in the running site for the complete explanation.
The local server is for development only.

The source-display helpers in `partials/site-examples.php` belong to this demo site,
not the routing library. Remove them and their bootstrap include if your site does
not display these examples.

## The files

- `pages/`: ordinary PHP files mapped to URLs; folder `index.php` files map to folders.
- `partials/`: shared markup and site-specific helpers; never publicly routable.
- `errors/404.php`: the custom missing-page response.
- `public/`: the **only web root**. Static files belong in `public/assets/`.
- `config.php`: optional base path and local debug setting.
- `redirects.php`: exact old-to-new paths; permanent by default, optionally temporary.
- `src/`: the small routing engine, included in this repository.
- `tests/`: routing and downloadable-starter checks.

Use `Cornerstone\escape()` for HTML text and quoted attributes, and `$site->url()`
when links need to work under a configured subdirectory. The documentation explains
URL normalization, redirect query behavior, deployment, and security boundaries.

The download excludes its own ZIP to avoid recursive archives. Its download page
recognizes that you already have the starter and doesn't offer a broken link.

## Development

A clone runs immediately with PHP; no dependency install is required.

```sh
php tests/core.php
python3 tools/prepare.py
python3 tests/integration.py --php php
php -S localhost:3000 -t public tools/server.php
```

`prepare.py` creates the downloadable ZIP from this repository. It uses an explicit
file list, excludes local configuration and Git data, and does not publish anything.
Python is only needed for packaging and integration tests, not for running a site.
Composer packages are optional; if you install any, the starter loads their autoloader.

The public website is maintained in [phpcornerstone.com](https://github.com/MadLab/phpcornerstone.com).
The router, starter, examples, and tests all live here; no separate core package is needed.

## Hosting

Point Apache or Nginx at `public/`, not the project root. Apache rewrite rules are
included. The running site's `/docs/hosting` page contains configuration examples.
Configure TLS and your preferred hostname in the web server; keep debug off publicly.
There are no analytics, external fonts, CDN assets, or JavaScript dependencies.

## Upgrading from 0.x

This is a breaking change. Convert Smarty views and controllers to PHP pages and
includes. Move helpers, credentials, and data outside `public/` and `pages/`. Preserve
old addresses through explicit redirects and test them before switching traffic.
The old model, session, migration, database, and dependency-container APIs are removed.

Made by [MadLab](https://madlab.com/).
