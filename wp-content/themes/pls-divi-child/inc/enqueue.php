<?php
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
    // Parent CSS (Divi)
    wp_enqueue_style('divi-parent', get_template_directory_uri() . '/style.css');

    // Tokens + Base
    $ver = wp_get_theme()->get('Version') ?: '1.0.0';
    wp_enqueue_style('pls-tokens', get_stylesheet_directory_uri() . '/assets/css/tokens.css', [], $ver);
    wp_enqueue_style('pls-base', get_stylesheet_directory_uri() . '/assets/css/base.css', ['pls-tokens'], $ver);
}, 20);
