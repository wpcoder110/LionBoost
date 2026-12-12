const requireDir  = require('require-dir');
// Require all tasks.
requireDir('./src/js/gulp/tasks', { recurse: true });

/*
* List of gulp tasks:
*
* CSS Tasks:
*
* gulp build:saas:unmin => Builds Full admin CSS, the unminified version (lb-admin.css)
* gulp build:saas:min   => Builds Full admin CSS, the minified version (lb-admin.min.css)
* gulp build:sass:all   => Builds all admin CSS files (lb-admin.css, lb-admin.min.css, lb-admin-rtl.css, lb-admin-rtl.min.css)
* gulp sass:watch       => Watches all admin CSS files mentioned above and builds them again with any change.
*
* JS Tasks:
*
* gulp build:js:app:unmin       => Builds admin app js file, the unminified version (lb-admin.js)
* gulp build:js:app:min         => Builds admin app js file, the minified version (lb-admin.min.js)
* gulp build:js:lazyloadcss:min => Builds lazyload CSS js file, the minified version (lazyload-css.min.js)
* gulp build:js:all             => Builds all js files mentioned above (lb-admin.js, lb-admin.min.js, lazyload-css.min.js)
* gulp js:watch                 => Watches all js files changes and build them again with any change.
*
 */
