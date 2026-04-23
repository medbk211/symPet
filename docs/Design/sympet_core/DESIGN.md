---
name: SymPet Core
colors:
  surface: '#faf8ff'
  surface-dim: '#d9d9e5'
  surface-bright: '#faf8ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f3fe'
  surface-container: '#ededf9'
  surface-container-high: '#e7e7f3'
  surface-container-highest: '#e1e2ed'
  on-surface: '#191b23'
  on-surface-variant: '#434655'
  inverse-surface: '#2e3039'
  inverse-on-surface: '#f0f0fb'
  outline: '#737686'
  outline-variant: '#c3c6d7'
  surface-tint: '#0053db'
  primary: '#004ac6'
  on-primary: '#ffffff'
  primary-container: '#2563eb'
  on-primary-container: '#eeefff'
  inverse-primary: '#b4c5ff'
  secondary: '#006c49'
  on-secondary: '#ffffff'
  secondary-container: '#6cf8bb'
  on-secondary-container: '#00714d'
  tertiary: '#4e565b'
  on-tertiary: '#ffffff'
  tertiary-container: '#666f74'
  on-tertiary-container: '#e9f2f8'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dbe1ff'
  primary-fixed-dim: '#b4c5ff'
  on-primary-fixed: '#00174b'
  on-primary-fixed-variant: '#003ea8'
  secondary-fixed: '#6ffbbe'
  secondary-fixed-dim: '#4edea3'
  on-secondary-fixed: '#002113'
  on-secondary-fixed-variant: '#005236'
  tertiary-fixed: '#dbe4ea'
  tertiary-fixed-dim: '#bfc8ce'
  on-tertiary-fixed: '#141d21'
  on-tertiary-fixed-variant: '#3f484d'
  background: '#faf8ff'
  on-background: '#191b23'
  surface-variant: '#e1e2ed'
typography:
  h1:
    fontFamily: Manrope
    fontSize: 40px
    fontWeight: '700'
    lineHeight: '1.2'
    letterSpacing: -0.02em
  h2:
    fontFamily: Manrope
    fontSize: 32px
    fontWeight: '600'
    lineHeight: '1.3'
    letterSpacing: -0.01em
  h3:
    fontFamily: Manrope
    fontSize: 24px
    fontWeight: '600'
    lineHeight: '1.4'
  body-lg:
    fontFamily: Manrope
    fontSize: 18px
    fontWeight: '400'
    lineHeight: '1.6'
  body-md:
    fontFamily: Manrope
    fontSize: 16px
    fontWeight: '400'
    lineHeight: '1.6'
  label-md:
    fontFamily: Manrope
    fontSize: 14px
    fontWeight: '600'
    lineHeight: '1.4'
  caption:
    fontFamily: Manrope
    fontSize: 12px
    fontWeight: '500'
    lineHeight: '1.4'
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  xxl: 48px
  container-max: 1280px
  gutter: 24px
---

## Brand & Style

The design system is anchored in a philosophy of "Empathetic Precision." It balances the emotional warmth required for pet care with the clinical reliability of an e-commerce platform. The style is **Modern Corporate Minimalism**, utilizing heavy whitespace to reduce cognitive load and high-quality photography to build an emotional bridge with the user.

The interface prioritizes clarity and breathability. By avoiding unnecessary ornamentation, the design system ensures that product quality and essential information remain the focal points, fostering a sense of professional transparency and long-term trust.

## Colors

This design system utilizes a palette designed to feel fresh and medicinal yet inviting. 
- **Primary (Light Blue):** Used for primary actions and brand signifiers, representing stability and intelligence.
- **Secondary (Subtle Green):** Reserved for success states, health-related indicators, and secondary organic accents, symbolizing growth and vitality.
- **Tertiary (Surface Blue):** A very light tint used for section backgrounds and card hovers to soften the interface.
- **Neutrals:** A range of cool grays provides the foundation for typography, ensuring high legibility and a sophisticated, non-black finish for text.

## Typography

The design system employs **Manrope** for its balanced, modern geometric qualities that remain highly legible at small sizes. 

- **Hierarchy:** H1 is strictly for page titles to establish clear entry points. H2 is used for major content sections.
- **Readability:** Body text uses a generous 1.6 line height to ensure comfortable reading of product descriptions and health information. 
- **Type Treatment:** Use "label-md" for category tags and small headers above titles to provide context without competing with the primary headlines.

## Layout & Spacing

The design system follows a strict **8px Grid System**. All margins, paddings, and component heights must be multiples of 8 to maintain visual rhythm.

The layout uses a **Fixed Grid** on desktop (12 columns, 1280px max width) and a fluid grid on mobile. 
- **Gutters:** Standardized at 24px to provide enough breathing room between product tiles.
- **Section Spacing:** Use 48px or 64px (xxl+) between major page sections to reinforce the minimalist aesthetic.

## Elevation & Depth

Visual hierarchy is established through **Ambient Shadows** and tonal layering rather than harsh borders. 

- **Layer 0 (Background):** Pure white (#FFFFFF).
- **Layer 1 (Cards/Inputs):** Features a subtle, 1px neutral-200 border or a very soft shadow (0px 4px 20px rgba(0,0,0,0.05)) to lift it off the page.
- **Layer 2 (Modals/Dropdowns):** Deeper shadows (0px 10px 30px rgba(0,0,0,0.1)) are used to indicate temporary interactive surfaces.

Avoid inner shadows or heavy "neomorphic" extrusions to keep the UI looking professional and lightweight.

## Shapes

The design system utilizes **Rounded** corners to evoke a sense of friendliness and safety. 

- **Standard Elements:** Buttons and input fields use a 0.5rem (8px) radius.
- **Containers:** Product cards and large layout blocks use 1rem (16px) for a more pronounced, modern feel.
- **Interactive Toggles:** Elements like "Add to Cart" or "Filter Pills" may use 1.5rem (24px) for a tactile, pill-shaped aesthetic where appropriate.

## Components

### Buttons
- **Primary:** High-saturation Blue background with White text. Bold weight.
- **Secondary:** White background with Blue border and Blue text.
- **Ghost:** No background, Blue or Gray text, used for less critical actions.

### Cards (Product)
- **Structure:** Top-aligned image (1:1 aspect ratio) with 8px radius. Title (H3/Body-lg), Price (Primary color, bold), and a full-width CTA button at the bottom.
- **Hover State:** Apply a subtle lift effect using a slightly deeper shadow and a 2px vertical translation.

### Form Fields
- **Inputs:** 48px height for accessibility. 1px light gray border that turns Primary Blue on focus. Labels must always be visible above the field.
- **Error States:** Use a soft red (#EF4444) for border and helper text, maintaining the 8px spacing rule.

### Additional Components
- **Badges:** Small, subtle green or blue pills for "New," "Organic," or "Best Seller."
- **Quantity Selector:** A combined component with plus/minus icons and a central numeric value, using the 0.5rem roundedness.