=== NexaLumina — Dark Terminal-Style Digital Agency Theme ===
Contributors: nexaluminateam
Requires at least: 6.4
Tested up to: 6.8
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Tags: blog, one-column, custom-logo, custom-menu, block-patterns, dark, portfolio, translation-ready

A dark "terminal / hacker" style digital agency theme. The landing page ships
as 8 editable block patterns — no content is hardcoded. Global settings (logo,
accent color, WhatsApp number, contact details) live in the Customizer.

== Description ==

NexaLumina recreates a modern dark-tech agency landing page:

* Sticky header with mono-uppercase nav + "GET A QUOTE" button
* Hero: big headline, checklist, CTAs + "Get Your Free Quote" form card
  (form opens WhatsApp with the visitor's details pre-filled — no plugin
  needed, and it can be swapped for Contact Form 7 in one click)
* Services — 6 compact cards in one row
* Process — 5 step cards with arrow connectors
* Why Us — 6 hexagon-icon features inside a bordered panel
* Pricing — Starter $899 / Business $1,999 cards with isometric
  illustrations, checklists, WhatsApp pill and "MOST POPULAR" ribbon
* Case Studies — horizontally scrollable carousel with browser-chrome cards
* Security & Trust — shield heading + 6 tiles
* Results — copy block + 2×2 KPI stat grid
* 4-column footer with socials, links and contact details

ARCHITECTURE (important for reviewers):

1. NO HARDCODED CONTENT — every section is a registered block pattern
   (patterns/*.html). On activation the theme auto-creates a "Home" page
   pre-filled with all patterns and sets it as the static front page.
   Everything (headings, paragraphs, lists, images) is then normal block
   content stored in the database and editable via Pages > Home.

2. CUSTOMIZER = GLOBAL SETTINGS ONLY — custom logo, primary accent color,
   WhatsApp number, email / phone / address / office hours. Nothing else.

3. MENUS — the header renders the "primary" menu location (Appearance >
   Menus). Until a menu is assigned, a demo menu with the landing-page
   anchors is displayed.

== Installation ==

1. In your WordPress admin go to Appearance > Themes > Add New > Upload Theme.
2. Choose nexalumina.zip and click "Install Now", then "Activate".
3. On activation a "Home" page is created automatically and set as the
   static front page — your site already looks like the landing page.
4. Go to Appearance > Customize to set your logo, accent color, WhatsApp
   number and contact details.
5. Edit any text via Pages > Home (standard block editor).
6. (Optional) Create a menu under Appearance > Menus and assign it to
   "Primary Menu".

Full step-by-step guide (Bahasa Indonesia): see PANDUAN-INSTALL-ID.md

== Frequently Asked Questions ==

= How do I change the texts on the homepage? =
Pages > Home — every heading, paragraph, list item and image is a normal
Gutenberg block.

= How do I replace the portfolio screenshots? =
Click the image inside the Case Studies section on Pages > Home, remove it
and insert your own image (the card styling stays).

= The quote form opens WhatsApp — can I use a form plugin instead? =
Yes. Delete the "Custom HTML" block containing the form and insert your
plugin's block/shortcode (e.g. Contact Form 7). A comment in the pattern
marks the exact spot.

== Changelog ==

= 1.0.0 =
* Initial release: 8 block patterns, auto-created Home page, Customizer
  global settings, carousel, WhatsApp quote form, responsive layout.

== Credits ==

* Fonts: JetBrains Mono, Inter (Google Fonts, OFL)
* Icons: inline SVG (Lucide-inspired strokes)
* Illustrations & screenshots: AI-generated placeholders (replace freely)
