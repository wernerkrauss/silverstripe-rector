# Composer-Based Sets

## Goal

Investigate an optional Composer-based set for Silverstripe migrations. Rector could select configured rules
according to the Silverstripe packages and versions installed in the project, while the existing explicit
`SS_X_Y` and cumulative `UP_TO_SS_X_Y` sets remain available.

Reference: [Composer-Based Custom Set](https://getrector.com/documentation/composer-based-custom-set)

## Rector API findings

- `RectorConfig::withComposerBased()` loads Composer-based sets for the package families Rector knows about.
  In Rector 2.8.4 these include Twig, Doctrine, PHPUnit, Symfony, Laravel, and Drupal. It does not currently
  infer an arbitrary Silverstripe package family.
- `RectorConfig::withComposerBasedRule()` registers a configurable Rector with a package name and a Composer
  version constraint. The configuration is active when the installed package version satisfies that constraint.
- A Rector rule can alternatively implement `Rector\VersionBonding\Contract\ComposerPackageConstraintInterface`
  and return one or more package constraints. The `rector composer-based` command reports package-bound rules,
  their installed versions, and whether their constraints are active.
- A package can expose a `COMPOSER_BASED` set constant that points to a config file containing
  `withComposerBasedRule()` calls. Confirm how that custom set should be loaded in consumers before implementing
  the Silverstripe set; Rector's generic `withComposerBased()` detection is limited to its known package families.

## Silverstripe design questions

- Decide whether `silverstripe/framework`, `silverstripe/cms`, or both should identify the installed CMS version.
- Confirm whether each version constraint describes the project's current installed version or its target version
  during an upgrade. This determines when the migration rules become active.
- Decide which rules should be composer-bound. Simple renames and deprecation fixes may fit; broader migrations,
  such as the Silverstripe 6 `BuildTaskUpdateRector`, may remain opt-in in the explicit versioned sets.
- Check that a composer-based set does not unexpectedly duplicate rules when users also load `SS_X_Y` sets.
- Add fixtures or integration coverage for package versions below, inside, and above each rule's constraint.

## Existing set behavior

- `SS_X_Y` sets contain rules specific to that Silverstripe version.
- `UP_TO_SS_X_Y` sets combine all versioned sets from Silverstripe 4.0 through the named version.
- `CODE_STYLE` is independent of the versioned upgrade sets. Its Silverstripe compatibility range is not fully
  documented yet and should not be inferred from Composer-based activation.

The Composer-based set should be additive and optional until these questions are resolved. It should not replace
or change the behavior of the existing set lists as part of its initial implementation.
