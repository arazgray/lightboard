# Lightboard

The original Lightboard reading layout and typography, with its page banner and compact navigation.

## Screenshots

### English (LTR)

![Lightboard in English on WordPress 7.2](docs/restored-en.png)

### فارسی (RTL)

![Lightboard in Persian on WordPress 7.2](docs/restored.png)

[Original screenshot](docs/original-screenshot.png)

## Install

Upload the theme ZIP under **Appearance → Themes → Add New → Upload Theme**. When upgrading, keep the `lightboard` directory name so WordPress retains the theme’s saved settings.

Set a site name and tagline, then publish the pages you want in the navigation. Use a page for longer campaign or book information.

Tested on WordPress 7.2 and PHP 8.5.

**Appearance → Theme Settings → Theme Language** offers English, فارسی, Türkçe, Azerbaijani, and <bdi lang="azb" dir="rtl">آذربایجان تۆرکجه‌سی</bdi>. The setting controls public-facing labels and layout direction, not the dashboard, posts, or custom menu labels. Choose **Use WordPress Site Language** to follow WordPress instead.

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Theme Language** and choose **Your latest posts** under **Settings → Reading**.

## WordPress 7.2 changes

### Compatibility and original design

- Restored the original banner artwork, typography, and article layout.
- Kept the banner text within the viewport on narrow screens without resizing the desktop banner.
- Updated the post and page templates for WordPress content, document titles, site icons, feed links, and native threaded comments. Styles and scripts load through WordPress.
- Descriptions follow the current page, post, or taxonomy when there is one to show, and defer to supported SEO plugins.

### English and Persian

- Aligned the logo and page menu to their language’s reading direction and mirrored the article metadata columns around the centered text.
- Localized the tag separator and copyright line. Empty search and 404 layouts now fit the viewport.

### Screenshots and packaging

- Added English and Persian demo imports and captured both on WordPress 7.2 and PHP 8.5. The original screenshot remains in `docs/`.
- Recorded Araz Gray’s author details, version, and requirements in `style.css`. The installable ZIP uses the `lightboard/` directory.

[Restoration #2](https://github.com/arazgray/lightboard/pull/2) · [Bilingual demos #3](https://github.com/arazgray/lightboard/pull/3)

## Notes

Daniel Yavari designed the original Shelfinfo theme in 2014; Araz Gray built it.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
