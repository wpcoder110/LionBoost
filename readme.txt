=== LionBoost ===
Contributors: ahmerhassan110
Tags: cache, performance, minify, lazy load, page speed
Requires at least: 6.9
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.2.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Page caching, file optimization, lazy loading and database cleanup to make WordPress sites faster. No account or paid service required.

== Description ==

LionBoost speeds up WordPress by serving cached HTML pages and trimming what each page loads. Everything runs on your own server. LionBoost needs no account or licence key and sends no usage data.

= Caching =

* Page cache with separate files for mobile and logged-in users
* Cache preload from your sitemap, and preload of links on hover
* Automatic cache purge when content changes, plus a scheduled purge
* Browser caching and GZIP rules for Apache

= File optimization =

* Optionally load local stylesheets asynchronously when WordPress publishes Additional CSS
* Minify CSS and JavaScript. LionBoost leaves third-party scripts and styles on their original servers.
* Combine JavaScript files
* Load JavaScript deferred
* Delay JavaScript until the visitor interacts with the page
* Combine Google Fonts and load them with font-display swap
* Host Google Fonts on your own server

= Media =

* Lazy load images, iframes, videos and CSS background images
* Replace YouTube iframes with a preview image until clicked
* Add missing width and height to images
* Disable WordPress emoji

= Database =

* Clean post revisions, auto drafts, trashed posts, spam and trashed comments and expired transients
* Optimize tables, by hand or on a schedule

= Add-ons and compatibility =

* Cloudflare, Sucuri and Varnish cache purge
* WebP compatibility with popular image plugins
* Rules for common hosts, themes, page builders, e-commerce and translation plugins

= Source and development =

RedLionsTech maintains LionBoost. See the [upstream credits and licenses](https://github.com/wpcoder110/LionBoost/blob/main/THIRD-PARTY-LICENSES.md) for the original project and libraries.

The [source repository](https://github.com/wpcoder110/LionBoost) contains the PHP, JavaScript and SCSS sources, [build instructions](https://github.com/wpcoder110/LionBoost#development) and third-party credits. The plugin source is GPLv2 or later. Bundled GPLv3 dependencies make the combined distribution GPLv3 or later.

== Installation ==

1. Upload the `lionboost` folder to `/wp-content/plugins/`, or install the zip from Plugins > Add New > Upload Plugin.
2. Activate LionBoost from the Plugins screen. Page caching starts right away.
3. Open Settings > LionBoost to turn on file optimization, lazy loading and the other options.

Deactivate any other page cache plugin first.

== Frequently Asked Questions ==

= How does offline mode work? =

Offline mode starts enabled on new and upgraded sites. It allows LionBoost to request the site's own WordPress origins. It pauses third-party cache APIs, CDN rewriting, Google Fonts downloads, YouTube thumbnails and GitHub updates. WordPress, themes and other plugins keep their own network settings. Disable offline mode under Add-ons to use those integrations.

= How do I use asynchronous stylesheets? =

LionBoost no longer accepts CSS. If upgrading, first save your existing critical styles and publish them through WordPress Additional CSS. Asynchronous loading requires WordPress to print those styles. Enable it after checking the first screen on desktop and mobile. Mark any link that needs to stay render-blocking with data-no-async.

= Does LionBoost send any data to an outside server? =

LionBoost has no tracking, no licence check and no remote service of its own. A few options you turn on yourself contact other services:

* Cloudflare add-on: calls the Cloudflare API with the key you enter, to purge the Cloudflare cache. [Cloudflare terms](https://www.cloudflare.com/website-terms/), [privacy policy](https://www.cloudflare.com/privacypolicy/).
* Sucuri add-on: calls the Sucuri firewall API with the key you enter, to purge its cache. [Sucuri terms](https://sucuri.net/terms/), [privacy policy](https://sucuri.net/privacy/).
* Host Google Fonts locally: downloads the font files your pages use from Google Fonts once, then serves them from your server. [Google terms](https://policies.google.com/terms), [privacy policy](https://policies.google.com/privacy).
* YouTube preview image: shows the video's thumbnail from YouTube's image server until the visitor clicks play. [Google terms](https://policies.google.com/terms), [privacy policy](https://policies.google.com/privacy).
* GitHub edition only: checks the public LionBoost releases on GitHub for updates. It sends no site address. [GitHub terms](https://docs.github.com/site-policy/github-terms/github-terms-of-service), [privacy policy](https://docs.github.com/site-policy/privacy-policies/github-general-privacy-statement).

= How does LionBoost get updates? =

The directory edition uses standard WordPress updates. For GitHub installations, upload a new ZIP manually or disable offline mode for release checks.

= Can I use two page caches? =

Use only one page cache at a time. Two plugins can overwrite the same cache files and configuration.

= My site looks broken after turning on an option. What do I do? =

Turn the last option you changed back off and clear the cache. Delay JavaScript and Combine JavaScript are the options most likely to need exclusions for some themes and plugins.

== Changelog ==

= 0.2.3 =
* Require WordPress 6.9 for Action Scheduler 4.2.0.
* Harden cache isolation, settings, diagnostics and request handling.
* Fix directory creation during activation and use local-only asset optimization.
* Retire the manual CSS editor, update Action Scheduler and use native HTML processing.

= 0.2.2 =

* Process expired transients in batches of 200 and recheck expiration before removal.
* Skip MySQL table maintenance on SQLite and verify database status before reporting success.

= 0.2.1 =
* Validate request data and improve output escaping for settings, notices and editor controls.
* Recheck cleanup targets before deletion and limit table optimization to WordPress core tables for this site.
* Clarify maintenance and cache conflict notices.

= 0.2.0 =
* Enable offline mode by default and preserve site credentials when transferring settings.
* Support manual critical CSS and asynchronous loading of local stylesheets.
* Preserve active and permanent transients during database cleanup.
* Require WordPress 6.8 to match the bundled Action Scheduler library.

= 0.1.0 =
* First release of LionBoost.
* Removed account requirements, telemetry and hosted optimization services.
* New settings design.
* Refuses to run alongside another page cache plugin.
* GitHub release updates for the GitHub edition.
* Clears the cache when WooCommerce's coming soon mode is switched on or off.
* Protected cache folders and restricted access to debug logs.
