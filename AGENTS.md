# AGENTS.md

## Project Identity

Project: STB – Business & Innovation Portal  
Institution: Sekolah Tinggi Bisnis  
Project Number: 5  
Special Module: Student Business Incubator and Products  
Main Data: startups

## Technology Stack

- Laravel 13
- Blade
- Tailwind CSS
- Alpine.js
- MySQL for local development
- PostgreSQL through Supabase for production
- Supabase Storage for uploaded images
- Vercel for deployment

## Development Rules

1. Follow the requirements documented in docs/PRD.md.
2. Use Laravel MVC architecture.
3. Use migrations for database structure.
4. Use Eloquent relationships where appropriate.
5. Keep controllers, models, routes, and views organized.
6. Use Blade components for reusable interfaces.
7. Use Tailwind CSS for styling.
8. Use Alpine.js for lightweight interactions.
9. Validate all submitted data on the server.
10. Use unique slugs for public content.
11. Implement pagination for data listings.
12. Protect admin routes with authentication and role middleware.
13. Admin has full access to all modules.
14. Editor can manage approved content but cannot manage users.
15. Return HTTP 403 when an editor attempts to access user management.
16. Keep the interface responsive at 360px and 1366px.
17. Write feature tests for important application behavior.
18. Never expose passwords, API keys, or environment variables.
19. Do not upload .env files to GitHub.
20. Explain significant code changes and preserve existing working functionality.

## Special Module Requirements

The startup module must support:
- Startup name
- Unique slug
- Founder or student team
- Business category
- Description
- Logo or image
- Development status

The product module must support:
- Product name
- Unique slug
- Related startup
- Description
- Price
- Product image

One startup may have multiple products.

## Access Control

Admin:
- Full access to all modules.
- Full access to user management.
- Can manage user roles.

Editor:
- Can manage authorized content modules.
- Cannot access user management.
- Cannot modify user roles.

## Testing Requirements

- Minimum five feature tests.
- Test authentication.
- Test CRUD functionality.
- Test server-side validation.
- Test role restrictions.
- Test editor receives HTTP 403 on user management.

## Important Instructions

Do not invent project requirements that conflict with docs/PRD.md.

Do not remove the special startup and product module.

Prioritize functional correctness, security, maintainability, and responsive design.
:::