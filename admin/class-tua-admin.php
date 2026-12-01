<?php
/**
 * Admin logic for Tiny User Avatar.
 */

if (!defined('ABSPATH')) {
  exit;
}

if (!class_exists('TinyUserAvatar_Admin')) {

  class TinyUserAvatar_Admin {

    private $avatar_size = 96;

    public function __construct() {
      add_action('show_user_profile', [$this, 'render_custom_user_profile_fields']);
      add_action('edit_user_profile', [$this, 'render_custom_user_profile_fields']);

      add_action('personal_options_update', [$this, 'update_custom_user_profile_fields']);
      add_action('edit_user_profile_update', [$this, 'update_custom_user_profile_fields']);

      add_action('delete_attachment', [$this, 'custom_delete_attachment']);
      add_action('admin_enqueue_scripts', [$this, 'custom_admin_enqueue_scripts']);
    }

    public static function init() {
      new self();
    }

    /**
     * Enqueue JS and CSS, only where the avatar field is shown.
     */
    public function custom_admin_enqueue_scripts($hook_suffix) {
      if (!in_array($hook_suffix, ['profile.php', 'user-edit.php'], true)) {
        return;
      }

      wp_enqueue_media();
      wp_enqueue_style('tua', plugins_url('/css/style.min.css', __FILE__), [], TUA_PLUGIN_VERSION, 'all');
      wp_enqueue_script('tua', plugins_url('/js/scripts.min.js', __FILE__), ['jquery'], TUA_PLUGIN_VERSION, true);

      $profile_user_id = isset($_GET['user_id']) ? absint(wp_unslash($_GET['user_id'])) : get_current_user_id();
      $profile_user = get_userdata($profile_user_id);

      if ($profile_user && !empty($profile_user->user_email)) {
        $default_avatar_url = $this->get_default_avatar_url_by_email($profile_user->user_email, $this->avatar_size);
        $default_avatar_url_2x = $this->get_default_avatar_url_by_email($profile_user->user_email, $this->avatar_size * 2);

        wp_localize_script('tua', 'tua_obj', [
          'default_avatar_src' => $default_avatar_url,
          'default_avatar_srcset' => $default_avatar_url_2x ? $default_avatar_url_2x . ' 2x' : '',
          'input_name' => TUA_USER_META_KEY,
        ]);
      }
    }

    /**
     * Build the default avatar URL for a given email.
     */
    private function get_default_avatar_url_by_email($user_email = '', $size = 96) {
      if (empty($user_email) || !is_email($user_email)) {
        return '';
      }

      $user_email = sanitize_email($user_email);
      $md5 = md5($user_email);

      $url = add_query_arg([
        's' => absint($size),
        'd' => 'mm',
        'r' => 'g',
      ], 'https://secure.gravatar.com/avatar/' . $md5);

      return esc_url($url);
    }

    /**
     * Render custom profile avatar field.
     */
    public function render_custom_user_profile_fields($user) {
      $attachment_id = tua_get_attachment_id($user->ID);
      ?>
      <table class="form-table">
        <tbody>
          <tr>
            <th scope="row">
              <label for="btn-media-add"><?php esc_html_e('Profile picture', 'tiny-user-avatar'); ?></label>
            </th>
            <td>
              <?php echo get_avatar($user->ID, $this->avatar_size, '', $user->display_name, ['class' => 'tua-attachment-avatar']); ?>
              <p class="description <?php echo empty($attachment_id) ? '' : 'hidden'; ?>" id="tua-attachment-description"><?php esc_html_e("You're seeing the default profile picture.", 'tiny-user-avatar'); ?></p>
              <div class="tua-btn-container">
                <button type="button" class="button" id="btn-media-add"><?php esc_html_e('Select', 'tiny-user-avatar'); ?></button>
                <button type="button" class="button <?php echo empty($attachment_id) ? 'hidden' : ''; ?>" id="btn-media-remove"><?php esc_html_e('Remove', 'tiny-user-avatar'); ?></button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
      <input type="hidden" name="<?php echo esc_attr(TUA_USER_META_KEY); ?>" value="<?php echo esc_attr($attachment_id); ?>" />
      <?php
    }

    /**
     * Store the attachment ID for the profile being saved.
     */
    public function update_custom_user_profile_fields($user_id) {
      $user_id = absint($user_id);

      if (!$user_id || !current_user_can('edit_user', $user_id)) {
        return;
      }

      // Field not submitted: leave the avatar alone.
      if (!isset($_POST[TUA_USER_META_KEY])) {
        return;
      }

      $posted_id = absint(wp_unslash($_POST[TUA_USER_META_KEY]));

      if ($posted_id) {
        // Validate before touching any meta; an invalid ID keeps the current avatar.
        if (
          'attachment' !== get_post_type($posted_id)
          || !wp_attachment_is_image($posted_id)
          || !(
            current_user_can('edit_post', $posted_id)
            || (int) get_post_field('post_author', $posted_id) === get_current_user_id()
          )
        ) {
          return;
        }

        update_user_meta($user_id, TUA_USER_META_KEY, $posted_id);
      } else {
        delete_user_meta($user_id, TUA_USER_META_KEY);
      }

      // The legacy key must go too, otherwise it would act as a fallback again.
      delete_user_meta($user_id, TUA_LEGACY_META_KEY);
    }

    /**
     * Remove the custom avatar reference when the attachment is deleted.
     */
    public function custom_delete_attachment($post_id) {
      $post_id = absint($post_id);

      if (!$post_id) {
        return;
      }

      foreach ([TUA_USER_META_KEY, TUA_LEGACY_META_KEY] as $meta_key) {
        $user_ids = get_users([
          'meta_key' => $meta_key,
          'meta_value' => $post_id,
          'fields' => 'ids',
          'number' => 0,
        ]);

        foreach ($user_ids as $user_id) {
          delete_user_meta((int) $user_id, $meta_key, $post_id);
        }
      }
    }
  }

  add_action('plugins_loaded', ['TinyUserAvatar_Admin', 'init']);
}
