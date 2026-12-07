# Breaking changes: 5 -> main

Compared: `5` (556a7ff) -> `main` (260c2b8), generated 2026-12-07.

## Summary

This module now targets Silverstripe 6 (framework ^6.3.10, recipe-cms ^6.0) and `sunnysideup/ecommerce` `dev-main`. It will not install on Silverstripe 4 or 5.

## Breaking changes

### PHP

- `EcommerceCustomDeliveryModifier::i18n_plural_name()` was renamed to `plural_name()`. Custom code that calls `i18n_plural_name()` on this class will break. Call `plural_name()` instead. (This may only be an adaptation to the ecommerce or framework API; unconfirmed.)
- `EcommerceCustomDeliveryModifier::onBeforeWrite()` is now `protected` (it was `public`). External code calling it publicly will break. Use `write()` instead, and make subclass overrides `protected`.
- `EcommerceCustomDeliveryEcommerceDBConfigExtension` now extends `SilverStripe\Core\Extension` instead of `SilverStripe\ORM\DataExtension`. Code relying on `DataExtension` behaviour or type checks may break. (Likely an adaptation to Silverstripe 6; unconfirmed.)

### Configuration

- `_config/database.legacy.yml`: the `classname_value_remapping` config moved from `SilverStripe\ORM\DatabaseAdmin` to `SilverStripe\Dev\Command\DbBuild`. The redundant nested `classname_value_remapping` key was also removed. Projects that override or extend this config on the old class must target the new one.

### Composer

- `silverstripe/recipe-cms` constraint changed from `^4 || ^5` to `^6.0`.
- `silverstripe/framework` `^6.3.10` is now required.
- `sunnysideup/ecommerce` constraint changed from `5.x-dev` to `dev-main`. The project must be able to use that branch, and may need `minimum-stability: dev`.
- Silverstripe 4 and 5 sites can no longer use this module. Stay on branch `5` or upgrade the whole site to Silverstripe 6.
