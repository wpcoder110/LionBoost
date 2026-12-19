# Changelog

All notable changes to LionBoost are listed here.

## 0.2.0

* Enable offline mode by default and preserve site credentials when transferring settings.
* Support manual critical CSS and asynchronous loading of local stylesheets.
* Preserve active and permanent transients during database cleanup.
* Require WordPress 6.8 to match the bundled Action Scheduler library.

## 0.1.0

First release, based on WP Rocket 3.24.4 (GPLv2 or later).

### Removed
- Licence checks, account data and the WP Media plugin updater.
- RocketCDN, Rocket Insights, Remove Unused CSS, Critical Path CSS and the other SaaS features.
- The AI assistant, the support chat, tracking and analytics.
- Remote exclusion lists (the bundled lists are used instead).
- WP Rocket upgrade migrations, which would have reset settings on every LionBoost update.

### Added
- New settings design.
- A guard that stops LionBoost from running next to WP Rocket or another page cache plugin.
- Updates from GitHub releases for the GitHub edition, with WordPress.org taking priority once LionBoost is listed there.
- Release zip builder for the GitHub and WordPress.org editions.
- Clears the cache when WooCommerce's "coming soon" mode is switched on or off, so visitors don't keep seeing a cached "coming soon" page after the shop opens.

### Security
- Includes WP Rocket's fix for CVE-2026-125812 (fixed upstream in 3.24.2).
- Cache folders refuse to run scripts and the config folder refuses all web requests (Apache).
- The debug log can no longer be read from the web.
- Clearing the performance hints now also checks the user's permission, not only the nonce.
- GitHub updates only accept a zip from this repository's releases.
