<?php
/**
 * Plugin Name: Ember & Salt enhancements
 * Description: Menu button beside Reserve on phones, and no footer social icons that lead nowhere. Built by Taje Thomas.
 * Version: 1.0.0
 * Author: Taje Thomas
 */
if (!defined('ABSPATH')) { exit; }

// Footer social icons: the demo links point at the bare Instagram and Facebook home pages, so hide them until real profiles are set.
add_filter('option_ember_biz', function ($biz) {
  if (!is_array($biz)) { return $biz; }
  foreach (array('instagram', 'facebook', 'tiktok') as $net) {
    if (!empty($biz[$net]) && preg_match('#^https?://(www\.)?(instagram|facebook|tiktok)\.com/?$#i', $biz[$net])) { $biz[$net] = ''; }
  }
  return $biz;
});

// Phones: keep the menu button at the right edge, beside Reserve, instead of floating mid-header.
add_action('wp_head', function () {
  echo '<style id="ember-salt-enhancements">@media (max-width:781px){.site-header__inner .site-header__cta{margin-left:auto}.site-header__inner .site-nav{order:3}}</style>';
}, 30);
