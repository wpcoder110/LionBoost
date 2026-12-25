# Changelog

All notable changes to LionBoost are listed here.

## 0.2.3

* Use WordPress authentication for private cache buckets and keep credentials out of cache configuration.
* Restrict asset processing to local resources, remove the manual CSS field and retire file-based diagnostics.
* Enqueue frontend and admin assets, validate settings and beacon payloads, and fix activation on empty cache directories.
* Use Action Scheduler 4.2.0 (WordPress 6.9+) and native HTML processors.

## 0.2.2

* Process expired transients in batches of 200 and recheck expiration before removal.
* Skip MySQL table maintenance on SQLite and verify database status before reporting success.

## 0.2.1

- Validate request headers, import paths and performance data.
- Escape settings, notices and editor controls in their output contexts.
- Use WordPress APIs for content cleanup and verify each item before deletion. Limit table optimization to the current site’s core tables.
- Update maintenance information and consolidate original author credits in the license notices.

## 0.2.0

* Enable offline mode by default and preserve site credentials when transferring settings.
* Support manual critical CSS and asynchronous loading of local stylesheets.
* Preserve active and permanent transients during database cleanup.
* Require WordPress 6.8 to match the bundled Action Scheduler library.

## 0.1.0

First independent release under GPLv2 or later.

### Removed
- Licence checks, account data and the upstream updater.
- Remote optimization services and hosted CDN features.
- The AI assistant, the support chat, tracking and analytics.
- Remote exclusion lists (the bundled lists are used instead).
- Legacy upgrade migrations, which would have reset settings on every LionBoost update.

### Added
- New settings design.
- A guard that stops LionBoost from running alongside another page cache plugin.
- Updates from GitHub releases for the GitHub edition, with WordPress.org taking priority once LionBoost is listed there.
- Release zip builder for the GitHub and WordPress.org editions.
- Clears the cache when WooCommerce's "coming soon" mode is switched on or off, so visitors don't keep seeing a cached "coming soon" page after the shop opens.

### Security
- Cache folders refuse to run scripts and the config folder refuses all web requests (Apache).
- The debug log can no longer be read from the web.
- Clearing the performance hints now also checks the user's permission, not only the nonce.
- GitHub updates only accept a zip from this repository's releases.
