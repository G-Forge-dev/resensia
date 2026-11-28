---
name: Resensia
description: A public library card catalogue rebuilt as a working book catalog and reader-review product.
colors:
  paper: "#e7e3d8"
  surface: "#f3efe4"
  tray: "#ded9cc"
  ink: "#1c1d19"
  muted: "#4f5a54"
  steel: "#6d7a76"
  line: "#bdb7a8"
  shell: "#243f38"
  shell-deep: "#1a302a"
  ochre: "#b58a3c"
  ochre-light: "#c79a4a"
  ochre-deep: "#7a5720"
  stamp: "#a33226"
  stamp-deep: "#7d241b"
  bone: "#f3efe4"
typography:
  display:
    fontFamily: "'Archivo', ui-sans-serif, system-ui, sans-serif"
    fontSize: "68px"
    fontWeight: 800
    lineHeight: 0.9
    letterSpacing: "-0.04em"
  headline:
    fontFamily: "'Archivo', ui-sans-serif, system-ui, sans-serif"
    fontSize: "50px"
    fontWeight: 800
    lineHeight: 0.94
    letterSpacing: "-0.04em"
  title:
    fontFamily: "'Archivo', ui-sans-serif, system-ui, sans-serif"
    fontSize: "30px"
    fontWeight: 800
    lineHeight: 1.2
    letterSpacing: "-0.035em"
  subtitle:
    fontFamily: "'Archivo', ui-sans-serif, system-ui, sans-serif"
    fontSize: "24px"
    fontWeight: 800
    lineHeight: 1.33
    letterSpacing: "-0.035em"
  card-title:
    fontFamily: "'Archivo', ui-sans-serif, system-ui, sans-serif"
    fontSize: "18px"
    fontWeight: 700
    lineHeight: 1.12
    letterSpacing: "-0.03em"
  body:
    fontFamily: "'Archivo', ui-sans-serif, system-ui, sans-serif"
    fontSize: "15px"
    fontWeight: 400
    lineHeight: 1.625
    letterSpacing: "0em"
  body-small:
    fontFamily: "'Archivo', ui-sans-serif, system-ui, sans-serif"
    fontSize: "14px"
    fontWeight: 400
    lineHeight: 1.625
    letterSpacing: "0em"
  label:
    fontFamily: "'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "10px"
    fontWeight: 500
    lineHeight: 1
    letterSpacing: "0.16em"
  meta:
    fontFamily: "'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "9px"
    fontWeight: 400
    lineHeight: 1.6
    letterSpacing: "0.05em"
  button:
    fontFamily: "'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace"
    fontSize: "10px"
    fontWeight: 600
    lineHeight: 1
    letterSpacing: "0.12em"
rounded:
  control: "2px"
  record: "0px"
  circle: "9999px"
spacing:
  "1": "4px"
  "2": "8px"
  "2.5": "10px"
  "3": "12px"
  "3.5": "14px"
  "4": "16px"
  "5": "20px"
  "6": "24px"
  "8": "32px"
  "10": "40px"
  "16": "64px"
components:
  button-accent:
    backgroundColor: "{colors.ochre}"
    textColor: "{colors.ink}"
    typography: "{typography.button}"
    rounded: "{rounded.control}"
    padding: "0 16px"
    height: "40px"
  button-accent-hover:
    backgroundColor: "{colors.ochre-light}"
    textColor: "{colors.ink}"
    typography: "{typography.button}"
    rounded: "{rounded.control}"
    padding: "0 16px"
    height: "40px"
  button-ghost:
    backgroundColor: "transparent"
    textColor: "{colors.ink}"
    typography: "{typography.button}"
    rounded: "{rounded.control}"
    padding: "0 16px"
    height: "40px"
  button-ghost-hover:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    typography: "{typography.button}"
    rounded: "{rounded.control}"
    padding: "0 16px"
    height: "40px"
  button-danger:
    backgroundColor: "{colors.stamp}"
    textColor: "{colors.bone}"
    typography: "{typography.button}"
    rounded: "{rounded.control}"
    padding: "0 16px"
    height: "40px"
  button-danger-hover:
    backgroundColor: "{colors.stamp-deep}"
    textColor: "{colors.bone}"
    typography: "{typography.button}"
    rounded: "{rounded.control}"
    padding: "0 16px"
    height: "40px"
  field:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    typography: "{typography.body-small}"
    rounded: "{rounded.control}"
    padding: "0 12px"
    height: "44px"
  site-header:
    backgroundColor: "{colors.shell}"
    textColor: "{colors.bone}"
    rounded: "{rounded.record}"
    padding: "0 24px"
    height: "68px"
  record-card:
    backgroundColor: "{colors.surface}"
    textColor: "{colors.ink}"
    rounded: "{rounded.record}"
    padding: "14px"
  rating-stamp:
    backgroundColor: "transparent"
    textColor: "{colors.stamp}"
    typography: "{typography.label}"
    rounded: "{rounded.record}"
    padding: "4px 8px"
  catalogue-drawer:
    backgroundColor: "{colors.tray}"
    textColor: "{colors.ink}"
    rounded: "{rounded.record}"
    padding: "10px"
---

# Design System: Resensia

## Overview

**Creative North Star: "The Card Catalogue"**

Resensia is a public library's card catalog rebuilt as the working product. The catalog is a drawer you search; each book is a typed record with a call-number rail, a 2:3 cover, and a rating stamp; each review is a reader's slip filed below the record. Nothing is presented as a generic product tile. Paper stock, one-pixel rules, deep institutional green chrome, typewriter metadata, and red rubber stamps carry the whole surface.

The personality is plain, warm, and exact. Archivo 800 gives the headings a blunt, confident weight; JetBrains Mono provides the record grammar for years, call numbers, counts, dates, and field labels. Ochre is the one action color; red is the ink the library uses to mark a rating, a pulled card, an ownership note, or a destructive decision. Density is operational rather than editorial: small labels, thin rules, aligned numbers, and generous reading width for the prose that matters.

The system is deliberately narrow. There is one light surface, one display family, one accent, and one catalog moment: the newest card pulled ten pixels forward with its `DITARIK` flag. Restraint is what makes that moment legible. The result should feel like a real small reading product in Indonesian, not a SaaS demo dressed as a library.

**Key Characteristics:**
- Deep green shell over a warm manila-paper ground with card-stock panels.
- Archivo 800 display headlines set against JetBrains Mono record data.
- Ochre for actions; darkened stamp red for ratings, marks, and destruction.
- Square record stock, one-pixel rules, and only a 2px radius on controls.
- One pulled card per unfiltered first catalog page; everything else sits flat.
- Light-only, keyboard-operable, and Indonesian throughout.

## Colors

A library palette: warm manila paper and card stock, institutional green chrome, ochre for action, and a stamp red that behaves like ink rather than decoration.

### Primary
- **Ochre** (#b58a3c): the action color. It fills primary buttons (`Daftar`, `Tambah buku`, `Kirim ulasan`, `Simpan`), colors the active catalog filter marker, `::selection`, and the global focus treatment. Hover moves to **Ochre Light** (#c79a4a); **Ochre Deep** (#7a5720) carries label text on tinted ochre grounds and the focus outline on ochre controls.

### Secondary
- **Stamp Red** (#a33226): the marking ink. It draws rating stamps, the `DITARIK` flag, `ULASANMU`, `SAMPUL ASLI`/`SAMPUL CADANGAN`, validation errors, and destructive actions; **Stamp Deep** (#7d241b) is destructive hover only. The direction targeted a brighter #b23a2c; the shipped value was darkened so stamp text clears AA contrast on card stock. The build wins.

### Tertiary
- **Institutional Green** (#243f38): the site shell, the 8px catalog drawer rail, the 6px panel rail on auth, settings, and error cards, and the `Terang` badge. **Shell Deep** (#1a302a) is the header hairline and the base of the modal scrim.

### Neutral
- **Manila Paper** (#e7e3d8): the page ground and the quiet hover fill for ghost controls.
- **Card Stock** (#f3efe4): every record, panel, field, and review surface. It doubles as **Bone** for text on green or red.
- **Drawer Tray** (#ded9cc): the inset field the catalog drawer sits in, one shade deeper than the page.
- **Ink** (#1c1d19): display and body text; a warm near-black.
- **Muted** (#4f5a54): supporting copy, metadata, field labels, and inactive states.
- **Steel** (#6d7a76): quiet structural gray, used mainly for the scrollbar.
- **Rule** (#bdb7a8): every one-pixel border and divider. Internal separators step down to the same rule at 70% opacity.

### Named Rules
**The Light-Only Rule.** The product has one light surface. There is no dark theme, no theme switch, and the appearance page says so in plain Indonesian. Do not add dark tokens or a second palette for night reading.

**The Stamp Rule.** Red is an ink that marks an act: a rating, a pulled card, an ownership note, an error, a destructive choice. Rating and ownership marks are outlined rectangles; the pulled tag is a solid red flag at the card edge. None of them is a rounded pill or a generic badge color.

**The Ochre Action Rule.** Ochre marks what the reader can do or where they are in the catalog. It fills primary buttons and tints the active filter; it is not a page wash, a decorative border, or a second surface.

## Typography

**Display Font:** Archivo (with ui-sans-serif, system-ui, sans-serif)
**Body Font:** Archivo (same stack)
**Label/Mono Font:** JetBrains Mono (with ui-monospace, SFMono-Regular, Menlo, monospace)

**Character:** A blunt grotesque for reading and headlines, paired with a typewriter mono for everything the catalog records. Archivo says "book"; JetBrains Mono says "this book has a call number, a year, a count, and a stamp." The split is the identity, not a garnish.

### Hierarchy
- **Display** (800, 50/62/68px, 0.9, -0.04em): the home hero `Katalog buku.` only. Two tight lines at every size. The direction projected 62–70px; the shipped hero is 50/62/68px.
- **Headline** (800, 38–50px, 0.92–0.94, -0.04em): the book title at 38→50px; admin and settings page titles at 40→50px; the error code is a 64px numeral at line-height 1.
- **Title** (800, 30px, 1.2, -0.035em): section headings such as `Ulasan pembaca`.
- **Subtitle** (800, 24px, 1.33, -0.035em): modal titles, `Tulis ulasanmu`, and empty-state headings.
- **Card title** (700, 18px, 1.12, -0.03em): book titles on catalog records.
- **Body** (400, 14–15px, 1.625): intro copy, synopsis, review prose, and form help. The synopsis caps at 65ch; review bodies run to the record column width.
- **Label** (500, 10px mono, 1, 0.16em, uppercase): `.mono-label` section labels and field labels; in-card record headers step to 9px at 0.10–0.14em.
- **Meta** (400, 8–10px mono, 1.6, 0.05em): call numbers, years, counts, dates, slugs, table figures, and the footer. 8px is the floor, used only for tags and stamp counts.
- **Button** (600, 10px mono, 1, 0.12em, uppercase): every button and text control.

### Named Rules
**The Call-Number Rule.** Any fact the catalog keeps — call number, year, count, date, slug, footer, field hint — is set in JetBrains Mono at 8–10px, often uppercase with wide tracking. Reader-facing prose is never mono; those catalog facts are never set in Archivo. Keep the two jobs separate.

**The Tight Cap Rule.** Display tracking stops at -0.04em and display weight at 800. Archivo 900 belongs to the wordmark alone. If a heading needs more force, shorten it; do not squeeze or blacken it further.

## Layout

The page container is 1200px with 16px gutters on mobile and 24px from 640px up. The shell header is 64px on mobile and 68px from 640px. Vertical rhythm uses 32–64px section steps; local spacing uses the 4px scale (4, 8, 10, 12, 14, 16, 20, 24, 32, 40, 64).

The home is a title block over a full-width drawer. The title block pairs the two-line hero with right-aligned mono counts (`10 kartu · 9 ulasan / disusun dari yang terbaru / setiap pembaca, satu catatan`) and closes on a rule. The drawer is a `#ded9cc` tray with 10px padding; inside it an 8px green top rail frames a mono header row, the live search, and an ochre `SEMUA KARTU / TERBARU` filter marker. The record grid is 2 columns below 768px, 3 at 768–1023px, and 4 from 1024px, with 16px gaps. Cards are 14px padded and use 2:3 cover frames.

The book record is a 320px sticky cover rail beside a fluid record column from 1024px, with a 32px gap; below that it stacks. The review slip and the reader slips share the record column. Settings is a 220px navlist beside a content column, separated by a one-pixel rule, stacking under 768px. Auth centers a 448px card in a paper frame without the green shell; error pages keep the shell and center a 512px card. Admin is a full-width surface panel holding a table with a 880px minimum width and horizontal scroll on narrow screens.

The footer is pinned to the bottom on short pages by a flex-column body and a `flex-1` main. It is a single rule with 9px mono uppercase copy, 24px vertical padding on app surfaces and 16px on auth and error pages.

### Named Rules
**The Record Card Rule.** A book in the catalog is a typed record, not a generic image card. It carries a punched hole, a `R.NN / YEAR` rail, a 2:3 cover, title, author/year, a rating stamp, and `LIHAT KARTU →`. Do not reduce it to a thumbnail, a title, and a button.

**The In-Card Header Rule.** Record headers (`KARTU KATALOG — SEMUA JUDUL`, `LEMBAR KATALOG / BUKU`, `SLIP ULASAN / BARU`, `PENGATURAN / AKUN`, `FORMULIR PERPUSTAKAAN / AKSES`, `FORMULIR KATALOG / BARU`) live inside the card, panel, or dialog they describe; panels carry the green rail above the header, dialogs use the header at the top of the modal. There is no floating page eyebrow above a page title.

## Elevation & Depth

Paper is flat. Depth comes from tonal layering — the darker drawer tray, the green rail, the one-pixel rules, and the card stock sitting above the page — not from ambient shadow. The only lifted object is the newest record: it sits 10px above its row with a soft paper shadow and the `DITARIK` flag. Pointer hover earns a 4px lift and a softer shadow; the pulled card gains another 2px. Modals and the toast are the only other floating surfaces. There are no gradients, glows, or colored shadows.

### Shadow Vocabulary
- **Card hover** (`0 14px 24px -20px rgba(28, 29, 25, 0.65)`): any record card under the pointer, paired with `translateY(-4px)`.
- **Pulled card** (`0 22px 30px -18px rgba(28, 29, 25, 0.62)`): the single newest card on the unfiltered first page, paired with `translateY(-10px)`.
- **Pulled card hover** (`0 28px 36px -18px rgba(28, 29, 25, 0.68)`): the pulled card under the pointer, at `translateY(-12px)`.
- **Modal** (`0 28px 70px -35px rgba(28, 29, 25, 0.65)`): dialogs over a `rgba(26, 48, 42, 0.58)` scrim with 2px blur.
- **Focus ring** (`2px` outline, `2px` offset): ochre by default; Ochre Deep on ochre-filled controls.

### Named Rules
**The Flat-At-Rest Rule.** Paper surfaces are flat at rest. Shadow is reserved for the pulled card, pointer hover, and overlays. Do not give every card an ambient shadow or use shadow to separate sections; use a rule or a tonal step.

**The One Pull Rule.** Exactly one record is pulled per catalog view: the newest card on the unfiltered first page. Search results and later pages are flat. The pull is the memorable moment; repeating it removes its meaning.

## Shapes

The form language is square stock and thin rules. Record cards, cover frames, review slips, stamps, pagination cells, avatars, and panels are square (0 radius). Only controls and overlays — buttons, inputs, textareas, modals, and the settings navlist — take the 2px radius. Borders are always 1px `--color-line`, stepping to 70% for internal dividers.

The recurring silhouette is the card: a punched 8px hole at the top center, a thin call-number rail, a 2:3 cover, a rule, and a stamp. The drawer adds an 8px green top rail; auth, settings, and error panels use a 6px green rail. Rating stamps are 2px outlined rectangles rotated -2°. No pill or circle containers; the only circular geometry is the punched hole, the scrollbar thumb, and icon glyphs.

### Named Rules
**The Square Stock Rule.** Books and paper are square. Only controls and dialogs get the 2px corner. Never round a record card, a cover frame, a stamp, a pagination cell, or an avatar to make it friendlier.

## Components

### Buttons
Typewriter labels on squared ochre, ruled, and red controls.
- **Shape:** 2px radius, 40px height, 1px border, 10px mono 600 uppercase at 0.12em; 8px icon gap.
- **Primary:** ochre fill with ink text; hover raises the fill to Ochre Light. Focus uses a 2px Ochre Deep outline at 2px offset. Disabled drops to 50% and ignores pointers.
- **Secondary / Ghost:** transparent with a rule border and ink text; hover turns the border ink and the fill paper.
- **Danger:** stamp fill with bone text; hover moves to Stamp Deep. Its focus ring is stamp, not ochre.
- **Header CTA:** `Daftar` uses the accent treatment at 36px height and 12px horizontal padding to fit the shell.

### Chips
There are no chips or pills. Catalog state is a rectangular mono marker: `SEMUA KARTU / TERBARU` is an ochre-tinted label with a 1px ochre border; `ULASANMU`, `SAMPUL ASLI`, and `SAMPUL CADANGAN` are outlined stamps. A new status uses an outline stamp, not a rounded chip.

### Cards / Containers
- **Corner Style:** square (0) for record cards, panels, cover frames, and review slips; 2px only for controls and modals.
- **Background:** card stock on manila paper; the drawer tray sits one step darker.
- **Shadow Strategy:** flat at rest; see Elevation & Depth.
- **Border:** 1px rule; internal rules at 70%.
- **Internal Padding:** 14px on record cards; 20–28px on panels; 10px tray padding around the drawer.

### Inputs / Fields
- **Style:** 1px rule border, 2px radius, card-stock fill, ink text. The shared field is 44px high; the home and header searches are 40px and 36px. Search inputs use mono 11–12px; form inputs use 14px Archivo. Placeholders are muted.
- **Focus:** ochre border plus a 2px ochre ring at 25–30% opacity. The global focus-visible outline is a 2px ochre outline at 2px offset; ochre controls override it to Ochre Deep.
- **Labels and help:** mono 10px uppercase at 0.14em in muted; descriptions and counters at 10px mono muted.
- **Error:** a 10px mono stamp message below the field; fields keep their normal border rather than turning red.

### Navigation
- **Shell:** deep green, 64/68px high, with a 21px Archivo 900 wordmark (20px on auth) tracked at 0.14em and an ochre period. Links are 9px mono 500 uppercase at 0.12–0.14em in 70% bone, brightening to bone on hover.
- **Header search:** appears on book routes only, 36px high, bone fill, mono 11px, with a magnifier icon and a clear link.
- **Mobile:** the shell keeps the wordmark, an admin shortcut when relevant, and the account name with `Keluar` when signed in, or `Masuk` / `Daftar` when not. The catalog and admin links and the header search hide. The home search remains in the drawer.
- **Settings navlist:** 10px mono uppercase, 2px radius; the current item gets a shell border, paper fill, and shell text.
- **Footer:** one rule, 9px mono uppercase at 0.12em in muted, pinned to the bottom on short pages.

### The Record Card
The signature object. A square card-stock record with a punched hole at top center, a mono call-number rail, a 2:3 cover in a square frame, an 18px title, a mono author/year line, a red rating stamp, and a mono `LIHAT KARTU →` link whose underline darkens on hover. Below 768px the link label gives way to its arrow. At rest the card has a 1px rule and no shadow. On hover it rises 4px, darkens its border, and gains the card-hover shadow. The first card of the unfiltered first page is pulled 10px and flagged `DITARIK` in the top-right corner.

### The Rating Stamp
A 2px stamp-red rectangle rotated -2°, with a filled star and the average at 10px mono 600, and `N ULASAN` beneath at 8px. It is the only place a filled star appears in display; the empty state is plain mono `Belum ada ulasan` at 9px. Newly submitted reviews animate the stamp in over 320ms with a scale-and-rotate settle; reduced-motion users get the final state immediately.

### The Catalogue Drawer
The tray that makes the catalog a drawer: `#ded9cc` with 10px padding, an inner 8px green top rail, and a header row with the mono title, the search, and the ochre filter marker. A count line beneath reports the result set (`10 buku, diurutkan dari yang terbaru` or `Hasil untuk "..." — N buku`). The grid holds the records; the empty state is a dashed rule, a book icon, a 24px heading, and an ochre reset action.

### The Star Rating Input
Five 28px stars in a radio group. Unselected stars are outlines in muted; stars up to the chosen value are filled stamp red. The helper reads `Pilih 1–5` until a value is chosen, then `N / 5`. The radios are visually hidden but keyboard-operable; the visible star takes the focus ring. This is the only outlined-star treatment in the system.

### The Record Panel
The shared frame for auth, settings, and error surfaces: card stock, 1px rule, a 6px green top rail, and a 9px mono uppercase header inside the card. Auth uses 448px, error 512px, settings the full 1200px with a 220px navlist. The auth surface is the quiet exception to the shell: the page header drops to paper with an ink wordmark. The already-reviewed notice is a separate shell-tinted slip without the rail.

### Pagination
28px square cells with 1px rules and 9px mono numbers. The current page is an ink block with paper text; other pages are card stock with muted text, turning ink on hover. Arrows match the cells and disable at 30%. A summary line at the left reads `Menampilkan 1–10 dari 10 kartu` (or `ulasan`).

## Do's and Don'ts

### Do:
- **Do** give every catalog card a call-number rail (`R.NN / YEAR`), a 2:3 cover, a rating stamp, and `LIHAT KARTU →`; the record grammar is the identity.
- **Do** keep primary actions ochre and rating/ownership/destructive marks red.
- **Do** use 2px radius on controls and 0 on records, covers, stamps, pagination cells, and avatars.
- **Do** put mono record headers inside the panel or dialog, at the top; panels carry the green rail above it, at 9–10px uppercase with 0.10–0.16em tracking.
- **Do** keep paper surfaces flat at rest; lift only the newest card, pointer hover, and overlays with the soft shadows above.
- **Do** pull exactly one card on the unfiltered first page, 10px up with the `DITARIK` flag.
- **Do** hold 4.5:1 for body text and at least 3:1 for focus indicators and meaningful UI edges.
- **Do** keep the interface light-only, keyboard-operable, and in plain Indonesian.

### Don't:
- **Don't** add a dark theme, a theme toggle, or dark tokens; the appearance page commits the product to light.
- **Don't** place a floating kicker or eyebrow above a page title; the mono header belongs inside the card.
- **Don't** round record cards, covers, stamps, or pagination cells into friendly cards or pills.
- **Don't** introduce serif or a second display face in the interface; serif exists only inside cover imagery, not in UI type.
- **Don't** use gradients, paper textures, faux wood, or decorative photography.
- **Don't** use red as a generic accent, chip fill, or hover wash; it marks an act or an error.
- **Don't** give every card a shadow, use hard offset shadows, or float the whole grid.
- **Don't** set interface copy in mono; mono is for record facts, labels, and control text.
- **Don't** exceed -0.04em display tracking or use Archivo 900 outside the wordmark.
