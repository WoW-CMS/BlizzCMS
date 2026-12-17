# BlizzCMS - CodeIgniter 4 migration workspace

This directory is an isolated migration target. The original CodeIgniter 3 site at the repository root is intentionally left intact.

## Current slice

- Adds a separate Composer project for CodeIgniter 4.
- Establishes the CI4 PSR-4 application namespace and base controller.
- Adds an explicit route for the migration landing page.
- Keeps the legacy CI3 application, database configuration, modules, themes and assets unchanged.

## Runtime requirement

The current CodeIgniter 4 line used here requires PHP 8.2 or newer. This folder declares that requirement in its own composer.json; it does not change the root CMS PHP requirement or the production PHP runtime. Installing/running this workspace must wait until the PHP upgrade is approved and completed.

## Next migration slices

1. Port configuration and the two-database connection strategy without copying credentials.
2. Port CI3 helpers and the language system.
3. Replace the HMVC module loader with CI4 namespaces, route groups and services.
4. Port models and authentication/session behavior.
5. Port public pages, then admin and user modules.
6. Reuse original views, themes and public assets after adapting their CI3-specific calls.
7. Add integration tests against disposable databases before any cutover.

No legacy route is enabled until its CI4 controller exists. This avoids exposing broken endpoints or accidentally bypassing permissions.
