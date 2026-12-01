<?php
/**
 * Plugin Name:       Tiny User Avatar
 * Description:       Add a <strong>user avatar</strong> using images from your Media Library. A fork of Simple User Avatar by Matteo Manna.
 * Version:           6.0
 * Requires at least: 4.0
 * Requires PHP:      8.0
 * Author:            Matteo Manna (original), Dom Kirby (fork)
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       tiny-user-avatar
 */

// Injection prevention
if (!defined('ABSPATH')) {
  exit;
}

if (!defined('TUA_PLUGIN_VERSION')) {
  define('TUA_PLUGIN_VERSION', '6.0');
}

if (!defined('TUA_USER_META_KEY')) {
  define('TUA_USER_META_KEY', 'tua_attachment_id');
}

// Meta key used by the original Simple User Avatar plugin; read as a fallback only.
if (!defined('TUA_LEGACY_META_KEY')) {
  define('TUA_LEGACY_META_KEY', 'mm_sua_attachment_id');
}

/**
 * Get a user's avatar attachment ID (new key first, then the legacy key).
 */
function tua_get_attachment_id($user_id) {
  $id = absint(get_user_meta($user_id, TUA_USER_META_KEY, true));

  if (!$id) {
    $id = absint(get_user_meta($user_id, TUA_LEGACY_META_KEY, true));
  }

  return $id;
}

require_once plugin_dir_path(__FILE__) . 'public/class-tua-public.php';

if (is_admin()) {
  require_once plugin_dir_path(__FILE__) . 'admin/class-tua-admin.php';
}
