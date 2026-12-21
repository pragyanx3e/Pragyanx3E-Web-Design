# Pragyanx3E-Web-Design
Creating website for Pragyanx3E Learning and Education Platform

This repository contains the PragyanX-3E WordPress theme (version 1.4.1).

## Validate and build

With PHP 8.4, Node.js 22 and PowerShell installed, run:

```powershell
./scripts/build.ps1
```

The script checks PHP and JavaScript syntax, theme versions, page templates
and local asset references. It creates `dist/pragyanx-3e-1.4.1.zip`, verifies
every archived file against its source, and writes a SHA-256 checksum file.
Pass `-Node 'path/to/node.exe'` if Node.js is not on PATH.
GitHub Actions runs the same checks on main and pull requests and publishes
the ZIP and checksum as a workflow artifact.

For a local preview using the existing PHP preview method, run
`php -S 127.0.0.1:8088` from this folder, then open
`http://127.0.0.1:8088/scripts/preview.php`. The preview uses WordPress
function stubs and sample content; it does not run WordPress or its database.

## Install or publish to WordPress

In WordPress Admin, open Appearance > Themes > Add New > Upload Theme,
upload the ZIP and activate it (or replace the existing theme). Activation
creates missing program pages, assigns the home page, rebuilds the theme's
navigation menu and seeds initial articles and notices. Back up the site
before updating. GitHub main updates do not deploy to WordPress automatically;
this repository has no hosting deployment configuration.

The contact page links to Google Forms, phone, email and WhatsApp. Blog
content uses the theme's 3E Articles and Notice Board post types. Drive
resource links are configurable under Appearance > Customize.

Live WordPress activation, database behavior, email delivery and browser
rendering require a WordPress test site; the packaging checks do not cover them.
