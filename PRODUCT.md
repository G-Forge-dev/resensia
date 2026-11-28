# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Guest readers**: people browsing a book catalog, comparing titles, and reading other readers' reviews before deciding what to read. They should understand the catalog and its reviews without registering.
- **Members**: registered readers who want to rate a book and leave one written review. They are the audience whose participation makes the catalog useful.
- **Admin**: the catalog owner/operator who adds, edits, and removes books and their covers.
- **Evaluation audience**: recruiters and hiring managers assessing this as a junior full-stack/backend Laravel portfolio project. They are evaluating both the finished product experience and the engineering behind it.

## Product Purpose

Resensia is a book catalog with reader reviews. It gives readers a focused place to discover books and read honest opinions, and gives the catalog owner a simple admin surface for maintaining the books and covers.

As portfolio project #1, success means the application works end to end in production on Render with Neon PostgreSQL: the seeded catalog and covers load, the demo accounts work, members can review, admins can manage books, the test suite passes, and the README lets someone run and understand the project.

## Positioning

A small, complete Laravel application that is legible end to end. The distinguishing mechanism is not a bespoke social network but the finished whole: Fortify auth, member/admin roles, Eloquent relationships, one review per member per book enforced in the database, portable search, validated cover uploads stored in the database, feature tests, and a Docker deployment path. It should feel like a real product while remaining small enough for a recruiter to inspect every layer.

## Operating Context

- Guests browse and search the catalog, open a book, and read reviews.
- Members sign in to submit a 1–5 star rating and a written review; a member may review a book only once.
- Admins use one Livewire admin page to create, edit, and delete books, including optional cover uploads.
- The interface is entirely in Indonesian. Demo accounts are part of the product: `admin@resensia.test` and `member@resensia.test`, both with password `password`.
- Development uses SQLite; production uses Neon PostgreSQL. Sessions, cache, queue, and book covers live in the database so the Render filesystem can remain ephemeral.
- The seeded catalog contains 10 real, recognizable books with 10 committed cover images, 3 additional Indonesian members, and 9 reviews with varied ratings.
- Deployment is a single Docker container (NGINX + PHP-FPM) on Render; there are no external services besides Render and Neon.

## Capabilities and Constraints

- Fixed stack: Laravel 13, Livewire 4, Flux 2, Tailwind CSS 4, Fortify, Pest, SQLite (development), Neon PostgreSQL (production), Render Docker.
- Routes and behavior are fixed by the PRD: `/`, `/books/{book}`, `/books/{book}/cover`, `/admin`, and the starter kit's auth/settings routes.
- Search must work case-insensitively on title or author in both SQLite and PostgreSQL; do not use `ILIKE`.
- One review per user per book is enforced by a database unique constraint and friendly Livewire validation.
- Book slugs are generated from the title on create, remain stable on edit, and must be unique.
- Deleting a book cascades its reviews.
- Cover uploads are optional on edit; an empty upload preserves the existing cover.
- Rating input must be keyboard-operable.
- Catalogs show newest books first; home shows 12 books per page; book detail shows 5 reviews per page.
- The site must hold up at 360px, 768px, and 1280px widths.
- Do not add features outside the PRD: no review editing/deletion, "my reviews" page, genres, external cover APIs, soft deletes, REST API, dark mode, multi-language, recommendations, social features, or email notifications.
- Do not add dependencies without approval.

## Brand Commitments

- The name is **Resensia** and the product language is Indonesian.
- The voice is plain, warm, and specific; it should read like a real reading product, not a generic SaaS demo.
- Demo accounts, seeded books, and real cover images are part of the demo and should remain.
- No invented testimonials, customers, benchmarks, or claims.
- The current cream/serif/terracotta visual world is the incumbent implementation, not a binding brand asset. This redesign replaces the visual world while keeping product truth and behavior.

## Evidence on Hand

- Ten seeded books with real titles, authors, years, synopses, and committed JPEG covers in `database/seeders/covers/`.
- Nine seeded reviews from Indonesian demo members.
- Two demo accounts with verified emails.
- Existing screenshots in `docs/screenshots/`.
- No customer testimonials, press, external logos, or third-party brand permissions.

## Product Principles

1. **The demo must work end to end.** Every visible action should be real, persisted, and recoverable; no dead buttons or mock states.
2. **The whole is the portfolio.** Engineering quality should be legible through the product: clear data rules, honest states, and a coherent surface.
3. **Reading comes first.** The catalog and reviews must stay readable at every size; visual character never outranks comprehension.
4. **Indonesian throughout.** Labels, validation, empty states, and errors are part of the product, not afterthoughts.
5. **Scope discipline.** Small and finished beats broad and unfinished; do not invent features the PRD excludes.

## Accessibility & Inclusion

- All controls, including the star rating, must be operable with a keyboard.
- Layouts must remain usable at 360px, 768px, and 1280px widths.
- Text and interactive states must remain legible; do not trade contrast or focus visibility for decoration.
- Reviews and catalog information must not depend on color alone.
