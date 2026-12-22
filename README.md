# PragyanX-3E Website

A classic WordPress theme for the PragyanX-3E education platform: **Explore** school foundations, **Evolve** academic mastery, and **Excel** professional skills. The website presents programs, learning resources, articles, announcements, and enquiry/admission links.

| Item | Implementation |
| --- | --- |
| Repository | [pragyanx3e/Pragyanx3E-Web-Design](https://github.com/pragyanx3e/Pragyanx3E-Web-Design) |
| Theme version | `1.4.1`, defined in `style.css` and `functions.php` |
| Active development | `PX-3E_V2` |
| Reviewed releases | `main` |
| Additional branch | `PX-3E_V1` |
| Runtime | WordPress, PHP, and the WordPress database |
| Frontend | PHP templates, CSS, vanilla JavaScript |
| Delivery | Installable theme ZIP uploaded through WordPress Admin |

V2 is a branch name; it does not automatically change the installed theme version. GitHub publication and live WordPress activation are separate operations. This repository has no automatic deployment configuration for a WordPress host.

## Contents

- [Website design and page map](#website-design-and-page-map)
- [Architecture](#architecture)
- [Website and content flows](#website-and-content-flows)
- [Local setup and preview](#local-setup-and-preview)
- [Validation and packaging](#validation-and-packaging)
- [WordPress installation and activation](#wordpress-installation-and-activation)
- [Live deployment and rollback](#live-deployment-and-rollback)
- [Content management and customization](#content-management-and-customization)
- [Branch and release workflow](#branch-and-release-workflow)
- [Troubleshooting](#troubleshooting)

## Website design and page map

### Visual system

The base design lives in [theme.css](theme.css), with the shared presentation refinements in [assets/premium.css](assets/premium.css): blue navigation blending into sidebar copper-orange toward the right, a blue-to-copper sidebar, a blended blue/copper/gold footer, shaded content, compact cards, and heritage-inspired geometric details. Header content, hero rows, sections, and footer content share a centered layout capped at `1440px`; hero copy is capped at `680px`, with centered headings, descriptions, and actions. Desktop heroes place the original banner in the left half of that content area and the complete text and information tabs in the right half. A contrasting blue-to-warm-gold backdrop frames the artwork and text. On smaller screens they stack for readability. Every banner uses the same top alignment and frame height at each breakpoint: 488px at 921–1023px, 464px at 1024–1199px, and 420px above that. Mobile frames use `clamp(160px, 48vw, 340px)`. The complete original artwork is centered and contained without cropping or distortion; text length and tab changes do not move or resize the artwork.

| Element | Design and behavior |
| --- | --- |
| Colors | Blue `#0B5FFF`, navy `#05142D`, gold `#D4A017`, orange `#FF7A00` |
| Fonts | Sora headings, Inter body text, Rajdhani buttons; loaded from Google Fonts |
| Layout | Centered content capped at 1440px, compact spacing, fixed blue navigation, blended blue/copper icon sidebar |
| Navigation | Compact 44px sidebar above `920px` (160px expanded, left-aligned labels); right-aligned desktop links and a complete menu drawer below `1400px` |
| Inner-page hero | Half-width desktop banner alongside breadcrumb, kicker, heading, optional description |
| Footer | Reversed gold/copper/blue shading with four compact groups: Contact Us, Follow Us, Stay Connected, Visit & Demo; columns reflow on smaller screens |
| Floating actions | Demo link and button-driven PragyanX Assistant |
| Interactions | Reveal animations, hero particles, optional counters, tab panels, soft click sounds |
| Accessibility features | Focus outlines, navigation labels, expanded/selected states, reduced-motion handling |

Sidebar expansion is stored in browser local storage under `pxSidenavExpanded`. The assistant displays predefined replies from JavaScript; it has no model API, free-text conversation service, or server-side chat history. Accessibility and visual behavior require browser checks in addition to the build.

Page sections and major content panels have explicit 2px slate-grey borders. Adjacent sections share one separator. Footer groups use grey dividers, distribute the existing links into shorter columns, and preserve every contact/social destination, the website link, QR image, and demo action. The header is 56px high on desktop and 58px on smaller screens, with a continuous gold/blue accent line and compact right-aligned links sized to fit their labels. The Blog notice grid fills available space when fewer notices are present.

Floating actions rise above the visible footer within the available viewport height. The assistant panel remains below the header, supports Escape to close, and returns focus to its toggle when closed from inside the panel.

The polished finish adds saturated blue/orange/gold gradients, inset highlights, raised card edges, glossy buttons, and a slow banner sparkle. Desktop hero cards have equal widths and heights; mobile cards stack and let text grow naturally. Decorative sparkle layers do not intercept clicks or alter the original banner image. Custom vector icons in `assets/demo-launch.svg` and `assets/px-assistant.svg` remain sharp at any display scale. Fine-pointer hover adds a small perspective lift; reduced-motion preferences disable sparkle and added movement. Original raster images retain their source resolution.

The header logo and name share a compact navy badge with a gold rim and a blue-to-gold accent line. Header, footer and sidebar use deeper navy tones while retaining warm gold/orange highlights. Twenty small blue, orange and gold dots drift through the banner's empty upper/lower areas and side edges, with varied sizes, speeds and phases. Mobile screens show fourteen dots. They are decorative, ignore pointer input, and remain static with reduced motion enabled.

Motion includes a slow decorative light drift, a rotating geometric seal in the hero, subtle card hover elevation, a button highlight on hover/focus, and a brief information-panel entrance. The reduced-motion preference disables the added ambient, seal, and panel animations and hover movement. The original line-art ornament is [assets/heritage-seal.svg](assets/heritage-seal.svg), reused on navigation, footer, and section surfaces. Encouraging messages are static, page-specific text in `inc-page-guide.php`.

Each of the ten pages includes three compact information tabs from [inc-page-guide.php](inc-page-guide.php). Each tab contains three short guidance items relevant to that page. Tabs support mouse/touch selection, Left/Right arrows, Home, and End; only the selected panel is shown. This guidance supplements the original page content without replacing it or introducing unconfirmed fees, dates, or service availability.

Information-panel headings and tab labels use uppercase Sora typography. The three tabs consistently use blue, gold and orange finishes, with a stronger selected fill, underline, bold label and inset keyboard-focus outline. Warm tabs retain dark text for readability; the selected blue tab uses white text.

Content-card labels and headings use the same blue/gold/orange sequence: Mission/Vision/Promise, subject cards, benefits, AI tools and other shared card groups. Compact tinted badges have matching borders, dark readable text and uppercase Sora lettering. Section kickers cycle through the palette; program hero kickers and skill chips retain their existing stage colors.

### Pages and routes

The theme creates ten pages. Home is assigned as the static front page at `/`. Routes below assume pretty permalinks are enabled.

| Route | Template | Purpose |
| --- | --- | --- |
| `/` (page slug `home`) | [page-home.php](page-home.php) | Brand hero, mission/vision/promise, programs, benefits, innovation areas |
| `/about/` | [page-about.php](page-about.php) | Organization vision, mission, heritage, and commitment |
| `/explore/` | [page-explore.php](page-explore.php) | Foundation learning, Classes 8–10 |
| `/evolve/` | [page-evolve.php](page-evolve.php) | Classes 11–12, Boards, JEE, NEET, KCET |
| `/excel/` | [page-excel.php](page-excel.php) | Engineering, coding, AI, professional skills |
| `/ai-lab/` | [page-ai-lab.php](page-ai-lab.php) | Descriptive AI tool cards and learning approach |
| `/resources/` | [page-resources.php](page-resources.php) | Explore/Evolve/Excel Google Drive folders |
| `/forms/` | [page-forms.php](page-forms.php) | Enquiry and Admission tabs opening Google Forms |
| `/blog/` | [page-blog.php](page-blog.php) | Three stream sections and organization notices |
| `/contact/` | [page-contact.php](page-contact.php) | Phone, email, WhatsApp, enquiry/demo links, map |

The AI Lab is presentation content: the tutor, quiz generator, notes generator, planner, coding assistant, and feedback services described on the page are not connected services in this repository. There is no implemented student portal, learning management backend, payment flow, or student account dashboard.

## Architecture

### Request and rendering model

```mermaid
flowchart TD
    Browser[Visitor browser] --> WP[WordPress routing and template selection]
    WP --> Setup[functions.php: hooks, assets, content types, settings]
    WP --> Template[Page, single, home, or index template]
    Template --> Shared[Header, page hero, footer]
    Template <--> DB[(WordPress database)]
    Shared --> HTML[Rendered HTML]
    HTML --> Browser
    Setup --> Assets[CSS and site.js]
    Assets --> Browser
    Browser --> External[Forms, Drive, Maps, contact and social destinations]
```

WordPress provides routing, authentication, administration, content storage, and mail facilities. The theme requires a PHP-capable WordPress host with its database configured; a static file host alone cannot execute it. `functions.php` enqueues Google Fonts, then `theme.css`, `style.css`, and `assets/premium.css`, and loads `assets/site.js` in the footer. The presentation stylesheet and script use their file modification time as the cache version. Asset and home URLs are exposed to JavaScript through `PRAGYANX`.

### Repository layout

```text
.
├── functions.php                  Hooks, activation, content types, settings, contact handler
├── header.php                     Document head, top navigation, desktop sidebar
├── footer.php                     Contact/social footer, demo link, assistant markup
├── inc-page-hero.php               Shared inner-page banner and heading
├── inc-page-guide.php              Page-specific learning and next-step information tabs
├── page-*.php                     Ten purpose-built page templates
├── page.php                       Generic page content fallback
├── single.php                     Individual post/article/notice rendering
├── home.php                       Native WordPress posts index
├── index.php                      General fallback and archive/category rendering
├── style.css                      WordPress theme metadata and version
├── theme.css                      Design system and responsive styles
├── assets/                        Images, icons, QR image, site.js
├── scripts/preview.php            Local preview with WordPress function stubs
├── scripts/build.ps1              Validation, packaging, checksum generation
├── .github/workflows/build.yml    CI validation and artifact upload
├── README.txt                     Installation notes included in the theme ZIP
└── dist/                          Generated ZIP/checksum; ignored by Git
```

### Content and settings

| Data | Storage and use |
| --- | --- |
| Pages | WordPress `page` records; newly created pages get `_wp_page_template` metadata |
| 3E Articles | Custom post type `px_article`, rewrite slug `articles` |
| 3E Streams | Hierarchical taxonomy `px_stream`, terms Explore/Evolve/Excel, rewrite slug `stream` |
| Notice Board | Custom post type `px_notice`, rewrite slug `notices` |
| Resource links | Theme mods `pragyanx_explore_drive`, `pragyanx_evolve_drive`, `pragyanx_excel_drive` |
| Sample-content marker | Option `pragyanx_content_seeded` prevents repeated seeding |
| Structural upgrade marker | Option `pragyanx_content_version`, compared with `PRAGYANX_VER` |
| Front page | Options `show_on_front` and `page_on_front` |
| Navigation locations | Theme mod `nav_menu_locations`, locations `primary` and `side` |

Articles and notices support title, editor content, excerpt, thumbnail, and author, and enable WordPress REST support. Content types are registered by the theme itself, so switching themes requires planning for continued access to that content.

## Website and content flows

```mermaid
flowchart LR
    Home[Home] --> Programs[Explore / Evolve / Excel]
    Programs --> Contact[Contact or Free Demo]
    Contact --> Enquiry[Google Enquiry Form]
    Home --> Forms[Forms]
    Forms --> Enquiry
    Forms --> Admission[Google Admission Form]
    Home --> Resources[Resources]
    Resources --> Drive[Stream Google Drive folder]
    Home --> Blog[Blog hub]
    Blog --> Detail[Article or notice detail]
    Admin[WordPress administrator] --> Publish[Publish articles, assign streams, publish notices]
    Publish --> Blog
```

### Enquiry, admission, and resources

The Home hero leads to Contact. Navigation, footer, floating demo, Forms, and Contact provide enquiry/demo links. The Forms page switches between Enquiry and Admission panels, each opening its own Google Form in a new tab. Submissions are stored through Google Forms; these links do not create WordPress admission records. Phone, email, and WhatsApp links launch the relevant external service. The map currently points to Bengaluru, India; verify the intended location before launch.

Resources opens the configured Drive folder for the selected stream. Folder content and permissions are maintained in Google Drive; the theme does not synchronize files or grant access.

### Articles and announcements

Administrators publish **3E Articles** and assign **3E Streams**. The Blog hub queries up to three articles per stream and six notices. Titles open WordPress detail pages. Native posts have a separate `home.php` listing with category filtering and pagination; the custom Blog hub uses articles and notices instead.

### Authentication and existing contact handler

The `wp_authenticate_user` filter in `functions.php` permits sign-in only for the `administrator` role. Review this behavior before activating on a site with editors, instructors, subscribers, or student accounts. The two-factor dashboard notice is advisory; the theme does not implement or enforce two-factor authentication.

A separate `admin-post.php` action, `px_contact`, is registered for signed-in and anonymous visitors. It checks the `px_contact` nonce, honeypot, required name/phone, and optional email, then calls `wp_mail()` to the WordPress admin email and redirects to `/contact/?px=sent` or `?px=error`. The current Contact template renders external links rather than this form and does not display these status messages. Mail delivery and this handler need a real WordPress environment and a form integration to test.

## Local setup and preview

### Requirements

- Git and repository access.
- PHP CLI; CI uses PHP `8.4`.
- Node.js; CI uses Node.js `22` for JavaScript syntax checking.
- PowerShell with .NET ZIP support; CI uses `windows-latest` and `pwsh`.
- A WordPress staging site for activation, database, authentication, and integration validation.

Theme metadata declares WordPress `5.8` minimum, PHP `7.4` minimum, and `Tested up to: 6.6`. These are metadata values, not proof of testing on the intended host. Validate the actual WordPress/PHP combination on staging; CI currently checks PHP 8.4.

From the repository root:

```powershell
git switch PX-3E_V2
php -S 127.0.0.1:8088
```

Open `http://127.0.0.1:8088/scripts/preview.php`. Follow navigation links or use `?page=about`, `?page=forms`, and the other page slugs. Stop the server with `Ctrl+C` in its terminal.

The preview substitutes WordPress functions and loads templates directly. It does not load `functions.php`, run activation hooks, authenticate users, connect a database, or query real articles. Placeholders and default resource URLs can render even if real WordPress configuration is incorrect. Keep the preview server local and deploy the generated theme ZIP to production.

## Validation and packaging

### Build commands

```powershell
./scripts/build.ps1
```

If Node.js is not on PATH:

```powershell
./scripts/build.ps1 -Node 'C:\path\to\node.exe'
```

If Windows execution policy blocks the script, this process-only invocation can be used where permitted by your environment:

```powershell
powershell.exe -NoProfile -ExecutionPolicy Bypass -File .\scripts\build.ps1
```

### What the build validates

1. Lints all root PHP templates using `php -l` (currently 19 files).
2. Checks `assets/site.js` syntax using `node --check`.
3. Renders ten page previews through PHP CLI, failing on process errors, recognized PHP diagnostics, or missing `<h1`/closing HTML markers.
4. Compares the version in `style.css` with `PRAGYANX_VER`.
5. Checks template filenames referenced in the page-creation map.
6. Checks matching literal PNG/SVG/JavaScript asset references in root PHP files. This limited pattern check is not a complete link or CSS audit.
7. Packages root PHP files, `style.css`, `theme.css`, `README.txt`, and `assets/` under one `pragyanx-3e/` directory.
8. Reopens the ZIP, checks its file count, and compares every entry's SHA-256 digest against its source.
9. Writes a SHA-256 checksum for the completed ZIP.

Outputs for version 1.4.1:

```text
dist/pragyanx-3e-1.4.1.zip
dist/pragyanx-3e-1.4.1.zip.sha256
```

The package excludes development scripts, `.git`, GitHub workflows, and `README.md`. Upload the generated theme ZIP rather than GitHub's automatically generated source archive. `dist/` is ignored by Git.

To verify a downloaded ZIP with its matching checksum file:

```powershell
$zipPath = '.\dist\pragyanx-3e-1.4.1.zip'
$expected = ((Get-Content "$zipPath.sha256" -Raw).Trim() -split '\s+')[0]
$actual = (Get-FileHash $zipPath -Algorithm SHA256).Hash
if ($actual -ine $expected) { throw 'ZIP checksum mismatch' }
```

### GitHub Actions and coverage limits

[build.yml](.github/workflows/build.yml) runs on pushes to `main`, pull requests, and manual dispatch. It installs PHP 8.4 and Node.js 22, runs the build script, and uploads `dist/*` as the `pragyanx-3e-theme` artifact. A direct V2 push does not trigger it by itself; open a pull request or dispatch the workflow manually. The workflow does not create a GitHub release or activate WordPress.

The checks establish syntax, basic preview rendering, and package integrity. They do not prove visual correctness, accessibility compliance, database behavior, host compatibility, external account permissions, successful form submissions, mail delivery, or production availability.

## WordPress installation and activation

### Installation procedure

1. Start on staging. Back up files and database, including the existing theme, homepage settings, menu locations, and customizations.
2. Sign in to the intended WordPress Admin with permission to install/activate themes. Review the administrator-only sign-in behavior before activation.
3. Open **Appearance > Themes > Add New > Upload Theme**.
4. Upload `pragyanx-3e-1.4.1.zip` and select **Install Now**. For an update, review the replacement screen and replace the existing version.
5. Activate **PragyanX-3E** if needed. Its directory should be `wp-content/themes/pragyanx-3e/`.
6. Check **Settings > Reading**: set a static homepage to **Home**. Leave **Posts page** unassigned to keep `/blog/` as the custom Blog hub; assigning Blog as the posts page switches it to WordPress's native posts index.
7. Save **Settings > Permalinks** once if page/article URLs return 404.
8. Complete staging validation before repeating the installation on live.

### Activation and upgrade behavior

`after_switch_theme` runs `pragyanx_create_pages()`. On `init`, `pragyanx_upgrade_content()` also runs this setup when `pragyanx_content_version` differs from `PRAGYANX_VER`, then stores the version. Replacing an already-active theme with a different version can therefore trigger setup on the next request without reactivation.

Setup registers the content types and taxonomy, then:

- Reuses pages found by slug and creates missing pages as published records. Only newly created pages receive template metadata from this routine; inspect existing pages manually.
- Sets Home as the static front page when its ID is available.
- Creates/reuses **PragyanX Primary**, deletes its existing menu items, rebuilds them, and assigns `primary` and `side` menu locations.
- Seeds stream terms, three sample articles, and a welcome notice unless `pragyanx_content_seeded` is set.
- Flushes WordPress rewrite rules.

The visible top menu and sidebar are defined by `$px_nav` in `header.php`; editing WordPress menu items alone does not change those links. Preserve custom menu entries before activation/upgrades. Existing pages named `success` are preserved by this version.

### Staging acceptance checklist

- [ ] All ten pages are published and use the intended templates.
- [ ] Home renders at `/`; Blog shows streams/notices rather than native posts.
- [ ] Homepage settings, menu locations, and existing content are reviewed after setup.
- [ ] A real published article assigned to each stream appears correctly and opens its detail page.
- [ ] A real published notice appears and opens its detail page.
- [ ] Drive links and permissions work for intended visitors/accounts.
- [ ] Enquiry and Admission open distinct, correct Google Forms; authorized test submissions reach the owner's response store.
- [ ] Phone, email, WhatsApp, demo, social, QR, and map destinations are correct.
- [ ] Administrator access works and the impact on other user roles is understood.
- [ ] Server logs show no theme-related PHP errors during activation and browsing.

## Live deployment and rollback

### Release and live deployment

1. Complete V2 work, run local validation, and review a pull request into `main`.
2. Require successful CI for the exact release commit and perform staging acceptance on its package.
3. For theme code changes, update both version declarations together, rebuild, and create a new release tag. Keep prior tags/releases intact. A README-only change does not require a theme version bump.
4. Publish the generated ZIP and matching checksum to [GitHub Releases](https://github.com/pragyanx3e/Pragyanx3E-Web-Design/releases). Release publication is separate from CI artifact upload.
5. Record the commit, tag, checksum, target WordPress site, and backup location. Take a fresh live files/database backup.
6. Upload/install or replace the ZIP in the intended live WordPress Admin using the procedure above. Check Home, Blog, menus, and resource settings after any structural upgrade.
7. Clear applicable WordPress, host, CDN, and browser caches; browse while signed out and on mobile.
8. Complete live validation and record the result. A Git push, GitHub release, or ZIP upload alone does not establish that the theme is active and working live.

### Live validation checklist

- [ ] HTTPS homepage, all page routes, and representative article/notice URLs load successfully.
- [ ] CSS, JavaScript, images, icons, and fonts load without relevant console/network errors.
- [ ] Desktop sidebar expands/collapses and remembers its setting.
- [ ] Mobile menu opens/closes, including Escape and outside clicks.
- [ ] Enquiry/Admission tabs and assistant reply buttons work correctly.
- [ ] Layout works at narrow mobile widths (for example 360–390px), tablet widths, and desktop widths, including either side of the 920px navigation breakpoint.
- [ ] Keyboard navigation, focus, contrast, reduced-motion behavior, and content visibility have been reviewed.
- [ ] Forms, Drive, map, and contact actions work with intended visitor permissions.
- [ ] Real article/notice content is correct; sample seed content is not unintentionally presented as an actual announcement.
- [ ] Administrator access, logs, and cache freshness have been checked after deployment.

### Rollback

Reinstall the previous verified theme ZIP through WordPress Admin, or restore its theme directory through the host's file manager/SFTP. If Admin is unavailable, use the host's recovery facilities or an authorized method to switch to a known working installed theme.

Restoring theme files alone does not restore homepage options, menus, created pages, or seeded content. Restore database/settings from the matching backup when those changes must also be reverted. An older version can rerun structural setup when it differs from the stored version marker, so verify configuration after rollback. Clear caches and repeat essential page and administrator-access checks.

## Content management and customization

| Change | Location |
| --- | --- |
| Marketing layouts and program text | Matching `page-*.php`; these layouts mostly do not render the Pages editor's body content |
| Generic page body | WordPress Pages editor, rendered through `page.php` when applicable |
| Articles and stream assignment | WordPress **3E Articles** and **3E Streams** |
| Announcements | WordPress **Notice Board** |
| Drive folders | **Appearance > Customize > Resource Drive Links** |
| Forms/demo links | `page-forms.php`; matching enquiry/demo links in `header.php`, `footer.php`, `page-contact.php` |
| Contact/social/map details | `footer.php` and `page-contact.php` |
| Visible navigation | `$px_nav` in `header.php` |
| Colors/layout | Base styles in `theme.css`; shared banner, navigation, tabs, and spacing refinements in `assets/premium.css` |
| Logos, banners, icons | `assets/`; preserve filenames or update all references |
| Assistant replies/interactions | `assets/site.js`; markup in `footer.php` |
| Page-specific information tabs | Guidance data and markup in `inc-page-guide.php`; behavior in `assets/site.js` |
| Theme and asset-cache version | `style.css` header and `PRAGYANX_VER` in `functions.php` |

Google Fonts, Forms, Drive, Maps, and contact/social destinations are external dependencies. Configure their accounts and sharing separately. The theme has no bundled analytics service or API credentials. Keep credentials, tokens, backups, and database exports out of the repository.

## Branch and release workflow

Use `PX-3E_V2` for development and `main` for reviewed releases. Update `PX-3E_V1` only when that synchronization is intended. To bring main into V2, start with a clean working tree:

```powershell
git fetch origin
git switch PX-3E_V2
git merge --ff-only origin/PX-3E_V2
git merge origin/main
# Resolve conflicts, inspect the result, and run relevant validation.
git push origin PX-3E_V2
```

Stop if any command fails and resolve it before continuing. The fast-forward check preserves local branch work; merging main explicitly preserves V2 commits. Do not force-push to synchronize branches.

Commit on V2 and open a pull request to `main`. After review, successful CI, and merge, release/deploy the intended main commit. A new V2 commit naturally differs from main until the next reviewed merge; ongoing automatic branch synchronization is not configured.

## Troubleshooting

| Symptom | Check and resolution |
| --- | --- |
| WordPress reports missing stylesheet | Use the generated ZIP containing `pragyanx-3e/style.css`, without an extra repository/archive directory above it. |
| Update changes homepage/menu | Activation/upgrade resets Home and rebuilds the theme menu; compare with saved settings and restore intended customizations. |
| Blog shows native posts | Leave WordPress Posts page unassigned to use the custom Blog hub. |
| Existing page uses wrong layout | Check slug/template; setup reuses existing pages without reassigning template metadata. |
| Page/article/notice 404 | Check publication status and save Permalinks to refresh rewrite rules. |
| Editor/student cannot sign in | The theme currently allows only the administrator role through its authentication filter. |
| Drive requests access | Review the URL and sharing settings with the folder owner. |
| Old styling after replacement | Check both version declarations, loaded asset URLs, and relevant caches. |
| AI cards/assistant do not execute AI tasks | They are descriptive cards and predefined replies; no model service is connected. |
| Preview works but WordPress fails | Check real hooks, database content, plugins, user roles, and server logs; stubs do not cover these. |
| Build cannot find PHP/Node | Add the runtime to PATH or pass the Node executable with `-Node`. |
| Git push returns 403 | Check the remote and authenticated GitHub account's write access. WordPress Admin requires separate access. |

Theme metadata declares GNU GPL v2 or later; see its license URI in `style.css`.
