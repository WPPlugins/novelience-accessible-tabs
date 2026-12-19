=== Novelience Accessible Tabs ===
Tags: block, tabs, accessibility, gutenberg, a11y
Requires at least: 6.3
Tested up to: 7.2
Requires PHP: 8.2
Stable tag: 1.2.4
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Adds lightweight, server-rendered tabs with complete keyboard navigation and a light look that follows your theme.

== Description ==

Novelience Accessible Tabs implements the ARIA tabs pattern while keeping content
server-rendered and indexable:

`tablist`, `tab`, and `tabpanel` roles with matching ARIA relationships.

Arrow, Home, and End keyboard navigation with managed focus.

Dynamic rendering through Block API v3.

A light default look: the font and colours come from your theme, the selected tab is underlined, and every rule is easy to override.

Filters for tab data and final markup when a project needs custom behavior.

Developed and maintained by Novelience.

== Installation ==

1. Upload the `novelience-accessible-tabs` folder or install the plugin ZIP.
2. Activate Novelience Accessible Tabs. The "Add tabs to a new page" link on its row in the Plugins screen opens the editor.
3. In the editor, open the block inserter and search for "Novelience Accessible Tabs" (Design category).
4. Click a tab in the strip at the top of the block to edit its title and content; "Add tab" adds the next one. A tab without a title is not shown on the page.
5. Preview or publish the page, then try the tabs with the mouse and with the keyboard: Tab reaches the selected tab, the arrow keys, Home and End move between tabs, and Tab again reaches the open panel.
6. If a private installation already uses Accessible Tabs Block from the
   `accessible-tabs-block` folder, deactivate that copy before activating this
   one. The block identifier and saved content are unchanged; no database
   migration or re-creation of existing tabs is needed.

== Frequently Asked Questions ==

= Does the block impose visual styles? =
It adds a small stylesheet, only on pages that contain the block: the tabs sit
on one line (wrapping on small screens), the selected tab is underlined and in
semi-bold, and the keyboard focus is outlined. Font and colours are inherited
from the theme. The rules use low specificity, so a theme or custom CSS can
restyle `.wp-block-accessible-tabs-tabs [role="tab"]` and
`.wp-block-accessible-tabs-tabs [role="tabpanel"]` without `!important`.

= WordPress 7.1 also has a Tabs block. Which one should I use? =
Both can be used on the same site. Novelience Accessible Tabs works the same
way from WordPress 6.3, keeps every panel in the page HTML even without
JavaScript, and edits each tab as a title and a text. Pages that already use it
are not changed by the WordPress block.

= Does the content remain available without front-end JavaScript? =
Yes. Every panel is rendered on the server. JavaScript enhances the result with
the tab interaction.

= Is the editor available in other languages? =
Yes. The plugin includes French, German, Spanish and Italian translations for
its block label, editor controls and help, new-block example text, and
server-rendered accessibility label.
The editor follows the user's WordPress locale; the public page follows the
site locale. Text already saved in a post is never translated by the plugin.

= What happens to tabs created with the earlier private plugin? =
They continue to use `accessible-tabs/tabs` and retain the same saved content.
The public plugin folder and translation domain now use the Novelience name.
Deactivate the earlier plugin first. If both copies are active, the new copy
leaves block registration to the earlier one and shows an administrator notice;
it does not register the block twice or delete content.

== Changelog ==

= 1.2.4 =
The readme presents its lists as paragraphs. No change to code, data, settings or translations.

= 1.2.3 =
The selected tab is now visible on every theme: a small stylesheet underlines it, outlines the keyboard focus and keeps the font and colours of the theme. Previously the tabs looked like plain browser buttons and the selected one looked like the others.

The editor shows the tabs as a strip: click a tab to edit its title and content. The block now has the usual editor outline and toolbar, and the inserter shows a preview.

The editor explains that a tab without a title is not shown and how paragraphs and links are written in the content.

Each panel can receive the keyboard focus, so Tab moves from the selected tab to its content.

Added an "Add tabs to a new page" link on the row of this plugin in the Plugins screen.

Script versions follow the plugin version, so browsers load the new scripts after the update.

= 1.2.2 =
Added German (de_DE), Spanish (es_ES) and Italian (it_IT) translations of every message of the plugin, next to the existing French one.

Added a link to the other Novelience modules on the row of this plugin in the Plugins screen.

Replaced the `load_plugin_textdomain()` call with the registration of the bundled catalog path, only on WordPress versions that do not read Domain Path themselves; Core still loads translations on demand and a WordPress.org language pack keeps priority for its own locale.

= 1.2.1 =
Added bundled French translations for block metadata, editor controls, and server-rendered accessibility labels.

New blocks inserted in a French editor start with localized example text; saved block content and the historical English default stay unchanged.

= 1.2.0 =
Aligned the release version across the plugin header, block metadata, script assets, and WordPress.org stable tag.

Kept the existing block name, saved attributes, public filters, and server-rendered content; no data migration is required.

= 0.3.2 =
Branded the plugin and editor block as Novelience Accessible Tabs.

Aligned the public folder, main file and translation domain with `novelience-accessible-tabs`.

Kept the existing block identifier, attributes, filters and front-end script.

Added a safe overlap guard and migration instructions for earlier private installations.

= 0.3.1 =
The tabs now fold correctly whatever moment the public script is served, instead of showing every panel at once on some WordPress versions.

= 0.3.0 =
Declared editor dependencies and added translated editor strings.

Added tab removal and documented server-render extension points.

= 0.2.0 =
Initial server-rendered ARIA tabs implementation.

