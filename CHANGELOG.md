# Changelog

All notable changes to `nedarta/yii2-translated-behavior` are documented in this file.

## 1.4.1 - 2026-12-04

### Fixed

- `TranslatedTrait::isAttributeChanged()` no longer passes `null` to the translation model when the
  checked attribute is not translated. PHP 8.5 deprecates `null` array offsets and the previous
  delegation triggered that deprecation for ordinary owner attributes.

## 1.4.0 - 2026-12-04

The first stable release of the `nedarta` fork. It continues the 1.4 API line of the upstream
`lav45/yii2-translated-behavior` package; there are no known breaking changes for consumers of the
1.4 API.

### Added

- PHP 8.0 modernisation: typed properties, parameter and return types, and `mixed` where the API
  intentionally accepts anything.
- `nedarta\translate\Bootstrap` and `nedarta\translate\web\LanguageNegotiator` for model-driven
  language negotiation.
- `TranslatedTrait::getOldAttribute()` and `TranslatedTrait::getOldAttributes()` for translated
  fields.
- `updateOwnerAttributes` behavior option that marks owner attributes (for example `updated_at`
  through `TimestampBehavior`) dirty when only a translation changed.
- PHPStan level 6 configuration (`phpstan.neon.dist`) and a `composer phpstan` script.
- Regression tests for validation failures, read-only fallbacks, repeated saves, relation
  consistency and database exceptions.
- The test suite can run against MySQL through the `TRANSLATED_BEHAVIOR_DSN`,
  `TRANSLATED_BEHAVIOR_DB_USER` and `TRANSLATED_BEHAVIOR_DB_PASSWORD` environment variables.

### Fixed

- Adding or updating a translation no longer leaves a duplicate entry in the populated translation
  relation: the relation is re-indexed by language after the owner is saved.
- `Lang::getStatusName()` reads the status list without relying on an integer index being accepted
  by `ArrayHelper::getValue()`.

### Changed

- The minimum Yii version is now 2.0.53, the release that introduced the static-analysis generics
  used by the package and that supports current PHP 8 versions.
- The README install, migration and test instructions target the `nedarta` package and namespace.
