<?php declare(strict_types=1);

namespace Juslintek\Popups\CLI;

use Juslintek\Popups\PopupPostType;

defined('ABSPATH') || exit;

final class PopupCommand {

    /**
     * List popups.
     *
     * @when after_wp_load
     *
     * @param array<int,string>    $args       Positional args (unused).
     * @param array<string,string> $assoc_args Associative args (unused).
     */
    public function list($args, $assoc_args): void {
        unset($args, $assoc_args);

        $popups = get_posts([
            'post_type'   => PopupPostType::POST_TYPE,
            'numberposts' => -1,
            'post_status' => 'any',
        ]);

        if (empty($popups)) {
            \WP_CLI::log('No popups.');
            return;
        }

        $rows = array_map(
            static fn($p) => [
                'ID'      => $p->ID,
                'Title'   => $p->post_title,
                'Status'  => $p->post_status,
                'Trigger' => get_post_meta($p->ID, '_juslintek_popup_trigger', true) ?: 'time',
                'Show on' => get_post_meta($p->ID, '_juslintek_popup_target_type', true) ?: 'all',
            ],
            $popups
        );

        \WP_CLI\Utils\format_items('table', $rows, ['ID', 'Title', 'Status', 'Trigger', 'Show on']);
    }

    /**
     * Create a popup.
     *
     * ## OPTIONS
     *
     * <title>
     * : Popup title.
     *
     * [--trigger=<trigger>]
     * : time, scroll, exit, or click.
     *
     * [--delay=<seconds>]
     * : Delay in seconds (for the time trigger).
     *
     * [--content=<html>]
     * : Popup content.
     *
     * @when after_wp_load
     *
     * @param array<int,string>    $args       Positional args.
     * @param array<string,string> $assoc_args Associative args.
     */
    public function create($args, $assoc_args): void {
        $trigger = PopupPostType::sanitizeTrigger($assoc_args['trigger'] ?? 'time');

        $id = wp_insert_post([
            'post_type'    => PopupPostType::POST_TYPE,
            'post_title'   => $args[0],
            'post_content' => $assoc_args['content'] ?? '<p>Subscribe to our newsletter!</p>',
            'post_status'  => 'publish',
            'meta_input'   => [
                '_juslintek_popup_trigger'        => $trigger,
                '_juslintek_popup_delay'          => isset($assoc_args['delay']) ? absint($assoc_args['delay']) : 5,
                '_juslintek_popup_position'       => 'center',
                '_juslintek_popup_animation'      => 'fade',
                '_juslintek_popup_overlay'        => 1,
                '_juslintek_popup_scroll_percent' => 50,
                '_juslintek_popup_frequency_days' => 0,
                '_juslintek_popup_target_type'    => 'all',
            ],
        ]);

        if (is_wp_error($id)) {
            \WP_CLI::error($id->get_error_message());
            return;
        }

        \WP_CLI::success("Popup #{$id} created.");
    }
}
