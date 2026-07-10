## Context

Products have an `image VARCHAR(500)` column in the database but no seed data populates it. All views currently render a generic Font Awesome `fa-box` icon instead.

## Goals / Non-Goals

**Goals:**
- Create SVG placeholder images with category-specific medical icons (stethoscope, mask, wheelchair, etc.)
- Update seed.js to reference images by slug-based filenames
- Update all EJS views that display products to show `product.image` with fallback to box icon

**Non-Goals:**
- No real photo uploads or external image service integration
- No admin panel changes
- No schema changes

## Decisions

1. **SVG placeholders** – Lightweight, resolution-independent, no external dependencies. Each SVG has a gradient background and a category-appropriate medical icon.
2. **Filename = slug** – Images named by product slug (e.g., `digital-blood-pressure-monitor.svg`), making them predictable and easy to maintain.
3. **View fallback pattern** – `<% if (p.image) { %><img src="<%= p.image %>" ... ><% } else { %><i class="fas fa-box ..."></i><% } %>` ensures views work with or without images.
4. **Category-based icons** – Products in the same category share the same icon style (color and symbol) for visual consistency.
