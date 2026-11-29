# Changelog

## [Unreleased] — from 25c7da8 to a6179c6 (2026-11-29)

### Added
- Download controllers can now opt in to browser/CDN caching by overriding `getCacheMaxAgeInSeconds()`. When it returns more than 0, the response is served with public cache headers for that long. The default is 0, which keeps the previous "never cache" behaviour.
- The Downloads admin list now shows a "Size of File" column.

### Changed
- The default cache lifetime for a cached download is now 10 minutes (was 60), so downloads refresh more often.
- The `CachedDownload` model moved to the `Sunnysideup\Download\Model` namespace (previously `Sunnysideup\Download\Control\Model`).
- On flush, cached downloads are now also deleted when they have expired, not just those marked "delete on flush". The previous guard that skipped this during `dev/build` or when there was no current controller was removed.
- An expired-file check now treats a missing file as expired.
- `CachedDownload::inst()` truncates the link to 255 characters before lookup and storage, so long links no longer create a new record on every request.
- The dev dependency `sunnysideup/sswebpack_engine_only` now points to `5.x-dev` instead of `dev-master`.
- Code tidy-up (PSR-4 and lint fixes, unused imports removed, docblocks cleaned) with no behavioural effect.

### Deprecated
- Nothing.

### Removed
- The misspelled `IsExperiredFile()` method was removed (see Fixed). `IsExperired()` is still present.

### Fixed
- Corrected the spelling of `IsExperiredFile()` to `IsExpiredFile()`.
- Fixed the casting config for the expired flag (`IsExpired.Nice` became `IsExpired`) and registered `SizeOfFile`.
- Fetching a download that has no controlled-access file no longer errors or wrongly deletes the cached file because of a filename mismatch against a non-existent protected file.

### ⚠️ Review carefully
- **Renamed or moved public API**: the `CachedDownload` class namespace changed and `IsExperiredFile()` was renamed to `IsExpiredFile()`. Any project code, config or YAML referencing the old class name or method will break. Existing `CachedDownload` records in the database may also reference the old class name, so run `dev/build` and check for stored class names.
- **Data deletion on flush**: flush now runs during `dev/build` and deletes any `CachedDownload` whose file is missing or expired. This includes records whose file no longer exists on disk. Because a missing file counts as expired, saving a record can also archive its controlled-access (protected) file. Verify this on staging.
- **Caching and access control**: if a subclass enables `getCacheMaxAgeInSeconds()`, responses become publicly cacheable. Don't enable it for downloads that need access control.
- **Dependencies/config**: the dev dependency constraint changed to `5.x-dev`. Check it resolves in your environment.
