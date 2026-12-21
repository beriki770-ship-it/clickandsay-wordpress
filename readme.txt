=== ClickAndSay ===
Contributors: wildandskippy
Tags: feedback, client feedback, website feedback, annotation, bug report
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Your clients click on the spot of the page they mean and say what should change. You get a task with a screenshot.

== Description ==

Feedback on a website usually arrives as an email with a blurry screenshot and "the thing at the top looks weird". ClickAndSay fixes that. You send your client a feedback link. They open the site, click on the exact element, type or say what they want, and send it. You get the note pinned to that element, with a screenshot, the page, the browser and the screen size.

This plugin puts the ClickAndSay script on your WordPress site, so you do not have to touch your theme.

What the plugin does:

* Adds the ClickAndSay script to the footer of your public pages, loaded with `defer` so it does not slow the page down.
* Never loads anything in wp-admin.
* Lets you choose who gets the script: everyone, logged-in users only, or selected roles (for example only your client's account while the site is in review).
* Stores your project key so you can check the connection and open your feedback link from WordPress.
* Removes all its settings when you delete it.

The widget stays invisible for normal visitors. It only shows up for someone who opened your project's feedback link.

You need a ClickAndSay account to receive the feedback. The first 14 days are free, no card needed. You can start at [clickandsay.com](https://clickandsay.com/).

== External services ==

This plugin connects your site to ClickAndSay, a website feedback service run by Wild Digital Moments (Austria). Nothing happens until you tick "Load the ClickAndSay script on my site" on the settings page.

1. **The ClickAndSay widget script** (`https://clickandsay.com/client.js`). Once you turn the widget on, your visitors' browsers load this script from clickandsay.com, which means clickandsay.com sees their IP address and browser details like any web server. The widget only becomes active for someone who opens your feedback link. While active, it loads its screenshot helper from clickandsay.com and fetches the project's existing notes. When that person sends feedback, ClickAndSay receives: the note, an optional name, email and attachment, a screenshot of the page, the page address and title, the element that was clicked (its position, a short piece of its text and HTML), the browser, language, window size and pixel density, and console errors and failed network requests on that page (so the developer can find the bug).
2. **Connection check** (`https://clickandsay.com/api.php?action=status`). Only when you press "Check connection" on the settings page, your server sends your project key to clickandsay.com and gets back the project name and whether the project is active.

The plugin itself does no tracking and sends no data about your site or your visitors anywhere else.

* Terms of service: [https://clickandsay.com/en-terms.html](https://clickandsay.com/en-terms.html)
* Privacy policy: [https://clickandsay.com/en-privacy.html](https://clickandsay.com/en-privacy.html)

== Installation ==

1. Install the plugin from Plugins > Add New, or upload the zip and activate it.
2. Go to Settings > ClickAndSay.
3. Open your ClickAndSay dashboard, copy the feedback link of your project and paste it into "Project key".
4. Tick "Load the ClickAndSay script on my site" and choose who should get it.
5. Save. Then press "Try the feedback link" to see the widget on your own site.

== Frequently Asked Questions ==

= Do I need a ClickAndSay account? =

Yes. The plugin only loads the widget. The feedback lands in your ClickAndSay dashboard, and you need an account for that. There is a 14-day free trial, no card needed.

= Will my visitors see a feedback button? =

No. The widget only appears for people who open your feedback link. Everyone else gets a script that does nothing.

= Does it slow down my site? =

The script loads in the footer with `defer`, after the page content. You can also load it only for logged-in users or for certain roles.

= Does it work with Elementor, Divi, block themes and page builders? =

Yes. The plugin uses the normal WordPress script loading, which every theme and builder supports.

= Does it work on multisite? =

Yes. Each site has its own settings. When you delete the plugin, the settings of every site are removed.

= What happens when I delete the plugin? =

All plugin settings are removed from the database. Your feedback stays in your ClickAndSay account.

== Screenshots ==

1. The settings page before you connect: paste your feedback link and the plugin keeps the key.
2. Connected and switched on, with the status list at the top.
3. Choose who gets the widget: everyone, logged-in users or selected roles.
4. The settings page in Hebrew, right to left.

== Changelog ==

= 1.0.1 =
* The Project key help text now says what the key is for: linking the site to your project (ownership check) and the connection check. The widget still loads without it.

= 1.0.0 =
* First release.

== Upgrade Notice ==

= 1.0.1 =
Text fix on the settings page, no functional change.

= 1.0.0 =
First release.
