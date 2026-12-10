# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- Added `XmlValToObjForTemplateRector` to the Silverstripe 5.4 setlist: `XML_val($field)` becomes
  `obj($field)?->forTemplate() ?? ''`, which is how 5.4 implemented it, kept empty for a missing field now that
  6.0's `obj()` returns `null` there. A named `field:` argument becomes `fieldName:`. Replaces the deprecation
  comment for `XML_val()` (fixes [#72](https://github.com/wernerkrauss/silverstripe-rector/issues/72)).
- Added `SSViewerToTemplateEngineRector` to the Silverstripe 6.0 setlist: `$x->renderWith(SSViewer::fromString($t))`
  becomes `SSTemplateEngine::create()->renderString($t, ViewLayerData::create($x))` (wrapped in a `DBHTMLText` when
  returned from a function whose return type does not accept a string), and `SSViewer::hasTemplate()` becomes
  `SSTemplateEngine::create()->hasTemplate()`. Only Silverstripe models that do not override `renderWith()` are
  rewritten; other `fromString()` usages are left alone.

### Fixed
- `Silverstripe54StaticCallRenameRector` no longer turns `SSViewer::fromString()` and `SSViewer::hasTemplate()` into
  static `SSTemplateEngine` calls in the 5.4 set: `SSTemplateEngine` only exists from 6.0 on, where it has instance
  methods (fixes [#70](https://github.com/wernerkrauss/silverstripe-rector/issues/70)).
- `BuildTaskUpdateRector` converts bare `return;` in `execute()` to `return Command::SUCCESS;`, no longer appends a
  second return when the body already ends with one, generates `VALUE_OPTIONAL` instead of `VALUE_NONE` for
  request vars whose value is used (including `$request->getVar('x') ?: 'default'`), keeps numeric option names as
  strings, and updates closure captures from `use ($request)` to the `$input`/`$output` they use
  (fixes [#71](https://github.com/wernerkrauss/silverstripe-rector/issues/71)).

## [1.4] - 2026-11-06

### Added
- SS6.1: Added deprecation notice for `SilverStripe\UserForms\Extension\UpgradePolymorphicExtension`
  via `SilverstripeDeprecationCommentRector`.
- Added Silverstripe 6.3 support with level set and configuration files.
- Added missing CMSMain hook renames (`updateLinkPageAdd`, `updateSiteTreeAsUL`, `updateSiteTreeHints`,
  `updateCurrentPageID`) and RememberLoginHash hook rename (`onAfterRenewToken`) to Silverstripe 6.0 setlist
  (fixes [#50](https://github.com/wernerkrauss/silverstripe-rector/issues/50),
  thanks to [@micschk](https://github.com/micschk)).
- Added `RenameFieldListMethodsWithoutArrayParamRector` to handle both `addFieldsToTab()` and `removeFieldsFromTab()` 
  when a non-array argument is passed.
- Added deprecation notices for `SilverStripe\Control\Util\IPUtils` in Silverstripe 5.3 setlist.
- Added Silverstripe 5.4 deprecation coverage for central SiteTree, CMSMain, LeftAndMain, and legacy CMS
  controller APIs.
- Added `FormValidateToIsValidRector` to convert boolean usage of `Form::validate()` and
  `FormField::validate()` to `isValid()`.
- Added direct positive and negative tests for `FormValidateToIsValidRector`, including retained validation
  result usage.
- Added `TotalItems()` to `getTotalItems()` rename for `ListDecorator` and `PaginatedList` in Silverstripe 5.4 setlist.
- Added `HTTPOutputHandler::isCli()` to `Director::is_cli()` migration in Silverstripe 5.4 setlist
  (fixes [#55](https://github.com/wernerkrauss/silverstripe-rector/issues/55)).
- Added TinyMCE class renames to Silverstripe 5.4 setlist.
- Added generic `PropertyToConfigRector` to convert class properties to static config variables
  (e.g. `BuildTask::$enabled` to `private static $is_enabled`).
- Added generic `StaticCallToConfigRector` to convert static method calls to class config variables
  (e.g. `DataObject::disable_subclass_access()` to `private static $subclass_access = false`).
- Integrated new generic rules into Silverstripe 5.1 and 5.2 setlists.

### Changed
- Replaced `symplify/rule-doc-generator` with an own docs generator (`scripts/docs-exporter.php`) and added
  composer scripts `docs:generate`, `docs:export:rules` and `docs:export`; regenerated rule docs and JSON
  exports (addresses [#42](https://github.com/wernerkrauss/silverstripe-rector/issues/42)).
- Updated `AddConfigPropertiesRector` default config to use the `::class` constant.
- Added composer script shortcuts for local CI (`ci`, `test`, `lint`, `fix`, `stan`).
- Updated ddev scripts to use `ddev-silverstripe-tools`.
- Added Mistral Code (vibe) task automation for remote and CLI work (`/ai` on issues/PRs,
  `scripts/ai-task.sh` locally).
- Updated dev requirement `rector/jack` from `^0.5.1` to `^1.0.0`.

### Fixed
- Fixed `RenameFieldListMethodsWithoutArrayParamRector` (formerly
  `RenameAddFieldsToTabWithoutArrayParamRector`) incorrectly renaming array arguments
  (fixes [#53](https://github.com/wernerkrauss/silverstripe-rector/issues/53)).
- Fixed compatibility with Rector 2.8 by replacing core `MethodCallToStaticCallRector` and
  `ReplaceArgumentDefaultValueRector` with the custom rules `Silverstripe54MethodCallToStaticCallRector`,
  `Silverstripe54StaticCallRenameRector` and `FormLoadDataFromMergeStrategyRector`.

## [1.3] - 2026-04-28

### Deprecated
- Deprecated `RenameAddFieldsToTabWithoutArrayParamRector` in favor of `RenameFieldListMethodsWithoutArrayParamRector`.

### Added
- Improved `BuildTaskUpdateRector` to handle comprehensive Silverstripe 6 BuildTask migration:
    - Properties `$segment`, `$title`, `$description` are updated with correct visibility, static status and `string` types.
    - `run()` is converted to `protected execute()` with `PolyOutput` and `int` return type.
    - `echo` statements are converted to `$output->writeln()`.
    - `$request->getVar()` is converted to `$input->getOption()`.
    - `getOptions()` method is automatically generated when options are detected.
    - Handles `run()` without parameters and avoids conflicts if `execute()` already exists.
    - Thanks to [@BettinaMaria98](https://github.com/BettinaMaria98) for the idea.
- Added rules for Silverstripe 6.1 deprecations:
    - Added `DataObjectStaticMethodsToFluentRector` to replace `DataObject::get_by_id()`, `get_one()`, and `delete_by_id()` with fluent equivalents (e.g. `DataObject::get($className)->setUseCache(true)->byID($id)`).
- Added rules for Silverstripe 6.2 deprecations:
    - Added `GetIDListToColumnIDRector` to replace `getIDList()` with `sort(null)->column('ID')` or `column('ID')`.
    - Added `FieldList::dataFields()` to `getDataFields()` rename to Silverstripe 6.2 setlist.
- Added rules for Silverstripe 4.8 and 4.10 deprecations:
    - Added `DataObject::i18n_plural_name()` to `plural_name()` rename to Silverstripe 4.10 setlist.
- Added `StatToConfigGetRector` to replace `$this->stat()` with `static::config()->get()` for Silverstripe 4.
- Updated documentation to include Silverstripe version or setlist in rule descriptions.
- Added `ReplaceHasCurrWithCurrRector` to replace `Controller::has_curr()` with `Controller::curr() !== null` for Silverstripe 6.
- Added Silverstripe 6.0 Extension hook renames to the SS 6.0 setlist (thanks to [@lerni](https://github.com/lerni)).
- Added Silverstripe 6.0 class renames for `ViewableDataContains` and `DatabaseAdminExtension`.
- Added tests for Silverstripe 6.0 SetList
- Improved `SilverstripeDeprecationCommentRector`:
  - Added tests and comprehensive documentation.
  - Improved class and method detection using PHPStan Scope.
  - Ensured PHP 7.4 compatibility.
- Added `RemoveSilverstripeDeprecationCommentRector` to clean up deprecation comments during upgrades from Silverstripe 5.4 to 6.0.
- Added new Silverstripe 5.4 set with deprecations without substitute using `SilverstripeDeprecationCommentRector`.
- Updated Silverstripe 6.0 setlist with missing renames from 5.4 deprecations (e.g. `FormField::Value()` and `Director::get_session_environment_type()`).
- Added tests for Silverstripe 5.4 to 6.0 upgrade path.
- Add jack for testing outdated packages in CI
- Improved CI script

## [1.2] - 2026-01-28

### Added
- Added custom PHPStan rule `DocumentedRectorRule` to ensure all Rectors implement `DocumentedRuleInterface`.
- Added check in PHPStan rule to ensure configurable Rectors return `ConfiguredCodeSample`.
- Added `DataObjectGetByIdToByIDRector` to convert `DataObject::get_by_id()` to `DataObject::get()->byID()`.
  (fixes [#7](https://github.com/wernerkrauss/silverstripe-rector/issues/7))
- Added ORM Rectors to convert filter and sort arguments to array notation.
  (fixes [#12](https://github.com/wernerkrauss/silverstripe-rector/issues/12),
  [#2](https://github.com/wernerkrauss/silverstripe-rector/issues/2))

### Changed
- Updated `AddConfigPropertiesRector` to implement `DocumentedRuleInterface`.

## [1.1] - 2026-01-27

### Added
- Added GitHub CI test support for PHP 8.5.
- Added `RenameAddFieldsToTabWithoutArrayParamRector` to handle single field additions.
  (fixes [#26](https://github.com/wernerkrauss/silverstripe-rector/issues/26))
- Added `ParentClassToTraitsRector` and `PropertyFetchToMethodCallRector` as replacements for
  deprecated Rector core rules. (thanks to [@florian-thoma](https://github.com/florian-thoma))
- Added ddev commands for better development workflow.

### Changed
- **Breaking Change**: Minimum requirement for `rector/rector` is now `^2.3.4`.
  (thanks to [@florian-thoma](https://github.com/florian-thoma))
- Fixed `PropertyFetchToMethodCallRector` and added tests.
  (fixes [#36](https://github.com/wernerkrauss/silverstripe-rector/issues/36))
- Improved CI pipeline with ddev commands and linting checks.

## [1.0] - 2025-05-12

### Added
- Basic rules for Silverstripe 5.3 and 5.4 deprecations. ([@florian-thoma](https://github.com/florian-thoma))

### Changed
- Upgraded to Rector 2. ([@florian-thoma](https://github.com/florian-thoma))
- Updated tests to PHPUnit 11. ([@florian-thoma](https://github.com/florian-thoma))
- Upgraded ddev PHP version to 8.2.
- Documentation updates and improved README. (including contributions by [@sunnysideup](https://github.com/sunnysideup))
- Fixed typos and improved plug-n-play examples in README. ([@sunnysideup](https://github.com/sunnysideup))

## [0.2] - 2025-05-12

### Added
- Support for Silverstripe 6 class renames.

### Changed
- Improved `AddConfigPropertiesRector` with unique config per class and fixed classnames.
- Fixed deprecated creation of dynamic properties.
- Updated unit tests and PHP versions in CI.
- This is the last release vor Rector 1.

## [0.1.1] - 2024-10-21

### Changed
- Updated `@config` property configuration in `AddConfigPropertiesRector`.

## [0.1] - 2024-02-19

### Added
- Initial release with support for Rector 1.0. (fixes [#14](https://github.com/wernerkrauss/silverstripe-rector/issues/14))
- Added basic Silverstripe Rector rules.
- Included `PhpParser\Builder` directly for better compatibility. (fixes [#1](https://github.com/wernerkrauss/silverstripe-rector/issues/1))
