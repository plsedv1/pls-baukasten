<?php
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

// WP-Version aus dem Head entfernen
remove_action('wp_head', 'wp_generator');

// XML-RPC deaktivieren (wenn du es nicht brauchst)
add_filter('xmlrpc_enabled', '__return_false');
