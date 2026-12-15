# Decision log

The canonical record of **why** this repository is the way it is: the reasoning and the **rejected alternatives** behind decisions that have closed. It is the guard against silently reopening a settled decision.

**Consult it before acting.** Before proposing a change, reopening a question, or picking an approach, check here first: the path under consideration may already be a decided-and-recorded one, or an explicitly rejected one. If it is, follow the record (or make the case to revisit it); do not quietly re-decide.

**When a seam closes, record the verdict in both places.** Capture the *what*, *why* and rejected alternatives **here** (the cross-ticket index) **and** in the GitHub issue's `## Decision` section (the per-ticket record), keeping the two in sync. This file does not replace the issue tracker, which stays the system of record for a single ticket's status.

See the [`design-decision-forks`](../.claude/rules/design-decision-forks.md) rule for how a fork is surfaced and driven to resolution before its verdict lands here.

## How to add an entry

Oldest first, one entry per closed decision, so **a new entry is appended to the end of the file**. Keep it terse; the issue carries the depth. Each entry is preceded by exactly one blank line, which `scripts/check-decision-log-order.mjs` enforces along with the date order. The file is marked `merge=union` in `.gitattributes`, so two branches that each append an entry merge without a conflict.

```markdown
## YYYY-MM-DD: <short decision title> (<#issue or area>)

**Decision.** <what was decided, in a sentence or two>

**Why.** <the reasoning that settled it>

**Rejected.** <the alternatives considered, and why each lost>

**Companion.** <link to the GitHub issue holding the full reasoning>
```

---

## 2026-11-28: The pages collection is its own add-on (repository setup)

**Decision.** `aether-pages` (package `uams-web/aether-pages`, namespace `UAMSWeb\Aether\Pages`) holds the `pages` collection: its blueprint, fieldsets, views and behavior. It started from `UAMS-Web/statamic-addon-template@2b72202` holds no collection code yet, and is MIT licensed like the other add-ons.

**Why.** The site's remaining collections move into add-ons so each can be versioned and released on its own, and `pages` is one of them. Its page-builder field is satisfied through `aether-page-builder`, so `aether-pages` and the add-ons that offer blocks share one contract that runs one way.

**Rejected.** Leaving `pages` in the site: it would stay tied to the site's release cycle and keep the page builder's blocks tangled with it. Folding `pages` into `aether-page-builder`: the collection and the builder have different consumers and release rhythms, and a collection add-on that also owned the builder would reintroduce the cycle the one-way contract avoids.

**Companion.** `UAMS-Web/uams-statamic#1606` and `UAMS-Web/uams-statamic#1608`.

## 2026-11-29: What moves with the pages collection, and what stays (UAMS-Web/aether-pages#5)

**Decision.** The add-on takes the 7 blueprints of the `pages` collection and the 10 views under `resources/views/pages`, read from `UAMS-Web/uams-statamic@ec8ca3f`, byte for byte, every handle and view name unchanged. The blueprints are served as the collection's own through the `collections.pages` blueprint namespace, and the views as an extra view location registered after the host's, so a host copy of a view wins until the host deletes it. No class moves: the collection definition (`content/collections/pages.yaml`), the entries, the fieldsets the blueprints import (owned by the host and by `aether-page-builder`), the layout and posts partials the views call, and the one-shot `content:migrate-pages-featured-image` command (with `RetiredFeaturedImageMigrator`) stay in the host.

**Why.** Every PHP class that names `pages` reads host-shared code (the sitemap, schema and search registrars) or is a finished one-shot migration, and the other collections it also serves (`clinical_expertise`, `clinical_locations`) keep their own blueprints. The views render through partials the host owns, so they move as templates only. Moving a class would need a contract between the add-on and the host that no ticket has set.

**Rejected.** Moving `MigratePagesFeaturedImage` and its migrator: a one-shot command whose run is complete, which would ship dead code in a versioned add-on. Moving the shared fieldsets: they are imported by the clinical blueprints and are not pages code. Registering the views ahead of the host's: it would change what renders before the host deletes its copies.

**Companion.** `UAMS-Web/uams-statamic#1606`, `UAMS-Web/aether-pages#5`.

## 2026-12-14: The `statamic/cms` floor is `^6.43.2` (UAMS-Web/aether-pages#107)

**Decision.** `composer.json` requires `statamic/cms` `^6.43.2`, as every repository in the organization does.

**Why.** `uams-web/patches-statamic-cms` pins an exact 6.43 release and the version in use is on the 6.43 line or later, so the older releases `^6.35` allowed were not tested.

**Rejected.** Keeping `^6.35`: it promises installs on releases that nothing tests.

**Companion.** `UAMS-Web/aether-pages#107`.

## 2026-12-14: A test holds `composer.lock` below `statamic/cms` 6.44.0 (UAMS-Web/aether-pages#93)

**Decision.** `tests/Unit/DependencyHoldTest.php` fails when the locked `statamic/cms` is 6.44.0 or later. The Dependabot `ignore` entry stays.

**Why.** Dependabot updates with `--with-all-dependencies`, so updating a package that requires `statamic/cms` can move it past an ignored version, as it did in #90. A failing test stops that pull request from merging.

**Rejected.** A `conflict` or a narrower `require` in `composer.json`: either would also bind every site that installs the add-on. Leaving the hold to review: the move in #90 passed every check.

**Companion.** `UAMS-Web/aether-pages#93`.
