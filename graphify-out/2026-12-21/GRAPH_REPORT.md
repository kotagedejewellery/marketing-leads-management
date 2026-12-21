# Graph Report - marketing-leads  (2026-12-21)

## Corpus Check
- 345 files · ~182,782 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 19, .example 2, .neon 1)

## Summary
- 2390 nodes · 4324 edges · 167 communities (104 shown, 63 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 22 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `c87e6355`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Database\Schema\Blueprint
- reka-ui
- LeadController.php
- SheetContent.vue
- @vueuse/core
- Inertia\Response
- Illuminate\Http\Request
- @lucide/vue
- Leads/Index.vue
- User
- ProfileValidationRules
- AppHeader.vue
- GoogleSheetSyncService.php
- lead-period.ts
- LeadManagementTest.php
- DeleteUser.vue
- DashboardController.php
- Illuminate\Foundation\Testing\RefreshDatabase
- package.json
- Checkbox.vue
- Branches/Index.vue
- LeadImportService
- compilerOptions
- AppSidebar.vue
- LeadController
- LeadManagementTest
- resources_js_routes_two_factor_index
- InputOTPSlot.vue
- bootstrap/app.php
- branches
- 2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md
- web.php
- DashboardController
- GoogleSheetSyncService
- Panduan Deployment KGJ Leads
- Fitur utama
- BootstrapAdmin.php
- PasswordValidationRules
- aliases
- Statistics.vue
- scripts
- Illuminate\Support\Facades\DB
- Show.vue
- DailyLeadTabParser
- UpdateLeadRequest.php
- LeadQuickUpdate.vue
- Illuminate\Foundation\Http\FormRequest
- LeadHistoryPopover.vue
- composer.json
- require-dev
- TestCase
- Product
- dependencies
- Breadcrumbs.vue
- Popover.vue
- require
- AuthenticationTest
- @inertiajs/vue3
- TwoFactorRecoveryCodes.vue
- AvatarFallback.vue
- Accounts/Index.vue
- DashboardTest.php
- devDependencies
- Collapsible.vue
- Panduan CS KGJ Leads
- config
- EmailVerificationTest
- guardUnsavedChanges
- MonthlySheetSources.vue
- PasswordResetTest.php
- psr-4
- laravel
- logging.php
- DatabaseSeeder.php
- Design
- Badge.vue
- console.php
- Illuminate\Console\Command
- resources_js_routes_index
- useAppearance.ts
- Panduan Admin KGJ Leads
- artisan
- SidebarProvider.vue
- deploy-production.sh
- migrate-postgres.sh
- resources_js_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller
- resources_js_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller_index
- resources_js_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller_store
- resources_js_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller
- resources_js_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller_destroy
- resources_js_routes_register
- resources_js_routes_register_store
- resources_js_routes_two_factor_index_confirm
- resources_js_routes_two_factor_index_disable
- resources_js_routes_two_factor_index_enable
- resources_js_routes_two_factor_index_qrcode
- resources_js_routes_two_factor_index_recoverycodes
- resources_js_routes_two_factor_index_regeneraterecoverycodes
- resources_js_routes_two_factor_index_secretkey
- resources_js_routes_two_factor_login
- resources_js_routes_two_factor_login_store
- resources_js_routes_verification
- resources_js_routes_verification_send
- global.d.ts
- Project agent rules
- UserFactory.php
- SecurityTest.php
- queueSave
- clearSelection
- button/index.ts
- Illuminate\Contracts\Validation\ValidationRule
- optionalDependencies
- SidebarMenuButton.vue
- TwoFactorSetupModal.vue
- Illuminate\Support\Str
- LeadSaveFeedback.vue
- outcomeLabel
- lead-options.ts
- vue
- SidebarMenuSkeleton.vue
- saveImmediately
- leads
- scripts
- README.md
- deploy-production-test.sh
- KGJ Leads
- VerificationNotificationTest.php
- 027_wib_timestamps.sql
- vite.config.ts
- overrides
- lead_source_occurrences
- PopoverContent.vue
- dialog/index.ts
- lead_collaborators
- branch_source_events
- lead_stage_transitions
- cell
- formulacell
- row
- uploadedfile
- 004_crud_lifecycle.sql
- 006_operational_hardening.sql
- leads_contact_key_unique
- leads_source_conflict_idx
- leads_active_created_on_idx
- users_active_cs_by_branch_idx
- leads_outcome_idx
- leads_awaiting_account_idx

## God Nodes (most connected - your core abstractions)
1. `LeadManagementTest` - 160 edges
2. `vue` - 132 edges
3. `cn()` - 94 edges
4. `User` - 88 edges
5. `reka-ui` - 80 edges
6. `DashboardController` - 60 edges
7. `GoogleSheetSyncService` - 48 edges
8. `@inertiajs/vue3` - 47 edges
9. `@vueuse/core` - 47 edges
10. `@lucide/vue` - 40 edges

## Surprising Connections (you probably didn't know these)
- `users_one_active_cs_per_branch` --indexes--> `users`  [EXTRACTED]
  database/postgres/004_crud_lifecycle.sql → database/postgres/001_schema.sql
- `users_active_cs_by_branch_idx` --indexes--> `users`  [EXTRACTED]
  database/postgres/016_multiple_cs_per_branch.sql → database/postgres/001_schema.sql
- `leads_contact_key_unique` --indexes--> `leads`  [EXTRACTED]
  database/postgres/002_lead_contact_key.sql → database/postgres/001_schema.sql
- `leads_archived_at_idx` --indexes--> `leads`  [EXTRACTED]
  database/postgres/004_crud_lifecycle.sql → database/postgres/001_schema.sql
- `leads_active_stage_updated_idx` --indexes--> `leads`  [EXTRACTED]
  database/postgres/006_operational_hardening.sql → database/postgres/001_schema.sql

## Import Cycles
- None detected.

## Communities (167 total, 63 thin omitted)

### Community 0 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.06
Nodes (32): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+24 more)

### Community 1 - "reka-ui"
Cohesion: 0.05
Nodes (40): reka-ui, emits, forwarded, props, delegatedProps, emits, forwarded, props (+32 more)

### Community 2 - "LeadController.php"
Cohesion: 0.06
Nodes (14): {closure#11}(), {closure#15}(), {closure#16}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#22}(), {closure#23}() (+6 more)

### Community 3 - "SheetContent.vue"
Cohesion: 0.08
Nodes (17): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+9 more)

### Community 4 - "@vueuse/core"
Cohesion: 0.05
Nodes (33): @vueuse/core, emits, modelValue, props, delegatedProps, props, navigationMenuTriggerStyle, delegatedProps (+25 more)

### Community 5 - "Inertia\Response"
Cohesion: 0.10
Nodes (10): Controller, ProfileController, SecurityController, LogoutResponse, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Support\Facades\Auth, Inertia\Inertia (+2 more)

### Community 6 - "Illuminate\Http\Request"
Cohesion: 0.11
Nodes (13): LoginResponse, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+5 more)

### Community 7 - "@lucide/vue"
Cohesion: 0.05
Nodes (29): @lucide/vue, resources_js_components_ui_select_index_selectscrolldownbutton, resources_js_components_ui_select_index_selectscrollupbutton, emits, forwarded, props, delegatedProps, emits (+21 more)

### Community 8 - "Leads/Index.vue"
Cohesion: 0.02
Nodes (88): allVisibleSelected, archiveDialogOpen, branch, budget, createDesktopRowResizeObserver(), crm, csUserId, currentJakartaMonth (+80 more)

### Community 9 - "User"
Cohesion: 0.08
Nodes (9): User, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Illuminate\Support\Carbon, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable, Laravel\Fortify\TwoFactorAuthenticatable (+1 more)

### Community 10 - "ProfileValidationRules"
Cohesion: 0.27
Nodes (4): CreateNewUser, ProfileValidationRules, ProfileUpdateRequest, Laravel\Fortify\Contracts\CreatesNewUsers

### Community 11 - "AppHeader.vue"
Cohesion: 0.06
Nodes (39): auth, { isCurrentUrl, whenCurrentUrl }, mainNavItems, page, Props, rightNavItems, { isMobile, state }, page (+31 more)

### Community 12 - "GoogleSheetSyncService.php"
Cohesion: 0.09
Nodes (6): {closure#19}(), Google\Auth\Credentials\ServiceAccountCredentials, Illuminate\Http\Client\RequestException, Illuminate\Support\Facades\Cache, Illuminate\Support\Facades\Http, Throwable

### Community 13 - "lead-period.ts"
Cohesion: 0.25
Nodes (12): ref_node_assert, ref_node_test, jakartaMonth(), monthBounds(), msUntilJakartaMonthChange(), periodOption(), previousMonth(), currentReviewArchiveHeld (+4 more)

### Community 14 - "LeadManagementTest.php"
Cohesion: 0.05
Nodes (57): Carbon\Carbon, Illuminate\Http\Client\Request, Inertia\Testing\AssertableInertia, Mockery, {closure#15}(), {closure#16}(), {closure#17}(), {closure#22}() (+49 more)

### Community 15 - "DeleteUser.vue"
Cohesion: 0.15
Nodes (18): passwordInput, emit, handleDelete(), isDeleting, props, resources_js_components_ui_dialog_index_dialog, resources_js_components_ui_dialog_index_dialogclose, resources_js_components_ui_dialog_index_dialogcontent (+10 more)

### Community 16 - "DashboardController.php"
Cohesion: 0.04
Nodes (38): {closure#10}(), {closure#11}(), {closure#15}(), {closure#18}(), {closure#2}(), {closure#22}(), {closure#3}(), {closure#31}() (+30 more)

### Community 17 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.11
Nodes (6): Illuminate\Foundation\Testing\RefreshDatabase, {closure#1}(), PasswordConfirmationTest, ExampleTest, ProfileUpdateTest, ExampleTest

### Community 18 - "package.json"
Cohesion: 0.09
Nodes (21): private, $schema, type, clsx, concurrently, @inertiajs/vite, @laravel/multiplex, @laravel/vite-plugin-wayfinder (+13 more)

### Community 19 - "Checkbox.vue"
Cohesion: 0.33
Nodes (4): delegatedProps, emits, forwarded, props

### Community 20 - "Branches/Index.vue"
Cohesion: 0.04
Nodes (20): Branch, branchToDelete, branchToDisconnect, copyStatus, editingId, form, importCsOptions, props (+12 more)

### Community 22 - "compilerOptions"
Cohesion: 0.09
Nodes (21): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+13 more)

### Community 23 - "AppSidebar.vue"
Cohesion: 0.11
Nodes (24): footerNavItems, mainNavItems, Props, { isCurrentUrl }, resources_js_components_ui_sidebar_index_sidebar, resources_js_components_ui_sidebar_index_sidebarcontent, resources_js_components_ui_sidebar_index_sidebarfooter, resources_js_components_ui_sidebar_index_sidebargroup (+16 more)

### Community 24 - "LeadController"
Cohesion: 0.12
Nodes (3): {closure#5}(), LeadController, Illuminate\Http\JsonResponse

### Community 27 - "InputOTPSlot.vue"
Cohesion: 0.11
Nodes (15): vue-input-otp, delegatedProps, emits, forwarded, props, delegatedProps, forwarded, props (+7 more)

### Community 28 - "bootstrap/app.php"
Cohesion: 0.16
Nodes (9): HandleInertiaRequests, {closure#1}(), {closure#2}(), {closure#3}(), Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets (+1 more)

### Community 29 - "branches"
Cohesion: 0.15
Nodes (9): branches, branches_google_spreadsheet_id_unique, leads_source_branch_idx, cs_source_name_aliases, cs_source_name_aliases_user_idx, sheet_presence_snapshots, lead_activity_automatic_archive_recent_idx, lead_sheet_origins (+1 more)

### Community 30 - "2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md"
Cohesion: 0.25
Nodes (7): Design Health Score, Design Specificity Verdict, Minor Observations, Overall Impression, Persona Red Flags, Priority Issues, What's Working

### Community 31 - "web.php"
Cohesion: 0.22
Nodes (6): EnsureAdmin, HandleAppearance, Closure, Illuminate\Support\Facades\Route, Illuminate\Support\Facades\View, Symfony\Component\HttpFoundation\Response

### Community 32 - "DashboardController"
Cohesion: 0.10
Nodes (5): {closure#13}(), {closure#21}(), {closure#28}(), DashboardController, Illuminate\Http\RedirectResponse

### Community 33 - "GoogleSheetSyncService"
Cohesion: 0.16
Nodes (5): {closure#1}(), {closure#11}(), GoogleSheetSyncService, LeadSourceDate, Illuminate\Http\Client\PendingRequest

### Community 34 - "Panduan Deployment KGJ Leads"
Cohesion: 0.40
Nodes (5): Auto deploy, Deploy manual, Migrasi dan backup, Panduan Deployment KGJ Leads, Production VPS 1

### Community 35 - "Fitur utama"
Cohesion: 0.14
Nodes (14): Arsip, Daftar lead, Dashboard prioritas kerja, Detail dan riwayat lead, Fitur utama, Follow-up dan pengambilalihan CRM, Hasil akhir: Closing atau Loss, Kebutuhan pelanggan (+6 more)

### Community 36 - "BootstrapAdmin.php"
Cohesion: 0.40
Nodes (3): BootstrapAdmin, Illuminate\Support\Facades\Hash, Illuminate\Support\Facades\Validator

### Community 37 - "PasswordValidationRules"
Cohesion: 0.27
Nodes (4): ResetUserPassword, PasswordValidationRules, ProfileDeleteRequest, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 38 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 39 - "Statistics.vue"
Cohesion: 0.07
Nodes (29): resources_js_components_ui_sheet_index_sheetdescription, resources_js_components_ui_sheet_index_sheetheader, resources_js_components_ui_sheet_index_sheettitle, appliedFilters(), branch, isWide, openPanel(), outcomeDateFrom (+21 more)

### Community 40 - "scripts"
Cohesion: 0.14
Nodes (14): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+6 more)

### Community 41 - "Illuminate\Support\Facades\DB"
Cohesion: 0.09
Nodes (12): {closure#2}(), {closure#3}(), MarkOverdueLeadsForCrm, AppServiceProvider, {closure#1}(), FortifyServiceProvider, SheetPresenceService, Carbon\CarbonImmutable (+4 more)

### Community 42 - "Show.vue"
Cohesion: 0.07
Nodes (22): archiveDialogOpen, changeMilestone(), clientError, deleteDialogOpen, displayContact, displayName, focusFirstError(), form (+14 more)

### Community 44 - "UpdateLeadRequest.php"
Cohesion: 0.28
Nodes (4): {closure#1}(), UpdateLeadRequest, LeadBudgetRanges, Illuminate\Validation\Validator

### Community 46 - "LeadQuickUpdate.vue"
Cohesion: 0.08
Nodes (23): awaitingClosingFactor, emit, groups, hasClosingMilestone, hasConflict, hasFinalClosing, hasSaved, hasSavedClosing (+15 more)

### Community 47 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.36
Nodes (4): PasswordUpdateRequest, TwoFactorAuthenticationRequest, Illuminate\Foundation\Http\FormRequest, Laravel\Fortify\InteractsWithTwoFactorState

### Community 48 - "LeadHistoryPopover.vue"
Cohesion: 0.12
Nodes (15): elapsed(), error, followUpLabel, history, HistoryEntry, HistoryMeta, leadAge, loading (+7 more)

### Community 49 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 50 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 51 - "TestCase"
Cohesion: 0.11
Nodes (9): Illuminate\Foundation\Testing\TestCase, Illuminate\Support\Facades\RateLimiter, Laravel\Fortify\Features, RegistrationTest, {closure#1}(), TwoFactorChallengeTest, DatabaseTimezoneTest, TrustedProxyTest (+1 more)

### Community 52 - "Product"
Cohesion: 0.18
Nodes (10): Capabilities and Constraints, Evidence on Hand, Operating Context, Platform, Positioning, Product, Product Principles, Product Purpose (+2 more)

### Community 54 - "dependencies"
Cohesion: 0.12
Nodes (17): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @laravel/passkeys, laravel-vite-plugin, @lucide/vue (+9 more)

### Community 55 - "Breadcrumbs.vue"
Cohesion: 0.09
Nodes (23): className, Props, Props, Props, resources_js_components_ui_breadcrumb_index_breadcrumb, resources_js_components_ui_breadcrumb_index_breadcrumbitem, resources_js_components_ui_breadcrumb_index_breadcrumblink, resources_js_components_ui_breadcrumb_index_breadcrumblist (+15 more)

### Community 56 - "Popover.vue"
Cohesion: 0.25
Nodes (5): emits, forwarded, props, forwardedProps, props

### Community 57 - "require"
Cohesion: 0.20
Nodes (10): require, google/auth, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder (+2 more)

### Community 59 - "@inertiajs/vue3"
Cohesion: 0.16
Nodes (12): ref_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller, @inertiajs/vue3, resources_js_actions_app_http_controllers_settings_securitycontroller, Props, Props, { isCurrentOrParentUrl }, sidebarNavItems, Props (+4 more)

### Community 60 - "TwoFactorRecoveryCodes.vue"
Cohesion: 0.12
Nodes (19): ref_routes_two_factor, { hasSetupData, clearTwoFactorAuthData }, Props, showSetupModal, isRecoveryCodesVisible, recoveryCodeSectionRef, { recoveryCodesList, fetchRecoveryCodes, errors }, resources_js_components_ui_card_index_card (+11 more)

### Community 61 - "AvatarFallback.vue"
Cohesion: 0.25
Nodes (4): props, delegatedProps, props, props

### Community 62 - "Accounts/Index.vue"
Cohesion: 0.12
Nodes (12): Account, accountToLink, accountToReconcile, accountToToggle, cancel(), editingAccount, editingId, form (+4 more)

### Community 63 - "DashboardTest.php"
Cohesion: 0.07
Nodes (23): {closure#1}(), {closure#12}(), {closure#13}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#20}() (+15 more)

### Community 64 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 65 - "Collapsible.vue"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 66 - "Panduan CS KGJ Leads"
Cohesion: 0.25
Nodes (8): 1. Mulai dari Dashboard, 2. Cari dan filter lead, 3. Perbarui perkembangan lead, 4. Atur follow-up dan hasil akhir, 5. Tambah lead melalui spreadsheet, 6. Laporan dan pengaturan akun, Daftar screenshot untuk melengkapi panduan, Panduan CS KGJ Leads

### Community 67 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 68 - "EmailVerificationTest"
Cohesion: 0.15
Nodes (4): Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL, EmailVerificationTest

### Community 69 - "guardUnsavedChanges"
Cohesion: 0.22
Nodes (13): guardDateFilterChange(), applyDateRange(), applyDateStatus(), applyFilters(), applyFiltersNow(), clearFilters(), goToPage(), guardUnsavedChanges() (+5 more)

### Community 70 - "MonthlySheetSources.vue"
Cohesion: 0.14
Nodes (8): currentMonth(), editingSource, emit, form, props, replaceForm, Source, syncForm

### Community 72 - "psr-4"
Cohesion: 0.40
Nodes (5): autoload, psr-4, App\\, Database\\Factories\\, Database\\Seeders\\

### Community 73 - "laravel"
Cohesion: 0.40
Nodes (5): extra, laravel, post-create-project, dont-discover, installer

### Community 74 - "logging.php"
Cohesion: 0.40
Nodes (4): Monolog\Handler\NullHandler, Monolog\Handler\StreamHandler, Monolog\Handler\SyslogUdpHandler, Monolog\Processor\PsrLogMessageProcessor

### Community 75 - "DatabaseSeeder.php"
Cohesion: 0.60
Nodes (3): DatabaseSeeder, Illuminate\Database\Console\Seeds\WithoutModelEvents, Illuminate\Database\Seeder

### Community 76 - "Design"
Cohesion: 0.40
Nodes (4): Design, Direction Contract, Mode, Visual Direction

### Community 77 - "Badge.vue"
Cohesion: 0.20
Nodes (7): class-variance-authority, props, props, AlertVariants, delegatedProps, props, BadgeVariants

### Community 78 - "console.php"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 79 - "Illuminate\Console\Command"
Cohesion: 0.24
Nodes (4): SyncGoogleLeads, SyncHistoricalGoogleLeads, Illuminate\Console\Command, RuntimeException

### Community 80 - "resources_js_routes_index"
Cohesion: 0.16
Nodes (8): Props, page, { title = '', description = '' }, resources_js_routes_index, resources_js_routes_index_dashboard, resources_js_routes_index_home, resources_js_routes_index_login, resources_js_routes_index_register

### Community 81 - "useAppearance.ts"
Cohesion: 0.09
Nodes (23): vue-sonner, pages, { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme() (+15 more)

### Community 82 - "Panduan Admin KGJ Leads"
Cohesion: 0.17
Nodes (12): Akun, Arsip, hasil akhir, dan laporan, Cabang, Google Sheets per cabang, Kendala yang sering ditemui, Memeriksa data historis, Memulai pekerjaan harian, Mengelola cabang dan akun (+4 more)

### Community 84 - "SidebarProvider.vue"
Cohesion: 0.15
Nodes (17): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+9 more)

### Community 115 - "global.d.ts"
Cohesion: 0.16
Nodes (12): Auth, Passkey, TwoFactorConfigContent, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv (+4 more)

### Community 116 - "Project agent rules"
Cohesion: 0.22
Nodes (8): Data and database safety, Docker, Project agent rules, Project context, Required working order, Runtime verification, Scope and compatibility, Validation and tools

### Community 118 - "UserFactory.php"
Cohesion: 0.31
Nodes (3): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, static

### Community 119 - "SecurityTest.php"
Cohesion: 0.22
Nodes (3): {closure#1}(), {closure#2}(), SecurityTest

### Community 120 - "queueSave"
Cohesion: 0.22
Nodes (10): changedPayload(), flushPendingSave(), isDirty, persistSaveState(), queueSave(), retrySave(), save(), saveAfterTyping() (+2 more)

### Community 121 - "clearSelection"
Cohesion: 0.29
Nodes (7): archiveSelected(), clearSelection(), destroySelected(), restoreSelected(), restoreSelectedNow(), setSourceBranch(), toggleMobileSelectionMode()

### Community 122 - "button/index.ts"
Cohesion: 0.08
Nodes (35): ref_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller, ref_inertiajs_core, @laravel/passkeys, ref_routes_register, ref_routes_verification, resources_js_actions_app_http_controllers_settings_profilecontroller, emit, name (+27 more)

### Community 123 - "Illuminate\Contracts\Validation\ValidationRule"
Cohesion: 0.40
Nodes (3): Illuminate\Contracts\Validation\ValidationRule, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique

### Community 124 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 126 - "SidebarMenuButton.vue"
Cohesion: 0.10
Nodes (15): SidebarMenuButtonVariants, delegatedProps, { isMobile, state }, props, props, SidebarMenuButtonProps, emits, forwarded (+7 more)

### Community 127 - "TwoFactorSetupModal.vue"
Cohesion: 0.08
Nodes (22): ref_routes_two_factor_login, Props, uniqueErrors, code, { copy, copied }, isOpen, modalConfig, pinInputContainerRef (+14 more)

### Community 129 - "LeadSaveFeedback.vue"
Cohesion: 0.40
Nodes (4): emit, label, props, SaveState

### Community 131 - "lead-options.ts"
Cohesion: 0.50
Nodes (3): zod, budgetOptions, leadSchema

### Community 132 - "vue"
Cohesion: 0.05
Nodes (48): vue, props, props, props, props, props, props, props (+40 more)

### Community 137 - "SidebarMenuSkeleton.vue"
Cohesion: 0.25
Nodes (5): props, width, resources_js_components_ui_skeleton_index_skeleton, props, SkeletonProps

### Community 138 - "saveImmediately"
Cohesion: 0.33
Nodes (6): changeMilestone(), changeOutcome(), reopenClosing(), saveImmediately(), saveOutcome(), setClosingOutcome()

### Community 139 - "leads"
Cohesion: 0.42
Nodes (9): lead_activity, lead_activity_lead_created_idx, lead_milestones, leads, leads_assigned_user_idx, leads_outcome_idx, leads_updated_at_idx, users (+1 more)

### Community 140 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 146 - "deploy-production-test.sh"
Cohesion: 0.50
Nodes (3): PATH, deploy-production-test.sh script, TEST_COMMANDS

### Community 147 - "KGJ Leads"
Cohesion: 0.33
Nodes (6): Alur kerja harian, Hak akses, KGJ Leads, Panduan dan bantuan, Siapa yang menggunakan?, Tujuan sistem

### Community 149 - "VerificationNotificationTest.php"
Cohesion: 0.29
Nodes (3): Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, VerificationNotificationTest

### Community 152 - "vite.config.ts"
Cohesion: 0.40
Nodes (4): laravel-vite-plugin, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 155 - "lead_source_occurrences"
Cohesion: 0.33
Nodes (5): lead_source_occurrences, lead_source_occurrences_lead_idx, lead_sync_runs, lead_sync_runs_branch_completed_idx, lead_source_occurrences_spreadsheet_branch_idx

### Community 157 - "PopoverContent.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 160 - "dialog/index.ts"
Cohesion: 0.06
Nodes (23): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+15 more)

### Community 161 - "lead_collaborators"
Cohesion: 0.67
Nodes (3): lead_collaborators, lead_collaborators_active_lead_idx, leads_crm_taken_over_idx

### Community 162 - "branch_source_events"
Cohesion: 0.83
Nodes (3): branch_source_events, branch_source_events_branch_created_idx, branch_source_events_spreadsheet_idx

### Community 163 - "lead_stage_transitions"
Cohesion: 0.83
Nodes (3): lead_stage_transitions, lead_stage_transitions_changed_at_idx, lead_stage_transitions_lead_idx

## Knowledge Gaps
- **738 isolated node(s):** `$schema`, `style`, `config`, `css`, `baseColor` (+733 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1151 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **63 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `LeadSaveFeedback.vue`, `reka-ui`, `SheetContent.vue`, `@vueuse/core`, `@lucide/vue`, `Leads/Index.vue`, `SidebarMenuSkeleton.vue`, `AppHeader.vue`, `lead-period.ts`, `DeleteUser.vue`, `package.json`, `Checkbox.vue`, `Branches/Index.vue`, `AppSidebar.vue`, `InputOTPSlot.vue`, `PopoverContent.vue`, `dialog/index.ts`, `Statistics.vue`, `Show.vue`, `LeadQuickUpdate.vue`, `LeadHistoryPopover.vue`, `Breadcrumbs.vue`, `TwoFactorRecoveryCodes.vue`, `AvatarFallback.vue`, `Accounts/Index.vue`, `MonthlySheetSources.vue`, `Badge.vue`, `resources_js_routes_index`, `useAppearance.ts`, `SidebarProvider.vue`, `global.d.ts`, `button/index.ts`, `SidebarMenuButton.vue`, `TwoFactorSetupModal.vue`?**
  _High betweenness centrality (0.118) - this node is a cross-community bridge._
- **Why does `GoogleSheetSyncService` connect `GoogleSheetSyncService` to `DashboardController`, `LeadController.php`, `DailyLeadTabParser`, `GoogleSheetSyncService.php`, `LeadManagementTest.php`, `Illuminate\Console\Command`, `DashboardController.php`, `LeadImportService`, `LeadController`, `DashboardTest.php`?**
  _High betweenness centrality (0.045) - this node is a cross-community bridge._
- **Why does `reka-ui` connect `reka-ui` to `dialog/index.ts`, `Collapsible.vue`, `SheetContent.vue`, `vue`, `@vueuse/core`, `@lucide/vue`, `Badge.vue`, `package.json`, `Checkbox.vue`, `SidebarProvider.vue`, `PopoverContent.vue`, `Popover.vue`, `button/index.ts`, `InputOTPSlot.vue`, `AvatarFallback.vue`, `SidebarMenuButton.vue`?**
  _High betweenness centrality (0.036) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `config` to the rest of the system?**
  _738 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.060129509713228495 - nodes in this community are weakly interconnected._
- **Should `reka-ui` be split into smaller, more focused modules?**
  _Cohesion score 0.04612159329140461 - nodes in this community are weakly interconnected._
- **Should `LeadController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.06282051282051282 - nodes in this community are weakly interconnected._