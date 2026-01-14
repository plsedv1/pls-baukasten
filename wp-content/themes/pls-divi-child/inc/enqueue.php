<?php
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

add_action('wp_enqueue_scripts', function () {
    // Parent CSS (Divi)
    wp_enqueue_style('divi-parent', get_template_directory_uri() . '/style.css');

    $ver = wp_get_theme()->get('Version') ?: '1.0.0';

    // Core tokens + base
    wp_enqueue_style('pls-tokens', get_stylesheet_directory_uri() . '/assets/css/tokens.css', [], $ver);

    // Customer overrides (optional, existiert nur im Kundenprojekt)
    $customer_rel = '/assets/css/tokens.customer.css';
    $customer_abs = get_stylesheet_directory() . $customer_rel;

    if (file_exists($customer_abs)) {
        wp_enqueue_style('pls-tokens-customer', get_stylesheet_directory_uri() . $customer_rel, ['pls-tokens'], $ver);
    }

    wp_enqueue_style('pls-base', get_stylesheet_directory_uri() . '/assets/css/base.css', ['pls-tokens'], $ver);
}, 20);
