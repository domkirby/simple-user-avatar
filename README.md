# Tiny User Avatar

A small fork of [Simple User Avatar](https://wordpress.org/plugins/simple-user-avatar/) by Matteo Manna. It lets users add or remove their avatar using images from the **Media Library**.

The fork is renamed so it can coexist with the original. Avatars saved by the original plugin (`mm_sua_attachment_id` user meta) are still read; new saves use `tua_attachment_id`.

## Installation

1. Upload the `tiny-user-avatar` directory to `/wp-content/plugins/`;
2. Activate the plugin through the **Plugins** menu;
3. Use the new option on the user profile page.

Users may pick only images they uploaded, unless they can edit the attachment.

## Build

`npm install && npm run build:js` regenerates `admin/js/scripts.min.js`. `admin/css/style.min.css` is hand-minified from `admin/css/scss/main.scss`.

## Credit

Original plugin by [Matteo Manna](https://matteomanna.com/). Licensed under GPL v2 or later (see `LICENSE.md`).
