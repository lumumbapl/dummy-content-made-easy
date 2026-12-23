=== Dummy Content Made Easy ===
Contributors: lumiblog
Tags: dummy content, test data, lorem ipsum, woocommerce, comments
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Generate dummy users, posts, pages, comments and WooCommerce products for testing, then remove all of it safely.

== Description ==

Dummy Content Made Easy fills a test site with realistic content in seconds and removes it just as quickly. It is built for theme and plugin developers, QA testers and agencies.

**What you can generate**

* **Users** with any role and an optional bio. Every user gets a different random password.
* **Posts and custom post types** with a date range, featured images, categories, tags and custom terms.
* **Pages** with an optional featured image.
* **Comments and replies** on a post you choose, or spread across your dummy posts. Add up to five known email addresses to show real Gravatars.
* **WooCommerce products** with prices, sale prices, categories and images that match the product name.

**What makes cleaning up safe**

* Each generated item is marked with its own ID, so only generated items are deleted. Copies you make are left alone.
* Deleting dummy users never deletes other content they wrote. It is reassigned to you.
* Images used as the featured image of real content, and terms still in use, are kept.
* Nothing is deleted without confirmation.

**Also included**

* Quick start: fill a blog, a shop or a large site with one click
* Searchable, sortable lists of everything you generated
* Work is done in small batches with a progress bar, so large jobs do not time out
* Toolbar shortcuts for quick cleanup
* Every post and product gets its own image in the media library, with a unique title and file name
* No external services and no tracking

**Coming from WP Dummy Content Generator?**

This plugin finds the users, posts, products and images that plugin left behind and can remove them for you. That includes its dummy users, which all share one publicly known password.

== Installation ==

1. Go to Plugins > Add New and search for "Dummy Content Made Easy", or upload the zip file.
2. Activate the plugin.
3. Open **Dummy Content** in the admin menu.

== Frequently Asked Questions ==

= Can I use this on a live site? =

We recommend a staging or local site. Dummy posts and products are published right away, so visitors and search engines can see them.

= How do I show real Gravatars on comments? =

Enter up to five email addresses that have a Gravatar under Generate Content > Comments. All comments in that run will use them. WordPress then loads those avatars from Gravatar as it does for any comment. Only use addresses that belong to you or whose owners agreed.

= Do generated comments send notification emails? =

No.

= How do I log in as a dummy user? =

Open the user from Manage Content > Users and set a new password. The random passwords are never shown.

= I edited a dummy post and want to keep it. What should I do? =

Copy the content into a new post before you clean up. The edited original still counts as dummy content.

= What happens when I delete the plugin? =

The dummy content stays. Clean up first, or reinstall the plugin later: it will still recognise what it created.

= Does it work with multisite? =

Yes. Each site in the network manages its own dummy content.

== Credits ==

Inspired by and based on the feature set of [WP Dummy Content Generator](https://wordpress.org/plugins/wp-dummy-content-generator/) by Deepak Anand, licensed under GPLv2 or later. The code in this plugin is new and is licensed under GPLv2 or later.

Post photos: from the [WordPress Photo Directory](https://wordpress.org/photos/), released under [CC0](https://creativecommons.org/publicdomain/zero/1.0/). Cropped, resized and compressed.

Product images: illustrations made for this plugin, licensed under GPLv2 or later.

== Changelog ==

= 1.0.0 =
* First release.
