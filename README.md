# MindsEye Consultants — local WordPress rebuild

A custom block theme (`mindseye-theme/`) that rebuilds https://mindseyeconsultants.com/
without Elementor. Content, images and page setup all live inside the theme.

```
blueprint.json          Playground setup: activates the theme, creates the pages
mindseye-content.md     Verbatim text scraped from the live site (reference)
mindseye-theme/
  theme.json            Colours, fonts, spacing (the design system)
  functions.php         Fonts + one-time setup (creates pages, front page, permalinks)
  style.css             Theme header + small CSS extras
  templates/            page, index (blog), single post, 404
  parts/                header, footer
  patterns/             page-home, page-services, page-about, page-contact,
                        header, footer, cta-closing  ← edit page content here
  assets/images/        Logo and photos from the live site
```

## Run it locally

### Option A: WordPress Playground (needs only Node.js, already installed)

From this folder:

```
npx @wp-playground/cli@3.1.67 server --mount=./mindseye-theme:/wordpress/wp-content/themes/mindseye --blueprint=./blueprint.json
```

Open the URL it prints (usually http://127.0.0.1:9400). Admin login: `admin` / `password`.

- Changes to theme files show up immediately; just refresh.
- Content you change **inside wp-admin** is lost when you stop the server, unless you
  also persist the site folder (see `npx @wp-playground/cli server --help` for the
  mount options of your version).

### Option B: LocalWP (permanent local site, GUI)

1. Install LocalWP from https://localwp.com and create a new site.
2. Copy `mindseye-theme` into the site's `app/public/wp-content/themes/` as `mindseye`.
3. wp-admin → Appearance → Themes → activate **MindsEye**. Pages are created automatically.

## Elementor (v1.1)
The site uses the free **Elementor** plugin. The blueprints install it automatically; on real
hosting, install it from Plugins → Add New. When Elementor is active, the theme builds **Home,
Services, About and Contact as Elementor pages** made of native widgets: containers, heading,
text, image, button, counter, icon box, icon list, basic gallery, testimonial, toggle, Google
Maps, and a shortcode for the enquiry form.
- **Edit:** open a page → **Edit with Elementor**. Sections are named in the Structure panel.
- **Styling:** comes from `assets/css/modern.css` through the CSS classes on each element
  (Advanced → CSS Classes, prefix `mx-`). Elementor's own style controls still work and win.
- **Site settings** (Elementor → Site Settings): brand colours are preset. Page width is 1200px.
  CSS print method is "internal" (inline), so no files are generated in uploads.
- **Header, footer and closing banner** stay in the theme (Appearance → Editor). Editing those in
  Elementor needs Elementor Pro's Theme Builder.
- **Reset:** Appearance → MindsEye Pages → *Reset to theme design* rebuilds the Elementor version
  too. Pages already edited in Elementor are never overwritten automatically.
- **Without Elementor**, pages fall back to the block design, so nothing breaks.
- Typography is modernized: Plus Jakarta Sans for headings, Inter for text.

## Editing content (Elementor-style, no plugin)

Go to **Appearance → MindsEye Pages → Edit visually**.

| Elementor feature | Here |
|---|---|
| Click text, images or buttons to edit them | Every page is real editable blocks |
| Drag and drop, Navigator | Drag handles, plus **List View** (top toolbar) |
| Template / section library | **+ → Patterns → MindsEye Sections**: 22 ready sections from all pages |
| Style tab (colours, typography, spacing, borders) | Block sidebar → Styles (◐) |
| Motion Effects (entrance animation and delay) | Block sidebar → **Motion Effects** |
| Responsive: hide on desktop, tablet or mobile | Block sidebar → **Responsive**, plus device preview (top bar) |
| Advanced: CSS classes, HTML anchor | Block sidebar → Advanced |
| Theme Builder for header and footer | **Appearance → Editor** (Site Editor) |
| Global colours and fonts | Appearance → Editor → Styles |
| Revisions / history | Page sidebar → Revisions |

**Not included** (these need Elementor Pro): a popup builder, a visual form builder, per-device
values for every setting, and a large widget marketplace.

**Reset a page** to the theme design: Appearance → MindsEye Pages → *Reset to theme design*.
The previous version stays in Revisions.

**Note for developers:** pages copy the design from `patterns/page-*.php` when they're created. If
you change a pattern file later, reset that page to apply the change. The reset overwrites edits
made in wp-admin, which are kept in Revisions.

## Fixed compared with the live site
- Removed the left-over AI sentence on About ("The source also describes…").
- Services #3 no longer repeats the Executive Coaching bullets. **New bullets need confirming.**
- Removed the stray "x" in the Leadership Development description.
- Header "Schedule a Consultation" now goes to Contact. "Explore Our Services" goes to Services.
  Footer service links go to Services instead of "#".
- Removed the dead social icons and the Elementor placeholder image.
- The old site's photos (including the Graphic Era freshers images) are replaced with the client's own programme photos.
- Stats now show their real values (20+, 2 Lakh+, 100%, 4.8) instead of animating up from 0.

## Must confirm with MindsEye before going live
1. **Founder's name**: the story says "Ruchi Khanna" but the leadership list says "Ruchi Gulati".
2. **Client list** (HDFC, Wipro, Tata, …): are these real, current clients, and may their
   names be shown? The live site uses AI-generated logo images. Use official logos with
   permission, or remove the section.
3. **Services #3 bullets** (Effective Communication, Presentation Skills, Active Listening,
   Relationship Building). These are drafted from the description and need confirming.
4. **"What We Offer" descriptions**: the live site had headings only, so the one-line
   descriptions are new draft copy.
5. **Our Philosophy**: has no text on the live site. A visible placeholder is in place.
6. **Leadership**: roles, photos, bios.
7. **Stats**: is "100% client retention" accurate and backed up?
8. **Photo permissions**: some images show students (e.g. induction events). Confirm consent.
9. **Social media URLs**, if they want icons.

## Design (v2)
Photos come from the client's Drive folder "MindsEye Website 2026-Pics Final". Of the 50 files,
37 were unique, and 18 are used. The layout takes cues from the reference sites without
copying them:
- **Full-bleed photo hero** with a short headline and two buttons (FranklinCovey, BetterUp).
- **Stat strip** overlapping the hero. **Statement-then-detail** sections. A **numbered 01–04
  process** (frog, FranklinCovey).
- **Photo-led cards**, a warm sand background next to navy, and a closing banner with a photo
  behind it.
- **Contact page** (Skill Up Nation, Harvard Business Impact): short headline, contact-method
  cards, an enquiry form, a card per office with a map, and FAQs.

## Client logos
Logos are in `assets/images/clients/`. Official files from Wikimedia Commons: HDFC Bank, Wipro, Bajaj
(group logo), Godrej, Berger Paints, Tata and Infosys. `lupin.webp` was supplied by the project team.
To add or replace a logo, put `<name>.svg|png|webp|jpg` in that folder and reset Home.
A transparent SVG or PNG of Lupin would look cleaner than the current square image.
- These are trademarks. **MindsEye must confirm each company is a current client that's happy to be
  shown.** Also confirm which Bajaj company it is (Group, Auto or Finance).

## Blog
25 starter articles across 6 categories are created once when the theme is set up
(`inc/blog-posts.php`). They use the programme photos as covers.
- **Draft content.** It's general, practical advice with no client stories, statistics or quotes.
  MindsEye should review each article, add their own experience, and unpublish any they don't want.
- Articles whose address (slug) already exists are never overwritten.
  WordPress's sample "Hello world!" post is moved to the trash.

## Sharing it
`mindseye-theme.zip` is the installable theme. On any WordPress site, go to Appearance → Themes →
Add New → Upload Theme, then Activate. Pages, the menu and the front page are created automatically.

## Motion
`assets/js/motion.js` + `assets/css/motion.css` (no libraries, no 3D effects). Includes:
- Fade-up scroll reveals
- Stat counters
- Hero zoom and parallax
- Photo hover zoom on cards and in the gallery
- Header shrink on scroll, and a scroll progress bar

## Photos
All 38 different photos from the Drive folder are used:
- **Services → "Learning that happens outside the classroom"**: 4 activity themes × 3 photos (`act-*.jpg`).
  The activity names and descriptions are draft copy and need confirming.
- **About → "Moments From Our Programmes"**: 4 photos (`moment-*.jpg`). Two are older, low-resolution shots.
- **Home → gallery**: 12 photos (`g-*.jpg`).

Everything switches off for visitors with "reduce motion" enabled, and without JavaScript the
page is fully visible and static. To turn it all off, remove the two `mindseye-motion` lines in
`functions.php`.

## Contact form
Built into the theme (`inc/enquiry.php`), so no plugin is needed. Every submission is saved
under **wp-admin → Enquiries** and emailed to the admin address (Settings → General). Spam
protection: nonce, honeypot field, minimum fill time and per-IP rate limiting.
- Emails won't actually send from Playground or LocalWP. On real hosting, add an SMTP plugin.
- If page caching is enabled on the host, exclude `/contact/`, or the form's nonce will expire.

## Also confirm before launch
- **Photo consent** from the people shown, especially close-ups such as `participant-tent-smile.jpg`.
  `group-mindseye-banner.jpg` shows a second company's logo next to MindsEye. Confirm
  co-branding is OK.
- **Mock photos — replace before launch.** All are labelled "MOCK PHOTO" or are grey silhouettes,
  and all files start with `mock-` in `assets/images/`:
  - `mock-leader-1.svg`, `mock-leader-2.svg`: About → Leadership portraits (4:5, ~800×1000).
  - `mock-virtual-session.svg`: Home → Virtual Training card (4:3). Needs a real session photo.
  - `mock-avatar.svg`: Home → testimonial avatars (square, ~200×200).
  To swap one, drop the real photo in `assets/images/` and change the filename in the pattern.
- **Testimonials** (Home, "What Our Clients Say"): the section exists, but the quotes, names and
  roles are bracketed placeholders. Do not publish until they are replaced with 2–3 real,
  permission-cleared testimonials.
- **Leadership roles**: Anupma Khanna's role is "[Role to confirm]".
- **Hero label** "Learning & Development Partners since 2007" uses the founding year from the
  About page.

## Not built yet
- **Blog posts.** The Blogs page lists posts automatically. Write them in wp-admin → Posts.
- **Image optimisation.** Photos are JPEG at 900–1800px, 5.3 MB in total. On hosting, use an
  optimiser plugin to serve WebP.
- SEO plugin, analytics, cookie/privacy page (the form links to it automatically once set in
  Settings → Privacy).
