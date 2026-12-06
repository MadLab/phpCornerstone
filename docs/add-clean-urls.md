# Give an existing PHP site clean URLs

This example installs the router into an empty Composer project. It demonstrates
which files to keep when adding Cornerstone to an existing site.

## Set up two pages

Use PHP 8.3 or later and Composer. From a new directory, run:

```sh
composer require 'madlab/phpcornerstone:^1.0.1'
mkdir -p public pages errors
```

Create `pages/index.php` and `pages/about.php`. Both can contain ordinary HTML.
For example, put `<h1>About the club</h1>` in `pages/about.php`. Add
`<h1>Page not found</h1>` to `errors/404.php`.

Create `public/index.php` to forward page requests to Cornerstone. The redirect
preserves the address used by bookmarks to the old about page.

```php
<?php
require dirname(__DIR__) . '/vendor/autoload.php';

Cornerstone\Site::run(dirname(__DIR__), redirects: [
    '/about-us.php' => ['to' => '/about', 'status' => 301],
]);
```

## Check the routes

```sh
php -S localhost:3000 -t public public/index.php
```

In a second terminal:

```sh
curl -i http://localhost:3000/about         # 200 and About the club
curl -i http://localhost:3000/about-us.php  # 301 and Location: /about
curl -i http://localhost:3000/missing       # 404 and Page not found
```

Keep `pages/`, `errors/`, and `vendor/` outside the web root. The command above
routes every request to PHP for this minimal demo. For an existing site with CSS
or images, follow the [hosting guide](https://phpcornerstone.com/docs/hosting/)
to serve assets directly and route page requests to `public/index.php`.
