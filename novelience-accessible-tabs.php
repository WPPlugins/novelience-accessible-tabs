<?php
/**
 * Plugin Name: Novelience Accessible Tabs
 * Description: Adds the Novelience Accessible Tabs block to the editor (Design category): keyboard-accessible tabs rendered on the server, with a light look that follows your theme.
 * Version: 1.2.4
 * Requires at least: 6.3
 * Requires PHP: 8.2
 * Author: Novelience
 * Author URI: https://novelience.com/
 * Text Domain: novelience-accessible-tabs
 * Domain Path: /languages
 * License: GPL-2.0-or-later
 *
 * Developed and maintained by Novelience.
 * @author Novelience
 */

declare(strict_types=1);

namespace Novelience\AccessibleTabs;

use WP_Block_Type;
use WP_Block_Type_Registry;

defined('ABSPATH') || exit;

/**
 * Register the bundled catalogs only where Core cannot discover Domain Path.
 *
 * WordPress 6.3–6.7 do not register this header during plugin bootstrap. Network activation also misses it before WordPress 7.2. Registration only supplies a path; Core's JIT loader reads the catalog when a translated string is needed.
 */
function register_compatibility_translation_path(): void
{
    global $wp_version, $wp_textdomain_registry;

    if (version_compare((string) $wp_version, '6.8', '>=')) {
        if (!is_multisite() || version_compare((string) $wp_version, '7.2', '>=')) {
            return;
        }

        $networkPlugins = get_site_option('active_sitewide_plugins', []);
        if (!is_array($networkPlugins) || !isset($networkPlugins[plugin_basename(__FILE__)])) {
            return;
        }
    }

    if (!$wp_textdomain_registry instanceof \WP_Textdomain_Registry) {
        return;
    }

    $wp_textdomain_registry->set_custom_path('novelience-accessible-tabs', __DIR__ . '/languages');

    // In WordPress 6.3, the last matching registry path can win. Pin each locale that has a WordPress.org language pack to that pack, so the bundled catalogs only serve the other locales.
    $packs = glob(WP_LANG_DIR . '/plugins/novelience-accessible-tabs-*.mo') ?: [];
    if (version_compare((string) $wp_version, '6.5', '>=')) {
        $packs = array_merge($packs, glob(WP_LANG_DIR . '/plugins/novelience-accessible-tabs-*.l10n.php') ?: []);
    }
    foreach ($packs as $pack) {
        $locale = preg_replace('/^novelience-accessible-tabs-|\.(?:mo|l10n\.php)$/', '', basename($pack));
        if (is_string($locale) && preg_match('/^[a-z]{2,3}(?:_[A-Za-z0-9]+)*$/', $locale) === 1) {
            $wp_textdomain_registry->set('novelience-accessible-tabs', $locale, WP_LANG_DIR . '/plugins/');
        }
    }
}

register_compatibility_translation_path();

/**
 * Registers the block and its translated editor strings.
 */
function register_tabs(): void
{
    // Private installations used an earlier folder with this same block name.
    // Let that copy continue serving its content until it is deactivated.
    if (function_exists('accessible_tabs_block_register')
        || WP_Block_Type_Registry::get_instance()->is_registered('accessible-tabs/tabs')) {
        return;
    }
    // WordPress 6.3 does not translate these block.json fields while
    // registering the server block. Pass the translated values explicitly.
    $block = register_block_type(__DIR__ . '/block.json', [
        'title' => __('Novelience Accessible Tabs', 'novelience-accessible-tabs'),
        'description' => __('Groups headings and content in keyboard-accessible tabs.', 'novelience-accessible-tabs'),
    ]);
    if ($block instanceof WP_Block_Type && is_string($block->editor_script_handles[0] ?? null)) {
        wp_set_script_translations($block->editor_script_handles[0], 'novelience-accessible-tabs', __DIR__ . '/languages');
    }
}

add_action('init', __NAMESPACE__ . '\\register_tabs');
add_action('admin_notices', static function (): void {
    if (function_exists('accessible_tabs_block_register') && current_user_can('activate_plugins')) {
        echo '<div class="notice notice-warning"><p>' . esc_html__(
            'Deactivate the earlier Accessible Tabs Block copy before using Novelience Accessible Tabs. Existing content is kept.',
            'novelience-accessible-tabs'
        ) . '</p></div>';
    }
});

// The row of this plugin in the Plugins screen leads to where the block is used: a new page in the editor.
add_filter('plugin_action_links_' . plugin_basename(__FILE__), static function (array $links): array {
    if (current_user_can('edit_pages')) {
        $links[] = sprintf(
            '<a href="%1$s">%2$s</a>',
            esc_url(admin_url('post-new.php?post_type=page')),
            esc_html__('Add tabs to a new page', 'novelience-accessible-tabs')
        );
    }
    return $links;
});

// A single link to the other Novelience modules, on the row of this plugin in the Plugins screen only.
add_filter('plugin_row_meta', static function (array $links, string $file): array {
    if ($file === plugin_basename(__FILE__)) {
        $links[] = sprintf(
            '<a href="%1$s" target="_blank" rel="noopener">%2$s<span class="screen-reader-text"> %3$s</span></a>',
            esc_url(strpos(determine_locale(), 'fr') === 0 ? 'https://novelience.com/produits/' : 'https://novelience.com/en/produits/'),
            esc_html__('Other Novelience modules', 'novelience-accessible-tabs'),
            esc_html__('(opens in a new tab)', 'novelience-accessible-tabs')
        );
    }
    return $links;
}, 10, 2);
