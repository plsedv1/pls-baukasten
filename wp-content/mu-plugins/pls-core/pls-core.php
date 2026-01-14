<?php
/**
 * Plugin Name: PLS Core (MU)
 */
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

foreach ([
  __DIR__ . '/inc/security.php',
  __DIR__ . '/inc/performance.php',
  __DIR__ . '/inc/editor.php',
 __DIR__ . '/inc/acf.php',
  __DIR__ . '/inc/helpers.php',
  __DIR__ . '/inc/cpt.php',
] as $file) {
  if (file_exists($file)) require_once $file;
}
