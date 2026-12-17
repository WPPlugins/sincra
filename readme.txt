=== Sincra – AI Chatbot for Your Website ===
Contributors: sincra
Tags: chatbot, ai chatbot, woocommerce, lead generation, customer support
Requires at least: 6.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Add the Sincra AI chatbot to your site. It answers visitors from your own content and emails you each lead. No theme files to edit.

== Description ==

Sincra is an AI chatbot for a business website. It answers your visitors from your own pages and files, collects their contact details and emails you each lead.

This plugin adds your Sincra chatbot to every page of your WordPress site. You paste your Sincra install code once in Settings > Sincra. There is no theme file to edit and no code plugin to install.

What Sincra does on your site:

* Answers visitors from the content you give it: your website pages, files and questions and answers you write.
* Replies in the language of the visitor.
* Asks for the visitor's contact details and emails you the lead.
* Shares your booking link when you have one.

What this plugin does:

* Adds one settings page with one field, your Sincra account ID.
* Loads the Sincra chatbot on the public pages of your site once that field is saved.
* Loads nothing and contacts no server until you save your account ID.
* On WooCommerce product pages, adds an empty spot below the product summary where Sincra can show its question box. It stays empty and takes no space unless you turn the question box on in Sincra, under Widget > Question box on product pages.
* Adds the [sincra_ask] shortcode, to place that question box somewhere else.

What this plugin does not do:

* It does not read your WooCommerce orders or cart. Sincra answers from the pages and files you add to it and, if you choose, from the products your store publishes: in Sincra, Knowledge > Add knowledge > Store reads each product's name, price, stock and link.
* It does not create your Sincra account. You create it at sincra.cloud.

= You need a Sincra account =

Sincra is a paid service with a free plan. The free plan gives 50 responses a month on 1 website, with Sincra branding on the chat and no card needed. Paid plans start at $29 a month. See [Sincra pricing](https://sincra.cloud/en/pricing).

All the code of this plugin is free and works the same on every Sincra plan.

Sincra is made by Ernesto Alonso Céspedes Cáceres in Murcia, Spain. [About Sincra](https://sincra.cloud/en/about) · [Sincra facts](https://sincra.cloud/en/facts).

== Installation ==

1. Install the plugin and activate it.
2. Go to Settings > Sincra.
3. If you have no Sincra account, select "Create your free Sincra account" and follow the steps.
4. In Sincra, open Widget and copy your install code.
5. Paste the code in the Account ID field and save. The plugin keeps only your account ID.
6. In Sincra, under Widget > Allowed domains, check that the domain of your site is on the list. The chatbot only answers on the domains listed there.
7. Open any page of your site. The chatbot is in the corner.

== Frequently Asked Questions ==

= Do I need a Sincra account? =

Yes. The plugin only connects your site to Sincra. There is a free plan with 50 responses a month on 1 website.

= Where do I find my account ID? =

In Sincra, open Widget and copy your install code. Paste the whole code in Settings > Sincra. The plugin takes the account ID from it.

= I saved my account ID and the chatbot does not answer. =

Settings > Sincra checks this for you and tells you what to look at. Check that the domain of your site is listed under Widget > Allowed domains in Sincra, and that "Show the widget on your website" is on. If your site uses a cache plugin, clear its cache.

= I already pasted the Sincra code on my site. =

Remove that code before you save your account ID here, so the chatbot is not loaded twice. If you used a code snippets plugin for it, turn that snippet off.

= The question box does not show on my product pages. =

Turn it on in Sincra, under Widget > Question box on product pages. If your theme or page builder does not run the WooCommerce product hooks, add the [sincra_ask] shortcode where you want the box, for example with a Shortcode block in the product template.

= How do I stop the plugin from adding the question box spot? =

Add `add_filter( 'sincra_auto_question_box', '__return_false' );` to your theme or to a code snippet. The [sincra_ask] shortcode still works.

= How do I remove the chatbot? =

Empty the Account ID field and save, or deactivate the plugin.

= Does this plugin make external requests? =

Not from your server. Once you save your account ID, the browsers of your visitors load the chatbot from sincra.cloud, and Settings > Sincra asks sincra.cloud, from your own browser, whether the chatbot is active on this site. See "External services".

== Screenshots ==

1. Settings > Sincra with the account connected. Paste your Sincra code once and save.
2. The Sincra chatbot answering a visitor on an online store, in the visitor's language, from the store's own pages.
3. Each answer lists the pages it came from.

== External services ==

This plugin connects your site to Sincra, a service run by Sincra (https://sincra.cloud). Without it, the plugin does nothing.

**Sincra (sincra.cloud)**

* What it is used for: to show the chatbot and to generate its answers.
* When data is sent: on every public page of your site, once you have saved your account ID, the browser of the visitor loads https://sincra.cloud/embed.js and the settings of your chatbot. When the visitor sends a message, the message is sent to Sincra to generate the answer.
* When you open Settings > Sincra: once you have saved your account ID, the page asks sincra.cloud, from your own browser, whether the chatbot is active on this site. It sends your account ID and the address of your site, with the IP address and browser details that any web request carries. Nothing is sent from your WordPress server.
* What is sent: your Sincra account ID, the address of your site, the IP address and browser details of the visitor that any web request carries, the messages the visitor writes, a conversation identifier and the contact details the visitor chooses to give.
* Browser storage: the chatbot stores no identifier in the browser of the visitor until the visitor sends a message. After that it keeps one conversation identifier in the local storage of the browser.
* [Terms of Service](https://sincra.cloud/en/legal/terms)
* [Privacy Policy](https://sincra.cloud/en/legal/privacy)

**Cloudflare Turnstile**

* What it is used for: Sincra uses Cloudflare Turnstile to protect the chat from automated abuse. It runs in a frame served from sincra.cloud, which loads a script from challenges.cloudflare.com.
* When data is sent: when the chatbot runs that check in the browser of the visitor.
* What is sent: the data Cloudflare Turnstile collects from the browser to tell people from bots, including the IP address.
* [Cloudflare Website Terms of Use](https://www.cloudflare.com/website-terms/)
* [Cloudflare Privacy Policy](https://www.cloudflare.com/privacypolicy/)

== Changelog ==

= 1.0.4 =
* Settings > Sincra checks, from your browser, whether Sincra answers on your site, and tells you what to check if it doesn't.
* Once Sincra answers on your site, the settings page asks for a review on WordPress.org until you dismiss it.
* When WooCommerce is active, the sign-up link adds one more fixed value, woocommerce, so Sincra can count sign-ups from stores. It is the same for every store and says nothing about you or your visitors.

= 1.0.3 =
* On WooCommerce product pages, the plugin adds the spot where Sincra can show its question box. You turn the box on in Sincra, under Widget.
* New [sincra_ask] shortcode to place the question box anywhere.

= 1.0.2 =
* The "Create your free Sincra account" button opens the sign-up page in Spanish when your WordPress dashboard is in Spanish.
* The sign-up link now tells Sincra that it was opened from this plugin (three fixed values, the same for every site; nothing about you or your visitors).

= 1.0.1 =
* Optimization plugins (LiteSpeed Cache, WP Rocket, SiteGround Optimizer) no longer keep an old copy of the chatbot script, so your site always loads the latest version.

= 1.0.0 =
* First version: settings page with the account ID and the chatbot on every public page.
