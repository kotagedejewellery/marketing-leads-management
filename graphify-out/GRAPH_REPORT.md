# Graph Report - marketing-leads  (2026-12-24)

## Corpus Check
- 369 files · ~197,390 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 28 file(s) not represented in the graph (top: (none) 19, .example 2, .css 2)

## Summary
- 2657 nodes · 4835 edges · 174 communities (108 shown, 66 thin omitted)
- Extraction: 100% EXTRACTED · 0% INFERRED · 0% AMBIGUOUS · INFERRED: 24 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `36858838`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Support\Facades\Schema
- reka-ui
- LeadController.php
- Sidebar.vue
- @vueuse/core
- ProfileController.php
- UserFactory.php
- SelectContent.vue
- Leads/Index.vue
- User
- PasswordValidationRules
- AppHeader.vue
- FortifyServiceProvider
- MonthlySheetSources.vue
- LeadManagementTest.php
- DeleteUser.vue
- DashboardController.php
- Bod/Index.vue
- package.json
- @inertiajs/vue3
- Branches/Index.vue
- SheetPresenceService
- compilerOptions
- AppSidebar.vue
- Illuminate\Http\Request
- LeadManagementTest
- resources_js_routes_two_factor_index
- InputOTPSlot.vue
- bootstrap/app.php
- branches
- 2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md
- optionalDependencies
- DashboardController
- GoogleSheetSyncService
- Panduan Deployment KGJ Leads
- Fitur utama
- devDependencies
- Layout.vue
- aliases
- Statistics.vue
- scripts
- BackfillStageTransitions.php
- Show.vue
- DailyLeadTabParser
- @lucide/vue
- LeadQuickUpdate.vue
- bod.ts
- LeadHistoryPopover.vue
- composer.json
- require-dev
- TestCase
- Product
- dependencies
- types/index.ts
- BodReport.php
- require
- AuthenticationTest
- CsName
- button/index.ts
- web.php
- FortifyServiceProvider.php
- DashboardTest.php
- SheetContent.vue
- BodRing.vue
- Panduan CS KGJ Leads
- config
- EmailVerificationTest
- guardUnsavedChanges
- BodDashboardTest
- PasswordResetTest.php
- psr-4
- laravel
- logging.php
- DatabaseSeeder.php
- Design
- BodController.php
- console.php
- Illuminate\Console\Command
- SidebarMenuSkeleton.vue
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
- ManagePasskeys.vue
- Project agent rules
- Illuminate\Database\Schema\Blueprint
- SecurityTest.php
- LeadOutcomeFactors
- clearSelection
- BodPeriodPicker.vue
- scripts
- Accounts/Index.vue
- TwoFactorSetupModal.vue
- createDesktopRowResizeObserver
- LeadSaveFeedback.vue
- outcomeLabel
- LeadImportService
- vue
- hasUnsavedChanges
- vite.config.ts
- LeadEditState
- leads
- observeDesktopViewport
- ownerLabel
- resolveLeadConflict
- Collapsible.vue
- README.md
- deploy-production-test.sh
- KGJ Leads
- GoogleSheetSyncService.php
- AvatarFallback.vue
- 027_wib_timestamps.sql
- resources_js_components_ui_button_index_button
- popover/index.ts
- lead_source_occurrences
- MarkOverdueLeadsForCrm.php
- Panduan Dashboard BOD
- {closure#18}
- bod-format.test.mjs
- dialog/index.ts
- lead_collaborators
- branch_source_events
- lead_stage_transitions
- lead_sheet_origins
- cell
- formulacell
- row
- uploadedfile
- users
- leads_contact_key_unique
- leads_outcome_idx
- overrides
- app.ts

## God Nodes (most connected - your core abstractions)
1. `LeadManagementTest` - 163 edges
2. `vue` - 139 edges
3. `User` - 96 edges
4. `cn()` - 94 edges
5. `reka-ui` - 80 edges
6. `DashboardController` - 67 edges
7. `@inertiajs/vue3` - 49 edges
8. `GoogleSheetSyncService` - 48 edges
9. `@vueuse/core` - 48 edges
10. `@lucide/vue` - 46 edges

## Surprising Connections (you probably didn't know these)
- `leads_contact_key_unique` --indexes--> `leads`  [EXTRACTED]
  database/postgres/002_lead_contact_key.sql → database/postgres/001_schema.sql
- `leads_archived_at_idx` --indexes--> `leads`  [EXTRACTED]
  database/postgres/004_crud_lifecycle.sql → database/postgres/001_schema.sql
- `leads_source_branch_idx` --indexes--> `leads`  [EXTRACTED]
  database/postgres/009_branch_sheet_sources.sql → database/postgres/001_schema.sql
- `leads_crm_taken_over_idx` --indexes--> `leads`  [EXTRACTED]
  database/postgres/012_multi_cs_crm_takeover.sql → database/postgres/001_schema.sql
- `leads_outcome_idx` --indexes--> `leads`  [EXTRACTED]
  database/postgres/018_lead_outcomes.sql → database/postgres/001_schema.sql

## Import Cycles
- None detected.

## Communities (174 total, 66 thin omitted)

### Community 0 - "Illuminate\Support\Facades\Schema"
Cohesion: 0.10
Nodes (10): {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#1}(), {closure#2}() (+2 more)

### Community 1 - "reka-ui"
Cohesion: 0.04
Nodes (41): reka-ui, emits, forwarded, props, delegatedProps, emits, forwarded, props (+33 more)

### Community 2 - "LeadController.php"
Cohesion: 0.07
Nodes (14): {closure#1}(), {closure#11}(), {closure#15}(), {closure#16}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#22}() (+6 more)

### Community 3 - "Sidebar.vue"
Cohesion: 0.09
Nodes (17): resources_js_components_ui_sheet_index_sheet, resources_js_components_ui_sheet_index_sheetcontent, emits, forwarded, props, props, delegatedProps, props (+9 more)

### Community 4 - "@vueuse/core"
Cohesion: 0.06
Nodes (30): @vueuse/core, delegatedProps, props, navigationMenuTriggerStyle, delegatedProps, emits, forwarded, props (+22 more)

### Community 5 - "ProfileController.php"
Cohesion: 0.12
Nodes (8): Controller, ProfileController, SecurityController, ProfileUpdateRequest, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\Route

### Community 6 - "UserFactory.php"
Cohesion: 0.16
Nodes (6): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Facades\Hash, Illuminate\Support\Str, Pdo\Mysql, static

### Community 7 - "SelectContent.vue"
Cohesion: 0.06
Nodes (21): resources_js_components_ui_select_index_selectscrolldownbutton, resources_js_components_ui_select_index_selectscrollupbutton, emits, forwarded, props, delegatedProps, emits, forwarded (+13 more)

### Community 8 - "Leads/Index.vue"
Cohesion: 0.02
Nodes (76): allVisibleSelected, archiveDialogOpen, branch, budget, crm, csUserId, currentJakartaMonth, deleteDialogOpen (+68 more)

### Community 9 - "User"
Cohesion: 0.08
Nodes (8): User, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable, Laravel\Fortify\TwoFactorAuthenticatable, DashboardTest

### Community 10 - "PasswordValidationRules"
Cohesion: 0.10
Nodes (15): CreateNewUser, ResetUserPassword, PasswordValidationRules, ProfileValidationRules, PasswordUpdateRequest, ProfileDeleteRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule (+7 more)

### Community 11 - "AppHeader.vue"
Cohesion: 0.06
Nodes (37): auth, { isCurrentUrl, whenCurrentUrl }, mainNavItems, page, Props, rightNavItems, { isMobile, state }, page (+29 more)

### Community 12 - "FortifyServiceProvider"
Cohesion: 0.18
Nodes (6): AppServiceProvider, {closure#1}(), FortifyServiceProvider, Illuminate\Support\Facades\Date, Illuminate\Support\ServiceProvider, Illuminate\Validation\Rules\Password

### Community 13 - "MonthlySheetSources.vue"
Cohesion: 0.11
Nodes (18): currentMonth(), editingSource, emit, form, props, replaceForm, Source, syncForm (+10 more)

### Community 14 - "LeadManagementTest.php"
Cohesion: 0.04
Nodes (57): Carbon\Carbon, Illuminate\Http\Client\Request, Inertia\Testing\AssertableInertia, Mockery, {closure#16}(), {closure#17}(), {closure#18}(), {closure#23}() (+49 more)

### Community 15 - "DeleteUser.vue"
Cohesion: 0.19
Nodes (15): passwordInput, isLoggingOut, isLogoutDialogOpen, emit, handleDelete(), isDeleting, props, resources_js_components_ui_dialog_index_dialog (+7 more)

### Community 16 - "DashboardController.php"
Cohesion: 0.05
Nodes (26): {closure#11}(), {closure#19}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#41}(), {closure#42}(), {closure#43}() (+18 more)

### Community 17 - "Bod/Index.vue"
Cohesion: 0.08
Nodes (31): resources_css_bod, filterQuery(), age, branchChoice, branchName, counts, currentTab, dataTime (+23 more)

### Community 18 - "package.json"
Cohesion: 0.09
Nodes (21): private, $schema, type, clsx, concurrently, @inertiajs/vite, @laravel/multiplex, @laravel/vite-plugin-wayfinder (+13 more)

### Community 19 - "@inertiajs/vue3"
Cohesion: 0.13
Nodes (14): @inertiajs/vue3, Props, resources_js_components_ui_card_index_card, resources_js_components_ui_card_index_cardcontent, resources_js_components_ui_card_index_carddescription, resources_js_components_ui_card_index_cardheader, resources_js_components_ui_card_index_cardtitle, page (+6 more)

### Community 20 - "Branches/Index.vue"
Cohesion: 0.04
Nodes (20): Branch, branchToDelete, branchToDisconnect, copyStatus, editingId, form, importCsOptions, props (+12 more)

### Community 22 - "compilerOptions"
Cohesion: 0.09
Nodes (21): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+13 more)

### Community 23 - "AppSidebar.vue"
Cohesion: 0.17
Nodes (16): footerNavItems, mainNavItems, Props, { isCurrentUrl }, resources_js_components_ui_sidebar_index_sidebar, resources_js_components_ui_sidebar_index_sidebarcontent, resources_js_components_ui_sidebar_index_sidebarfooter, resources_js_components_ui_sidebar_index_sidebargroup (+8 more)

### Community 24 - "Illuminate\Http\Request"
Cohesion: 0.12
Nodes (4): LeadController, Illuminate\Http\JsonResponse, Illuminate\Http\RedirectResponse, Illuminate\Http\Request

### Community 27 - "InputOTPSlot.vue"
Cohesion: 0.11
Nodes (15): vue-input-otp, delegatedProps, emits, forwarded, props, delegatedProps, forwarded, props (+7 more)

### Community 28 - "bootstrap/app.php"
Cohesion: 0.16
Nodes (9): HandleInertiaRequests, {closure#1}(), {closure#2}(), {closure#3}(), Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets (+1 more)

### Community 29 - "branches"
Cohesion: 0.20
Nodes (7): branches, branches_google_spreadsheet_id_unique, leads_source_branch_idx, cs_source_name_aliases, cs_source_name_aliases_user_idx, sheet_presence_snapshots, branch_monthly_sheets

### Community 30 - "2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md"
Cohesion: 0.25
Nodes (7): Design Health Score, Design Specificity Verdict, Minor Observations, Overall Impression, Persona Red Flags, Priority Issues, What's Working

### Community 31 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 32 - "DashboardController"
Cohesion: 0.09
Nodes (3): DashboardController, Illuminate\Support\Collection, Inertia\Response

### Community 33 - "GoogleSheetSyncService"
Cohesion: 0.12
Nodes (6): {closure#1}(), {closure#11}(), {closure#19}(), GoogleSheetSyncService, Illuminate\Http\Client\PendingRequest, Throwable

### Community 34 - "Panduan Deployment KGJ Leads"
Cohesion: 0.29
Nodes (6): Auto deploy, Deploy manual, Mengisi perpindahan tahap dari riwayat (sekali jalan), Migrasi dan backup, Panduan Deployment KGJ Leads, Production VPS 1

### Community 35 - "Fitur utama"
Cohesion: 0.13
Nodes (15): Arsip, Daftar lead, Dashboard BOD, Dashboard prioritas kerja, Detail dan riwayat lead, Fitur utama, Follow-up dan pengambilalihan CRM, Hasil akhir: Closing atau Loss (+7 more)

### Community 36 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 37 - "Layout.vue"
Cohesion: 0.11
Nodes (21): resources_js_actions_app_http_controllers_settings_securitycontroller, Props, Props, Props, resources_js_components_ui_separator_index_separator, currentUrlReactive, page, useCurrentUrl() (+13 more)

### Community 38 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 39 - "Statistics.vue"
Cohesion: 0.06
Nodes (38): resources_js_components_ui_sheet_index_sheetdescription, appliedCsName, appliedFilters(), branch, byOrigin(), csAccountFor(), csAccountGroups, csUserId (+30 more)

### Community 40 - "scripts"
Cohesion: 0.14
Nodes (14): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+6 more)

### Community 41 - "BackfillStageTransitions.php"
Cohesion: 0.14
Nodes (9): BackfillStageTransitions, {closure#1}(), {closure#3}(), {closure#5}(), StageTransitionRecorder, Carbon\CarbonInterface, Illuminate\Support\Carbon, Illuminate\Support\Facades\DB (+1 more)

### Community 42 - "Show.vue"
Cohesion: 0.07
Nodes (25): zod, budgetOptions, leadSchema, archiveDialogOpen, changeMilestone(), clientError, deleteDialogOpen, displayContact (+17 more)

### Community 44 - "@lucide/vue"
Cohesion: 0.07
Nodes (20): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+12 more)

### Community 46 - "LeadQuickUpdate.vue"
Cohesion: 0.07
Nodes (39): awaitingClosingFactor, changedPayload(), changeMilestone(), changeOutcome(), emit, flushPendingSave(), groups, hasClosingMilestone (+31 more)

### Community 47 - "bod.ts"
Cohesion: 0.11
Nodes (22): highest, props, highest, props, sorted, SortKey, expanded, props (+14 more)

### Community 48 - "LeadHistoryPopover.vue"
Cohesion: 0.13
Nodes (13): elapsed(), error, followUpLabel, history, HistoryEntry, HistoryMeta, leadAge, loading (+5 more)

### Community 49 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 50 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 51 - "TestCase"
Cohesion: 0.07
Nodes (14): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, Laravel\Fortify\Features, {closure#1}(), PasswordConfirmationTest, RegistrationTest, {closure#1}(), TwoFactorChallengeTest (+6 more)

### Community 52 - "Product"
Cohesion: 0.18
Nodes (10): Capabilities and Constraints, Evidence on Hand, Operating Context, Platform, Positioning, Product, Product Principles, Product Purpose (+2 more)

### Community 54 - "dependencies"
Cohesion: 0.12
Nodes (17): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @laravel/passkeys, laravel-vite-plugin, @lucide/vue (+9 more)

### Community 55 - "types/index.ts"
Cohesion: 0.09
Nodes (23): className, Props, Props, Props, resources_js_components_ui_breadcrumb_index_breadcrumb, resources_js_components_ui_breadcrumb_index_breadcrumbitem, resources_js_components_ui_breadcrumb_index_breadcrumblink, resources_js_components_ui_breadcrumb_index_breadcrumblist (+15 more)

### Community 56 - "BodReport.php"
Cohesion: 0.09
Nodes (4): BodReport, {closure#7}(), BodNarrative, LeadCountSql

### Community 57 - "require"
Cohesion: 0.20
Nodes (10): require, google/auth, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder (+2 more)

### Community 59 - "CsName"
Cohesion: 0.11
Nodes (13): {closure#15}(), {closure#28}(), {closure#31}(), {closure#36}(), {closure#37}(), {closure#38}(), {closure#39}(), {closure#40}() (+5 more)

### Community 60 - "button/index.ts"
Cohesion: 0.07
Nodes (26): class-variance-authority, ref_routes_two_factor, Props, uniqueErrors, { hasSetupData, clearTwoFactorAuthData }, showSetupModal, isRecoveryCodesVisible, recoveryCodeSectionRef (+18 more)

### Community 61 - "web.php"
Cohesion: 0.18
Nodes (7): EnsureAdmin, EnsureBodAccess, EnsureLeadWorkspace, HandleAppearance, Closure, Illuminate\Support\Facades\View, Symfony\Component\HttpFoundation\Response

### Community 62 - "FortifyServiceProvider.php"
Cohesion: 0.10
Nodes (15): LoginResponse, LogoutResponse, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 63 - "DashboardTest.php"
Cohesion: 0.07
Nodes (25): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#17}(), {closure#18}() (+17 more)

### Community 64 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 65 - "BodRing.vue"
Cohesion: 0.15
Nodes (16): brilliant, active, facets, hovered, largest, marker, pickAt(), picked (+8 more)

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

### Community 71 - "PasswordResetTest.php"
Cohesion: 0.11
Nodes (5): Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, PasswordResetTest, VerificationNotificationTest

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
Cohesion: 0.33
Nodes (5): Design, Direction Contract, Mode, Surface: Dashboard BOD, Visual Direction

### Community 77 - "BodController.php"
Cohesion: 0.16
Nodes (3): BodController, {closure#7}(), Symfony\Component\HttpFoundation\StreamedResponse

### Community 78 - "console.php"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 79 - "Illuminate\Console\Command"
Cohesion: 0.19
Nodes (5): BootstrapAdmin, SyncGoogleLeads, SyncHistoricalGoogleLeads, Illuminate\Console\Command, RuntimeException

### Community 80 - "SidebarMenuSkeleton.vue"
Cohesion: 0.25
Nodes (5): props, width, resources_js_components_ui_skeleton_index_skeleton, props, SkeletonProps

### Community 81 - "useAppearance.ts"
Cohesion: 0.19
Nodes (15): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+7 more)

### Community 82 - "Panduan Admin KGJ Leads"
Cohesion: 0.17
Nodes (12): Akun, Arsip, hasil akhir, dan laporan, Cabang, Google Sheets per cabang, Kendala yang sering ditemui, Memeriksa data historis, Memulai pekerjaan harian, Mengelola cabang dan akun (+4 more)

### Community 84 - "SidebarProvider.vue"
Cohesion: 0.09
Nodes (25): SidebarMenuButtonVariants, delegatedProps, { isMobile, state }, props, props, SidebarMenuButtonProps, emits, isMobile (+17 more)

### Community 115 - "ManagePasskeys.vue"
Cohesion: 0.14
Nodes (12): ref_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller, Auth, Passkey, TwoFactorConfigContent, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv (+4 more)

### Community 116 - "Project agent rules"
Cohesion: 0.22
Nodes (8): Data and database safety, Docker, Project agent rules, Project context, Required working order, Runtime verification, Scope and compatibility, Validation and tools

### Community 118 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.06
Nodes (29): {closure#1}(), {closure#2}(), {closure#3}(), Illuminate\Database\Schema\Blueprint, {closure#1}(), {closure#2}(), {closure#3}(), {closure#4}() (+21 more)

### Community 119 - "SecurityTest.php"
Cohesion: 0.22
Nodes (3): {closure#1}(), {closure#2}(), SecurityTest

### Community 120 - "LeadOutcomeFactors"
Cohesion: 0.15
Nodes (6): {closure#1}(), UpdateLeadRequest, {closure#8}(), LeadBudgetRanges, LeadOutcomeFactors, Illuminate\Validation\Validator

### Community 121 - "clearSelection"
Cohesion: 0.29
Nodes (7): archiveSelected(), clearSelection(), destroySelected(), restoreSelected(), restoreSelectedNow(), setSourceBranch(), toggleMobileSelectionMode()

### Community 122 - "BodPeriodPicker.vue"
Cohesion: 0.17
Nodes (12): apply(), emit, from, invalid, open, props, to, resources_js_components_ui_popover_index_popover (+4 more)

### Community 123 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 124 - "Accounts/Index.vue"
Cohesion: 0.08
Nodes (28): resources_js_components_ui_collapsible_index_collapsible, resources_js_components_ui_collapsible_index_collapsiblecontent, resources_js_components_ui_collapsible_index_collapsibletrigger, Account, accountsUsingName(), accountToLink, accountToReconcile, accountToToggle (+20 more)

### Community 127 - "TwoFactorSetupModal.vue"
Cohesion: 0.10
Nodes (17): ref_routes_two_factor_login, code, { copy, copied }, isOpen, modalConfig, pinInputContainerRef, Props, { qrCodeSvg, manualSetupKey, clearSetupData, fetchSetupData, errors } (+9 more)

### Community 129 - "LeadSaveFeedback.vue"
Cohesion: 0.40
Nodes (4): emit, label, props, SaveState

### Community 131 - "LeadImportService"
Cohesion: 0.17
Nodes (3): {closure#6}(), LeadImportService, LeadSourceDate

### Community 132 - "vue"
Cohesion: 0.05
Nodes (49): vue, props, props, props, props, props, props, props (+41 more)

### Community 137 - "vite.config.ts"
Cohesion: 0.40
Nodes (4): laravel-vite-plugin, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 139 - "leads"
Cohesion: 0.17
Nodes (12): lead_activity, lead_activity_lead_created_idx, lead_milestones, leads, leads_assigned_user_idx, leads_outcome_idx, leads_updated_at_idx, leads_active_stage_updated_idx (+4 more)

### Community 144 - "Collapsible.vue"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 146 - "deploy-production-test.sh"
Cohesion: 0.50
Nodes (3): PATH, deploy-production-test.sh script, TEST_COMMANDS

### Community 147 - "KGJ Leads"
Cohesion: 0.33
Nodes (6): Alur kerja harian, Hak akses, KGJ Leads, Panduan dan bantuan, Siapa yang menggunakan?, Tujuan sistem

### Community 148 - "GoogleSheetSyncService.php"
Cohesion: 0.10
Nodes (4): Google\Auth\Credentials\ServiceAccountCredentials, Illuminate\Http\Client\RequestException, Illuminate\Support\Facades\Cache, Illuminate\Support\Facades\Http

### Community 149 - "AvatarFallback.vue"
Cohesion: 0.25
Nodes (4): props, delegatedProps, props, props

### Community 152 - "resources_js_components_ui_button_index_button"
Cohesion: 0.07
Nodes (34): ref_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller, ref_inertiajs_core, @laravel/passkeys, ref_routes_register, ref_routes_verification, resources_js_actions_app_http_controllers_settings_profilecontroller, emit, name (+26 more)

### Community 153 - "popover/index.ts"
Cohesion: 0.25
Nodes (5): emits, forwarded, props, forwardedProps, props

### Community 155 - "lead_source_occurrences"
Cohesion: 0.33
Nodes (5): lead_source_occurrences, lead_source_occurrences_lead_idx, lead_sync_runs, lead_sync_runs_branch_completed_idx, lead_source_occurrences_spreadsheet_branch_idx

### Community 156 - "MarkOverdueLeadsForCrm.php"
Cohesion: 0.38
Nodes (3): {closure#2}(), {closure#3}(), MarkOverdueLeadsForCrm

### Community 157 - "Panduan Dashboard BOD"
Cohesion: 0.33
Nodes (6): Ekspor CSV, Jika ada kendala, Membaca angka, Memilih data, Panduan Dashboard BOD, Tiga bagian

### Community 159 - "bod-format.test.mjs"
Cohesion: 0.50
Nodes (3): ref_node_assert, ref_node_test, periodLabel()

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

### Community 169 - "users"
Cohesion: 0.22
Nodes (6): users, users_active_cs_by_branch_idx, leads_archived_at_idx, users_one_active_cs_per_branch, users_active_cs_by_branch_idx, bod_branch_access

### Community 181 - "app.ts"
Cohesion: 0.12
Nodes (11): vue-sonner, pages, initializeFlashToast(), emailInput, form, passwordInput, priorityRows, props (+3 more)

## Knowledge Gaps
- **799 isolated node(s):** `$schema`, `style`, `config`, `css`, `baseColor` (+794 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1270 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **66 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `LeadSaveFeedback.vue`, `reka-ui`, `Sidebar.vue`, `@vueuse/core`, `SelectContent.vue`, `Leads/Index.vue`, `AppHeader.vue`, `MonthlySheetSources.vue`, `DeleteUser.vue`, `Bod/Index.vue`, `package.json`, `@inertiajs/vue3`, `Branches/Index.vue`, `AvatarFallback.vue`, `resources_js_components_ui_button_index_button`, `InputOTPSlot.vue`, `dialog/index.ts`, `Layout.vue`, `Statistics.vue`, `Show.vue`, `@lucide/vue`, `LeadQuickUpdate.vue`, `bod.ts`, `LeadHistoryPopover.vue`, `app.ts`, `types/index.ts`, `button/index.ts`, `SheetContent.vue`, `BodRing.vue`, `SidebarMenuSkeleton.vue`, `useAppearance.ts`, `SidebarProvider.vue`, `ManagePasskeys.vue`, `BodPeriodPicker.vue`, `Accounts/Index.vue`, `TwoFactorSetupModal.vue`?**
  _High betweenness centrality (0.113) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `EmailVerificationTest`, `UserFactory.php`, `PasswordResetTest.php`, `BodDashboardTest`, `PasswordValidationRules`, `DatabaseSeeder.php`, `.user`, `LeadManagementTest.php`, `TestCase`, `Illuminate\Database\Schema\Blueprint`, `SecurityTest.php`, `BodReport.php`, `AuthenticationTest`, `FortifyServiceProvider.php`, `DashboardTest.php`?**
  _High betweenness centrality (0.040) - this node is a cross-community bridge._
- **Why does `GoogleSheetSyncService` connect `GoogleSheetSyncService` to `LeadController.php`, `LeadImportService`, `DailyLeadTabParser`, `LeadManagementTest.php`, `Illuminate\Console\Command`, `DashboardController.php`, `GoogleSheetSyncService.php`, `Illuminate\Http\Request`, `DashboardTest.php`?**
  _High betweenness centrality (0.039) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `config` to the rest of the system?**
  _799 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Support\Facades\Schema` be split into smaller, more focused modules?**
  _Cohesion score 0.1038961038961039 - nodes in this community are weakly interconnected._
- **Should `reka-ui` be split into smaller, more focused modules?**
  _Cohesion score 0.04295220810647308 - nodes in this community are weakly interconnected._
- **Should `LeadController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.07394957983193277 - nodes in this community are weakly interconnected._