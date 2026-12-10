---
name: review-silverstripe-rector
description: Review pull requests that change Silverstripe CMS migration rules, version sets, or their fixtures.
---

# Review Silverstripe Rector pull requests

Review each PR against its target branch. Use repository-relative paths below.

## Establish the migration

- For each rewrite, identify the old API, its replacement, the owning Composer package and the target CMS minor.
  Cite the section in `.changelogs/ss-X.Y.Z.md` or its HTML copy. On a fresh clone, fetch the relevant release
  with `ddev changelog-sync X.Y.Z` if needed. The files in `docs/todos/` can help locate the entry.
- Distinguish when the replacement became available, when deprecation began and when removal occurred.
  If the changelog leaves the signature or semantics open, inspect the owning package at the release tags
  corresponding to the source and target CMS versions. Optional modules can have their own version numbers.

## Trace the rewrite in application code

- Compare arguments, named parameters, defaults, explicit nulls, return values and side effects. Trace overrides
  through the rewritten call. For example, rewriting `$this->Value()` to `$this->getValue()` inside a
  `FormField::getValue()` override would recurse. See the existing example under
  `tests/Set/Silverstripe54To60/Fixture/upgrade_path_form_field_value.php.inc`.
- Identify what proves the receiver is in scope. Consider subclasses, extension owners, dynamic DataObject accessors
  and unrelated classes with the same method where relevant. An ambiguous receiver should be skipped if the
  migration depends on its type. Check relevant PHPStan stubs against the actual inheritance and signatures.
- Check the minor set and its public level set. Preserve existing set constants. Trace interacting rules across
  supported upgrade steps and check that running Rector again on the final output produces no further diff.
  For a batch of PRs, look for overlapping source symbols, replacements and set registrations.

## Review fixtures and integration

- Use one descriptively named fixture per behavioral case. Closely related variants may share a fixture when
  its name describes them all. Split independent cases even if they exercise the same rule or CMS version.
- Check a positive transformation and a targeted `skip_` fixture for a plausible false positive. Require direct
  fixtures for custom Rectors and exercise each new set migration through `tests/Set/SilverstripeXY/`.
- Check whether an existing configurable Rector covers the transformation. For changed custom Rectors, check
  the generated rule examples (`ddev composer docs:generate`). Run the affected tests and verify `ddev ci`
  before recommending merge. Follow the project's development and changelog conventions in `.ai/guidelines.md`.

## Report per PR

Give the target version and upstream evidence. Lead with actionable findings ordered by severity, each with
a file and line, the input that triggers it and the consequence for the upgraded application. Treat a wrong
target version, changed behavior or demonstrated false positive as a merge blocker. For a coverage gap, name
the specific missing case. Finish with checks run, any unverified assumptions and a merge recommendation.
