# EduVista CMS — Product Requirements Document

## 1. Product Overview

EduVista CMS is a modern, reusable website and content management platform for educational organizations.

The product combines:

1. a public-facing institutional website
2. a powerful Filament-based administration panel
3. a centralized content model
4. configurable homepage sections
5. media and document management
6. editorial workflows
7. SEO and website settings
8. role-based administration

The product takes feature inspiration from common modern school websites, including institutional profiles, multiple educational units, news, articles, galleries, academic calendars, admissions/registration information, announcements, and contact/social links.

It is not intended to reproduce any particular reference website.

## 2. Goals

### Primary Goals

- Allow non-technical administrators to manage website content.
- Make the public website fast, responsive, accessible, and SEO-friendly.
- Make visual redesigns inexpensive by using reusable frontend components.
- Support multiple institutional units under one organization.
- Centralize news, articles, galleries, documents, announcements, and admissions content.
- Provide granular admin permissions.
- Keep content separate from presentation logic.

### Secondary Goals

- Provide a scalable foundation for future modules.
- Support drafts and publishing states.
- Support scheduled publishing.
- Provide reusable SEO metadata.
- Provide media/document organization.
- Provide auditability for important admin actions.

## 3. Non-Goals

- Full student information system.
- Full learning management system.
- Online classroom.
- Accounting/payroll.
- Complex admissions payment gateway in MVP.
- Mobile application in MVP.
- Multi-organization SaaS tenancy in MVP.

## 4. Target Users

### Visitor

Can browse public content, institutions, news, galleries, documents, announcements, admissions information, and contact details.

### Content Editor

Can create and manage editorial content assigned to them.

### Institution Manager

Can manage information for assigned institutional units.

### Admissions Manager

Can manage admission/registration programs, requirements, schedules, FAQs, and links.

### Administrator

Can manage most website content and settings.

### Super Administrator

Full system access, users, roles, permissions, settings, and audit logs.

## 5. Core Features

### 5.1 Homepage CMS

Admin can manage:

- hero slides
- headline
- supporting text
- CTA buttons
- featured institutions
- vision/mission
- statistics
- featured news
- announcements
- gallery preview
- admission CTA
- custom promotional sections
- section visibility
- section ordering

### 5.2 Institution Directory

An organization can have multiple institutions/units.

Each institution supports:

- name
- slug
- education level/type
- short description
- full description
- logo
- cover image
- address
- phone
- email
- website
- social links
- principal/director
- statistics
- facilities
- programs
- active status
- display order

### 5.3 Content Publishing

Content types:

- News
- Article
- Announcement
- Reflection/editorial
- Event

Each item supports:

- title
- slug
- excerpt
- body
- thumbnail
- author
- category
- tags
- status
- publication date
- featured flag
- SEO metadata

### 5.4 Gallery

Supports:

- albums
- cover images
- multiple photos
- captions
- event dates
- sorting
- visibility

### 5.5 Documents

Supports:

- document title
- category
- file
- description
- publication date
- download visibility
- version
- display order

Example documents include academic calendars, brochures, guides, policies, and announcements.

### 5.6 Admissions / Registration

Supports reusable admission programs:

- title
- academic year
- status
- description
- hero image
- opening/closing date
- target institution
- requirements
- registration steps
- schedules
- fees
- FAQs
- external registration URL
- contact information
- brochure/document

### 5.7 Academic Calendar

Supports:

- academic year
- term/semester
- title
- date range
- uploaded PDF
- optional highlighted events
- active status

### 5.8 Menus

Admin can configure:

- primary navigation
- footer navigation
- nested menu items
- internal links
- external links
- visibility
- order

### 5.9 Website Settings

Admin can manage:

- organization name
- logo
- favicon
- contact information
- social media
- primary/secondary brand colors
- default SEO
- default sharing image
- footer text
- maintenance mode
- analytics identifiers where configured

### 5.10 SEO

Each indexable content item can define:

- SEO title
- SEO description
- canonical URL
- robots setting
- social image

System should generate:

- sitemap
- canonical URLs
- Open Graph metadata
- basic structured data where appropriate

### 5.11 User & Access Management

Roles:

- Super Admin
- Admin
- Editor
- Institution Manager
- Admissions Manager

Permissions should be resource/action based.

### 5.12 Dashboard

Dashboard should show:

- published content count
- draft count
- institutions count
- active admissions programs
- upcoming events
- recent admin activity
- quick actions

## 6. Editorial Workflow

States:

- Draft
- Scheduled
- Published
- Archived

Publishing rules:

- Draft is never public.
- Scheduled becomes public at its publication time.
- Published content is public unless manually unpublished.
- Archived content is not publicly indexed.

## 7. Public Sitemap

Suggested pages:

- `/`
- `/about`
- `/institutions`
- `/institutions/{institution}`
- `/news`
- `/news/{post}`
- `/articles`
- `/articles/{post}`
- `/announcements`
- `/events`
- `/gallery`
- `/gallery/{album}`
- `/documents`
- `/admissions`
- `/admissions/{program}`
- `/academic-calendar`
- `/contact`

## 8. MVP Acceptance Criteria

The MVP is acceptable when:

- admin can log in
- admin can manage homepage sections
- admin can manage institutions
- admin can publish news/articles
- admin can manage gallery albums/photos
- admin can upload documents
- admin can manage admissions information
- admin can manage menus/settings
- roles and permissions work
- public pages are responsive
- SEO metadata renders correctly
- important flows have automated tests
- no reference-site branding/content remains
