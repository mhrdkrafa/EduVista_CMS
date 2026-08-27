# EduVista CMS — AGENTS.md

## Project Identity

**Project:** EduVista CMS  
**Purpose:** A reusable, CMS-driven website platform for schools, educational institutions, foundations, training centers, and similar organizations.

This project is **not a clone of any specific existing website**. Existing school websites may be used only as feature references and inspiration. Do not copy their branding, text, assets, layout, or proprietary content.

## Primary Stack

- Laravel 13
- PHP 8.2+
- Filament 5
- Livewire 4 through Filament
- Blade
- Tailwind CSS
- Alpine.js where lightweight client-side interaction is useful
- MySQL 8+ or MariaDB equivalent
- Vite
- Pest for automated testing
- Laravel Boost when available for AI-assisted development

Laravel's current documentation describes Laravel as a full-stack framework suitable for Blade-based applications and AI-assisted development. Filament 5 is a server-driven UI framework for Laravel built around Livewire, Alpine.js, and Tailwind CSS.

## Agent Operating Rules

1. Read `PRD.md`, `ARCHITECTURE.md`, `SCHEMA.md`, `DESIGN.md`, and `RULES.md` before implementing a major feature.
2. Treat `TASK.md` as the source of truth for implementation order.
3. Never invent a feature that is not required by the PRD or an explicitly approved task.
4. Prefer existing Laravel/Filament conventions over custom abstractions.
5. Search the installed/version-specific documentation before using uncertain framework APIs.
6. Do not copy code, text, images, branding, or design from the reference website.
7. Keep the public website independent from Filament's admin UI.
8. Keep business logic out of Blade templates and Filament resource definitions where practical.
9. Use Eloquent relationships instead of duplicated foreign-key data.
10. Every database change must have a migration.
11. Every new user-facing feature must include appropriate validation and authorization.
12. Add tests for important business rules and critical public routes.
13. Never commit secrets, `.env`, API keys, production credentials, or private uploads.
14. Do not modify generated/vendor files manually.
15. Do not use destructive database commands in production without explicit approval.
16. Preserve backwards compatibility when changing existing content structures.
17. Prefer soft deletion for editorial content where recovery is valuable.
18. Optimize images and avoid loading original-resolution media unnecessarily.
19. Use semantic HTML and accessible labels.
20. Do not use arbitrary JavaScript when Blade/Livewire/Alpine can solve the problem cleanly.

## Content vs Design Boundary

Database/CMS controls:

- text
- images
- links
- visibility
- ordering
- dates
- categories
- menus
- school/institution data
- announcements
- SEO metadata
- global brand settings

Code controls:

- component structure
- responsive layout
- typography system
- spacing system
- animation behavior
- accessibility implementation
- reusable visual patterns

Do not turn every CSS property into a database field.

## Filament Rules

- Use Filament Resources for CRUD-heavy entities.
- Use custom Filament Pages for configuration/workflows that are not natural CRUD.
- Use Widgets for dashboard summaries.
- Use Policies/authorization for every sensitive resource.
- Keep form schemas readable and grouped into logical sections.
- Use relationship fields instead of manually entering IDs.
- Use searchable, sortable, filterable tables for editorial resources.
- Avoid exposing internal implementation fields to non-admin roles.

## Public Frontend Rules

- Use Blade components for repeated UI.
- Use page-level composition rather than duplicated markup.
- Prefer server-rendered HTML for SEO-critical content.
- Use responsive-first Tailwind utilities.
- Do not couple public pages to Filament components.
- Use route model binding where appropriate.
- Escape output by default; render trusted rich text only through a controlled sanitization pipeline.

## Definition of Done

A task is complete only when:

- functionality works
- authorization is correct
- validation exists
- UI is responsive
- empty/error states are handled
- relevant tests pass
- no debug code remains
- migrations are reversible where practical
- documentation is updated when architecture or behavior changes
