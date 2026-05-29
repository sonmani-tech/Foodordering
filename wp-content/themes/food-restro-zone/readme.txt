=== Food Restro Zone ===
Contributors: TheMagnifico52
Requires at least: 5.0
Tested up to: 6.9
Requires PHP: 7.2
Stable tag: 0.1.9
License: GNU General Public License v3.0
License URI: http://www.gnu.org/licenses/gpl-3.0.html
Tags: three-columns, four-columns, translation-ready, wide-blocks, block-styles, custom-logo, footer-widgets, one-column, two-columns, grid-layout, sticky-post, custom-background, custom-colors, custom-header, custom-menu, featured-images, flexible-header, threaded-comments, theme-options, left-sidebar, right-sidebar, full-width-template, editor-style, education, portfolio, blog, post-formats

== Description ==

The Food Restro Zone Theme is a stylish, modern, and visually captivating lite theme designed for food and beverage businesses such as restaurants, cafes, bistros, diners, takeaway outlets, eateries, juice bars, tea houses, ice cream parlors, bakeries, and dessert cafés, making it a versatile solution for diverse culinary ventures; whether you operate a fine dining restaurant, casual eatery, fast food outlet, rooftop lounge, themed diner, gourmet kitchen, or offer services like event catering, party catering, bridal or baby shower catering, and social event dining, this theme provides an ideal digital platform to showcase your brand; built with clean code and a mobile-responsive layout, it ensures smooth performance across all devices while supporting businesses like vegan cafés, burger joints, pizza places, food courts, and food trucks; its intuitive customization tools allow easy management of digital menus, chef specials, happy hour promotions, reservations, takeaway orders, and delivery services, while visually engaging elements such as homepage sliders, high-resolution food galleries, menu sections, and interactive blocks for reviews, specials, and combos enhance user experience; the theme also supports essential features like online table booking, category-based food browsing, reservation forms, order tracking, and contactless delivery details, integrating seamlessly with plugins like RestaurantPress for efficient menu management; designed to highlight seasonal dishes, tasting menus, romantic dining events, and promotional offers, the Food Restro Zone Theme delivers a professional, search-friendly, and engaging online presence that helps attract customers, boost reservations, and grow your culinary business.

== Installation ==

1. In your admin panel, go to Appearance -> Themes and click the 'Add New' button.
2. Type in Food Restro Zone in the search form and press the 'Enter' key on your keyboard.
3. Click on the 'Activate' button to use your new theme right away.
4. Navigate to Appearance > Customize in your admin panel and customize to taste.

== Copyright ==

Food Restro Zone WordPress Theme, Copyright 2025 TheMagnifico52
Food Restro Zone is distributed under the terms of the GNU GPL

This program is free software: you can redistribute it and/or modify
it under the terms of the GNU General Public License as published by
the Free Software Foundation, either version 2 of the License, or
(at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
GNU General Public License for more details.

== Frequently Asked Questions ==

= Does this theme support any plugins? =

Food Restro Zone includes support for Infinite Scroll in Jetpack.

== Credits ==

Food Restro Zone bundles the following third-party resources:

Font Awesome Free 5.6.3 by @fontawesome - https://fontawesome.com
 * License - https://fontawesome.com/license/free (Icons: CC BY 4.0, Fonts: SIL OFL 1.1, Code: MIT License)

OwlCarousel
 * Copyright 2013-2017 David Deutsch
 * https://github.com/OwlCarousel2/OwlCarousel2
 * https://github.com/OwlCarousel2/OwlCarousel2/blob/develop/LICENSE

TGMPA
 * GaryJones Copyright (C) 1989, 1991
 * https://github.com/TGMPA/TGM-Plugin-Activation/blob/develop/LICENSE.md
 * https://github.com/TGMPA/TGM-Plugin-Activation

Bootstrap
 * Bootstrap v5.3.3 (https://getbootstrap.com/)
 * Copyright 2011-2025 The Bootstrap Authors
 * Licensed under MIT (https://github.com/twbs/bootstrap/blob/main/LICENSE)

PSR-4 autoloader
  * Justin Tadlock
  * License: https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
  * Source: https://github.com/WPTRT/autoload

Webfonts Loader
  * https://github.com/WPTT/webfont-loader
  * License: https://github.com/WPTT/webfont-loader/blob/master/LICENSE

CustomizeSectionButton
  * Justin Tadlock
  * Copyright 2019, Justin Tadlock.
  * License: https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
  * https://github.com/WPTRT/customize-section-button

Pxhere Images,
	License: CC0 1.0 Universal (CC0 1.0)
	Source: https://pxhere.com/en/license

	License: CC0 1.0 Universal (CC0 1.0)
	Source: https://pxhere.com/en/photo/603436

  License: CC0 1.0 Universal (CC0 1.0)
  Source: https://pxhere.com/en/photo/1206442

  License: CC0 1.0 Universal (CC0 1.0)
  Source: https://pxhere.com/en/photo/1202870

  License: CC0 1.0 Universal (CC0 1.0)
  Source: https://pxhere.com/en/photo/1202870

  License: CC0 1.0 Universal (CC0 1.0)
  Source: https://pxhere.com/en/photo/819618

  License: CC0 1.0 Universal (CC0 1.0)
  Source: https://pxhere.com/en/photo/1206442

  License: CC0 1.0 Universal (CC0 1.0)
  Source: https://pxhere.com/en/photo/4389  

  License: CC0 1.0 Universal (CC0 1.0)
  Source: https://pxhere.com/en/photo/561558

== Changelog ==

= 0.1.9 =

* Some changes done.

= 0.1.8 =

* Updated description.

= 0.1.7 =

* Done some changes.

= 0.1.6 =

* Fixed malformed HTML closing tags in admin notice (h2, p).
* Fixed missing output escaping: replaced echo wp_get_theme() with esc_html(), _e() with esc_html_e().
* Fixed security: added check_ajax_referer() and current_user_can() to tm_install_and_activate_plugin(), tm_check_plugin_exists(), food_restro_zone_demo_importer_ajax_handler() AJAX handlers.
* Fixed security: added nonce verification to food_restro_zone_dismissable_notice() and food_restro_zone_ajax_notice_handler().
* Fixed security: added nonce verification and capability check to food_restro_zone_update_recommended_action_callback() in theme-installation.php.
* Fixed sanitization of $_POST inputs in AJAX handlers using sanitize_key(), sanitize_file_name(), wp_unslash().
* Fixed incorrect esc_attr() usage with multiple arguments in comment date/time display in template-tags.php.
* Fixed esc_url() incorrectly applied to get_comment_author_link() HTML output in template-tags.php.
* Fixed orphaned </div> in index.php when no posts are found.
* Fixed scroll-to-top anchor missing href attribute in footer.php.
* Fixed deprecated get_page_by_title() replaced with WP_Query via get_posts() per WordPress 6.2 handbook.
* Fixed key name mismatch: nr_actions_recommended -> count_actions_recommended in theme-installation localize script.
* Replaced console.log() calls in theme-installation.js and theme-importer.js with silent error handling.
* Added nonce to recommend-action AJAX call in theme-installation.js.
* Replaced die() with wp_die() in AJAX handler functions.

= 0.1.5

* Added pro button in global setting.
* Added section heading in global setting.
* Added Pro button in all section.
* Added secion heading in all section.
* Added 404 settings.
* Updated 404 page.
* Added menu settings.
* Added sticky header.
* Added post settings.
* Added single post settings.

= 0.1.4

* Made some changes.

= 0.1.3

* Made some changes.

= 0.1.2
* Resolved error for single post page sidebar.
* Resolved error for single page sidebar.
* Resolved error for shop page,single product page sidebar.
* Resolved permalink issue.
* Added classes to global color.

= 0.1.1

* Added some tags.
* Added post layout option.
* Updated getstart.

= 0.1.0

* Made some changes.

= 0.0.9

* Added default sidrbar.
* Updated demo impoter code.
* Updated getstart.

= 0.0.8

* Updated description.

= 0.0.7

* Added bundle.
* Updated menu code.
* Resolved default menu issue.
* Added default images in post and single post.

= 0.0.6

* Updated description.

= 0.0.5

* Update 404 page.
* Added 404 page setting.

= 0.0.4

* Updated discription.

= 0.0.3

* Added woocommerce related product column setting.
* Added woocommerce related product per page setting.
* Added woocommerce related product show setting.
* Added scroll to top background color option in customizer.
* Added scroll to top color option in customizer.
* Added scroll to top font size option in customizer.
* Added scroll to top border radius option in customizer.

= 0.0.2

* Added getstart.
* Added footer link.
* Added demo impoter.

= 0.0.1

* Initial release.