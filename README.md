<img src="docs/icon.svg" width="96" alt="" align="right">

# Relevant Animations

Animations for any element of a WordPress site. Pick the elements by a CSS selector, a class or a tag, choose an animation and set it up.

![Relevant Animations: a rule with its settings and live preview](docs/screenshot.png)

## What it does

- A **rule** picks elements by a selector such as `.hero-title`, `#about h2` or `img`, and gives them an animation.
- Text, images and blocks each have their own animations, with settings such as duration, delay, easing, distance and the gap between elements.
- Text can appear word by word, letter by letter or line by line, be typed out, come into focus, get an underline, or count its numbers up. Links and bold text inside stay as they are.
- A live preview in the rule's form plays the animation as you change its settings.
- **Pick on the page**: open a page of the site, click the element, and its selector goes into the rule. Try the animation right there first.
- Works alongside Woodmart and WPBakery: elements they already animate are skipped (or animated anyway, if you choose), so nothing gets two animations at once.
- An animation plays when the element comes into view or as the page loads, once or every time; on the whole site or on chosen pages, on desktops, tablets and phones.
- No libraries: a small script and CSS animations. Nothing moves for visitors who turned motion off in their system.

## Settings

Under **Animations → Rules**, the site's animations: each one with its elements (a selector, or the children of what it finds), the animation (for blocks: fade in; rise, drop or come from a side over a distance; grow, shrink, flip or turn; for images: fade in, zoom in, zoom out inside the frame, a curtain from any side, come into focus, black and white to color, a slow Ken Burns zoom, or parallax as the page scrolls) with its duration, delay, easing and the wait between elements that start together; when it starts (as it comes into view, at which point of the window, once or every time; or as soon as the page opens); its pages and devices; and a switch to turn it off.

Under **Animations → Settings**, choose which roles may add and change the animations. Administrators always may.

## Reports to Relevant

Once a day, and when one of Relevant's plugins is installed, updated, activated, deactivated or deleted, the site tells Relevant AS its address, its WordPress and PHP versions, the plugin's version, how many users of each role have access, and the role (never the name) of the user behind the change. This is how Relevant knows where a fix is needed. Relevant can ask the site to report or to update the plugin. Nothing runs on the site's own pages.

See [beacon/README.md](beacon/README.md).

## Requirements

- WordPress 6.0 or later
- PHP 7.4 or later

## Installation

Download `relevant-animations.zip` from the [latest release](https://github.com/Andrusi4ka/Relevant-Animations/releases/latest) and upload it under **Plugins → Add New → Upload Plugin**. Newer releases then show up as regular plugin updates.

Deleting the plugin removes its settings from the database.

## Credits

- Updates: [Plugin Update Checker](https://github.com/YahnisElsts/plugin-update-checker), MIT.

## Author

[Relevant AS](https://relevant.no/)

## License

GPLv2 or later.
