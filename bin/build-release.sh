#!/usr/bin/env bash
# Builds an installable LionBoost zip.
#
#   bin/build-release.sh github   # GitHub release: includes the GitHub updater
#   bin/build-release.sh wporg    # WordPress.org: no updater of its own
#
# The zip is written to build/lionboost.zip (github) or build/lionboost-wporg.zip.
# Assets in assets/ must already be built (npm run build:js && npm run build:css).
set -euo pipefail

TARGET="${1:-github}"
case "$TARGET" in
	github) ZIP_NAME="lionboost.zip" ;;
	wporg) ZIP_NAME="lionboost-wporg.zip" ;;
	*) echo "Usage: $0 github|wporg" >&2; exit 1 ;;
esac

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
WORK="$(mktemp -d)"
trap 'rm -rf "$WORK"' EXIT
DEST="$WORK/lionboost"
mkdir -p "$DEST" "$ROOT/build"

# Tracked files of the working tree, minus the export-ignore paths.
cd "$ROOT"
git ls-files -z --cached | git check-attr -z --stdin export-ignore |
	while IFS= read -r -d '' file && IFS= read -r -d '' attr && IFS= read -r -d '' value; do
		[ "$value" = "set" ] && continue
		[ -f "$file" ] && printf '%s\0' "$file"
	done | tar --null -T - -cf - | tar xf - -C "$DEST"

# Source maps are for development only.
find "$DEST/assets" -name '*.map' -delete

# Resolve runtime packages for the lowest supported PHP version.
cp "$ROOT/composer.json" "$DEST/composer.json"
# Keep the legacy autoload directory available without shipping the unused global classes.
mkdir -p "$DEST/inc/vendors/classes"
php "$ROOT/bin/stage-dependencies.php" "$DEST"
composer install --working-dir="$DEST" --no-dev --no-scripts --no-interaction --prefer-dist --optimize-autoloader --quiet
rm -f "$DEST/composer.lock"

test -f "$DEST/vendor/woocommerce/action-scheduler/action-scheduler.php"
find "$DEST/vendor" -type f \( -name 'AGENTS.md' -o -name 'CLAUDE.md' \) -delete

# Vendor packages ship only what runs: no VCS data, tests or docs.
find "$DEST/vendor" -type d \( -name .git -o -name tests -o -name Tests -o -name test -o -name docs -o -name .github \) -prune -exec rm -rf {} +
find "$DEST/vendor" -type f \( -name 'phpunit.xml*' -o -name '.gitattributes' -o -name '.gitignore' -o -name '.travis.yml' \) -delete

if [ "$TARGET" = "wporg" ]; then
	sed -i "/^define( 'LIONBOOST_VERSION',/a define( 'LIONBOOST_WPORG_BUILD', true );" "$DEST/lionboost.php"
	rm -rf "$DEST/inc/Engine/GitHubUpdater"
	sed -i '/lionboost-github-updater:start/,/lionboost-github-updater:end/d' "$DEST/inc/main.php"
	composer dump-autoload --working-dir="$DEST" --no-dev --optimize --quiet
	if grep -rIl "GitHubUpdater\|lionboost-github-updater" "$DEST" --exclude-dir=vendor; then
		echo "The WordPress.org build still mentions the GitHub updater." >&2
		exit 1
	fi
fi

# Every PHP file must parse.
find "$DEST" -name '*.php' -not -path '*/vendor/*' -print0 | xargs -0 -n 1 -P 4 php -l > /dev/null

rm -f "$ROOT/build/$ZIP_NAME"
(cd "$WORK" && zip -qr "$ROOT/build/$ZIP_NAME" lionboost)
echo "Built build/$ZIP_NAME"
