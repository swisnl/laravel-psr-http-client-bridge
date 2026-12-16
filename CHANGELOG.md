# Changelog

All notable changes to `swisnl/laravel-psr-http-client-bridge` will be documented in this file.

Updates should follow the [Keep a CHANGELOG](https://keepachangelog.com/) principles.

## NEXT - YYYY-MM-DD

### Added
- Nothing

### Deprecated
- Nothing

### Fixed
- Nothing

### Removed
- Nothing

### Security
- Nothing

## [1.1.0] - 2026-12-16

### Added

* Added support for Guzzle 8 (requires Laravel 13.26 or newer, as older Laravel versions only allow Guzzle 7).
* Added support for PHP 8.5.

### Fixed

* `sendAsync()` and `requestAsync()` now resolve with a PSR-7 response instead of a Laravel response, and reject on failures (e.g. connection errors) instead of resolving with the exception.

### Removed

* Dropped Laravel 10 and 11 support.

## [1.0.0] - 2026-03-20

### Added

* Added support for Laravel 13.

### Removed

* Dropped PHP 8.1 support.

## [0.2.1] - 2025-02-24

### Added

* Added support for Laravel 12.

## [0.2.0] - 2024-03-28

### Added

* Added support for Laravel 11.
