# Tiny User Avatar

A small fork of [Simple User Avatar](https://wordpress.org/plugins/simple-user-avatar/) by Matteo Manna. It lets users add or remove their avatar using images from the **Media Library**.

The fork is renamed so it can coexist with the original. Avatars saved by the original plugin (`mm_sua_attachment_id` user meta) are still read; new saves use `tua_attachment_id`.

## Installation

Download `tiny-user-avatar.zip` from the [latest release](https://github.com/domkirby/simple-user-avatar/releases/latest), upload it under **Plugins → Add New → Upload Plugin**, and activate it. Then use the new option on the user profile page.

Users may pick only images they uploaded, unless they can edit the attachment.

## Updates

The plugin updates itself from GitHub Releases (it is not on WordPress.org). Updates show up on the Dashboard → Updates and Plugins screens like any other plugin, including one-click update and the auto-update toggle.

This works through the `Update URI` header, which also stops WordPress.org from ever serving an update for the `tiny-user-avatar` slug.

- The latest release is checked at most every 12 hours; failures are cached for an hour.
- **Check for updates** in the plugin row forces an immediate check.
- Only published, non-prerelease releases are offered (`tua_updater_allow_prereleases` filter to change).
- Packages are only downloaded from GitHub hosts.
- For private forks or shared-IP hosts, define `TUA_GITHUB_TOKEN` in `wp-config.php`.

### Cutting a release

```bash
# bump both the Version header and TUA_PLUGIN_VERSION in tiny-user-avatar.php
git commit -am "Release 6.1"
git tag v6.1
git push origin master --tags
```

`.github/workflows/release.yml` checks that the tag, the `Version:` header and `TUA_PLUGIN_VERSION` agree, lints every PHP file, builds `tiny-user-avatar.zip` with `git archive` (dev files excluded via `.gitattributes`) and attaches it to the release.

## Build

`npm install && npm run build:js` regenerates `admin/js/scripts.min.js`. `admin/css/style.min.css` is hand-minified from `admin/css/scss/main.scss`.

## Credit

Original plugin by [Matteo Manna](https://matteomanna.com/). Licensed under GPL v2 or later (see `LICENSE.md`).
