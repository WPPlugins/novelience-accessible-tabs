<?php
/**
 * Plugin Name: Novelience Accessible Tabs
 * Description: Adds keyboard-accessible tabs with server-side rendering and no theme dependency.
 * Version: 0.3.2
 * Requires at least: 6.3
 * Requires PHP: 8.2
 * Author: Khalid Sookia
 * Text Domain: novelience-accessible-tabs
 * License: GPL-2.0-or-later
 *
 * @author Khalid Sookia <khalid.sookia@iknsa.com>
 */

declare(strict_types=1);

namespace Novelience\AccessibleTabs;

use WP_Block_Type;
use WP_Block_Type_Registry;

defined('ABSPATH') || exit;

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
    $block = register_block_type(__DIR__ . '/block.json');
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
