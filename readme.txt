=== Relevant Animations ===
Contributors: relevantas
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Animations for any element of the site, picked by a selector, class or tag.

== Description ==

A rule picks elements of the site by a CSS selector, a class or a tag and
gives them an animation, with its settings. Text, images and blocks each
have their own animations. They play when the element comes into view or
as the page loads, once or every time.

The rule form shows a live preview, and "Pick on the page" picks an element
by a click on a page of the site. Elements that Woodmart or WPBakery already
animate are skipped, unless the rule says to animate them anyway.

Animations → Rules: the site's animations.

Animations → Settings: choose which roles may add and change the
animations. Administrators always may.

Reports to Relevant: once a day, and when one of Relevant's plugins is
installed, updated, switched on or off or deleted, the site tells Relevant AS
its address, its WordPress and PHP versions, the plugin's version, how many
users of each role have access, and the role (never the name) of the user
behind the change. This is how Relevant knows where a fix is needed. Relevant
can ask the site to report or to update the plugin.

== Installation ==

1. Download `relevant-animations.zip` from the latest release on https://github.com/Andrusi4ka/Relevant-Animations/releases.
2. Plugins → Add New → Upload Plugin → choose the zip, then activate it.

Newer releases then show up as regular plugin updates.

== Changelog ==

= 1.0.0 =
* First release: animations for blocks, images and text, picked by a selector.
* A live preview in the rule form, and picking an element by a click on the page.
* Elements that Woodmart or WPBakery already animate are skipped (or animated anyway).
