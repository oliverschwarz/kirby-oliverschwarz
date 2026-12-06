# AGENTS.md

Rules for AI agents (and humans) working on this repository.

## What this repo is
- The theme of oliverschwarz.info: `assets/`, `site/blueprints/`, `site/snippets/`, `site/templates/`.
- Built on Kirby CMS (target: Kirby 6, PHP 8.3+).
- NOT in this repo (see `.gitignore`): `kirby/`, `index.php`, `content/`, `site/config/`,
  `site/accounts/`, `site/plugins/`, `site/cache/`, `site/sessions/`, `media/`.
  Never add these to Git: config and accounts contain secrets, content lives on the server.
- The repository is public. Never commit secrets, tracking codes or server configuration.
  The `.htaccess` file is maintained on the server only.

## Working rules
- Ask before editing files, committing or tagging.
- Never push unless Oliver explicitly asks for it in the current session. If pushing
  isn't possible from the agent's environment (e.g. no SSH access), give him the exact command instead.
- Only rewrite history (rebase, amend, drop) for commits that have not been pushed yet.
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
- The empty `## [Unreleased]` section always stays at the top of the changelog.

## Theme conventions
- Values that differ between environments (e.g. analytics codes) are config options read with
  `option('...')`, never hard-coded in templates. Document every option in the README.
- Reference assets with `url('assets/...')`, never with relative paths.
- Blueprints use Kirby 6 syntax: fields instead of sections (`pagelist`, `filelist`),
  `label` instead of `headline`, `filepicker`/`pagepicker`/`userpicker`, no `preset`.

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

## Deployment
- Deployment to the live server is done manually by Oliver.
- Only theme files go to the server (`assets/`, `site/blueprints/`, `site/snippets/`,
  `site/templates/`). Never upload README.md, CHANGELOG.md, AGENTS.md, CLAUDE.md, LICENSE
  or .gitignore to the web root.
- Before deploying, compare the repo with a copy of the live site and list only the files that differ.
- Major Kirby updates: full backup first, replace `kirby/` by uploading the new version under
  another name and renaming (never copy over the old folder), then empty `media/`,
  `site/sessions/` and `site/cache/`.
