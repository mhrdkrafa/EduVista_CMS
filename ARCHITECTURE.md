# EduVista CMS — Architecture

## 1. Architectural Style

EduVista uses a modular Laravel monolith.

The same Laravel application serves:

- public website
- admin panel
- domain logic
- database
- media handling
- SEO rendering

Filament is the administration interface, not the public website.

## 2. High-Level Architecture

```text
Browser
  |
  +----------------------+
  |                      |
  v                      v
Public Website        Filament Admin
Blade + Tailwind      Livewire + Filament
  |                      |
  +----------+-----------+
             |
        Application Layer
             |
     +-------+--------+
     |                |
   Models          Services
     |                |
     +-------+--------+
             |
         MySQL Database
             |
          File Storage
```

## 3. Suggested Directory Structure

```text
app/
├── Actions/
├── Enums/
├── Filament/
│   ├── Resources/
│   ├── Pages/
│   └── Widgets/
├── Http/
│   ├── Controllers/
│   └── Requests/
├── Models/
├── Policies/
├── Services/
└── Support/

resources/
├── views/
│   ├── components/
│   ├── layouts/
│   └── pages/
└── css/

routes/
├── web.php
└── console.php

database/
├── factories/
├── migrations/
└── seeders/

tests/
├── Feature/
└── Unit/
```

Laravel's documented application structure separates application code, database migrations/factories/seeders, resources/views, routes, storage, and tests. Follow the conventions of the installed Laravel version.

## 4. Public Rendering

Public pages should follow:

Route -> Controller/Action -> Query/Model -> View Model/Data -> Blade View -> Components

Avoid putting complex database queries directly into Blade.

## 5. Admin Rendering

Admin pages follow:

Filament Resource/Page -> Form/Table/Widget -> Model/Service -> Database

Use Filament Resources for standard CRUD. Use custom Pages for configuration or workflows.

## 6. Domain Boundaries

### Content

Posts, categories, tags, events.

### Institution

Institution profiles, statistics, contacts, social links.

### Media

Gallery photos, documents, uploaded assets.

### Admissions

Admission programs, requirements, steps, fees, FAQs.

### Website

Homepage sections, menus, settings, SEO.

### Administration

Users, roles, permissions, audit logs.

## 7. Service Layer

Do not create a service class for every CRUD operation.

Use services/actions when:

- multiple models change in one operation
- external integrations are involved
- publishing requires business rules
- media cleanup is non-trivial
- workflow transitions need centralized logic

## 8. Caching

Cache read-heavy global data:

- website settings
- active menus
- enabled homepage sections
- featured content

Invalidate relevant cache keys when admin updates content.

Do not cache user-specific or permission-sensitive data globally.

## 9. Media

Use Laravel filesystem abstractions.

Store files outside source control.

Generate optimized derivatives for public images where useful.

Store alt text and captions as content metadata.

## 10. Security

- CSRF protection
- authorization policies
- validated uploads
- MIME/type checks
- size limits
- escaped output
- sanitized rich text
- secure password hashing
- rate limiting where appropriate
- secure production cookies
- no secrets in repository

## 11. SEO Architecture

Each public content model can provide:

- title
- description
- canonical
- robots
- Open Graph image

Use shared Blade components for metadata.

Generate sitemap entries only for public/indexable content.

## 12. Performance

- eager-load relationships
- paginate lists
- optimize images
- cache global settings
- avoid N+1 queries
- defer non-critical scripts
- keep homepage query count predictable

## 13. Testing Architecture

Feature tests:

- public routes
- publishing visibility
- authorization
- admissions visibility
- document access

Unit tests:

- content status rules
- publishing/scheduling rules
- helper/domain calculations

Admin tests:

- resource authorization
- validation
- important workflows

## 14. AI-Assisted Development

The project is intentionally structured for coding agents.

Agents should use project docs as context and consult version-specific Laravel/Filament documentation before generating uncertain APIs.

Laravel Boost is recommended because it provides Laravel-specific AI guidelines and documentation search tailored to installed package versions.
