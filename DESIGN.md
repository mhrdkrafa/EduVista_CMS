# EduVista CMS — Design System

## 1. Design Direction

The public website should feel:

- modern
- trustworthy
- institutional
- welcoming
- clean
- highly readable
- mobile-first

Do not visually imitate the reference school website. Use only general feature inspiration.

## 2. Visual Principles

### Hierarchy

Every section should have:

1. clear section label where useful
2. concise heading
3. supporting copy
4. primary action where needed

### Scannability

Prefer:

- short paragraphs
- cards
- lists
- badges
- statistics
- clear headings
- strong whitespace

Avoid large walls of text on homepage sections.

## 3. Color System

Use semantic tokens instead of hardcoded colors throughout components.

Example:

```text
primary
primary-foreground
secondary
accent
surface
surface-muted
text
text-muted
border
success
warning
danger
```

Default palette should be neutral and professional. The exact brand palette is configured per project and must not be copied from a reference site.

## 4. Typography

Recommended hierarchy:

- Display: homepage hero
- H1: page title
- H2: major section
- H3: card/subsection
- Body: 16px baseline
- Small: metadata

Use a maximum readable text width for long-form content.

## 5. Layout

Desktop:

- max-width container
- generous horizontal padding
- 12-column grid where appropriate

Mobile:

- single-column default
- stacked CTAs
- horizontally scrollable chip/filter groups only where appropriate
- touch targets at least approximately 44px

## 6. Components

Core reusable components:

- Navbar
- Mobile menu
- Footer
- Hero
- Section header
- Button
- Badge
- Institution card
- Post card
- Event card
- Gallery card
- Document card
- Statistic card
- CTA banner
- Breadcrumbs
- Pagination
- Empty state
- Alert
- FAQ accordion

## 7. Homepage Composition

Suggested order:

1. Header
2. Hero
3. Trust/organization introduction
4. Institution overview
5. Key statistics
6. Programs/features
7. Featured news
8. Upcoming events
9. Gallery preview
10. Admissions CTA
11. Contact/footer

The exact order must remain configurable through homepage sections.

## 8. Responsive Rules

Breakpoints should follow Tailwind conventions unless project requirements dictate otherwise.

Every component must be tested at:

- small mobile
- large mobile
- tablet
- laptop
- desktop

Do not depend on hover for essential interactions.

## 9. Accessibility

- semantic landmarks
- proper heading order
- keyboard navigation
- visible focus states
- alt text for meaningful images
- decorative images marked appropriately
- sufficient color contrast
- form labels and validation messages
- accessible modal/dialog behavior

## 10. Content Editor Experience

Filament forms should be organized:

- Basic Information
- Content
- Media
- Publishing
- SEO
- Advanced

Avoid presenting 30+ fields in one undifferentiated form.

## 11. Design Tokens

Keep global design tokens in one place.

Example:

```css
:root {
    --radius-sm: 0.375rem;
    --radius-md: 0.625rem;
    --radius-lg: 1rem;
    --container-max: 80rem;
}
```

Brand colors should be configured through a project theme rather than duplicated in every component.

## 12. Animation

Use subtle motion only:

- fade
- slide
- hover elevation
- accordion transitions

Respect `prefers-reduced-motion`.

No animation should block access to content.
