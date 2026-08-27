# EduVista CMS — Engineering Rules

## Rule 01 — Reference Websites Are Inspiration Only

Existing websites are feature references only.

Never copy:

- logo
- branding
- text
- photographs
- proprietary graphics
- source code
- exact visual identity

## Rule 02 — CMS Content Must Be Editable

If a requirement says content is editable by an administrator, do not hardcode it into Blade.

## Rule 03 — Do Not Make CSS a CMS

Do not create database fields for arbitrary margins, paddings, font sizes, widths, or individual element positions unless there is a demonstrated product requirement.

## Rule 04 — Reuse Components

If markup appears in more than one location, consider a Blade component.

## Rule 05 — One Source of Truth

Do not duplicate:

- institution contact information
- organization branding
- navigation labels
- admission dates
- SEO defaults

Store them in the appropriate model/settings entity.

## Rule 06 — Authorization Is Server-Side

Hiding a button is not authorization.

Every protected action must be authorized on the server.

## Rule 07 — Validate Uploads

Every upload requires:

- accepted MIME types/extensions
- maximum size
- safe storage path
- meaningful metadata where appropriate

## Rule 08 — Slugs Must Be Stable

Do not silently change public URLs when editing a title.

If a slug changes, provide a redirect strategy where SEO continuity matters.

## Rule 09 — No N+1 Queries

Use eager loading and inspect query behavior for list pages.

## Rule 10 — Public Content Must Respect Status

Draft, scheduled, and archived content must never accidentally become public.

## Rule 11 — Use Migrations

Never rely on manually edited database structure.

## Rule 12 — No Business Logic in Views

Blade should render prepared data, not implement business workflows.

## Rule 13 — Keep Filament and Public UI Separate

Do not use Filament UI components as the public site's design system.

## Rule 14 — Test Critical Behavior

At minimum test:

- authentication
- authorization
- content visibility
- publishing
- admission visibility
- important public routes

## Rule 15 — Empty States Are Required

Every dynamic listing needs a sensible empty state.

## Rule 16 — Errors Must Be User-Friendly

Do not expose stack traces or database errors to public users.

## Rule 17 — SEO Is Part of Feature Completion

New indexable content types must include metadata behavior.

## Rule 18 — Mobile Is Not Optional

Every public feature must work on mobile.

## Rule 19 — Avoid Premature Abstraction

Do not create generic systems until at least two real use cases justify them.

## Rule 20 — Update Documentation

When architecture, schema, or workflow changes materially, update the relevant markdown document.
