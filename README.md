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

Tested on WordPress 7.2 and PHP 8.5. Choose **English (United States)** or **فارسی** under **Settings → General → Site Language**. For another language, start with [`languages/lightboard.pot`](languages/lightboard.pot).

## Demo

On a test site, import one file under **Tools → Import → WordPress**: [English](demo/content-en.xml) or [فارسی](demo/content.xml). Both include sample posts, pages, categories, tags, a comment, and a menu. Set the matching **Site Language** and choose **Your latest posts** under **Settings → Reading**.

## WordPress 7.2 changes

- Restored the original banner artwork, typography, and article layout.
- Kept the banner text within the viewport on narrow screens without resizing the desktop banner.
- Updated post and page templates to use WordPress content functions, dynamic document titles, and core feed links.
- Added the native comment form and threaded replies to single posts.

[Restoration PR #2](https://github.com/arazgray/lightboard/pull/2)

## Notes

Daniel Yavari designed the original Shelfinfo theme in 2014; Araz Gray built it.

[Araz Gray](https://arazgray.com/) · [contact@arazgray.com](mailto:contact@arazgray.com) · [License](LICENSE)

## More themes by Araz Gray

[Rebellion](https://github.com/arazgray/rebellion) · [Nihil](https://github.com/arazgray/nihil) · [Tips](https://github.com/arazgray/tips) · [Grayboy](https://github.com/arazgray/grayboy) · [DoNext](https://github.com/arazgray/donext) · [Notepad](https://github.com/arazgray/notepad) · [ClassicWeb](https://github.com/arazgray/classicweb)
