# Contributing to Clevers Remote WordPress Agent

## Plugin Status

**Current Status:** Active — v1.0.1

**Purpose:** Connects a WordPress site to Clevers Remote for controlled remote operations and telemetry.

**Distribution:** Private distribution for managed environments (not WordPress.org).

## Plugin Structure

The plugin follows WordPress coding standards:

```
clevers-remote-wordpress/
├── clevers-remote.php          # Main plugin file
├── includes/                   # Plugin classes
│   ├── class-remote-admin.php  # Admin interface
│   ├── class-remote-client.php # API client
│   ├── class-remote-reporter.php # Telemetry reporter
│   └── class-remote-scheduler.php # Cron scheduler
├── readme.txt                  # WordPress.org-style readme
├── .distignore                 # Distribution exclusions
├── .gitattributes              # Git attributes
└── .gitignore                  # Git exclusions
```

## WordPress Standards

The plugin follows WordPress coding standards:

- **Main file:** `clevers-remote.php` with plugin headers
- **Text domain:** `clevers-remote`
- **Prefix:** `clevers_remote_` for functions, `CLEVERS_REMOTE_` for constants
- **ABSPATH check:** All files check for `ABSPATH` at the top
- **Nonce verification:** REST API uses permission callbacks
- **Data sanitization:** Input is sanitized before use
- **Output escaping:** Output is escaped before display

## Capabilities

The plugin has these capabilities (configurable in Settings > Clevers Remote):

- `remote_allow_read` — Read inventory and site data
- `remote_allow_plugin_toggle` — Activate/deactivate plugins
- `remote_allow_plugin_updates` — Update plugins
- `remote_allow_theme_updates` — Update themes
- `remote_allow_core_updates` — Update WordPress core
- `remote_allow_cron` — Run WordPress cron
- `remote_allow_report_actions` — Report actions to remote

## REST API

The plugin exposes one REST endpoint:

- `GET /wp-json/clevers-remote/v1/status` — Returns plugin status, capabilities, and remote state

## Commit Conventions

This repository uses [Conventional Commits](https://www.conventionalcommits.org/en/v1.0.0/) format.

### Format

```
<type>(<scope>): <description>
```

### Types

- `feat`: New feature
- `fix`: Bug fix
- `docs`: Documentation changes
- `chore`: Maintenance tasks
- `refactor`: Code restructuring

### Examples

```
feat: add command audit logging
fix: correct heartbeat scheduling
docs: update readme with capabilities
chore: update dependencies
```

## Development

### Local Setup

1. Clone the repo
2. Copy to `wp-content/plugins/clevers-remote`
3. Activate in WordPress admin
4. Configure in Settings > Clevers Remote

### Testing

- Manual testing in WordPress environment
- Check REST API: `curl -X GET /wp-json/clevers-remote/v1/status`
- Verify admin pages load correctly
- Check cron jobs are scheduled

### PHP versions and `config.platform`

The plugin supports PHP 7.4 to 8.5 (`Requires PHP: 7.4` in `readme.txt`, the same range as the CI matrix).

`composer.json` pins `config.platform.php` to `7.4.0` on purpose. Composer resolves dependencies as if it ran on PHP 7.4.0, whichever PHP version runs `composer update`, and the lock records that platform. `composer install` then checks the lock against the recorded platform, not against the PHP version running it. The committed `composer.lock` therefore installs on every supported version, 8.4 and 8.5 included.

A green `composer install` on PHP 8.4 or 8.5 does not show that the locked dependencies run there, because the check used the recorded platform (7.4.0). The CI matrix does not show it either: its jobs run PHPUnit as a tool (`tools: phpunit:^9.6`) and never install the lock. To test the locked dependencies on another PHP version, run `composer install` and then `vendor/bin/phpunit` with that PHP.

Keep the pin in place. Without it, a `composer update` on PHP 8.5 locks `doctrine/instantiator` 2.2.0, which requires `php ^8.4`, and the lock stops installing on PHP 7.4 to 8.3.

If the minimum PHP version of the plugin changes, update `Requires PHP` in `readme.txt`, the CI matrix in `.github/workflows/ci.yml` and this pin together. Update the `Requires PHP` header in `clevers-remote.php` and `require.php` in `composer.json` as well, if they are declared.

## Security

- **Never commit API keys** — Use WordPress options
- **Nonce verification** — All forms use nonces
- **Permission checks** — All actions check capabilities
- **Input sanitization** — All input is sanitized
- **Output escaping** — All output is escaped

## Release

Cada release se publica con un tag `vX.Y.Z` que apunta al commit publicado. El
`Stable tag` de `readme.txt`, la cabecera `Version` del plugin y la constante
`CLEVERS_REMOTE_VERSION` deben decir lo mismo: `tests/VersionConsistencyTest.php`
falla si se desincronizan.

```bash
# 1. Subir la version en los tres lugares y agregar la entrada al changelog.
# 2. Commit y merge a main.
git checkout main && git pull
# 3. Tag anotado sobre el commit publicado.
git tag -a v1.0.1 -m "Clevers Remote Agent 1.0.1"
git push origin v1.0.1
```

Los tags existentes son `v1.0.0` (release inicial).

## Changelog

### 1.0.1
- `remote_allow_cron` deja de venir activo por defecto: ejecuta `wp_cron()` desde el backend
- CI valida `composer.json`/lock y audita dependencias; matriz PHP 7.4 a 8.5
- Test que exige que la version del plugin, la constante y el `Stable tag` coincidan

### 1.0.0
- Initial release
- Remote status, registration, heartbeat, polling, and command audit flows
- Separate from monitoring-only agent
