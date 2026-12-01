<?php
// Clean up the leftover transient from the original plugin's donation notice.
// User meta (avatars) is kept on purpose.
if (!defined('WP_UNINSTALL_PLUGIN')) {
  exit;
}

delete_transient('sua_notice_is_expired');
