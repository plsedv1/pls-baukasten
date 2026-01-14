<?php
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

/**
 * Security Defaults – bewusst konservativ.
 * Alles, was potentiell Funktionen bricht, bleibt draußen.
 */

// WP-Version aus dem Head entfernen
remove_action('wp_head', 'wp_generator');

// XML-RPC deaktivieren (fast immer unnötig)
add_filter('xmlrpc_enabled', '__return_false');

// Login Fehler weniger aussagekräftig
add_filter('login_errors', function () {
  return __('Login fehlgeschlagen.', 'pls-core');
});

// Noindex für Staging/Development über WP_ENVIRONMENT_TYPE
add_action('wp_head', function () {
  $env = function_exists('wp_get_environment_type') ? wp_get_environment_type() : 'production';
  if ($env !== 'production') {
    echo "<meta name=\"robots\" content=\"noindex,nofollow\" />\n";
  }
}, 0);

// Optional: REST API nicht anfassen (lassen wir bewusst offen)
// Optional: Kommentare nicht blocken (Projektabhängig)
