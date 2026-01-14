<?php
declare(strict_types=1);

if (!defined('ABSPATH')) exit;

/**
 * CPTs: Leistungen, Referenzen, FAQ
 * Ziel: 80%-Standard für deine Baukasten-Seiten.
 */

add_action('init', function () {

  /**
   * CPT: Leistungen
   */
  register_post_type('service', [
    'labels' => [
      'name' => 'Leistungen',
      'singular_name' => 'Leistung',
      'menu_name' => 'Leistungen',
      'add_new' => 'Neu hinzufügen',
      'add_new_item' => 'Neue Leistung hinzufügen',
      'edit_item' => 'Leistung bearbeiten',
      'new_item' => 'Neue Leistung',
      'view_item' => 'Leistung ansehen',
      'search_items' => 'Leistungen durchsuchen',
      'not_found' => 'Keine Leistungen gefunden',
      'not_found_in_trash' => 'Keine Leistungen im Papierkorb gefunden',
      'all_items' => 'Alle Leistungen',
    ],
    'public' => true,
    'show_in_menu' => true,
    'menu_icon' => 'dashicons-hammer',
    'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
    'has_archive' => false,                 // konservativ: meist nutzt du Divi-Seiten statt Archive
    'rewrite' => ['slug' => 'leistungen'],
    'show_in_rest' => true,
    'hierarchical' => false,
  ]);

  /**
   * Taxonomie: Leistungskategorien (optional)
   */
  register_taxonomy('service_category', ['service'], [
    'labels' => [
      'name' => 'Leistungskategorien',
      'singular_name' => 'Leistungskategorie',
      'search_items' => 'Kategorien durchsuchen',
      'all_items' => 'Alle Kategorien',
      'edit_item' => 'Kategorie bearbeiten',
      'update_item' => 'Kategorie aktualisieren',
      'add_new_item' => 'Neue Kategorie hinzufügen',
      'new_item_name' => 'Neuer Kategoriename',
      'menu_name' => 'Kategorien',
    ],
    'public' => true,
    'hierarchical' => true,
    'show_admin_column' => true,
    'show_in_rest' => true,
    'rewrite' => ['slug' => 'leistungen-kategorie'],
  ]);

  /**
   * CPT: Referenzen / Projekte
   */
  register_post_type('project', [
    'labels' => [
      'name' => 'Referenzen',
      'singular_name' => 'Referenz',
      'menu_name' => 'Referenzen',
      'add_new' => 'Neu hinzufügen',
      'add_new_item' => 'Neue Referenz hinzufügen',
      'edit_item' => 'Referenz bearbeiten',
      'new_item' => 'Neue Referenz',
      'view_item' => 'Referenz ansehen',
      'search_items' => 'Referenzen durchsuchen',
      'not_found' => 'Keine Referenzen gefunden',
      'not_found_in_trash' => 'Keine Referenzen im Papierkorb gefunden',
      'all_items' => 'Alle Referenzen',
    ],
    'public' => true,
    'show_in_menu' => true,
    'menu_icon' => 'dashicons-portfolio',
    'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'revisions'],
    'has_archive' => false,                 // konservativ
    'rewrite' => ['slug' => 'referenzen'],
    'show_in_rest' => true,
    'hierarchical' => false,
  ]);

  /**
   * Taxonomie: Referenz-Kategorien (optional)
   */
  register_taxonomy('project_category', ['project'], [
    'labels' => [
      'name' => 'Referenzkategorien',
      'singular_name' => 'Referenzkategorie',
      'search_items' => 'Kategorien durchsuchen',
      'all_items' => 'Alle Kategorien',
      'edit_item' => 'Kategorie bearbeiten',
      'update_item' => 'Kategorie aktualisieren',
      'add_new_item' => 'Neue Kategorie hinzufügen',
      'new_item_name' => 'Neuer Kategoriename',
      'menu_name' => 'Kategorien',
    ],
    'public' => true,
    'hierarchical' => true,
    'show_admin_column' => true,
    'show_in_rest' => true,
    'rewrite' => ['slug' => 'referenzen-kategorie'],
  ]);

  /**
   * CPT: FAQ
   */
  register_post_type('faq', [
    'labels' => [
      'name' => 'FAQs',
      'singular_name' => 'FAQ',
      'menu_name' => 'FAQs',
      'add_new' => 'Neu hinzufügen',
      'add_new_item' => 'Neue FAQ hinzufügen',
      'edit_item' => 'FAQ bearbeiten',
      'new_item' => 'Neue FAQ',
      'view_item' => 'FAQ ansehen',
      'search_items' => 'FAQs durchsuchen',
      'not_found' => 'Keine FAQs gefunden',
      'not_found_in_trash' => 'Keine FAQs im Papierkorb gefunden',
      'all_items' => 'Alle FAQs',
    ],
    'public' => true,
    'show_in_menu' => true,
    'menu_icon' => 'dashicons-editor-help',
    'supports' => ['title', 'editor', 'revisions'],
    'has_archive' => false,
    'rewrite' => ['slug' => 'faq'],
    'show_in_rest' => true,
    'hierarchical' => false,
  ]);

}, 20);
