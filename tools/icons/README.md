# Zedville's 3D icons and the Ƶ sign

Every emoji on the site is shown as a 3D picture, so it looks the same on every computer. The pictures are Microsoft's
Fluent Emoji 3D (MIT licence: `public/images/icons/LICENSE.txt`), the money ones with the Ƶ instead of the dollar sign.

- In a page or a language file, write the emoji as always: `public/asset/front/js/zed-icons.js` shows its picture.
- For a big one in Blade: `<x-icon3d e="📚" />`, or `\App\Support\Icon::url('📚')` for its address.
- An emoji without a picture stays as text. Signs such as → ✓ ★ stay as text on purpose.

## Make them again, or update the set

1. Download the package and open it: `npm pack @lobehub/fluent-emoji-3d@1.1.0`, then unpack the `.tgz`.
2. `python tools/icons/make.py <the package's assets folder>` (needs Pillow and NumPy; about a minute). It writes
   `public/images/icons` and the list of codes in `zed-icons.js`. Its texts are in `zed-icons.template.js`: change the
   script there, not in `public`.

## The Ƶ in bold

The site's fonts don't have a Ƶ in every weight, so it came out in another font. `public/asset/front/fonts/zed-sign.woff2`
has only that sign, drawn from Manrope's Z (licence in the same folder). `zed-sign.py` makes it from Manrope's variable font,
and `resources/views/partials/icons.blade.php` adds it to the pages.
