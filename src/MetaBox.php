<?php declare(strict_types=1);

namespace Juslintek\Popups;

defined('ABSPATH') || exit;

/**
 * Per-popup settings meta box: trigger configuration, positioning/animation,
 * display rules (page targeting) and the cookie frequency cap.
 */
final class MetaBox {

    private const NONCE_ACTION = 'juslintek_popups_save_meta';
    private const NONCE_FIELD  = 'juslintek_popups_meta_nonce';

    /**
     * Register the meta box on the popup edit screen.
     */
    public static function register(): void {
        add_meta_box(
            'juslintek-popups-settings',
            __('Popup Settings', 'juslintek-popups'),
            [__CLASS__, 'render'],
            PopupPostType::POST_TYPE,
            'normal',
            'high'
        );
    }

    /**
     * Read a meta value for the given post, falling back to the schema default.
     */
    private static function meta(int $post_id, string $key): mixed {
        $schema = PopupPostType::metaSchema();
        $stored = get_post_meta($post_id, $key, true);
        if ('' === $stored || null === $stored || false === $stored) {
            return $schema[$key]['default'] ?? '';
        }
        return $stored;
    }

    /**
     * Render the meta box markup.
     *
     * @param \WP_Post $post Current popup post.
     */
    public static function render(\WP_Post $post): void {
        wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD);

        $trigger    = (string) self::meta($post->ID, '_juslintek_popup_trigger');
        $delay      = (int) self::meta($post->ID, '_juslintek_popup_delay');
        $scroll     = (int) self::meta($post->ID, '_juslintek_popup_scroll_percent');
        $selector   = (string) self::meta($post->ID, '_juslintek_popup_click_selector');
        $position   = (string) self::meta($post->ID, '_juslintek_popup_position');
        $animation  = (string) self::meta($post->ID, '_juslintek_popup_animation');
        $overlay    = (int) self::meta($post->ID, '_juslintek_popup_overlay');
        $frequency  = (int) self::meta($post->ID, '_juslintek_popup_frequency_days');
        $targetType = (string) self::meta($post->ID, '_juslintek_popup_target_type');
        $targetIds  = (string) self::meta($post->ID, '_juslintek_popup_target_ids');

        $triggers = [
            'time'   => __('Time delay', 'juslintek-popups'),
            'scroll' => __('Scroll percentage', 'juslintek-popups'),
            'exit'   => __('Exit intent', 'juslintek-popups'),
            'click'  => __('Element click', 'juslintek-popups'),
        ];
        $positions = [
            'center'       => __('Center', 'juslintek-popups'),
            'top'          => __('Top bar', 'juslintek-popups'),
            'bottom-right' => __('Bottom right (slide-in)', 'juslintek-popups'),
            'bottom-left'  => __('Bottom left (slide-in)', 'juslintek-popups'),
        ];
        $animations = [
            'fade'  => __('Fade', 'juslintek-popups'),
            'slide' => __('Slide', 'juslintek-popups'),
            'scale' => __('Scale', 'juslintek-popups'),
            'none'  => __('None', 'juslintek-popups'),
        ];
        $targets = [
            'all'      => __('Entire site', 'juslintek-popups'),
            'front'    => __('Front page only', 'juslintek-popups'),
            'posts'    => __('All single posts', 'juslintek-popups'),
            'pages'    => __('All pages', 'juslintek-popups'),
            'specific' => __('Specific post/page IDs', 'juslintek-popups'),
        ];

        echo '<table class="form-table" role="presentation"><tbody>';

        // Trigger.
        echo '<tr><th scope="row"><label for="juslintek_popup_trigger">' . esc_html__('Trigger', 'juslintek-popups') . '</label></th><td>';
        echo '<select name="juslintek_popup_trigger" id="juslintek_popup_trigger">';
        foreach ($triggers as $value => $label) {
            echo '<option value="' . esc_attr($value) . '"' . selected($trigger, $value, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
        echo '</td></tr>';

        // Time delay.
        echo '<tr><th scope="row"><label for="juslintek_popup_delay">' . esc_html__('Delay (seconds)', 'juslintek-popups') . '</label></th><td>';
        echo '<input type="number" min="0" name="juslintek_popup_delay" id="juslintek_popup_delay" value="' . esc_attr((string) $delay) . '" class="small-text"> ';
        echo '<span class="description">' . esc_html__('Used with the “Time delay” trigger.', 'juslintek-popups') . '</span>';
        echo '</td></tr>';

        // Scroll percent.
        echo '<tr><th scope="row"><label for="juslintek_popup_scroll_percent">' . esc_html__('Scroll depth (%)', 'juslintek-popups') . '</label></th><td>';
        echo '<input type="number" min="0" max="100" name="juslintek_popup_scroll_percent" id="juslintek_popup_scroll_percent" value="' . esc_attr((string) $scroll) . '" class="small-text"> ';
        echo '<span class="description">' . esc_html__('Used with the “Scroll percentage” trigger.', 'juslintek-popups') . '</span>';
        echo '</td></tr>';

        // Click selector.
        echo '<tr><th scope="row"><label for="juslintek_popup_click_selector">' . esc_html__('Click selector', 'juslintek-popups') . '</label></th><td>';
        echo '<input type="text" name="juslintek_popup_click_selector" id="juslintek_popup_click_selector" value="' . esc_attr($selector) . '" class="regular-text" placeholder=".open-popup, #signup-btn"> ';
        echo '<p class="description">' . esc_html__('CSS selector that opens the popup. Used with the “Element click” trigger.', 'juslintek-popups') . '</p>';
        echo '</td></tr>';

        // Position.
        echo '<tr><th scope="row"><label for="juslintek_popup_position">' . esc_html__('Position', 'juslintek-popups') . '</label></th><td>';
        echo '<select name="juslintek_popup_position" id="juslintek_popup_position">';
        foreach ($positions as $value => $label) {
            echo '<option value="' . esc_attr($value) . '"' . selected($position, $value, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
        echo '</td></tr>';

        // Animation.
        echo '<tr><th scope="row"><label for="juslintek_popup_animation">' . esc_html__('Animation', 'juslintek-popups') . '</label></th><td>';
        echo '<select name="juslintek_popup_animation" id="juslintek_popup_animation">';
        foreach ($animations as $value => $label) {
            echo '<option value="' . esc_attr($value) . '"' . selected($animation, $value, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
        echo '</td></tr>';

        // Overlay.
        echo '<tr><th scope="row">' . esc_html__('Overlay', 'juslintek-popups') . '</th><td>';
        echo '<label><input type="checkbox" name="juslintek_popup_overlay" value="1"' . checked($overlay, 1, false) . '> ';
        echo esc_html__('Dim the page behind the popup (modal behaviour).', 'juslintek-popups') . '</label>';
        echo '</td></tr>';

        // Frequency cap.
        echo '<tr><th scope="row"><label for="juslintek_popup_frequency_days">' . esc_html__('Frequency cap (days)', 'juslintek-popups') . '</label></th><td>';
        echo '<input type="number" min="0" name="juslintek_popup_frequency_days" id="juslintek_popup_frequency_days" value="' . esc_attr((string) $frequency) . '" class="small-text"> ';
        echo '<p class="description">' . esc_html__('After a visitor closes the popup, hide it for this many days (cookie based). 0 = show once per session, until closed.', 'juslintek-popups') . '</p>';
        echo '</td></tr>';

        // Target type.
        echo '<tr><th scope="row"><label for="juslintek_popup_target_type">' . esc_html__('Show on', 'juslintek-popups') . '</label></th><td>';
        echo '<select name="juslintek_popup_target_type" id="juslintek_popup_target_type">';
        foreach ($targets as $value => $label) {
            echo '<option value="' . esc_attr($value) . '"' . selected($targetType, $value, false) . '>' . esc_html($label) . '</option>';
        }
        echo '</select>';
        echo '</td></tr>';

        // Target IDs.
        echo '<tr><th scope="row"><label for="juslintek_popup_target_ids">' . esc_html__('Specific IDs', 'juslintek-popups') . '</label></th><td>';
        echo '<input type="text" name="juslintek_popup_target_ids" id="juslintek_popup_target_ids" value="' . esc_attr($targetIds) . '" class="regular-text" placeholder="12, 34, 56"> ';
        echo '<p class="description">' . esc_html__('Comma-separated post/page IDs. Used with the “Specific post/page IDs” target.', 'juslintek-popups') . '</p>';
        echo '</td></tr>';

        echo '</tbody></table>';
    }

    /**
     * Persist the meta box values.
     *
     * @param int|string    $post_id Saved post ID.
     * @param \WP_Post|null $post    Saved post object.
     */
    public static function save($post_id, $post = null): void {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        $post_id = (int) $post_id;
        if ($post_id <= 0) {
            return;
        }

        if (!$post instanceof \WP_Post) {
            $post = get_post($post_id);
        }
        if (!$post instanceof \WP_Post) {
            return;
        }

        $nonce = isset($_POST[self::NONCE_FIELD])
            ? sanitize_text_field(wp_unslash($_POST[self::NONCE_FIELD]))
            : '';
        if ('' === $nonce || !wp_verify_nonce($nonce, self::NONCE_ACTION)) {
            return;
        }

        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        if (PopupPostType::POST_TYPE !== $post->post_type) {
            return;
        }

        $trigger     = PopupPostType::sanitizeTrigger(isset($_POST['juslintek_popup_trigger']) ? sanitize_key(wp_unslash($_POST['juslintek_popup_trigger'])) : 'time');
        $position    = PopupPostType::sanitizePosition(isset($_POST['juslintek_popup_position']) ? sanitize_key(wp_unslash($_POST['juslintek_popup_position'])) : 'center');
        $animation   = PopupPostType::sanitizeAnimation(isset($_POST['juslintek_popup_animation']) ? sanitize_key(wp_unslash($_POST['juslintek_popup_animation'])) : 'fade');
        $target_type = PopupPostType::sanitizeTargetType(isset($_POST['juslintek_popup_target_type']) ? sanitize_key(wp_unslash($_POST['juslintek_popup_target_type'])) : 'all');
        $selector    = isset($_POST['juslintek_popup_click_selector']) ? sanitize_text_field(wp_unslash($_POST['juslintek_popup_click_selector'])) : '';
        $target_ids  = PopupPostType::sanitizeTargetIds(isset($_POST['juslintek_popup_target_ids']) ? sanitize_text_field(wp_unslash($_POST['juslintek_popup_target_ids'])) : '');

        update_post_meta($post_id, '_juslintek_popup_trigger', $trigger);
        update_post_meta($post_id, '_juslintek_popup_delay', isset($_POST['juslintek_popup_delay']) ? absint(wp_unslash($_POST['juslintek_popup_delay'])) : 5);
        update_post_meta($post_id, '_juslintek_popup_scroll_percent', PopupPostType::sanitizeScrollPercent(isset($_POST['juslintek_popup_scroll_percent']) ? absint(wp_unslash($_POST['juslintek_popup_scroll_percent'])) : 50));
        update_post_meta($post_id, '_juslintek_popup_click_selector', $selector);
        update_post_meta($post_id, '_juslintek_popup_position', $position);
        update_post_meta($post_id, '_juslintek_popup_animation', $animation);
        update_post_meta($post_id, '_juslintek_popup_overlay', isset($_POST['juslintek_popup_overlay']) ? 1 : 0);
        update_post_meta($post_id, '_juslintek_popup_frequency_days', isset($_POST['juslintek_popup_frequency_days']) ? absint(wp_unslash($_POST['juslintek_popup_frequency_days'])) : 0);
        update_post_meta($post_id, '_juslintek_popup_target_type', $target_type);
        update_post_meta($post_id, '_juslintek_popup_target_ids', $target_ids);
    }
}
