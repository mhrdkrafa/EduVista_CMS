# EduVista CMS — Schema Reference

## 1. Entity Relationship Overview

```text
User
 └──< Post

Institution
 ├──< Post
 ├──< GalleryAlbum
 ├──< Document
 ├──< Event
 └──> AdmissionProgram

Category
 └──< Post

Post
 └──> User
 └──> Category
 └──<> Tag

GalleryAlbum
 └──< GalleryPhoto

AdmissionProgram
 ├──< AdmissionRequirement
 ├──< AdmissionStep
 ├──< AdmissionFee
 ├──< AdmissionFaq
 └──<> Institution

Menu
 └──< MenuItem
        └──< MenuItem (self-reference)

Homepage
 ├──< HomepageSection
 └──< HomepageSlide
```

## 2. Schema Contract

### institutions

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| name | varchar | required |
| slug | varchar | unique |
| code | varchar | nullable/unique when present |
| type | varchar | education/institution type |
| short_description | text | nullable |
| description | longtext | nullable |
| logo_path | varchar | nullable |
| cover_path | varchar | nullable |
| address | text | nullable |
| phone | varchar | nullable |
| email | varchar | nullable |
| website_url | varchar | nullable |
| principal_name | varchar | nullable |
| student_count | unsigned int | default 0 |
| teacher_count | unsigned int | default 0 |
| staff_count | unsigned int | default 0 |
| is_active | boolean | default true |
| sort_order | unsigned int | default 0 |
| created_at | timestamp | |
| updated_at | timestamp | |
| deleted_at | timestamp | nullable |

### posts

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| institution_id | bigint | nullable FK |
| category_id | bigint | nullable FK |
| author_id | bigint | FK users |
| type | varchar | news/article/announcement/event |
| title | varchar | required |
| slug | varchar | unique |
| excerpt | text | nullable |
| body | longtext | required |
| featured_image_path | varchar | nullable |
| status | varchar | draft/scheduled/published/archived |
| published_at | timestamp | nullable |
| is_featured | boolean | default false |
| seo_title | varchar | nullable |
| seo_description | text | nullable |
| canonical_url | varchar | nullable |
| robots | varchar | nullable |
| og_image_path | varchar | nullable |
| timestamps | timestamps | |
| deleted_at | timestamp | nullable |

### gallery_albums

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| institution_id | bigint | nullable FK |
| title | varchar | required |
| slug | varchar | unique |
| description | text | nullable |
| cover_path | varchar | nullable |
| event_date | date | nullable |
| is_published | boolean | default false |
| sort_order | unsigned int | default 0 |
| timestamps | timestamps | |
| deleted_at | timestamp | nullable |

### gallery_photos

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| album_id | bigint | FK |
| path | varchar | required |
| caption | varchar | nullable |
| alt_text | varchar | nullable |
| sort_order | unsigned int | default 0 |
| timestamps | timestamps | |
| deleted_at | timestamp | nullable |

### admission_programs

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| title | varchar | required |
| slug | varchar | unique |
| academic_year | varchar | required |
| description | longtext | nullable |
| hero_image_path | varchar | nullable |
| status | varchar | draft/open/closed/archived |
| opens_at | timestamp | nullable |
| closes_at | timestamp | nullable |
| registration_url | varchar | nullable |
| brochure_document_id | bigint | nullable FK |
| contact_name | varchar | nullable |
| contact_phone | varchar | nullable |
| contact_email | varchar | nullable |
| timestamps | timestamps | |
| deleted_at | timestamp | nullable |

### homepage_sections

| Column | Type | Notes |
|---|---|---|
| id | bigint | PK |
| key | varchar | unique |
| title | varchar | nullable |
| type | varchar | component identifier |
| config | json | nullable |
| is_enabled | boolean | default true |
| sort_order | unsigned int | default 0 |
| timestamps | timestamps | |

## 3. Status Values

### Post

- draft
- scheduled
- published
- archived

### Admission Program

- draft
- open
- closed
- archived

## 4. Foreign Key Behavior

Recommended defaults:

- deleting a user: restrict or set author to nullable depending on audit requirements
- deleting an institution: restrict when dependent public content exists
- deleting a category: set null on posts
- deleting a gallery album: cascade photos
- deleting an admission program: cascade requirements/steps/fees/faqs
- deleting a menu: cascade menu items

Use application-level soft deletion where public content needs recovery.

## 5. Naming

Use Laravel conventions:

- plural snake_case table names
- singular PascalCase model names
- foreign keys: `{model}_id`
- pivot tables: alphabetical singular model names where practical
- timestamps on business entities
- `deleted_at` only where soft deletion has clear value

## 6. Seed Data

Seeders should provide a clean demonstration dataset:

- one organization
- several institution examples
- sample categories
- sample posts
- sample gallery
- one admission program
- sample menu
- homepage configuration

All sample content must be fictional and clearly distinguishable from any reference website.
