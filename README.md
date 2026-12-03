# PHP Cornerstone

**Clean URLs for simple PHP sites.**

Your files become clean URLs. Write ordinary PHP and HTML, share a header and footer,
and organize the rest your way. This website is the starter: explanations, real source
code, and working examples are all included.

## Get started

[Download the starter](https://phpcornerstone.com/download/) or clone this repository.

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

## Install with Composer

To start a new site directly from GitHub:

```sh
composer create-project --repository='{"type":"vcs","url":"https://github.com/MadLab/phpCornerstone"}' madlab/phpcornerstone my-site "^1.0.1"
cd my-site
composer start
```

To add Cornerstone to an existing PHP project:

```sh
composer config repositories.cornerstone vcs https://github.com/MadLab/phpCornerstone
composer require madlab/phpcornerstone:^1.0.1
```

Create `pages/index.php` for your homepage. In your `public/index.php`:

```php
<?php
require dirname(__DIR__) . '/vendor/autoload.php';
Cornerstone\Site::run(dirname(__DIR__));
```

Point your web server at `public/` and send page requests to `public/index.php`.
Copy the starter's `public/.htaccess` for Apache, or follow the Nginx example in
[the hosting guide](https://phpcornerstone.com/docs/hosting/). Installing the package
adds the router under `vendor/`; it does not overwrite your existing site files.

To install other Composer packages in the starter, use `composer require` normally.
The starter loads Composer's autoloader when present.

## The files

- `pages/`: ordinary PHP files mapped to URLs; folder `index.php` files map to folders.
- `partials/`: shared markup and site-specific helpers; never publicly routable.
- `errors/404.php`: the custom missing-page response.
- `public/`: the **only web root**. Static files belong in `public/assets/`.
- `config.php`: optional base path and local debug setting.
- `redirects.php`: exact old-to-new paths; permanent by default, optionally temporary.
- `src/`: the small routing engine, included in this repository.

Use `Cornerstone\escape()` for HTML text and quoted attributes, and `$site->url()`
when links need to work under a configured subdirectory. The documentation explains
URL normalization, redirect query behavior, deployment, and security boundaries.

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

For project development and packaging, see [Contributing](https://github.com/MadLab/phpCornerstone/blob/master/CONTRIBUTING.md).

Made by [MadLab](https://madlab.com/).
