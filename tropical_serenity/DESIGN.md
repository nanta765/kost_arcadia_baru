---
name: Tropical Serenity
colors:
  surface: '#fbf9f5'
  surface-dim: '#dbdad6'
  surface-bright: '#fbf9f5'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f5f3ef'
  surface-container: '#efeeea'
  surface-container-high: '#eae8e4'
  surface-container-highest: '#e4e2de'
  on-surface: '#1b1c1a'
  on-surface-variant: '#414849'
  inverse-surface: '#30312e'
  inverse-on-surface: '#f2f0ed'
  outline: '#717879'
  outline-variant: '#c1c8c9'
  surface-tint: '#436468'
  primary: '#00262a'
  on-primary: '#ffffff'
  primary-container: '#1a3c40'
  on-primary-container: '#84a6ab'
  inverse-primary: '#aacdd1'
  secondary: '#456554'
  on-secondary: '#ffffff'
  secondary-container: '#c7ebd6'
  on-secondary-container: '#4b6b5a'
  tertiary: '#2e1f07'
  on-tertiary: '#ffffff'
  tertiary-container: '#46341a'
  on-tertiary-container: '#b69c7b'
  error: '#ba1a1a'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#c5e9ee'
  primary-fixed-dim: '#aacdd1'
  on-primary-fixed: '#001f23'
  on-primary-fixed-variant: '#2b4c50'
  secondary-fixed: '#c7ebd6'
  secondary-fixed-dim: '#accfba'
  on-secondary-fixed: '#012114'
  on-secondary-fixed-variant: '#2e4d3e'
  tertiary-fixed: '#fbdeb9'
  tertiary-fixed-dim: '#dec29f'
  on-tertiary-fixed: '#271903'
  on-tertiary-fixed-variant: '#564428'
  background: '#fbf9f5'
  on-background: '#1b1c1a'
  surface-variant: '#e4e2de'
typography:
  display-lg:
    fontFamily: Montserrat
    fontSize: 48px
    fontWeight: '700'
    lineHeight: 56px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: Montserrat
    fontSize: 32px
    fontWeight: '600'
    lineHeight: 40px
  headline-lg-mobile:
    fontFamily: Montserrat
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  headline-md:
    fontFamily: Montserrat
    fontSize: 24px
    fontWeight: '600'
    lineHeight: 32px
  body-lg:
    fontFamily: Be Vietnam Pro
    fontSize: 18px
    fontWeight: '400'
    lineHeight: 28px
  body-md:
    fontFamily: Be Vietnam Pro
    fontSize: 16px
    fontWeight: '400'
    lineHeight: 24px
  label-lg:
    fontFamily: Be Vietnam Pro
    fontSize: 14px
    fontWeight: '600'
    lineHeight: 20px
    letterSpacing: 0.05em
  label-sm:
    fontFamily: Be Vietnam Pro
    fontSize: 12px
    fontWeight: '500'
    lineHeight: 16px
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  base: 8px
  section-gap-desktop: 80px
  section-gap-mobile: 40px
  container-padding: 24px
  gutter: 16px
---

## Brand & Style
The design system is crafted to evoke the tranquil, high-end atmosphere of a premium tropical retreat in Lombok. It balances the professional reliability of a managed property with the airy, relaxed aesthetic of a luxury resort. 

The visual style is **Modern Minimalism with Organic Accents**. It leverages heavy whitespace to simulate the feeling of open-air architecture. The interface should feel "breathable," avoiding clutter to ensure the user feels a sense of calm and clarity during their search for a residence. High-quality imagery of lush environments and clean interiors is central to the brand expression.

## Colors
The palette is derived from the natural landscape of Lombok. 
- **Primary (Deep Ocean Blue):** Used for primary actions, branding, and high-level navigation. It provides a grounded, professional foundation.
- **Secondary (Lush Palm Green):** Used for success states, amenity highlights, and natural accents.
- **Tertiary (Sandy Beige):** Used for subtle backgrounds, dividers, and decorative elements to add warmth.
- **Neutral (Warm White):** The primary surface color, intentionally warmer than pure white to reduce eye strain and feel more "organic."

## Typography
The typography strategy uses **Montserrat** for headlines to project a confident, architectural, and premium feel. **Be Vietnam Pro** is utilized for body text and labels for its friendly, contemporary proportions and excellent legibility in hospitality contexts.

Maintain a generous line-height for body copy to enhance the "airy" feel of the design. Use uppercase tracking for `label-lg` to create a sophisticated, editorial look for small headers or category tags.

## Layout & Spacing
The design system employs a **12-column fluid grid** for desktop and a **4-column grid** for mobile. 

Spacing follows a strict 8px rhythm. To achieve the "premium" feel, use larger-than-standard vertical spacing between sections (80px on desktop) to allow content to stand alone. Margins should be wide—at least 24px on mobile—to prevent the UI from feeling cramped. Elements like property cards should have generous internal padding (min 24px) to emphasize the sense of space.

## Elevation & Depth
Depth is conveyed through **Ambient Shadows** and **Tonal Layering**. 

Shadows should be extremely soft and diffused, using a hint of the Primary Ocean Blue in the shadow color (e.g., `rgba(26, 60, 64, 0.08)`) rather than pure black. This keeps the shadows looking natural and "sun-drenched." 

Surface layers:
1. **Base:** Sandy Beige or Warm White.
2. **Cards:** Pure White with a subtle 1px border in a light beige tint and a soft shadow.
3. **Overlays:** Heavy backdrop blur (Glassmorphism) for navigation bars to simulate modern tropical glass architecture.

## Shapes
This design system uses a **Rounded** shape language. 

A base radius of 8px (`0.5rem`) is applied to buttons and inputs. Large containers, such as property cards or image carousels, use 16px (`1rem`) to feel softer and more inviting. Icons should follow a "Lineal Bold" style with rounded caps to match the UI's geometry.

## Components

### Buttons
- **Primary:** Solid Deep Ocean Blue with white text. High padding (12px 24px).
- **Secondary:** Transparent with a Sandy Beige border.
- **Icon Buttons:** Circular or soft-rounded squares for "Favorite" or "Share" actions.

### Amenities Chips
Amenities must be clearly visually categorized using icons:
- **Water Heater:** Represented by a soft orange or blue thermometer icon.
- **AC:** Represented by a crisp snowflake or fan icon.
- **24-Hour Security:** Represented by a shield or "Verified" badge.
These should be presented as "Quiet Chips"—light beige backgrounds with dark teal icons and text.

### Cards
Property cards are the hero of the interface. They must feature:
- A high-aspect-ratio image with 16px rounded corners.
- A "floating" price badge in the top-right corner using the Primary color.
- A clean list of key amenity icons at the bottom for quick scanning.

### Input Fields
Inputs should be "Minimalist-Underlined" or "Soft-Filled." Avoid heavy borders. Use a soft 1px border that changes to the Primary color only on focus.