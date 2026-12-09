=== Clevers Remote Agent ===
Contributors: clevers
Tags: remote-management, maintenance, wordpress, operations
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.0.1
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Short Description: Connects a WordPress site to Clevers Remote for controlled remote operations and telemetry.

== Description ==
Clevers Remote Agent is the operations-focused variant of the Clevers site agent line.

It can register a site with a remote backend, send heartbeat and telemetry data, poll for commands, and execute allowed maintenance actions such as reading inventory, running cron, or applying updates depending on the local policy.

This plugin is intended for managed environments and private distribution, not for WordPress.org-style monitoring-only use cases.

== Default remote policy ==
* `remote_allow_read` is **enabled by default**. It only lets the configured backend read site status and plugin/theme inventory (`ping`, `get_snapshot`, `list_plugins`, `list_themes`); it does not modify the site. Disable it in Settings > Clevers Remote if the backend must not run read commands.
* `remote_allow_cron` is **disabled by default** because `run_due_cron` executes `wp_cron()` and can trigger actions with side effects. Enable it in Settings > Clevers Remote only when the backend needs remote cron execution.

These defaults apply to new installations and to options that have never been saved. Explicitly saved policy values are preserved.

== Installation ==
1. Copy the `clevers-remote` folder into `wp-content/plugins/`.
2. Activate the plugin from the Plugins screen.
3. Go to Settings > Clevers Remote and configure the Agent Key, Endpoint URL, interval, and allowed capabilities.

== Frequently Asked Questions ==
= What can the agent do? =
It can report telemetry, register the site, send heartbeats, poll remote commands, and execute only the capabilities allowed in local settings.

= Is every remote action enabled by default? =
No. Sensitive actions should remain disabled unless your backend needs them and you are auditing command execution. Read commands are enabled by default; remote cron and all update/plugin-toggle commands are disabled by default.

== Upgrade Notice ==
= 1.0.1 =
`remote_allow_cron` is now disabled by default. When upgrading from 1.0.0, sites that never saved this option must explicitly enable **Permitir ejecutar cron remoto** in Settings > Clevers Remote if they still need `run_due_cron`. Sites that already saved `remote_allow_cron = true` keep that value. `remote_allow_read` remains enabled by default and requires no migration.

== Changelog ==
= 1.0.1 =
* Seguridad: `remote_allow_cron` deja de venir activo por defecto (ejecuta `wp_cron()` desde el backend). Se habilita en Settings cuando el backend lo usa.
* CI: `composer validate --strict` y `composer audit --locked`; matriz PHP 7.4 a 8.5.
* Un test verifica que la Version del plugin, la constante y el `Stable tag` coincidan.

= 1.0.0 =
* Initial split of the remote-management plugin from the monitoring-only agent.
* Added separate remote status, registration, heartbeat, polling, and command audit flows.
