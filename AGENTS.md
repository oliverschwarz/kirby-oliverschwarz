# AGENTS.md

Rules for AI agents (and humans) working on this repository.

## What this repo is
- The theme of oliverschwarz.info: `assets/`, `site/blueprints/`, `site/snippets/`, `site/templates/`.
- Built on Kirby CMS (target: Kirby 6, PHP 8.3+).
- NOT in this repo (see `.gitignore`): `kirby/`, `index.php`, `content/`, `site/config/`,
  `site/accounts/`, `site/plugins/`, `site/cache/`, `site/sessions/`, `media/`.
  Never add these to Git: config and accounts contain secrets, content lives on the server.

## Working rules
- Ask before editing files, committing, tagging or pushing. Never push; pushing is done by Oliver.
- One logical change per commit. Stage specific files only, never `git add -A` / `git add .`.
- Commit messages: English, a complete sentence describing what changed and why
  (see `git log` for the style). Reference issues with "Fixes #n".
- Commits made by an agent end with a `Co-Authored-By:` trailer.

## Versioning and changelog
- Semantic Versioning (https://semver.org):
  - MAJOR: breaks compatibility (e.g. requires a new Kirby major, blueprint changes that
    don't work on the old version)
  - MINOR: new features (new templates, sections, functionality)
  - PATCH: fixes and small corrections
- Every change gets an entry under `## [Unreleased]` in `CHANGELOG.md`
  (format: https://keepachangelog.com — Added, Changed, Deprecated, Removed, Fixed, Security).
- A release = move `[Unreleased]` entries to a new version section with date,
  then an annotated tag `vX.Y.Z`.

## Third-party plugins
- Not committed. Each plugin used by the site is listed in `README.md`
  with name, link, version and install location (`site/plugins/`).

## Local testing
- Put the ignored parts (Kirby, content, config, accounts, plugins) next to the repo files.
- Start with `php -S localhost:8000 kirby/router.php` from the project root.
- Debug mode via `site/config/config.localhost.php` (`'debug' => true`), never in `config.php`.
- Kirby 6 is stricter with YAML: quote values starting with special characters,
  use `true`/`false` instead of `yes`/`no`.

## The live site
- The live server may contain changes that are not in Git yet. Before larger changes,
  compare with the live copy and bring `main` up to date first.
