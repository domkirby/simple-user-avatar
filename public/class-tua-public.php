<?php
/**
 * Public avatar logic for Tiny User Avatar.
 */

if (!defined('ABSPATH')) {
  exit;
}

if (!class_exists('TinyUserAvatar_Public')) {

  class TinyUserAvatar_Public {

    public static function init() {
      new self();
    }

    public function __construct() {
      add_filter('get_avatar_data', [$this, 'filter_avatar_data'], 10, 2);
    }

    /**
     * Resolve a user ID from the value passed by WordPress.
     *
     * @param mixed $id_or_email
     * @return int|false
     */
    protected function get_user_id($id_or_email) {
      if (is_numeric($id_or_email)) {
        return absint($id_or_email) ?: false;
      }

      if (is_string($id_or_email)) {
        $user = $id_or_email ? get_user_by('email', $id_or_email) : false;

        return $user ? (int) $user->ID : false;
      }

      if ($id_or_email instanceof WP_User) {
        return (int) $id_or_email->ID ?: false;
      }

      if ($id_or_email instanceof WP_Post) {
        return absint($id_or_email->post_author) ?: false;
      }

      if ($id_or_email instanceof WP_Comment) {
        if (!empty($id_or_email->user_id)) {
          return absint($id_or_email->user_id);
        }

        if (!empty($id_or_email->comment_author_email)) {
          $user = get_user_by('email', $id_or_email->comment_author_email);

          return $user ? (int) $user->ID : false;
        }
      }

      return false;
    }

    /**
     * Pick the smallest generated size that covers $size, preferring square (cropped) ones.
     *
     * @return array|false [url, is_square]
     */
    protected function pick_image($attachment_id, $size) {
      $meta = wp_get_attachment_metadata($attachment_id);
      $base = wp_get_attachment_url($attachment_id);

      if (!$base) {
        return false;
      }

      $best = ['square' => null, 'other' => null];

      if (!empty($meta['sizes']) && is_array($meta['sizes'])) {
        foreach ($meta['sizes'] as $data) {
          $w = (int) ($data['width'] ?? 0);
          $h = (int) ($data['height'] ?? 0);

          if ($w < $size || $h < $size || empty($data['file'])) {
            continue;
          }

          $key = $w === $h ? 'square' : 'other';

          if ($best[$key] === null || $w * $h < $best[$key][0]) {
            $best[$key] = [$w * $h, path_join(dirname($base), $data['file'])];
          }
        }
      }

      if ($best['square']) {
        return [$best['square'][1], true];
      }

      // No cropped size is big enough: use the full image (or the smallest covering size).
      $full_w = (int) ($meta['width'] ?? 0);
      $full_h = (int) ($meta['height'] ?? 0);

      if ($full_w && $full_h && $full_w >= $size && $full_h >= $size) {
        return [$base, $full_w === $full_h];
      }

      if ($best['other']) {
        return [$best['other'][1], false];
      }

      return [$base, $full_w === $full_h];
    }

    /**
     * Replace the default avatar with the custom attachment from user meta.
     *
     * @param array $args
     * @param mixed $id_or_email
     * @return array
     */
    public function filter_avatar_data($args, $id_or_email) {
      global $pagenow;

      if ($pagenow === 'options-discussion.php') {
        return $args;
      }

      $user_id = $this->get_user_id($id_or_email);

      if (!$user_id) {
        return $args;
      }

      $attachment_id = tua_get_attachment_id($user_id);

      if (!$attachment_id) {
        return $args;
      }

      $size = !empty($args['size']) ? absint($args['size']) : 96;
      $image = $this->pick_image($attachment_id, $size);

      if (!$image) {
        return $args;
      }

      $args['url'] = $image[0];

      // Non-square source: crop with the browser instead of squashing it.
      if (!$image[1]) {
        $args['extra_attr'] = trim(($args['extra_attr'] ?? '') . ' style="object-fit:cover"');
      }

      return $args;
    }
  }

  add_action('plugins_loaded', ['TinyUserAvatar_Public', 'init']);
}
