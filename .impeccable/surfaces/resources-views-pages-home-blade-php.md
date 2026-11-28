---
version: 1
slug: "resources-views-pages-home-blade-php"
primary_target: "resources/views/pages/⚡home.blade.php"
related_targets: ["resources/views/pages/books/⚡show.blade.php","resources/views/pages/admin/⚡books.blade.php","resources/views/layouts/auth.blade.php","resources/views/layouts/app.blade.php"]
---

# Resensia — catalog surface brief

## Scope & visitor mode

Web app. Primary surface `/` (catalog + search), with the book record at `books.show`, the cataloguing desk at `admin`, and the shared auth/settings/error surfaces. Visitor mode: **Operate** — readers search, scan records, open a book, read and write a review; admins maintain the catalog. Reading is served inside a working catalog, not as a separate editorial surface. Audience: readers browsing books, plus recruiters evaluating the finished Laravel product.

## Direction contract

**THESIS** — A public library's card catalog rebuilt as the working product: every book is a typed record, every rating a stamp, and the catalog is the drawer you search. Not a bookstore display and not a generic SaaS grid.

**OWN-WORLD** — Cool manila ground `#e7e3d8`, card stock `#f3efe4`, deep institutional green `#243f38`, ink `#1c1d19`, steel `#6d7a76`, ochre action `#b58a3c`, stamp red `#b23a2c`. Archivo for UI and display; JetBrains Mono for call numbers, dates, metadata, and stamps. Flat card stock, one-pixel rules, punched holes, red rubber stamps. No faux wood, no paper textures, no serif. Standard web search, buttons, inputs, table, and pagination; the record card is the only exotic container.

**STORY** — The visitor sees a working catalog that behaves like a library's record system: search a title, pull a card, read the record and reader slips, sign in to stamp a review. The recruiter sees the whole Laravel product through a coherent, legible surface. The memorable moment is the card pulling forward and the red rating stamp landing in its field.

**FIRST VIEWPORT** — 1440 × 900. Deep-green 64px shell: `RESENSIA.` wordmark left, `Katalog`, a mono search field on non-home surfaces, `Masuk` / `Daftar` right. On the manila ground, `Katalog buku.` in Archivo 800 at 62–70px, two lines, top-left; right-aligned mono `10 kartu · 9 ulasan / disusun dari yang terbaru / setiap pembaca, satu catatan.` Below, a full-width drawer panel with an 8px green top rail, a mono header `KARTU KATALOG — SEMUA JUDUL`, the live search, and an ochre `SEMUA KARTU / TERBARU` label. Four card records across; the newest is pulled forward with a `DITARIK` tag; each has a call-number rail, a 2:3 cover, title, author/year, a red rating stamp, and `LIHAT KARTU →`. Pagination below the fold. At 390px the shell stacks, the cards form two columns, and the pulled card stays first. Primary action: the search field and the card links.

**FORM** — The Card Catalogue, position 5 of 7 grounded directions, chosen by the roll. seed:79a03f0600b2c585.

**FINISH** — unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance.
