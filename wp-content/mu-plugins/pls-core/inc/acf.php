<?php
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

/**
 * ACF JSON Auto-Sync:
 * - JSON liegt im Child Theme unter /acf-json
 * - Änderungen im Backend werden dort gespeichert
 */

add_filter('acf/settings/save_json', function ($path) {
  $theme_path = get_stylesheet_directory() . '/acf-json';
  if (is_dir($theme_path)) return $theme_path;
  return $path;
});

add_filter('acf/settings/load_json', function ($paths) {
  $theme_path = get_stylesheet_directory() . '/acf-json';
  if (is_dir($theme_path)) {
    // Theme-Pfad bevorzugen
    array_unshift($paths, $theme_path);
  }
  return $paths;
});
