# BlizzCMS — CodeIgniter 4 migration workspace

This is a parallel migration target. The production CodeIgniter 3 application at the repository root remains unchanged.

## Implemented in this workspace

- Isolated Composer project targeting CodeIgniter 4.
- PSR-4 application namespace and base controller.
- Explicit routing with AutoRoute disabled.
- Separate CMS and emulator-auth MySQLi connection groups.
- Environment-based database configuration; no credentials are stored in Git.
- Initial CI4 models for CMS news and realm records.
- A bounded homepage query and guarded realm TCP reachability check.

## Not yet migrated

The original application contains public controllers, authentication and account recovery, installer, news comments, pages, a sizeable admin HMVC module, user/security pages, numerous models, libraries, helpers, language packs, themes and assets. These cannot be considered migrated merely because the CI4 scaffold exists. Each feature must be ported with its validation, authorization, session behavior and database semantics preserved.

## Runtime and verification

The CI4 project requires PHP 8.2 or newer and Composer. The root CI3 runtime requirement is not changed. Configure both database groups in a local .env; never commit real credentials.

Until the CI4 runtime is installed and connected to disposable copies of the CMS and emulator databases, no end-to-end behavior is claimed as tested. Do not point the migration workspace at production databases during initial testing.

## Migration order

1. Complete the CI4 appstarter runtime and environment configuration.
2. Port shared helpers, language handling, validation and mail services.
3. Port account authentication, registration, confirmation, password reset and throttling.
4. Port public pages, news, comments and realm status.
5. Port user profile and security features.
6. Port admin route groups and every admin controller with its permission checks.
7. Adapt the original views, themes and assets.
8. Add automated unit/integration tests and run them against disposable databases before cutover.
