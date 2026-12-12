# DENTALLY Design System

This file covers everything about the DENTALLY front end: colors, fonts, sizes, spacing, components and responsive rules. Every page uses these, so the system looks and behaves the same everywhere.

- **CSS framework:** [Tailwind CSS 3](https://v3.tailwindcss.com/) (utility classes in Blade views), built with Vite.
- **Plugins:** `@tailwindcss/forms` (clean form controls), `@tailwindcss/typography`.
- **JavaScript:** Alpine.js (comes with Livewire) for small interactions such as the sidebar, the password show/hide button and the delete dialog.
- **Where it lives:**

| File | What it holds |
|---|---|
| `resources/css/theme.css` | All brand colors and corner sizes as CSS variables (change the theme here) |
| `tailwind.config.js` | Maps the variables to class names (`bg-primary-700`, `rounded-card`, …), fonts, light mode only |
| `resources/css/app.css` | Tailwind layers + the mobile "stacked card" table style |
| `resources/js/app.js` | Loads the fonts (bundled, no Google/Bunny Fonts request) |
| `resources/views/components/` | Reusable Blade components (buttons, inputs, cards, tables, …) |

After changing any of these, run `npm run build`.

---

## 1. Colors

Colors are stored as `R G B` numbers in `theme.css`, so Tailwind opacity still works (`bg-primary-700/20`).
Use the **role names** below, never raw Tailwind colors such as `blue-600` or `gray-500` (neutrals use `slate`).

### Brand and status scales

| Role | Use it for | Main shades (hex) |
|---|---|---|
| `primary` (blue) | Brand, primary buttons, links, active menu item, focus rings | 50 `#EFF6FF` · 100 `#DBEAFE` · 600 `#2563EB` · **700 `#1D4ED8`** · 800 `#1E40AF` · 900 `#1E3A8A` |
| `accent` (sky) | Highlights, treatment badges, dentist sign-up panel, timeline dots | 50 `#F0F9FF` · 100 `#E0F2FE` · **500 `#0EA5E9`** · 800 `#075985` |
| `success` (green) | Approved, active, saved messages | 50 `#F0FDF4` · 100 `#DCFCE7` · **600 `#16A34A`** · 800 `#166534` |
| `warning` (amber) | Pending approval, "Today", needs attention | 50 `#FFFBEB` · 100 `#FEF3C7` · **400 `#FBBF24`** · 800 `#92400E` |
| `danger` (red) | Delete, reject, errors, required `*` | 50 `#FEF2F2` · 100 `#FEE2E2` · **600 `#DC2626`** · 800 `#991B1B` |
| `slate` (Tailwind) | All text and neutral greys | 400 icons · 500 hints · 600 body · 700 labels · 800 titles · 900 page titles |

Each scale has shades 50 to 900. Light shades (50–100) are backgrounds, 600–700 are solid fills and 800–900 are text on light backgrounds.

### Surfaces

| Token | Hex | Use |
|---|---|---|
| `bg-canvas` | `#F8FAFC` | Page background behind the cards |
| `bg-surface` | `#FFFFFF` | Cards, sidebar, top bar, tables, inputs |
| `border-line` | `#E2E8F0` | Default borders and dividers |

### Meaning of status colors (badges)

| Badge color | Meaning | Example |
|---|---|---|
| `green` | Done / active / approved | Active account, "Completed" appointment |
| `amber` | Pending / happening today | Pending approval, "Today" appointment |
| `blue` | Scheduled / info / role | "Upcoming" |
| `sky` | Category / type | Treatment type, specialization |
| `red` | Rejected / error | Rejected account |
| `slate` | Neutral / past | "Not completed" (past appointment the dentist has not completed) |

Portal badges on the login pages: **Admin** = dark slate, **Dentist** = sky, **Employee** = blue.

---

## 2. Typography

| Font | Used for | Weights |
|---|---|---|
| **Nunito** (`font-display`) | Page titles, card titles, the DENTALLY wordmark, big numbers | 700, 800 |
| **Nunito Sans** (`font-sans`, default) | Everything else: body text, labels, buttons, tables | 400, 600, 700, 800 |

Both fonts are bundled with the site (`@fontsource`), so they load even without an internet font service.

### Type scale

| Style | Classes | Size | Where |
|---|---|---|---|
| Page title | `font-display text-[1.75rem] font-extrabold text-slate-900` | 28px | `<x-page-header>` |
| Stat number | `font-display text-[2rem] font-extrabold` | 32px | Dashboard cards |
| Card / section title | `font-display text-lg font-extrabold text-slate-800` | 18px | `<x-card>`, profile sections, empty states, dialogs |
| Wordmark | `font-display text-2xl font-extrabold tracking-wide text-primary-700` | 24px | Sidebar, login card |
| Sidebar link | `text-[15px] font-bold` | 15px | Sidebar menu |
| Body | `text-sm text-slate-600` (page base `text-base`) | 14px / 16px | Paragraphs, table cells |
| Form label | `text-sm font-bold text-slate-700` | 14px | `<x-form-field>`, `<x-label>` |
| Button | `text-sm font-bold` | 14px | All buttons |
| Hint / meta | `text-xs text-slate-500` | 12px | Field hints, "3 days ago" |
| Overline | `text-xs font-extrabold uppercase tracking-wider text-slate-500` | 12px | Sidebar group names, table headers |
| Error | `text-sm text-danger-600` | 14px | Validation messages |

Weights: 400 regular text, 600 light emphasis, 700 (`font-bold`) labels/buttons/links, 800 (`font-extrabold`) titles and names.

---

## 3. Shape, spacing and depth

| Token | Value | Use |
|---|---|---|
| `rounded-control` | 10px (`0.625rem`) | Inputs, selects, buttons, small tiles |
| `rounded-card` | 14px (`0.875rem`) | Cards, tables, panels, alerts |
| `rounded-full` | pill | Badges, avatars, portal tag |
| `shadow-sm` | subtle | Cards, inputs, buttons |
| `shadow-2xl` | strong | Login/sign-up card only |

Spacing uses Tailwind's 4px scale:

- **Page padding:** `px-4` on phones, `sm:px-6` on tablets, `lg:px-8` on desktop. Top padding `py-6`.
- **Card padding:** `p-4 sm:p-6`. Card header `px-4 py-4 sm:px-6`.
- **Gaps:** `gap-5` between form fields, `gap-6` between cards, `gap-2` between buttons.
- **Form width:** `max-w-3xl` (dentist form) / `max-w-4xl` (other forms), centered.

---

## 4. Layout

```
┌───────────── top bar (sticky, h-16): ☰  DENTALLY        name · avatar ┐
│ sidebar (w-72, fixed)  │  page header (title, subtitle, actions)       │
│  logo + DENTALLY       │  flash message                                 │
│  [portal badge]        │  page content (cards / table / form)           │
│  Menu links            │                                                │
│  Account               │                                                │
│  user + log out        │                                                │
└────────────────────────┴────────────────────────────────────────────────┘
```

- **Sidebar:** the logo and the DENTALLY name sit on one row, with the portal badge (e.g. "Dentist Portal") underneath. It's the same for every role; only the links change (from `config/clinic.php`).
- **Hamburger (☰):** works on every screen size.
  - Phones/tablets (below 1024px): opens the sidebar as a drawer over a dark overlay. Tap outside, press ×, or press Esc to close it.
  - Desktop (1024px and up): shows or hides the sidebar. When it's hidden the content uses the full width and the logo appears in the top bar. The choice is remembered in the browser (`localStorage`).
- **Guest pages** (login, sign-up, password): a split card. The blue brand panel on the left shows on desktop only.

### Breakpoints (Tailwind defaults)

| Name | Min width | What changes |
|---|---|---|
| (base) | 0 | Phone layout: 1 column, drawer sidebar |
| `sm` | 640px | Forms go to 2 columns; more padding |
| `md` | 768px | Profile sections show title left / form right |
| `lg` | 1024px | Sidebar is fixed on the left; the hamburger shows/hides it |
| `xl` | 1280px | Dashboard and patient record use 3 columns |

### Responsive rules used everywhere

1. Nothing may be wider than the screen. Grid/flex children that hold long text get `min-w-0` and `truncate`.
2. **Tables → cards when they don't fit:** whenever an `<x-data-table>` is wider than its box (phones, tablets, a narrow window, or with the sidebar open), each row becomes a card. Every value shows its column title on the left (labels are copied from the `<th>` automatically), so there's never a cut-off column or sideways scrolling. It's checked again when the window is resized.
3. Buttons wrap with `flex-wrap gap-2`; forms are 1 column on phones and `sm:grid-cols-2` from tablets up.
4. Touch targets are at least 36px (`size-9` icon buttons, `py-2.5` buttons and inputs).

---

## 5. Components

All components are in `resources/views/components/`. Use them instead of writing new styles.

| Component | Purpose | Example |
|---|---|---|
| `<x-page-header>` | Page title, subtitle, optional eyebrow and action buttons | `<x-page-header title="Patients" subtitle="5 registered patients">` |
| `<x-card>` | White content box with an optional title, numbered step and actions | `<x-card title="Schedule" step="2">` |
| `<x-data-table>` | Tabs, search bar, filters, table, pagination; switches to stacked cards whenever the table doesn't fit | see `patients/index.blade.php` |
| `<x-filter-tabs>` | Segmented tabs above every list (gray track, white active tab, optional count pill; amber pill = needs attention). Tabs always sit on their own row above the search box and dropdowns | `<x-filter-tabs label="Filter by status" :tabs="[...]" />` |
| `<x-appointment-done>` | Green "Complete Visit" / gray "Reopen Visit" button, shown only to the admin and the appointment's own dentist | `<x-appointment-done :appointment="$a" />` |
| `<x-table-actions>` | View / Edit / Delete icon buttons for a row (pass only the allowed URLs) | `:edit="route('patients.edit', $p)"` |
| `<x-confirm-delete>` | Delete button with a confirmation dialog | used inside `<x-table-actions>` |
| `<x-button>` | Primary submit button | `<x-button>Save</x-button>` |
| `<x-link-button>` | Link that looks like a button: `primary`, `secondary`, `danger` | `<x-link-button :href="…" icon="plus">` |
| `<x-secondary-button>` / `<x-danger-button>` | Non-submit buttons | Dialogs |
| `<x-form-field>` | Label + control + hint + error message | `<x-form-field label="Gender" name="gender" required>` |
| `<x-input>` / `<x-select>` / `<x-textarea>` | Form controls; turn red automatically on a validation error | `<x-input name="patient_name" />` |
| `<x-combobox>` | "Pick or type" field: always-visible arrow, themed list that filters as you type, arrow keys + Enter, any other value allowed (used for Specialization and Treatment type) | `<x-combobox name="specialization" :options="config('clinic.specializations')" />` |
| `<x-auth-input>` | Large input with an icon and a password show/hide button | Login and sign-up |
| `<x-badge>` | Status pill or dot: `blue`, `sky`, `green`, `amber`, `red`, `slate` | `<x-badge color="amber">Today</x-badge>` |
| `<x-avatar>` | Round photo (dentist photo) or initials | `<x-avatar :dentist="$dentist" class="size-10" />` |
| `<x-empty-state>` | Icon + message when a list is empty | `<x-empty-state icon="users" title="No patients yet" />` |
| `<x-flash>` | Success / error message after an action (hides after 6s) | already in the layout |
| `<x-icon>` | Outline icons (24px grid, 1.5 stroke) | `<x-icon name="calendar" class="size-5" />` |
| `<x-application-mark>` | Tooth logo tile (`:inverted="true"` for blue backgrounds) | Sidebar, login |
| `<x-portal-badge>` | Colored "Admin/Dentist/Employee Portal" tag | Login pages |
| `vendor/pagination/tailwind` | Page numbers (Previous/Next only on phones) | `{{ $patients->links() }}` |
| `errors/*.blade.php` | Friendly 403, 404, 419, 429, 500, 503 pages | automatic |

**Icons available:** home, users, user, user-circle, calendar, clipboard, badge, key, list, mail, lock, eye, eye-slash, plus, search, pencil, trash, logout, menu, x, check-circle, check, warning, clock, chevron-right, shield, phone, arrow-left, inbox.
Icon sizes: `size-4` in buttons, `size-5` in menus and fields, `size-7`+ in empty states.

### Buttons

| Variant | Look | Use |
|---|---|---|
| Primary | `bg-primary-700` white text, hover `primary-800` | Main action: Save, Add, Book, Log in |
| Secondary | white, `border-slate-300`, slate text | Back, Cancel, extra actions |
| Danger | `bg-danger-600` white text | Delete, Reject |

Every button: `rounded-control px-4 py-2.5 text-sm font-bold shadow-sm`, and a 4px focus ring (`focus:ring-4`) for keyboard users.

### Form states

| State | Style |
|---|---|
| Default | `border-slate-300`, white background |
| Focus | `border-primary-500` + `ring-4 ring-primary-100` |
| Error | `border-danger-400` + red message under the field |
| Disabled / locked | `bg-slate-50` / `bg-slate-100` |
| Required | red `*` after the label |

---

## 6. Navigation and feedback rules

- **"Back to …" buttons** go to the page you actually came from (Dashboard, Patient Record, Appointments…), not always the module list. If there is no safe previous page, they fall back to the module list (`app/Support/BackLink.php`). After saving, you return to the same place.
- **Messages:** green box = success, red box = error, shown at the top of the page after every add / edit / delete.
- **Delete** always asks for confirmation in a dialog.
- **Validation:** checked on the server; each message appears under its field in plain language.

---

## 7. Accessibility checklist

- Text colors meet contrast on white (`slate-600` or darker for body text).
- Every icon-only button has an `aria-label` (e.g. "Edit Juan Dela Cruz").
- The active menu item has `aria-current="page"`.
- Focus rings are always visible; the sidebar closes with Esc.
- Images have `alt` text (dentist photos: "Photo of Dr. …").
