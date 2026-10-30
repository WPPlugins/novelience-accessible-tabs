<?php
/**
 * Plugin Name: Novelience Accessible Tabs
 * Description: Adds keyboard-accessible tabs with server-side rendering and no theme dependency.
 * Version: 1.2.1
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

/** Registers the bundled translations before block metadata is loaded. */
function register_textdomain(): void
{
    load_plugin_textdomain(
        'novelience-accessible-tabs',
        false,
        dirname(plugin_basename(__FILE__)) . '/languages'
    );
}

add_action('init', __NAMESPACE__ . '\\register_textdomain', 0);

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
