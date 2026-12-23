# Dummy Content Made Easy

Fill a WordPress test site with realistic users, posts, pages, comments and WooCommerce products in seconds, then remove all of it safely when you are done.

![WordPress 6.0+](https://img.shields.io/badge/WordPress-6.0%2B-0f766e)
![PHP 7.4+](https://img.shields.io/badge/PHP-7.4%2B-0f766e)
![License: GPL v2 or later](https://img.shields.io/badge/License-GPL%20v2%20or%20later-0f766e)

Built for theme and plugin developers, QA testers and agencies.

> [!WARNING]
> Use this on a staging or local site. Dummy posts and products are published right away, so visitors, search engines and plugins that react to new posts can see them.

## What it generates

| Content | Options |
|---|---|
| **Posts** | Any public custom post type, a date range, featured images, categories, tags and custom terms |
| **Pages** | Optional featured image |
| **Comments** | One post or spread across your dummy posts, with replies. Add up to five known email addresses to show real Gravatars |
| **Users** | Any role, an optional bio and a different random password each |
| **Products** | Prices, sale prices, categories and images that match the product name. Needs WooCommerce |

**In a hurry?** Quick start on the Dashboard creates a ready-made blog, shop or large site in one go.

## What makes cleanup safe

- Every generated item is marked with its own ID, and only items with a matching mark are deleted. Copies you make of a dummy post are left alone.
- Other content written by a dummy user is reassigned to you, not deleted.
- Images used as the featured image of real content, and terms still in use, are kept.
- Nothing is deleted without confirmation.

Two things to know:

- A dummy post you have edited still counts as dummy content. Copy it to a new post if you want to keep it.
- Deleting a dummy post also deletes the comments on it, including real ones.

## Installation

Clone the repository into your plugins folder:

```bash
cd wp-content/plugins
git clone https://github.com/lumumbapl/dummy-content-made-easy.git
```

Then activate **Dummy Content Made Easy** under **Plugins** and open **Dummy Content** in the admin menu. There is no build step.

## How to use it

1. Go to **Dummy Content > Generate Content** and pick a tab.
2. Choose how many items you want, up to 1,000 per run, and generate them.
3. Follow the links in the sidebar to see the result on your site.
4. When you are done, go to **Manage Content** and delete by type or all at once.

Clean up before you delete the plugin. If you forget, reinstall it: it still recognises what it created.

## Coming from WP Dummy Content Generator?

This plugin finds the users, posts, products and images that plugin left behind and can remove them for you. That includes its dummy users, which all share one publicly known password.

## Security and privacy

- Only users who can manage site options can use the plugin.
- Every request that creates or deletes content checks permissions and a nonce.
- The plugin contacts no external services and has no tracking. If you add known email addresses to comments, WordPress loads their avatars from Gravatar as usual.

Found a security problem? Please [contact me privately](https://lumumbas-blog.co.ke/contact/) instead of opening a public issue.

## Development

Plain PHP, JavaScript and CSS, with no dependencies.

```text
dummy-content-made-easy.php   Plugin header and bootstrap
includes/                     Generating, finding, deleting, requests and admin screens
views/                        Admin page templates
assets/                       CSS, JavaScript and bundled images
```

The code follows the [WordPress Coding Standards](https://github.com/WordPress/WordPress-Coding-Standards). With them installed, check your changes with:

```bash
phpcs --standard=WordPress --extensions=php .
```

To add your own images, drop JPG, PNG or WebP files into `assets/images/posts` or `assets/images/products`. Product names come from the file name, so `ceramic-mug.jpg` becomes "Ceramic Mug".

## Contributing

Bug reports and pull requests are welcome. When you [open an issue](https://github.com/lumumbapl/dummy-content-made-easy/issues), please paste in the site details from **Dummy Content > Get Help**.

## Credits

- Inspired by and based on the feature set of [WP Dummy Content Generator](https://wordpress.org/plugins/wp-dummy-content-generator/) by Deepak Anand. The code here is a rewrite.
- Post photos are from the [WordPress Photo Directory](https://wordpress.org/photos/), released under [CC0](https://creativecommons.org/publicdomain/zero/1.0/).
- Product images are illustrations made for this plugin.

## License

[GPL v2 or later](LICENSE). Made by [Patrick Lumumba](https://lumumbas-blog.co.ke/).
