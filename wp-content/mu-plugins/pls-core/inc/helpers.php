<?php
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

/**
 * Kleine Helper
 */

function pls_is_production(): bool {
  $env = function_exists('wp_get_environment_type') ? wp_get_environment_type() : 'production';
  return $env === 'production';
}
