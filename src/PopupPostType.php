<?php declare(strict_types=1);

namespace Juslintek\Popups;

defined('ABSPATH') || exit;

/**
 * Registers the jltek_popup custom post type and its settings meta.
 */
final class PopupPostType {

    /** Custom post type slug. */
    public const POST_TYPE = 'jltek_popup';

    /** Authorize post meta access for a specific post or post-type capability. */
    public static function canEditMeta($allowed = false, $meta_key = '', $post_id = 0): bool {
        unset($allowed, $meta_key);
        $post_id = (int) $post_id;
        return $post_id > 0 ? current_user_can('edit_post', $post_id) : current_user_can('edit_posts');
    }

    /** Restrict a string value to an allowed set. */
    private static function sanitizeChoice($value, array $allowed, string $fallback): string {
        $clean = sanitize_key((string) $value);
        return in_array($clean, $allowed, true) ? $clean : $fallback;
    }

    public static function sanitizeTrigger($value): string {
        return self::sanitizeChoice($value, ['time', 'scroll', 'exit', 'click'], 'time');
    }

    public static function sanitizePosition($value): string {
        return self::sanitizeChoice($value, ['center', 'top', 'bottom-right', 'bottom-left'], 'center');
    }

    public static function sanitizeAnimation($value): string {
        return self::sanitizeChoice($value, ['fade', 'slide', 'scale', 'none'], 'fade');
    }

    public static function sanitizeTargetType($value): string {
        return self::sanitizeChoice($value, ['all', 'front', 'posts', 'pages', 'specific'], 'all');
    }

    public static function sanitizeScrollPercent($value): int {
        return min(100, absint($value));
    }

    public static function sanitizeFlag($value): int {
        return empty($value) ? 0 : 1;
    }

    public static function sanitizeTargetIds($value): string {
        $raw = sanitize_text_field((string) $value);
        return implode(',', array_filter(array_map('absint', explode(',', $raw))));
    }

    /**
     * Meta keys with their schema type, default, and explicit sanitizer.
     *
     * @return array<string,array{type:string,default:mixed,sanitize_callback:callable}>
     */
    public static function metaSchema(): array {
        return [
            '_juslintek_popup_trigger'        => ['type' => 'string', 'default' => 'time', 'sanitize_callback' => [__CLASS__, 'sanitizeTrigger']],
            '_juslintek_popup_delay'          => ['type' => 'integer', 'default' => 5, 'sanitize_callback' => 'absint'],
            '_juslintek_popup_scroll_percent' => ['type' => 'integer', 'default' => 50, 'sanitize_callback' => [__CLASS__, 'sanitizeScrollPercent']],
            '_juslintek_popup_click_selector' => ['type' => 'string', 'default' => '', 'sanitize_callback' => 'sanitize_text_field'],
            '_juslintek_popup_position'       => ['type' => 'string', 'default' => 'center', 'sanitize_callback' => [__CLASS__, 'sanitizePosition']],
            '_juslintek_popup_animation'      => ['type' => 'string', 'default' => 'fade', 'sanitize_callback' => [__CLASS__, 'sanitizeAnimation']],
            '_juslintek_popup_overlay'        => ['type' => 'integer', 'default' => 1, 'sanitize_callback' => [__CLASS__, 'sanitizeFlag']],
            '_juslintek_popup_frequency_days' => ['type' => 'integer', 'default' => 0, 'sanitize_callback' => 'absint'],
            '_juslintek_popup_target_type'    => ['type' => 'string', 'default' => 'all', 'sanitize_callback' => [__CLASS__, 'sanitizeTargetType']],
            '_juslintek_popup_target_ids'     => ['type' => 'string', 'default' => '', 'sanitize_callback' => [__CLASS__, 'sanitizeTargetIds']],
        ];
    }

    /**
     * Register the post type and its meta.
     */
    public static function register(): void {
        register_post_type(self::POST_TYPE, [
            'labels'       => [
                'name'          => __('Popups', 'juslintek-popups'),
                'singular_name' => __('Popup', 'juslintek-popups'),
                'add_new'       => __('Add Popup', 'juslintek-popups'),
                'add_new_item'  => __('Add New Popup', 'juslintek-popups'),
                'edit_item'     => __('Edit Popup', 'juslintek-popups'),
                'menu_name'     => __('Popups', 'juslintek-popups'),
            ],
            'public'       => false,
            'show_ui'      => true,
            'show_in_rest' => false,
            'menu_icon'    => 'dashicons-megaphone',
            'supports'     => ['title', 'editor', 'custom-fields'],
        ]);

        foreach (self::metaSchema() as $key => $spec) {
            register_post_meta(self::POST_TYPE, $key, [
                'type'              => $spec['type'],
                'single'            => true,
                'default'           => $spec['default'],
                'show_in_rest'      => false,
                'sanitize_callback' => $spec['sanitize_callback'],
                'auth_callback'     => [__CLASS__, 'canEditMeta'],
            ]);
        }
    }
}
