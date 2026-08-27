# EduVista CMS — Implementation Task Plan

## Phase 0 — Project Bootstrap

- [x] Create Laravel 13 application.
- [x] Configure PHP, Composer, Node, Vite.
- [x] Configure MySQL.
- [x] Install Filament 5.
- [x] Configure authentication/admin panel.
- [x] Install and configure testing framework.
- [x] Add Laravel Boost if the development environment supports it.
- [x] Create initial admin user.
- [x] Commit baseline application.

**Done when:** Laravel and Filament run successfully and admin login works.

## Phase 1 — Foundation

- [x] Configure application name and URL.
- [x] Configure filesystem/public storage.
- [x] Configure mail settings.
- [x] Establish base Tailwind theme.
- [x] Create public layout.
- [x] Create navbar component.
- [x] Create footer component.
- [x] Create button, card, badge, section-header components.
- [x] Configure error pages.
- [x] Add base SEO component.

**Done when:** a responsive shell exists without feature-specific content.

## Phase 2 — Database

- [x] Create institutions migration/model.
- [x] Create categories migration/model.
- [x] Create posts migration/model.
- [x] Create tags and pivot migration/model.
- [x] Create gallery migrations/models.
- [x] Create documents migration/model.
- [x] Create academic calendars migration/model.
- [x] Create admission migrations/models.
- [x] Create events migration/model.
- [x] Create menus migration/models.
- [x] Create homepage section/slide migrations/models.
- [x] Create website settings storage.
- [x] Create audit log storage.
- [x] Add factories.
- [x] Add seeders.
- [x] Add indexes and foreign keys.

**Done when:** migrations run from a clean database and seeders produce a working demo dataset.

## Phase 3 — Authorization

- [ ] Define roles.
- [ ] Define permissions.
- [ ] Add policies.
- [ ] Restrict Filament resources.
- [ ] Test each role's access.

**Done when:** unauthorized users cannot access protected resources or actions.

## Phase 4 — Filament CMS

### Website

- [ ] Website settings page.
- [ ] Menu resource.
- [ ] Homepage section manager.
- [ ] Homepage slide resource.

### Institutions

- [ ] Institution resource.
- [ ] Social link management.
- [ ] Statistics fields.
- [ ] Facilities/program management if required.

### Content

- [ ] Category resource.
- [ ] Tag resource.
- [ ] Post resource.
- [ ] Rich text editor.
- [ ] Draft/published/scheduled workflow.
- [ ] SEO fields.

### Media

- [ ] Gallery album resource.
- [ ] Gallery photo management.
- [ ] Document resource.

### Admissions

- [ ] Admission program resource.
- [ ] Requirements repeater/resource.
- [ ] Steps repeater/resource.
- [ ] Fees management.
- [ ] FAQ management.

### Academic

- [ ] Academic calendar resource.
- [ ] Event resource.

**Done when:** administrators can operate the site without database access.

## Phase 5 — Public Website

- [ ] Homepage.
- [ ] About page.
- [ ] Institution listing.
- [ ] Institution detail.
- [ ] News listing/detail.
- [ ] Article listing/detail.
- [ ] Announcement listing/detail.
- [ ] Event listing/detail.
- [ ] Gallery listing/detail.
- [ ] Document listing.
- [ ] Admission listing/detail.
- [ ] Academic calendar.
- [ ] Contact page.

**Done when:** every MVP route renders real CMS data.

## Phase 6 — Homepage Builder

- [ ] Create section registry.
- [ ] Implement enabled/disabled state.
- [ ] Implement section ordering.
- [ ] Implement configurable section data.
- [ ] Implement featured content selection.
- [ ] Add safe fallback for missing sections.
- [ ] Test homepage with multiple configurations.

**Done when:** homepage composition can be changed from Filament without editing Blade.

## Phase 7 — SEO & Performance

- [ ] Generate sitemap.
- [ ] Add canonical tags.
- [ ] Add Open Graph metadata.
- [ ] Add robots rules.
- [ ] Optimize image rendering.
- [ ] Add eager loading.
- [ ] Cache global settings/menu/homepage configuration.
- [ ] Check N+1 queries.

**Done when:** public pages meet agreed SEO/performance acceptance criteria.

## Phase 8 — Testing

- [ ] Authentication tests.
- [ ] Authorization tests.
- [ ] Post visibility tests.
- [ ] Scheduled publishing tests.
- [ ] Admission status tests.
- [ ] Gallery tests.
- [ ] Document visibility tests.
- [ ] Public route tests.
- [ ] Validation tests.
- [ ] Critical Filament workflow tests.

**Done when:** critical workflows are automated and green.

## Phase 9 — Security & Hardening

- [ ] Validate all uploads.
- [ ] Review authorization.
- [ ] Review mass assignment.
- [ ] Review rich text sanitization.
- [ ] Review rate limits.
- [ ] Review production environment configuration.
- [ ] Ensure `.env` is ignored.
- [ ] Disable debug in production.
- [ ] Review storage permissions.

## Phase 10 — Deployment

- [ ] Production database.
- [ ] Environment configuration.
- [ ] Storage link.
- [ ] Cache configuration.
- [ ] Queue/scheduler configuration if used.
- [ ] HTTPS.
- [ ] Backup strategy.
- [ ] Monitoring/logging.
- [ ] Smoke tests.

## Definition of Done

A phase cannot be marked complete until:

- code works
- relevant tests pass
- no known critical errors remain
- responsive UI is checked
- authorization is checked
- documentation is updated when needed
