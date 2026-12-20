# Third-party code in LionBoost

LionBoost is released under the GNU General Public License, version 2 or later (see [LICENSE](LICENSE)). Some bundled components are licensed under GPL version 3 or later, so the plugin as distributed is covered by GPL version 3 or later.

## Base project

| Component | Copyright | Licence |
|---|---|---|
| WP Rocket 3.24.4, the code LionBoost is based on | 2013-2026 WP Media and contributors | GPL-2.0-or-later |

LionBoost is based on the open-source WP Rocket by WP Media. It is not affiliated with or endorsed by WP Media. "WP Rocket" is a trademark of its owner and is used here only to credit the original project.

Original source authors credited in the inherited PHP files include Arun Basil Lal, Carl Alexander, Caspar Hübinger, Damian Logghe, Geoffrey Crofte, Grégory Viguier, Rémy Perona, Soponar Cristina, TheZoker, jorditarrida.

## PHP libraries

| Component | Location | Copyright | Licence |
|---|---|---|---|
| Action Scheduler 4.1.0 | `inc/Dependencies/ActionScheduler` | Automattic | GPL-3.0-or-later |
| BerlinDB core 2.0.2 | `inc/Dependencies/BerlinDB` | BerlinDB contributors | MIT |
| League Container 4.2.5 | `inc/Dependencies/League` | The PHP League | MIT |
| Mobile Detect 3.74.4 | `inc/Dependencies/Detection` | Serban Ghita and contributors | MIT |
| Monolog (WP Media build) | `inc/Dependencies/Monolog` | Jordi Boggiano | MIT |
| Minify | `inc/Dependencies/Minify` | Matthias Mullie | MIT |
| PathConverter | `inc/Dependencies/PathConverter` | Matthias Mullie | MIT |
| PSR container, log, cache and simple cache interfaces | `inc/Dependencies/Psr` | PHP Framework Interop Group | MIT |
| Rocket Lazyload common 3.0.22 | `inc/Dependencies/LionBoostLazyload` | WP Media | GPL-3.0-or-later |
| WP Background Processing 1.3.2 | `inc/classes/dependencies/wp-media/background-processing/` | Delicious Brains, WP Media | GPL-2.0-or-later |
| Apply Filters Typed 1.2 | Composer `vendor/` | WP Media | GPL-3.0-or-later |
| Simple HTML DOM 4.8.10 | Composer `vendor/` | voku and contributors | MIT |
| Cloudflare IP rewrite 1.0.4 | Composer `vendor/` | Cloudflare | MIT |
| Composer installers 2.3.0 | Composer `vendor/` | Composer contributors | MIT |

## JavaScript

| Component | Location | Copyright | Licence |
|---|---|---|---|
| vanilla-lazyload | `assets/js/lazyload/` | Andrea Verlicchi | MIT |
| MicroModal | `assets/js/micromodal.min.js` | Indrashish Ghosh | MIT |
| Beacon and lazy-render scripts | `assets/js/lb-beacon*.js` | WP Media | MIT, see [beacon-scripts-MIT.txt](licenses/beacon-scripts-MIT.txt) |
| Delay JavaScript loader | `assets/js/lazyload-scripts*.min.js` | WP Media | GPL-2.0-or-later, part of WP Rocket |

The full text of each licence ships with the component where the component provides one, and the GPL text is in [LICENSE](LICENSE).
