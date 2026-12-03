# Version 1.0 release review

The router, website starter, examples, documentation, and tests now live together
in this repository. No separate core package or dependency installation is needed.
The public website is built from this starter in MadLab/phpcornerstone.com.

## Validation

- 95 routing checks, previously exercised on PHP 8.3, 8.4, and 8.5.
- 119 HTTP checks against a freshly extracted starter ZIP, including private-path
  protection, redirects, headers, forms, errors, and subdirectory installations.
- 36 page/viewport checks, source fidelity, escaped input, keyboard navigation,
  and a browser download.
- Deterministic ZIP packaging with an explicit file list; no Git data, local
  configuration, tests, or nested starter ZIP is included.

CI runs core and fresh-download checks on PHP 8.3, 8.4, and 8.5.
Production PHP hosting configurations still need testing on the chosen host when
someone deploys their own starter. The public website uses its existing static host.

## Scope

Native PHP pages and includes, file-based clean URLs, exact 301/302 redirects,
canonical aliases, and custom 404s. No template language or application services
are required. Users may add libraries, a database, and frontend tools as needed.

The MIT license applies to this rewrite. Previous releases remain available in Git
history and existing tags. Migration from the old MVC/Smarty API is documented in
README.md. Made by [MadLab](https://madlab.com/).
