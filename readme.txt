=== HTML Tag and Class Replace ===
Contributors: jahidcse
Tags: html tag, css class, heading tag, replace, html
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.2.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Replace HTML tags and CSS classes on your website without editing theme or plugin files.

== Description ==

Sometimes a theme or plugin prints an h6 where you need an h2, or uses a class name that clashes with your styles. This plugin lets you change it from a settings page, with no template edits.

= What you can do =

* Turn any HTML tag into another, such as h6 to h2 or div to section
* Target only some tags with a CSS selector, such as `.widget h6`
* Rename a class everywhere it is used, or remove it
* Add as many rules as you need

Text, classes, IDs and other attributes stay in place when a tag is replaced.

= How it works =

Replacements run in the visitor's browser when the page loads. Your theme, plugins and content are not modified, so turning the plugin off brings back the original HTML. The script loads only when you have rules.

== Installation ==

1. In your dashboard, go to Plugins > Add New and search for "HTML Tag and Class Replace".
2. Install and activate the plugin.
3. Go to Settings > Tag and Class Replace and add your rules.

== Frequently Asked Questions ==

= How do I replace only some tags? =

Use a CSS selector as the old tag. For example, `.widget h6` changes only h6 tags inside an element with the class `widget`.

= Why does View Source still show the old tag? =

Replacements run in the browser after the page arrives. Right-click the element and choose Inspect to see the result.

= Does this help with SEO? =

It can correct heading levels for search engines that run JavaScript. Tools that read only the original HTML will not see the change.

= Will my design change when I replace a tag? =

It can. Styles written for the old tag no longer apply, so check the page after you add a rule.

== Screenshots ==

1. Settings

== Changelog ==

= 1.2.0 =

* Security: Only administrators can save replacement rules, and new tags are limited to valid tag names. Please update
* Added: Compatibility with WordPress 7.2
* Added: Leave the new class empty to remove a class
* Improved: Redesigned settings page; your saved rules are kept
* Improved: The front-end script loads only when there are rules to run
* Fixed: One invalid rule stopped all the others
* Fixed: Buttons, forms and scripts inside a replaced tag could stop working or run twice
* Fixed: Selectors containing quotes were saved incorrectly
* Changed: Requires WordPress 6.0 and PHP 7.4

= 1.1.3 =

* Added: Compatibility with WordPress 7.1

= 1.1.2 =

* Added: Compatibility with WordPress 7.0

= 1.1.1 =

* Fixed: Deprecated issue Fixed
* Added: Compatibility with WordPress 6.8

= 1.1.0 =

* Added: Unlimited Tags & Class Replace
* Improvement: Settings

= 1.0.8 =

* Added: Compatibility with WordPress 6.7

= 1.0.7 =

* Added: Compatibility with WordPress 6.6

= 1.0.6 =

* Removed: Auto Redirect to the Setting Page

= 1.0.5 =

* Added: Compatibility with WordPress 6.5

= 1.0.4 =

* Added: Compatibility with WordPress 6.4

= 1.0.3 =

* Added: Compatibility with WordPress 6.3

= 1.0.2 =

* Added: Compatibility with WordPress 6.2
* Update: Appsero Update

= 1.0.1 =
* Updated: Compatitibility Check with WordPress 6.1

= 1.0.0 =
* Initial version

== Upgrade Notice ==

= 1.2.0 =
Security release: only administrators can save rules now. Your saved rules are kept.
