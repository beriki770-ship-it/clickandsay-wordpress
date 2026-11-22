#!/bin/sh
# renders icon + banner PNGs with headless Chrome (run from this dir)
cd "$(dirname "$0")"; O=..
r(){ # svg w h scale out
 printf '<html><body style="margin:0"><img src="%s" style="width:%spx;height:%spx;display:block"></body></html>' "$1" "$2" "$3" > _t.html
 google-chrome --headless --no-sandbox --disable-gpu --hide-scrollbars --force-device-scale-factor=$4 --window-size=$2,$3 --screenshot="$5" file://$PWD/_t.html >/dev/null 2>&1; }
r banner.svg 772 250 1 $O/banner-772x250.png
r banner.svg 772 250 2 $O/banner-1544x500.png
r ../icon.svg 128 128 1 $O/icon-128x128.png
r ../icon.svg 128 128 2 $O/icon-256x256.png
rm -f _t.html
