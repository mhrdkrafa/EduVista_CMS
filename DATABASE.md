# EduVista CMS — Database Design

## 1. Database

Recommended:

- MySQL 8+
- utf8mb4
- InnoDB

All schema changes must be represented by Laravel migrations.

## 2. Design Principles

- Normalize core relational data.
- Use foreign keys.
- Use indexes on slugs, status fields, publication dates, and foreign keys.
- Use `softDeletes()` for editorial entities where recovery is useful.
- Prefer enums/value objects in application code when database portability matters.
- Use timestamps consistently.
- Avoid JSON for data that requires filtering, sorting, or relationships.
- JSON is acceptable for flexible configuration that is not relationally queried.

## 3. Core Tables

### users

- id
- name
- email
- password
- email_verified_at
- remember_token
- timestamps

### roles / permissions

Use Filament-compatible authorization and a proven role/permission package where appropriate.

### website_settings

- id
- key
- value
- type
- group
- timestamps

Recommended groups:

- branding
- contact
- social
- seo
- appearance
- system

### institutions

- id
- name
- slug
- code
- type
- short_description
- description
- logo_path
- cover_path
- address
- phone
- email
- website_url
- principal_name
- student_count
- teacher_count
- staff_count
- is_active
- sort_order
- timestamps
- deleted_at

### institution_social_links

- id
- institution_id
- platform
- url
- sort_order
- timestamps

### categories

- id
- name
- slug
- description
- type
- is_active
- timestamps

### posts

- id
- institution_id nullable
- category_id nullable
- author_id
- type
- title
- slug
- excerpt
- body
- featured_image_path
- status
- published_at
- is_featured
- seo_title
- seo_description
- canonical_url
- robots
- og_image_path
- timestamps
- deleted_at

### tags

- id
- name
- slug
- timestamps

### post_tag

- post_id
- tag_id

### gallery_albums

- id
- institution_id nullable
- title
- slug
- description
- cover_path
- event_date
- is_published
- sort_order
- timestamps
- deleted_at

### gallery_photos

- id
- album_id
- path
- caption
- alt_text
- sort_order
- timestamps
- deleted_at

### documents

- id
- institution_id nullable
- category_id nullable
- title
- slug
- description
- file_path
- file_name
- mime_type
- file_size
- version
- published_at
- is_public
- sort_order
- timestamps
- deleted_at

### academic_calendars

- id
- academic_year
- term
- title
- description
- start_date
- end_date
- file_path nullable
- is_active
- timestamps

### admission_programs

- id
- title
- slug
- academic_year
- description
- hero_image_path
- status
- opens_at
- closes_at
- registration_url
- brochure_document_id nullable
- contact_name
- contact_phone
- contact_email
- timestamps
- deleted_at

### admission_institution

- admission_program_id
- institution_id

### admission_requirements

- id
- admission_program_id
- title
- description
- sort_order
- timestamps

### admission_steps

- id
- admission_program_id
- title
- description
- sort_order
- timestamps

### admission_fees

- id
- admission_program_id
- name
- amount
- description
- is_active
- sort_order
- timestamps

### admission_faqs

- id
- admission_program_id
- question
- answer
- sort_order
- timestamps

### menus

- id
- name
- location
- is_active
- timestamps

### menu_items

- id
- menu_id
- parent_id nullable
- label
- url nullable
- route_name nullable
- target
- icon nullable
- is_active
- sort_order
- timestamps

### homepage_sections

- id
- key
- title nullable
- type
- config JSON nullable
- is_enabled
- sort_order
- timestamps

### homepage_slides

- id
- title
- subtitle
- image_path
- button_label nullable
- button_url nullable
- is_active
- sort_order
- starts_at nullable
- ends_at nullable
- timestamps

### events

- id
- institution_id nullable
- title
- slug
- description
- location nullable
- starts_at
- ends_at nullable
- featured_image_path nullable
- is_published
- timestamps
- deleted_at

### audit_logs

- id
- user_id nullable
- action
- subject_type
- subject_id
- old_values JSON nullable
- new_values JSON nullable
- ip_address nullable
- user_agent nullable
- timestamps

## 4. Key Relationships

- Institution hasMany Posts
- Institution hasMany GalleryAlbums
- Institution hasMany Documents
- Institution belongsToMany AdmissionPrograms
- Post belongsTo User
- Post belongsTo Category
- Post belongsToMany Tags
- GalleryAlbum hasMany GalleryPhotos
- AdmissionProgram hasMany Requirements
- AdmissionProgram hasMany Steps
- AdmissionProgram hasMany Fees
- AdmissionProgram hasMany FAQs
- Menu hasMany MenuItems
- MenuItem belongsTo Menu
- MenuItem may belongTo parent MenuItem

## 5. Indexing

Minimum indexes:

- unique institutions.slug
- unique posts.slug
- unique gallery_albums.slug
- unique admission_programs.slug
- unique documents.slug
- unique menu names per location where appropriate
- posts(status, published_at)
- posts(type, status)
- events(starts_at, is_published)
- institutions(is_active, sort_order)
- gallery_albums(is_published, event_date)
- documents(is_public, published_at)

## 6. Migration Rules

Every schema modification requires:

1. migration
2. model adjustment
3. factory/seed adjustment when needed
4. tests
5. documentation update if behavior changes

Never manually modify production schema outside the migration process.
