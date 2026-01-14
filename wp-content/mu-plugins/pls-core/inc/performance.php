<?php
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

/**
 * Performance Defaults – sicher, ohne Editor/Divi zu gefährden.
 */

// Emojis deaktivieren
add_action('init', function () {
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('admin_print_scripts', 'print_emoji_detection_script');
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('admin_print_styles', 'print_emoji_styles');
  remove_filter('the_content_feed', 'wp_staticize_emoji');
  remove_filter('comment_text_rss', 'wp_staticize_emoji');
  remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}, 1);

// oEmbed/Embeds (Frontend) deaktivieren (reduziert Requests)
add_action('init', function () {
  remove_action('wp_head', 'wp_oembed_add_discovery_links');
  remove_action('wp_head', 'wp_oembed_add_host_js');
  remove_filter('oembed_dataparse', 'wp_filter_oembed_result', 10);
}, 1);

// Heartbeat im Admin etwas runterregeln (nicht komplett deaktivieren)
add_filter('heartbeat_settings', function (array $settings) {
  $settings['interval'] = 30; // Default ist oft 15–60; 30 ist ein guter Kompromiss
  return $settings;
});
