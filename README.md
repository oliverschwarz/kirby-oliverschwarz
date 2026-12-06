# kirby-oliverschwarz

The theme of my personal website [oliverschwarz.info](https://oliverschwarz.info), built on the
CMS [Kirby](https://getkirby.com). It contains the templates, snippets, blueprints and assets
that turn a plain Kirby installation into my website.

The current version runs on Kirby 5. The move to Kirby 6 is planned for version 3.0.0.

## What's in this repo

- `assets/`: CSS, logos and favicon
- `site/blueprints/`: Panel blueprints
- `site/snippets/` and `site/templates/`: the frontend

Not in this repo (see `.gitignore`): Kirby itself (`kirby/`, `index.php`), the content,
the site config, the `.htaccess` file, user accounts, third-party plugins, cache, sessions and media.
The `.htaccess` file is maintained on the server only.

## Requirements

- [Kirby](https://getkirby.com) 5 and PHP 8.2 or newer
- Third-party plugins, installed in `site/plugins/`:
  - [bnomei/kirby3-feed](https://github.com/bnomei/kirby3-feed) (version 6.0.0) for the RSS feed

## Configuration

The theme reads these options from `site/config/config.php`:

| Option | Purpose |
|---|---|
| `pirsch.code` | Pirsch analytics code. The tracking script is only included when it is set. |

Set it in the live config only. For local development, switch it off in
`site/config/config.localhost.php`:

```php
'pirsch.code' => null,
```

## Local development

1. Copy the parts that are not in the repo into the project folder: `kirby/`, `index.php`,
   `content/`, `site/config/`, `site/accounts/` and `site/plugins/`.
2. Turn on debug mode in `site/config/config.localhost.php` (`'debug' => true`).
3. Start the PHP development server from the project root:

   ```bash
   php -S localhost:8000 kirby/router.php
   ```

## Versions

All changes are documented in the [changelog](CHANGELOG.md). The project follows
[Semantic Versioning](https://semver.org). The old v1 layout is still available in the
`v1.x` branch.

## Working on this repo

Rules for AI agents (and humans) are in [AGENTS.md](AGENTS.md).

## License

[MIT](LICENSE)
