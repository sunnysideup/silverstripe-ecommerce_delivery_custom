# Upgrading ecommerce_delivery_custom to Silverstripe CMS 6

## Requirements

⚠️ **BREAKING CHANGE**: Silverstripe CMS 6 is now required.

- Change `silverstripe/recipe-cms` from `^4 || ^5` to `^6.0`.
- Change `sunnysideup/ecommerce` from `5.x-dev` to `dev-main`.
- `extra` in `composer.json` is now an object (`{}`) instead of an array (`[]`).

**🚨 CRITICAL REVIEW REQUIRED / RISKY: `sunnysideup/ecommerce` is pinned to `dev-main`, an unstable branch. Replace it with a tagged SS6-compatible release constraint as soon as one exists, and make sure your project's `minimum-stability` / `@dev` flags allow it in the meantime.**

## Extensions

⚠️ **BREAKING CHANGE**: `EcommerceCustomDeliveryEcommerceDBConfigExtension` now extends `SilverStripe\Core\Extension` instead of `SilverStripe\ORM\DataExtension`.

- If you subclass this extension, make sure the parent class change doesn't break your code.
- Replace `$this->owner` with `$this->getOwner()` in any of your own extensions or overrides.

**🚨 CRITICAL REVIEW REQUIRED / RISKY: this extension declares ORM configuration (`$db` fields such as `DeliveryChargeTitle`, plus relations such as `DeliverySpecialChargedProducts` and `SpecialPricePostalCodes`) and `updateCMSFields`. In SS6 `DataExtension` is still the base class for extensions that add database fields, relations and CMS fields to a `DataObject`. Verify that, after running `dev/build`, the columns are still created, the relations still resolve and the CMS fields still show on the Ecommerce config. If not, revert to `DataExtension` (`SilverStripe\Core\Extension` is not designed for ORM schema changes).**

## Configuration

⚠️ **BREAKING CHANGE**: `SilverStripe\ORM\DatabaseAdmin` no longer handles class name remapping. In `_config/database.legacy.yml`:

- Target `SilverStripe\Dev\Command\DbBuild` instead of `SilverStripe\ORM\DatabaseAdmin`.
- Fix the doubled `classname_value_remapping` key. The mappings now sit directly under a single `classname_value_remapping`. The old nesting was incorrect.
- If you have your own remapping config against `DatabaseAdmin`, move it to `DbBuild` as well.

The remapped legacy classes are:

| Old | New |
| --- | --- |
| `EcommerceCustomDeliveryPostalCode` | `Sunnysideup\EcommerceDeliveryCustom\Model\EcommerceCustomDeliveryPostalCode` |
| `EcommerceCustomDeliveryModifier` | `Sunnysideup\EcommerceDeliveryCustom\Model\Modifiers\EcommerceCustomDeliveryModifier` |
| `EcommerceCustomDeliveryEcommerceDBConfigExtension` | `Sunnysideup\EcommerceDeliveryCustom\Extensions\EcommerceCustomDeliveryEcommerceDBConfigExtension` |

**🚨 CRITICAL REVIEW REQUIRED / RISKY: the config file now starts with a blank line. If the file contains a `---` header block (Name / Only / After), confirm it is still intact. Run `dev/build` on a copy of a legacy database and confirm old class names in the data are remapped.**

## After upgrading

1. Run `composer update`.
2. Run `dev/build?flush=all`.
3. Check the delivery settings (Ecommerce config), special-charge products and postal code GridFields in the CMS.
4. Place a test order to verify the delivery modifier still calculates correctly.
