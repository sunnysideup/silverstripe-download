# Breaking changes: 5 -> main

Compared: `5` (a6179c6) -> `main` (f93ffba), generated 2026-12-07.

## Summary

`main` requires Silverstripe Framework 6.3.10+ and Admin 3, so the site must be on Silverstripe 6. `CachedDownload` also changes some method visibility and behaviour.

## Breaking changes

### PHP

- `Sunnysideup\Download\Model\CachedDownload::onBeforeWrite()` and `onBeforeDelete()` are now `protected` (were `public`).
  - Code that calls them from outside the class will fail.
  - Call `write()` or `delete()` instead. Subclasses must declare these methods `protected`.
- `CachedDownload`: the expiry check method that takes an optional `$path` now returns `false` (was `true`) when the file does not exist.
  - Callers and `onBeforeWrite()` logic that relied on a missing file counting as expired will behave differently.
  - A missing file is no longer treated as expired. Check `file_exists()` yourself if you need the old result. (The method name is not visible in the diff, which shows only the lines changed inside it.)
- `CachedDownload::getFilePath()` now returns `''` when `MyLink` contains `..` or a NUL byte.
  - Such links no longer resolve to a cache file path. Callers must handle an empty path.
- `CachedDownload::getCMSFields()`: the "Review current version" link is now attribute-escaped via `Convert::raw2att()`.
  - The rendered HTML for links containing special characters changes (minor).
- `CreateProtectedDownloadAsset::register_download_asset_from_local_path()` now uses `random_int()` for the temp file name.
  - Internal only; the temp file name pattern is unchanged.

### Composer

- `silverstripe/framework` raised from `^5.0` to `^6.3.10`. The site or module must be on Silverstripe 6, so check PHP requirements and the 6.x upgrade guide.
- `silverstripe/admin` raised from `^2.0` to `^3.0`.
- Removed the `require-dev` packages `sunnysideup/sswebpack_engine_only` and `silverleague/ideannotator`. Projects that relied on them through this module must require them directly.
