# AGENTS.md

## Scope
- This repo is the source repo for `lidingo-customisation`.
- Use this package for project-specific CSS, JS, and small PHP overrides for Lidingo.
- Treat `dist/` as build output only.

## Source of truth
- `packages/lidingo-customisation/` is the canonical source for this plugin.
- `wp-content/plugins/lidingo-customisation/` is only the installed copy.
- Do not treat files in `wp-content/plugins/` as the editable source of truth.
- During local development, sync the installed copy when needed for changes to take effect or for verification, without asking for separate permission. Vite serves source CSS/JS directly; PHP, views, and runtime token JSON still come from the installed copy.
- Only sync the built output and runtime files needed for the current change. Do not sync Sass/CSS source files into `wp-content/plugins/lidingo-customisation/`. Keep all real source edits in this repo, and use Composer-based sync for deployment/prod.

## When to work here
- Use this repo for local presentation tweaks and project-bound frontend behavior.
- Use this repo when the change is intentionally specific to Lidingo and should not be pushed into a shared standalone plugin.
- Prefer additive overrides over replacements.
- Before overriding a Municipio or Modularity view path, verify that the upstream fallback still resolves so standard layouts keep working.
- Do not remove or bypass base module behavior unless the task explicitly requires it and the impact is understood.

## When to sync elsewhere
- If an override in this repo fixes shared behavior in a standalone plugin, mirror the change back to that plugin's source repo under `packages/`.
- For `modularity-navigation-card`, use `packages/modularity-navigation-card/` as the source repo for lasting module behavior.
- Do not leave shared module logic only in `lidingo-customisation` unless the task explicitly requires a temporary local override.

## Styleguide v3 migration
- Preserve Lidingo's previous appearance. Use `https://lidingo.se/` as the read-only visual reference.
- Keep migration references, measured values, deviations, decisions, and verification status in `docs/styleguide-v3-migration.md`. Read that document before migration work.
- Follow `docs/migration-agent-checklist.md` for measurement setup, known cascade pitfalls, and reporting.
- Own the brand's colors, font families, and base typography in version-controlled tokens. Design Builder is for previews and explicitly scoped settings; it must not overwrite code-owned brand values.
- Preserve the exact Lidingo color scales and Regular/Medium font mapping verified against production. Do not substitute generated shades or font weights without checking visual parity.
- Before adding replacement values, inspect the local migrated `theme_mod('tokens')` and relevant legacy design settings. An absent Customizer field does not prove that its stored value was lost.
- Discover supported token names, scopes, and units from the installed Styleguide's `source/data/design-tokens.json`, component `component.json`, and Sass. Pitea's migration branch and guide are references; verify their techniques against the installed versions and this repo's workflow.
- Prefer supported component tokens over selectors targeting internal markup when tokens cover the required appearance. Verify markup, component variants, PHP hook contracts, and JavaScript selectors before changing them.
- Choose CSS layers and selector scope from the actual cascade. Do not wrap all existing styles in `@layer theme` automatically. Keep necessary exceptions narrow and document their reason.
- Use existing extension hooks and preserve upstream view fallback. Change templates and shared module behavior only for a verified migration regression.
- Compare representative production/local pages at matching viewport sizes and states. Verify mobile and desktop, keyboard focus, hover/visited states, menus, search, accordion, and TOC where affected; a successful build alone does not establish visual parity.
- Do not rerun database upgrades, import design settings, or seed/lock brand tokens during a read-only audit. Record findings first. Ensure any future runtime token file survives package cleanup.

## Development workflow
- Run `npm install` after a fresh checkout or whenever `package.json` changes.
- Main frontend entrypoints are `source/js/main.js` and `source/sass/style.scss`.
- Admin entrypoints are `source/js/admin.js` and `source/sass/admin.scss`.
- Run `composer dump-autoload` after adding or moving PHP classes under `source/php/`.
- Build with `npm run build`.
- Use `php build.php` for package/CI builds; it runs Composer and npm install steps before `npm run build`.
- Use `php build.php --no-composer` when Composer dependencies are already installed, and `php build.php --cleanup` for packaging runs that should strip build-time source files.
- Use `npm run dev` for Vite-driven local development.
- `npm run dev` auto-enables the Vite dev server in `WP_ENV=development` when `http://localhost:5173/@vite/client` is reachable.
- The Vite dev server is pinned to `http://localhost:5173`; keep the origin and HMR settings aligned in `vite.config.js` if you change local tooling.
- Use `npm run watch` for continuous production-build output without dev server/HMR.
- Keep local development on HTTP when using the Vite dev server.
- Admin assets are disabled by default; enable `lidingo_customisation/should_load_admin` when you need to validate admin CSS/JS locally.
- In local HTTP development mode (`WP_ENV=development` with `home_url()` on `http://`), the plugin strips `upgrade-insecure-requests` and `block-all-mixed-content` CSP directives even when the Vite dev server is off.
- If the Vite dev server is unreachable, the plugin falls back to built `dist/` assets.
- Use a mobile-first approach when working with responsive styles and breakpoints.
- Reuse breakpoint variables from `source/sass/abstracts/_variables.scss` instead of hardcoded breakpoint values in Sass.
- Prefer nested Sass selectors when they improve readability and keep selector relationships clear.
- Do not add comments in SCSS files; document reasoning in `docs/styleguide-v3-migration.md` instead.

## Delivery workflow
- `municipio-deployment` is the consuming repo where this plugin is required, installed, and loaded through Composer.
- Commit changes in this repo when the work belongs here.
- If shared plugin code was changed in a package repo under `packages/`, commit there first, then update the deployment repo as needed.
