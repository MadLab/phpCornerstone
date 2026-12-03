# Working on Cornerstone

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


Run the checks above before proposing changes. Optional browser checks are in
`tests/browser.py` and require Playwright and Chromium.
