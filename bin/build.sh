#!/usr/bin/env bash
# Builds dist/clickandsay-<version>.zip with only the files WordPress needs.
set -euo pipefail
cd "$(dirname "$0")/.."
VERSION=$(sed -n 's/^ \* Version: *//p' clickandsay.php | tr -d '\r')
STAGE=$(mktemp -d)
mkdir -p "$STAGE/clickandsay" dist
cp -r clickandsay.php uninstall.php readme.txt LICENSE includes assets languages "$STAGE/clickandsay/"
# wp.org review: translations come from translate.wordpress.org, ship only the .pot.
rm -f "$STAGE"/clickandsay/languages/*.po "$STAGE"/clickandsay/languages/*.mo
rm -f "dist/clickandsay-$VERSION.zip"
if command -v zip >/dev/null 2>&1; then
	(cd "$STAGE" && zip -qr - clickandsay) > "dist/clickandsay-$VERSION.zip"
else
	python3 -c 'import os,sys,zipfile
out,root=sys.argv[1],sys.argv[2]
z=zipfile.ZipFile(out,"w",zipfile.ZIP_DEFLATED)
for d,_,fs in sorted(os.walk(os.path.join(root,"clickandsay"))):
    for f in sorted(fs):
        p=os.path.join(d,f); z.write(p,os.path.relpath(p,root))
z.close()' "dist/clickandsay-$VERSION.zip" "$STAGE"
fi
rm -rf "$STAGE"
echo "dist/clickandsay-$VERSION.zip"
python3 -c 'import sys,zipfile; print("\n".join(zipfile.ZipFile(sys.argv[1]).namelist()))' "dist/clickandsay-$VERSION.zip"
