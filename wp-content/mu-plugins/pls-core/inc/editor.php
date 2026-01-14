<?php
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

/**
 * Editor/Backend Defaults – minimal & praktisch.
 */

// Block Editor: Custom Farben/Schriftgrößen deaktivieren? -> NEIN (zu riskant)
// Wir machen stattdessen sinnvolle Kleinigkeiten.

add_action('admin_init', function () {
  // Dashboard Widgets ausblenden (konservativ)
  remove_meta_box('dashboard_primary', 'dashboard', 'side');     // WordPress News
  remove_meta_box('dashboard_quick_press', 'dashboard', 'side'); // Quick Draft
});

// Standard Bildgrößen (optional): nur setzen, wenn du es wirklich willst.
// Diese Defaults sind oft hilfreich für konsistente Medien.
add_action('after_setup_theme', function () {
  // Beispiel: Thumbnails aktivieren (Divi nutzt das teils sowieso)
  add_theme_support('post-thumbnails');
}, 5);
