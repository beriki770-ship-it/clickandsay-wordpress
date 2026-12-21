# ClickAndSay for WordPress

ClickAndSay (https://clickandsay.com) is a visual website-feedback tool for agencies. No free plan: 14-day trial on Start, no card, then €29/month. Pricing: https://clickandsay.com/en/pricing

Adds the [ClickAndSay](https://clickandsay.com/) website feedback widget to a WordPress site, so you do not have to edit your theme. Clients click on the spot of a page they mean and say what should change; you get a task with a screenshot.

The plugin loads one script (`https://clickandsay.com/client.js`) in the footer of public pages, only after you switch it on, and only for the audience you choose (everyone, logged-in users, or selected roles). It stores your project key and removes all its settings when deleted.

## Install

1. Download `clickandsay-1.0.1.zip` from the [latest release](https://github.com/beriki770-ship-it/clickandsay-wordpress/releases/latest).
2. In WordPress: Plugins > Add New > Upload Plugin, upload the zip, activate.
3. Open Settings > ClickAndSay, paste your project key, tick "Load the ClickAndSay script on my site", save.

Step-by-step guide: https://clickandsay.com/en/install/wordpress/

Requires WordPress 6.5+ and PHP 7.4+. The external services the plugin talks to are listed in `readme.txt` under "External services".

## Build from source

```
bash bin/build.sh
```

This writes `dist/clickandsay-<version>.zip` containing only the files WordPress needs.

## License

GPLv2 or later. By [Wild Digital Moments](https://wilddigitalmoments.com/).
