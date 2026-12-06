# Changelog

All notable changes to `mindtwo/laravel-monitoring` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## Unreleased

### Fixed

- Require `mindtwo/base-monitoring` as `^1.1` instead of `^1.0`. The `Reason` column added to
  `monitoring:collectors` in 1.1.0 needs the `Contracts\ExplainsSupport` interface, which first
  shipped in base 1.1.0. Under `^1.0` a resolution that pinned base to 1.0.0 left the column
  silently empty — `instanceof` against an undefined class returns `false` rather than failing —
  and static analysis could not see the interface at all.
- Unblock the advisory-affected Laravel 10 and 11 releases in the `Tests` matrix. Composer >= 2.10
  refuses to install packages with published advisories, and by now every 10.x and 11.x release
  carries some, so those legs failed in `composer update` before a single test ran. The allowance
  is scoped to those two legs; 12.x and 13.x stay blocked, so advisories in maintained branches
  still surface.

## 1.1.0 - 2026-12-06

### Added

- `monitoring:collectors` reports why an unsupported collector is unsupported: a `Reason` column
  fed by `Contracts\ExplainsSupport::unsupportedReason()`, and the message of an exception thrown
  out of `supported()` instead of a bare failure.

### Changed

- Allow `guzzlehttp/guzzle` 8 alongside 7 (`^7.4|^8.0`). The package never touches Guzzle
  directly — it sends snapshots through Laravel's HTTP client — so the Guzzle 7 cap only kept
  the package out of applications that already run Guzzle 8. The requirement stays declared
  because `illuminate/http` only started requiring Guzzle itself in 13.45.0, and
  `Illuminate\Http\Client` needs it at runtime on every supported Laravel version.
- Resolve `mindtwo/base-monitoring` from Packagist instead of the monorepo path repository,
  so a standalone install no longer depends on the sibling checkout.

## 1.0.0 - 2026-06-19

Initial release.

### Added

- Auto-discovered service provider wiring the full base-monitoring collector catalog through
  the container, configurable via `config/monitoring.php`.
- Laravel collectors: framework version (`laravel`), operational environment
  (`laravel_environment`: debug, maintenance mode, drivers, optimization caches) and the live
  database server version (`database`, replacing CLI client detection; MariaDB-behind-mysql
  aware).
- Scheduled push: `monitoring:push` registered on the scheduler (daily 03:00 default,
  `withoutOverlapping`, `onOneServer`, `runInBackground`), delivering signed snapshots through
  Laravel's HTTP client (`Http::fake()` compatible).
- Signed pull endpoint `GET /api/m2-monitoring` with HMAC verification, replay protection,
  per-IP rate limiting, optional IP/CIDR allow-list and short-lived snapshot caching.
- Artisan tooling: `monitoring:show [--json]`, `monitoring:push [--dry-run] [--compact]`,
  `monitoring:collectors`, plus `php artisan about` integration.
- `Monitoring` facade for registering collectors and lazy custom data at runtime.
- Full `.env` configuration surface (`MONITORING_*`) with secure defaults.
