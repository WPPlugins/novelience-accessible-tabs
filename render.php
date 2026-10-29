<?php
/**
 * Server-side block renderer.
 *
 * @author Khalid Sookia <khalid.sookia@iknsa.com>
 */

defined('ABSPATH') || exit;

$tabs = array_values(array_filter((array) ($attributes['tabs'] ?? []), static fn ($tab): bool => is_array($tab) && !empty($tab['title'])));
$tabs = (array) apply_filters('accessible_tabs_block_tabs', $tabs, $attributes, $block ?? null);
if ($tabs === []) {
    return;
}
$accessible_tabs_uid = wp_unique_id('accessible-tabs-');
// WordPress enqueues view scripts of dynamic blocks by itself only since 6.4:
// older releases need the explicit call, which is harmless afterwards.
if (isset($block) && $block instanceof WP_Block && !empty($block->block_type->view_script_handles)) {
    foreach ((array) $block->block_type->view_script_handles as $accessible_tabs_handle) {
        wp_enqueue_script($accessible_tabs_handle);
    }
}
ob_start();
?>
<div <?php echo get_block_wrapper_attributes(['data-accessible-tabs' => '']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core returns escaped attributes. ?>>
    <div role="tablist" aria-label="<?php esc_attr_e('Sections', 'novelience-accessible-tabs'); ?>">
        <?php foreach ($tabs as $accessible_tabs_index => $tab) : ?>
            <button type="button" id="<?php echo esc_attr($accessible_tabs_uid . '-tab-' . $accessible_tabs_index); ?>" role="tab" aria-controls="<?php echo esc_attr($accessible_tabs_uid . '-panel-' . $accessible_tabs_index); ?>" aria-selected="<?php echo $accessible_tabs_index === 0 ? 'true' : 'false'; ?>" tabindex="<?php echo $accessible_tabs_index === 0 ? '0' : '-1'; ?>"><?php echo esc_html((string) $tab['title']); ?></button>
        <?php endforeach; ?>
    </div>
    <?php foreach ($tabs as $accessible_tabs_index => $tab) : ?>
        <div id="<?php echo esc_attr($accessible_tabs_uid . '-panel-' . $accessible_tabs_index); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr($accessible_tabs_uid . '-tab-' . $accessible_tabs_index); ?>"><?php echo wp_kses_post(wpautop((string) ($tab['content'] ?? ''))); ?></div>
    <?php endforeach; ?>
</div>
<?php
$accessible_tabs_html = (string) ob_get_clean();

/**
 * Filters the complete server-rendered tabs markup.
 *
 * @param string $html       Escaped block markup.
 * @param array  $tabs       Normalized tabs.
 * @param array  $attributes Block attributes.
 */
echo apply_filters('accessible_tabs_block_html', $accessible_tabs_html, $tabs, $attributes, $block ?? null); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Extension point explicitly filters complete markup.
