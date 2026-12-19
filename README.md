# LionBoost

LionBoost is a WordPress performance plugin by [RedLionsTech](https://redlionstech.com). It caches pages, minifies and combines CSS and JavaScript, lazy loads media and cleans the database. Everything runs on your own server: no account, no licence key, no tracking.

LionBoost is based on the open-source WP Rocket plugin by WP Media (GPLv2 or later). It is not affiliated with or endorsed by WP Media.

## Features

- **Caching:** page cache (desktop, mobile, logged-in users), sitemap preload, link preload on hover, automatic and scheduled purge, browser caching and GZIP rules.
- **File optimization:** minify CSS and JS, combine JS, defer JS, delay JS until interaction, combine and self-host Google Fonts.
- **Media:** lazy load images, iframes, videos and CSS backgrounds, YouTube preview images, missing image dimensions, disable emoji.
- **Database:** clean revisions, drafts, trash, spam and transients, optimize tables, on demand or on a schedule.
- **Add-ons:** Cloudflare, Sucuri and Varnish purge, WebP compatibility, and rules for common hosts, themes and plugins.

See [readme.txt](readme.txt) for the full description, the outside services some options use, and the FAQ.

## Install

Download `lionboost.zip` from the [latest release](https://github.com/wpcoder110/LionBoost/releases/latest) and upload it in Plugins > Add New > Upload Plugin. Deactivate any other page cache plugin first: LionBoost will not run next to WP Rocket or another page cache plugin.

## Local operation

Offline mode defaults to enabled. It limits LionBoost HTTP requests to the WordPress home and site origins, pausing external APIs and the GitHub updater. Install a newer ZIP manually or disable offline mode under Add-ons. The directory edition uses the WordPress updater.

Manual critical CSS and asynchronous stylesheet delivery are optional. Test all payment embeds before enabling delayed JavaScript. Exclude scripts that should run immediately in the Delay JavaScript settings.

## Updates

- **WordPress.org:** once LionBoost is listed there, WordPress updates it like any other plugin. The WordPress.org build has no other updater.
- **GitHub:** when offline mode is disabled, the GitHub build checks this repository's [releases](https://github.com/wpcoder110/LionBoost/releases) and offers the attached `lionboost.zip`. If the WordPress.org listing for the `lionboost` slug is ours, WordPress.org wins. Set `LIONBOOST_DISABLE_GITHUB_UPDATER` to `true` in `wp-config.php` to turn the GitHub check off.

## Development

Requirements: PHP 7.4 or later, Composer, and Node.js `^22.18.0 || >=24.11.0` (`.nvmrc` pins 24).

```
composer install
npm ci
npm run build:js && npm run build:css
```

Run the unit tests:

```
vendor/bin/phpunit -c tests/Unit/phpunit.xml.dist --testsuite unit
```

### Gulp tasks

| Command | What it builds |
|---|---|
| `gulp build:sass:all` | All admin CSS files (lb-admin.css, lb-admin.min.css and the RTL versions) |
| `gulp sass:watch` | Rebuilds the admin CSS on change |
| `gulp build:js:all` | Admin JS, lazyload CSS JS and the beacon script |
| `gulp js:watch` | Rebuilds the JS on change |

### Release

1. Set the new version in `lionboost.php` (header and `LIONBOOST_VERSION`), `readme.txt` (Stable tag) and `CHANGELOG.md`.
2. Publish a GitHub release tagged `vX.Y.Z`. The release workflow builds `lionboost.zip` (GitHub build) and `lionboost-wporg.zip` (WordPress.org build) and attaches both.

During packaging, Composer installs the pinned Action Scheduler release. The scoped dependencies from inc/Dependencies and inc/classes/dependencies are packaged in vendor/lionboost with explicit Composer namespace and classmap mappings. Their source and licenses remain in the repository. The dependency manifest in each ZIP records the production paths.

To build locally: `bin/build-release.sh github` or `bin/build-release.sh wporg` (output in `build/`).

## Security

LionBoost starts from WP Rocket 3.24.4, which already contains the fix for CVE-2026-125812 (remote code execution through forged beacon data, fixed in WP Rocket 3.24.2). On top of that:

- Its cache folders refuse to run scripts and its `lionboost-config` folder refuses every web request. On Apache this is done with `.htaccess` files that LionBoost writes itself. On Nginx, add this to the site's `server` block, above the `location ~ \.php$` block (Nginx uses the first regex that matches):

```nginx
location ~* ^/wp-content/cache/(lionboost|min|busting|background-css|fonts)/.*\.(php[0-9]*|phtml|phar|pht|phps|cgi|pl|shtml?)(\.|$) { deny all; }
location ^~ /wp-content/lionboost-config/ { deny all; }
```

- GitHub updates only install a `lionboost.zip` attached to a release of this repository.

## Bugs and security

Report bugs in [GitHub issues](https://github.com/wpcoder110/LionBoost/issues). Report security problems privately, as described in [SECURITY.md](SECURITY.md).

## Licence

GPLv2 or later. See [LICENSE](LICENSE) and [THIRD-PARTY-LICENSES.md](THIRD-PARTY-LICENSES.md).

Copyright 2013-2026 WP Media. Copyright 2026 RedLionsTech.
