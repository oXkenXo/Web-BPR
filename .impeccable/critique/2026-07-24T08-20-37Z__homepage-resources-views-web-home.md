---
target: homepage (resources/views/web/home)
total_score: 19
max_score: 36
na_heuristics: 7
p0_count: 2
p1_count: 1
timestamp: 2026-07-24T08-20-37Z
slug: homepage-resources-views-web-home
---
Method: dual-agent (A: design review · B: detector/grep evidence)

## Design Health Score

| # | Heuristic | Score | Key Issue |
|---|-----------|-------|-----------|
| 1 | Visibility of System Status | 2 | No field-level live validation or upload-progress state on e-form file inputs (up to 8MB) |
| 2 | Match System / Real World | 3 | Solid — Indonesian language, familiar KTP/NIK/kecamatan flow |
| 3 | User Control and Freedom | 2 | Promo-card social icons use `onclick="event.preventDefault()"` — visible, styled buttons that do nothing |
| 4 | Consistency and Standards | 1 | Homepage product card and `/produk` listing card render different info for the same entity; `#005371` hover color re-implemented as raw hex in 4 files instead of the existing `on-secondary-container` Tailwind token |
| 5 | Error Prevention | 2 | NIK field `maxlength="16"` not adapted when Passport/KITAS identity type is selected in the same step |
| 6 | Recognition Rather Than Recall | 3 | Solid — explicit Indonesian labels throughout |
| 7 | Flexibility and Efficiency | n/a | Marketing/onboarding site; no power-user path expected |
| 8 | Aesthetic and Minimalist Design | 2 | Footer mixes Tailwind utilities with 29 inline `style=` attributes and inline `onmouseover`/`onmouseout` JS |
| 9 | Error Recovery | 2 | Server-side validation error banner doesn't scroll/jump to the offending step tab |
| 10 | Help and Documentation | 2 | No inline help near the 12-field employer-address block or KTP/selfie upload trust copy |
| **Total** | | **19/36** | **Acceptable (borderline toward Poor)** |

## Design Specificity Verdict

**LLM assessment**: Largely generic at the token layer. `tailwind.config.js` exports a wholesale Material Design 3 token set (`surface-container-low`, `on-tertiary-fixed`, `tertiary-container`, `error-container`, `inverse-surface`, etc.) — dozens of tokens with near-zero actual usage; only `primary-*`/`secondary-*`/`on-background`/`surface-variant` are consumed. This reads as unmodified theme-generator output any product could reuse unchanged. The `premium-gradient` hero device and the regulator-badge footer are the only genuinely authored, product-specific elements. Copy authorship is inconsistent: real institutional voice in the footer disclosure vs. stock hard-sell filler elsewhere.

**Deterministic scan**: Confirms and sharpens this. The CLI detector could not run at all (Blade `.blade.php` isn't a supported extension — 0 files scanned, not "clean"). Grep evidence corroborates the consistency gap directly: `#005371` is already a named token (`on-secondary-container` in `tailwind.config.js:84`) yet 4 separate files (`hero.blade.php`, `products.blade.php`, `promo.blade.php`, `promotions/index.blade.php`) bypass it with a raw arbitrary hex — genuine token drift, not a false positive. Two more colors (`#00a2ed`, `#003333`) are used 7+ times but aren't tokenized at all. Footer carries 29 of the site's 39 total inline `style=` attributes. **False positives excluded from this verdict**: the 6 social-brand icon colors (Facebook/Instagram/etc.) are expected one-offs, not drift; alt-text and aria-label coverage is actually good (22/22 images, 27 aria-labels) and should not be read as a gap.

**Visual overlays**: Not available — no dev server was running and no browser automation tool exists in this environment, so no browser-injected evidence was captured. Both assessments are code-level reads only.

## Overall Impression

The system is more disciplined than it looks at first glance — the Two-World Rule (dark gradient sections = institutional trust, white cards = transactional content) is genuinely implemented, not just documented after the fact. But two trust-critical bugs (divergent WhatsApp numbers, an e-form CTA that can silently reroute to an external app via CMS data) sit directly in the highest-stakes moments for a regulated bank's first-time visitor, and the token layer is 80%+ unused Material-3 boilerplate riding alongside an authored teal identity that never got fully carried through.

## What's Working

- **The Two-World Rule holds up in code, not just in the DESIGN.md description**: every hero/page-header banner consistently uses `premium-gradient`; every content section is consistently white-card based.
- **The e-form's step validation is genuinely considerate**: it validates forward-only rather than nagging on every keystroke — a real anti-friction choice for a less digitally-literate audience (matches PRODUCT.md's stated user).
- **The regulator footer block (OJK/BI/LPS + LPS link)** is prominent and unmissable, matching the binding brand commitment recorded in PRODUCT.md/DESIGN.md.

## Priority Issues

**[P0] Two different WhatsApp numbers shown to customers**
Why it matters: `footer.blade.php` shows `6282119536338`; `web/products/index.blade.php` hardcodes `wa.me/628123456789` (looks like a placeholder) for the same "contact us" action. A first-timer trying to verify legitimacy before uploading KTP/selfie will notice this and lose trust.
Fix: source the WhatsApp number from `SettingService`/`config/bank.php` everywhere; delete the hardcoded literal in `products/index.blade.php`.
Suggested command: `/impeccable harden`

**[P0] Homepage's primary CTA can silently reroute to an external app**
Why it matters: `hero.blade.php` resolves "Pembukaan Rekening" via `$banners->first()->link_url ?? route('eform.create')` — whatever a CMS-managed banner points to (the review found it currently promoting a third-party "BDS Pay" app) can override the bank's own account-opening flow, while the header's own CTA always points to `route('eform.create')`. Two different destinations for "open an account" on the same page, one of them CMS-mutable.
Fix: decouple the hero CTA from banner `link_url`; hero CTA should always route to `eform.create`, banners should carry their own separate CTA if needed.
Suggested command: `/impeccable harden`

**[P1] Product card is a different component on the homepage vs. `/produk`**
Why it matters: the homepage teaser card shows a type badge, description, and "Cek Detail" button; the canonical `/produk` listing shows only a centered title for the same product — inconsistent information scent, forces users to re-learn the pattern (Nielsen #4).
Fix: extract one shared `<x-product-card>` Blade component and use it in both places.
Suggested command: `/impeccable layout`

**[P2] `services.blade.php` matches CMS titles by lowercased string to build links**
Why it matters: renaming a service in the Filament admin (e.g. "ATM Cardless" → "ATM Tanpa Kartu") silently breaks its link to `#` with no error — a content-editor trap, not a code bug that will surface in testing.
Fix: add an explicit `slug`/`key` field to the Service model instead of string-matching titles.
Suggested command: `/impeccable harden`

**[P2] Footer is the one component "outside" the design system**
Why it matters: 29 of 39 site-wide inline `style=` attributes live here, plus inline `onmouseover`/`onmouseout` JS mixed into Tailwind markup, plus 5 social icons at 40×40px (under the 44px touch-target guideline) — the footer doesn't participate in the token system the rest of the site follows.
Fix: rebuild footer layout with Tailwind flex/grid utilities and `focus-visible`/hover classes instead of inline style + inline event handlers; bump icon buttons to 44px.
Suggested command: `/impeccable layout`

**[P3] Decorative social icons on promotion cards do nothing**
Why it matters: `promo.blade.php` renders styled, hoverable share icons with `onclick="event.preventDefault()"` — a visible control with zero function (Nielsen #3).
Fix: wire to real share intents or remove.
Suggested command: `/impeccable polish`

## Persona Red Flags

**Jordan (First-Timer, low digital literacy)**: The e-form's 3 step-tabs undersell a ~40-field form that repeats a full 4-level region cascade (province → regency → district → village) twice — once for home address, again for employer address. The NIK field caps at 16 characters regardless of Passport/KITAS being a valid selectable identity type in the same step. High risk of abandonment or invalid submissions partway through.

**Riley (Stress-Tester)**: The hero CTA's dependency on unrelated CMS banner data is exactly the kind of coupling a stress-tester would flag — clicking "Pembukaan Rekening" behaves differently depending on what an admin last set in an unrelated Banner record.

**Casey (Mobile)**: E-form photo/KTP uploads are capped at 2MB with no client-side compression, while modern phone camera JPEGs routinely exceed that — silent rejections at exactly the primary conversion action, on the persona most likely to be uploading straight from a phone camera.

## Minor Observations

- `tailwind.config.js` carries ~15 unused Material-3 tokens (`tertiary*`, `error-container`, `inverse-*`) — dead weight from an unmodified theme export, not a deliberate design decision.
- Nav "Layanan" links to a same-page anchor (`url('/#layanan')`) even though a dedicated `layanan.index` route already exists in `routes/web.php`.
- Generic alt text on a few images (`alt="Logo Burung"`, `alt="OJK"`) is present but low-value — not a violation, just an easy quality upgrade.

## Questions to Consider

- Is "BDS Pay" actually this bank's own product? If so, why does the homepage brand it separately from "BPR Kerta Raharja" instead of presenting one unified identity?
- Why does the canonical `/produk` listing page show *less* information per card than the homepage teaser for the same underlying data?
- If a redesign is on the table anyway — should the ~15 unused Material-3 tokens be deleted and replaced with a smaller, fully-intentional palette that matches whatever new visual world gets chosen, rather than carried forward as dead weight?
