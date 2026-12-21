# Graph Report - marketing-leads  (2026-12-21)

## Corpus Check
- 348 files · ~185,991 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 19, .example 2, .neon 1)

## Summary
- 2440 nodes · 4413 edges · 186 communities (113 shown, 73 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 25 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `f1b29290`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Database\Schema\Blueprint
- reka-ui
- LeadController.php
- Sidebar.vue
- @vueuse/core
- Inertia\Response
- UserFactory.php
- SelectContent.vue
- Leads/Index.vue
- User
- PasswordValidationRules
- AppHeader.vue
- FortifyServiceProvider
- lead-period.ts
- LeadManagementTest.php
- DeleteUser.vue
- DashboardController.php
- Illuminate\Foundation\Testing\RefreshDatabase
- package.json
- @inertiajs/vue3
- Branches/Index.vue
- SheetPresenceService
- compilerOptions
- AppSidebar.vue
- LeadController
- LeadManagementTest
- resources_js_routes_two_factor_index
- InputOTPSlot.vue
- bootstrap/app.php
- branches
- 2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md
- HandleAppearance.php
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
- Security.vue
- LeadHistoryPopover.vue
- composer.json
- require-dev
- TestCase
- Product
- dependencies
- types/index.ts
- DialogContent.vue
- require
- AuthenticationTest
- useCurrentUrl.ts
- TwoFactorRecoveryCodes.vue
- UserInfo.vue
- Illuminate\Http\Request
- DashboardTest.php
- SheetContent.vue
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
- MarkOverdueLeadsForCrm.php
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
- Illuminate\Http\Client\Request
- SecurityTest.php
- queueSave
- clearSelection
- button/index.ts
- scripts
- Accounts/Index.vue
- tooltip/index.ts
- TwoFactorSetupModal.vue
- createDesktopRowResizeObserver
- LeadSaveFeedback.vue
- outcomeLabel
- LeadImportService
- vue
- hasUnsavedChanges
- SidebarMenuSkeleton.vue
- LeadEditState
- leads
- observeDesktopViewport
- ownerLabel
- resolveLeadConflict
- CsName
- README.md
- deploy-production-test.sh
- KGJ Leads
- GoogleSheetSyncService.php
- VerificationNotificationTest.php
- 027_wib_timestamps.sql
- ResetPassword.vue
- LeadOutcomeFactors
- lead_source_occurrences
- Inertia\Inertia
- app.ts
- Breadcrumbs.vue
- NavUser.vue
- dialog/index.ts
- lead_collaborators
- branch_source_events
- lead_stage_transitions
- Popover.vue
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
- Separator.vue
- LeadSourceDate
- AlertError.vue
- saveImmediately
- Login.vue
- Dashboard.vue
- panelInfo
- {closure#21}
- DialogTitle.vue

## God Nodes (most connected - your core abstractions)
1. `LeadManagementTest` - 162 edges
2. `vue` - 132 edges
3. `cn()` - 94 edges
4. `User` - 88 edges
5. `reka-ui` - 80 edges
6. `DashboardController` - 62 edges
7. `GoogleSheetSyncService` - 48 edges
8. `@inertiajs/vue3` - 47 edges
9. `@vueuse/core` - 47 edges
10. `@lucide/vue` - 41 edges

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

## Communities (186 total, 73 thin omitted)

### Community 0 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.06
Nodes (32): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+24 more)

### Community 1 - "reka-ui"
Cohesion: 0.05
Nodes (36): reka-ui, emits, forwarded, props, delegatedProps, emits, forwarded, props (+28 more)

### Community 2 - "LeadController.php"
Cohesion: 0.08
Nodes (11): {closure#11}(), {closure#15}(), {closure#16}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#22}(), {closure#23}() (+3 more)

### Community 3 - "Sidebar.vue"
Cohesion: 0.09
Nodes (16): resources_js_components_ui_sheet_index_sheet, resources_js_components_ui_sheet_index_sheetcontent, emits, forwarded, props, props, delegatedProps, props (+8 more)

### Community 4 - "@vueuse/core"
Cohesion: 0.05
Nodes (37): @vueuse/core, delegatedProps, props, delegatedProps, forwardedProps, props, navigationMenuTriggerStyle, delegatedProps (+29 more)

### Community 5 - "Inertia\Response"
Cohesion: 0.11
Nodes (8): Controller, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\Route, Inertia\Response

### Community 6 - "UserFactory.php"
Cohesion: 0.18
Nodes (5): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Str, Pdo\Mysql, static

### Community 7 - "SelectContent.vue"
Cohesion: 0.07
Nodes (20): resources_js_components_ui_select_index_selectscrolldownbutton, resources_js_components_ui_select_index_selectscrollupbutton, emits, forwarded, props, delegatedProps, emits, forwarded (+12 more)

### Community 8 - "Leads/Index.vue"
Cohesion: 0.02
Nodes (76): allVisibleSelected, archiveDialogOpen, branch, budget, crm, csUserId, currentJakartaMonth, deleteDialogOpen (+68 more)

### Community 9 - "User"
Cohesion: 0.09
Nodes (8): User, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable, Laravel\Fortify\TwoFactorAuthenticatable, DashboardTest

### Community 10 - "PasswordValidationRules"
Cohesion: 0.10
Nodes (14): CreateNewUser, ResetUserPassword, PasswordValidationRules, ProfileValidationRules, PasswordUpdateRequest, ProfileDeleteRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest (+6 more)

### Community 11 - "AppHeader.vue"
Cohesion: 0.10
Nodes (19): auth, { isCurrentUrl, whenCurrentUrl }, mainNavItems, page, Props, rightNavItems, resources_js_components_ui_navigation_menu_index_navigationmenu, resources_js_components_ui_navigation_menu_index_navigationmenuitem (+11 more)

### Community 12 - "FortifyServiceProvider"
Cohesion: 0.17
Nodes (6): AppServiceProvider, {closure#1}(), FortifyServiceProvider, Illuminate\Support\Facades\Date, Illuminate\Support\ServiceProvider, Illuminate\Validation\Rules\Password

### Community 13 - "lead-period.ts"
Cohesion: 0.23
Nodes (13): ref_node_assert, ref_node_test, currentMonth(), jakartaMonth(), monthBounds(), msUntilJakartaMonthChange(), periodOption(), previousMonth() (+5 more)

### Community 14 - "LeadManagementTest.php"
Cohesion: 0.05
Nodes (49): Carbon\Carbon, Inertia\Testing\AssertableInertia, Mockery, {closure#22}(), {closure#26}(), {closure#27}(), {closure#28}(), {closure#29}() (+41 more)

### Community 15 - "DeleteUser.vue"
Cohesion: 0.15
Nodes (18): passwordInput, emit, handleDelete(), isDeleting, props, resources_js_components_ui_dialog_index_dialog, resources_js_components_ui_dialog_index_dialogclose, resources_js_components_ui_dialog_index_dialogcontent (+10 more)

### Community 16 - "DashboardController.php"
Cohesion: 0.05
Nodes (23): {closure#10}(), {closure#11}(), {closure#2}(), {closure#22}(), {closure#3}(), {closure#47}(), {closure#48}(), {closure#49}() (+15 more)

### Community 17 - "Illuminate\Foundation\Testing\RefreshDatabase"
Cohesion: 0.11
Nodes (6): Illuminate\Foundation\Testing\RefreshDatabase, {closure#1}(), PasswordConfirmationTest, ExampleTest, ProfileUpdateTest, ExampleTest

### Community 18 - "package.json"
Cohesion: 0.07
Nodes (29): overrides, vite, private, $schema, type, clsx, concurrently, @inertiajs/vite (+21 more)

### Community 19 - "@inertiajs/vue3"
Cohesion: 0.11
Nodes (17): ref_inertiajs_core, @inertiajs/vue3, ref_routes_register, ref_routes_verification, Props, Props, resources_js_components_ui_spinner_index_spinner, props (+9 more)

### Community 20 - "Branches/Index.vue"
Cohesion: 0.04
Nodes (20): Branch, branchToDelete, branchToDisconnect, copyStatus, editingId, form, importCsOptions, props (+12 more)

### Community 22 - "compilerOptions"
Cohesion: 0.09
Nodes (21): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+13 more)

### Community 23 - "AppSidebar.vue"
Cohesion: 0.17
Nodes (16): footerNavItems, mainNavItems, Props, { isCurrentUrl }, resources_js_components_ui_sidebar_index_sidebar, resources_js_components_ui_sidebar_index_sidebarcontent, resources_js_components_ui_sidebar_index_sidebarfooter, resources_js_components_ui_sidebar_index_sidebargroup (+8 more)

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

### Community 31 - "HandleAppearance.php"
Cohesion: 0.36
Nodes (5): EnsureAdmin, HandleAppearance, Closure, Illuminate\Support\Facades\View, Symfony\Component\HttpFoundation\Response

### Community 33 - "GoogleSheetSyncService"
Cohesion: 0.16
Nodes (6): {closure#1}(), {closure#11}(), {closure#19}(), GoogleSheetSyncService, Illuminate\Http\Client\PendingRequest, Throwable

### Community 34 - "Panduan Deployment KGJ Leads"
Cohesion: 0.33
Nodes (6): Auto deploy, Deploy manual, Mengisi perpindahan tahap dari riwayat (sekali jalan), Migrasi dan backup, Panduan Deployment KGJ Leads, Production VPS 1

### Community 35 - "Fitur utama"
Cohesion: 0.14
Nodes (14): Arsip, Daftar lead, Dashboard prioritas kerja, Detail dan riwayat lead, Fitur utama, Follow-up dan pengambilalihan CRM, Hasil akhir: Closing atau Loss, Kebutuhan pelanggan (+6 more)

### Community 36 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 37 - "Layout.vue"
Cohesion: 0.11
Nodes (17): resources_js_actions_app_http_controllers_settings_profilecontroller, Props, resources_js_components_ui_dropdown_menu_index_dropdownmenugroup, resources_js_components_ui_dropdown_menu_index_dropdownmenuitem, resources_js_components_ui_dropdown_menu_index_dropdownmenulabel, resources_js_components_ui_dropdown_menu_index_dropdownmenuseparator, Props, { isCurrentOrParentUrl } (+9 more)

### Community 38 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 39 - "Statistics.vue"
Cohesion: 0.07
Nodes (26): resources_js_components_ui_sheet_index_sheetdescription, appliedFilters(), branch, byCount(), isWide, openPanel(), outcomeDateFrom, outcomeDateTo (+18 more)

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
Nodes (20): @lucide/vue, props, delegatedProps, emits, forwarded, props, delegatedProps, emits (+12 more)

### Community 46 - "LeadQuickUpdate.vue"
Cohesion: 0.08
Nodes (23): awaitingClosingFactor, emit, groups, hasClosingMilestone, hasConflict, hasFinalClosing, hasSaved, hasSavedClosing (+15 more)

### Community 47 - "Security.vue"
Cohesion: 0.17
Nodes (7): ref_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller, resources_js_actions_app_http_controllers_settings_securitycontroller, Props, delegatedProps, props, Props, resources_js_routes_security_index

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
Cohesion: 0.08
Nodes (25): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @laravel/passkeys, laravel-vite-plugin, @lucide/vue (+17 more)

### Community 55 - "types/index.ts"
Cohesion: 0.16
Nodes (13): className, Props, Props, resources_js_components_ui_sidebar_index_sidebarinset, resources_js_components_ui_sidebar_index_sidebarprovider, resources_js_components_ui_sidebar_index_sidebartrigger, resources_js_components_ui_sonner_index_toaster, Props (+5 more)

### Community 56 - "DialogContent.vue"
Cohesion: 0.14
Nodes (10): delegatedProps, emits, forwarded, props, delegatedProps, props, delegatedProps, emits (+2 more)

### Community 57 - "require"
Cohesion: 0.20
Nodes (10): require, google/auth, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder (+2 more)

### Community 59 - "useCurrentUrl.ts"
Cohesion: 0.33
Nodes (8): currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn, toUrl()

### Community 60 - "TwoFactorRecoveryCodes.vue"
Cohesion: 0.11
Nodes (19): ref_routes_two_factor, { hasSetupData, clearTwoFactorAuthData }, Props, showSetupModal, isRecoveryCodesVisible, recoveryCodeSectionRef, { recoveryCodesList, fetchRecoveryCodes, errors }, resources_js_components_ui_card_index_card (+11 more)

### Community 61 - "UserInfo.vue"
Cohesion: 0.15
Nodes (12): props, resources_js_components_ui_avatar_index_avatar, resources_js_components_ui_avatar_index_avatarfallback, resources_js_components_ui_avatar_index_avatarimage, { getInitials }, Props, showAvatar, getInitial() (+4 more)

### Community 62 - "Illuminate\Http\Request"
Cohesion: 0.09
Nodes (14): {closure#13}(), {closure#15}(), {closure#43}(), {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}() (+6 more)

### Community 63 - "DashboardTest.php"
Cohesion: 0.07
Nodes (23): {closure#11}(), {closure#12}(), {closure#13}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+15 more)

### Community 64 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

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
Cohesion: 0.15
Nodes (7): editingSource, emit, form, props, replaceForm, Source, syncForm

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
Cohesion: 0.24
Nodes (6): class-variance-authority, props, AlertVariants, delegatedProps, props, BadgeVariants

### Community 78 - "console.php"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 79 - "Illuminate\Console\Command"
Cohesion: 0.21
Nodes (5): BootstrapAdmin, SyncGoogleLeads, SyncHistoricalGoogleLeads, Illuminate\Console\Command, RuntimeException

### Community 80 - "MarkOverdueLeadsForCrm.php"
Cohesion: 0.38
Nodes (3): {closure#2}(), {closure#3}(), MarkOverdueLeadsForCrm

### Community 81 - "useAppearance.ts"
Cohesion: 0.19
Nodes (15): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+7 more)

### Community 82 - "Panduan Admin KGJ Leads"
Cohesion: 0.17
Nodes (12): Akun, Arsip, hasil akhir, dan laporan, Cabang, Google Sheets per cabang, Kendala yang sering ditemui, Memeriksa data historis, Memulai pekerjaan harian, Mengelola cabang dan akun (+4 more)

### Community 84 - "SidebarProvider.vue"
Cohesion: 0.16
Nodes (16): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+8 more)

### Community 115 - "global.d.ts"
Cohesion: 0.16
Nodes (12): Auth, Passkey, TwoFactorConfigContent, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv (+4 more)

### Community 116 - "Project agent rules"
Cohesion: 0.22
Nodes (8): Data and database safety, Docker, Project agent rules, Project context, Required working order, Runtime verification, Scope and compatibility, Validation and tools

### Community 118 - "Illuminate\Http\Client\Request"
Cohesion: 0.25
Nodes (8): Illuminate\Http\Client\Request, {closure#15}(), {closure#16}(), {closure#17}(), {closure#23}(), {closure#24}(), {closure#25}(), {closure#52}()

### Community 119 - "SecurityTest.php"
Cohesion: 0.20
Nodes (4): Illuminate\Support\Facades\Hash, {closure#1}(), {closure#2}(), SecurityTest

### Community 120 - "queueSave"
Cohesion: 0.22
Nodes (10): changedPayload(), flushPendingSave(), isDirty, persistSaveState(), queueSave(), retrySave(), save(), saveAfterTyping() (+2 more)

### Community 121 - "clearSelection"
Cohesion: 0.29
Nodes (7): archiveSelected(), clearSelection(), destroySelected(), restoreSelected(), restoreSelectedNow(), setSourceBranch(), toggleMobileSelectionMode()

### Community 122 - "button/index.ts"
Cohesion: 0.12
Nodes (15): ref_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller, @laravel/passkeys, emit, name, { register, isLoading, error, isSupported }, showForm, Props, { verify, isLoading, error, isSupported } (+7 more)

### Community 123 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 124 - "Accounts/Index.vue"
Cohesion: 0.08
Nodes (28): resources_js_components_ui_collapsible_index_collapsible, resources_js_components_ui_collapsible_index_collapsiblecontent, resources_js_components_ui_collapsible_index_collapsibletrigger, Account, accountsUsingName(), accountToLink, accountToReconcile, accountToToggle (+20 more)

### Community 126 - "tooltip/index.ts"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 127 - "TwoFactorSetupModal.vue"
Cohesion: 0.10
Nodes (17): ref_routes_two_factor_login, code, { copy, copied }, isOpen, modalConfig, pinInputContainerRef, Props, { qrCodeSvg, manualSetupKey, clearSetupData, fetchSetupData, errors } (+9 more)

### Community 129 - "LeadSaveFeedback.vue"
Cohesion: 0.40
Nodes (4): emit, label, props, SaveState

### Community 132 - "vue"
Cohesion: 0.05
Nodes (46): vue, props, props, props, props, props, props, props (+38 more)

### Community 137 - "SidebarMenuSkeleton.vue"
Cohesion: 0.25
Nodes (5): props, width, resources_js_components_ui_skeleton_index_skeleton, props, SkeletonProps

### Community 139 - "leads"
Cohesion: 0.42
Nodes (9): lead_activity, lead_activity_lead_created_idx, lead_milestones, leads, leads_assigned_user_idx, leads_outcome_idx, leads_updated_at_idx, users (+1 more)

### Community 144 - "CsName"
Cohesion: 0.11
Nodes (13): {closure#18}(), {closure#31}(), {closure#34}(), {closure#38}(), {closure#39}(), {closure#4}(), {closure#40}(), {closure#41}() (+5 more)

### Community 146 - "deploy-production-test.sh"
Cohesion: 0.50
Nodes (3): PATH, deploy-production-test.sh script, TEST_COMMANDS

### Community 147 - "KGJ Leads"
Cohesion: 0.33
Nodes (6): Alur kerja harian, Hak akses, KGJ Leads, Panduan dan bantuan, Siapa yang menggunakan?, Tujuan sistem

### Community 148 - "GoogleSheetSyncService.php"
Cohesion: 0.10
Nodes (4): Google\Auth\Credentials\ServiceAccountCredentials, Illuminate\Http\Client\RequestException, Illuminate\Support\Facades\Cache, Illuminate\Support\Facades\Http

### Community 149 - "VerificationNotificationTest.php"
Cohesion: 0.29
Nodes (3): Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, VerificationNotificationTest

### Community 152 - "ResetPassword.vue"
Cohesion: 0.15
Nodes (11): inputRef, props, showPassword, resources_js_components_ui_input_index_input, emits, modelValue, props, props (+3 more)

### Community 153 - "LeadOutcomeFactors"
Cohesion: 0.13
Nodes (7): {closure#1}(), UpdateLeadRequest, LeadBudgetRanges, LeadOutcomeFactors, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique, Illuminate\Validation\Validator

### Community 155 - "lead_source_occurrences"
Cohesion: 0.33
Nodes (5): lead_source_occurrences, lead_source_occurrences_lead_idx, lead_sync_runs, lead_sync_runs_branch_completed_idx, lead_source_occurrences_spreadsheet_branch_idx

### Community 156 - "Inertia\Inertia"
Cohesion: 0.24
Nodes (6): LoginResponse, LogoutResponse, Inertia\Inertia, Laravel\Fortify\Contracts\LoginResponse, Laravel\Fortify\Contracts\LogoutResponse, Laravel\Fortify\Fortify

### Community 157 - "app.ts"
Cohesion: 0.32
Nodes (5): pages, initializeFlashToast(), Appearance, FlashToast, ResolvedAppearance

### Community 158 - "Breadcrumbs.vue"
Cohesion: 0.25
Nodes (7): Props, resources_js_components_ui_breadcrumb_index_breadcrumb, resources_js_components_ui_breadcrumb_index_breadcrumbitem, resources_js_components_ui_breadcrumb_index_breadcrumblink, resources_js_components_ui_breadcrumb_index_breadcrumblist, resources_js_components_ui_breadcrumb_index_breadcrumbpage, resources_js_components_ui_breadcrumb_index_breadcrumbseparator

### Community 159 - "NavUser.vue"
Cohesion: 0.25
Nodes (7): { isMobile, state }, page, user, resources_js_components_ui_dropdown_menu_index_dropdownmenu, resources_js_components_ui_dropdown_menu_index_dropdownmenucontent, resources_js_components_ui_dropdown_menu_index_dropdownmenutrigger, resources_js_components_ui_sidebar_index_usesidebar

### Community 160 - "dialog/index.ts"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 161 - "lead_collaborators"
Cohesion: 0.67
Nodes (3): lead_collaborators, lead_collaborators_active_lead_idx, leads_crm_taken_over_idx

### Community 162 - "branch_source_events"
Cohesion: 0.83
Nodes (3): branch_source_events, branch_source_events_branch_created_idx, branch_source_events_spreadsheet_idx

### Community 163 - "lead_stage_transitions"
Cohesion: 0.83
Nodes (3): lead_stage_transitions, lead_stage_transitions_changed_at_idx, lead_stage_transitions_lead_idx

### Community 164 - "Popover.vue"
Cohesion: 0.25
Nodes (5): emits, forwarded, props, forwardedProps, props

### Community 177 - "Separator.vue"
Cohesion: 0.29
Nodes (4): resources_js_components_ui_separator_index_separator, delegatedProps, props, props

### Community 179 - "AlertError.vue"
Cohesion: 0.33
Nodes (5): Props, uniqueErrors, resources_js_components_ui_alert_index_alert, resources_js_components_ui_alert_index_alertdescription, resources_js_components_ui_alert_index_alerttitle

### Community 180 - "saveImmediately"
Cohesion: 0.33
Nodes (6): changeMilestone(), changeOutcome(), reopenClosing(), saveImmediately(), saveOutcome(), setClosingOutcome()

### Community 181 - "Login.vue"
Cohesion: 0.40
Nodes (3): emailInput, form, passwordInput

### Community 183 - "panelInfo"
Cohesion: 0.60
Nodes (5): panelInfo, periodLeadsHref(), stageLeadsHref(), transitionLeadsHref(), workloadLeadsHref()

### Community 185 - "DialogTitle.vue"
Cohesion: 0.50
Nodes (3): delegatedProps, forwardedProps, props

## Knowledge Gaps
- **745 isolated node(s):** `$schema`, `style`, `config`, `css`, `baseColor` (+740 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1172 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **73 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `LeadSaveFeedback.vue`, `reka-ui`, `Sidebar.vue`, `@vueuse/core`, `SelectContent.vue`, `Leads/Index.vue`, `SidebarMenuSkeleton.vue`, `AppHeader.vue`, `lead-period.ts`, `DeleteUser.vue`, `package.json`, `@inertiajs/vue3`, `Branches/Index.vue`, `ResetPassword.vue`, `InputOTPSlot.vue`, `app.ts`, `NavUser.vue`, `Layout.vue`, `Statistics.vue`, `Show.vue`, `@lucide/vue`, `LeadQuickUpdate.vue`, `Security.vue`, `LeadHistoryPopover.vue`, `Separator.vue`, `AlertError.vue`, `Login.vue`, `Dashboard.vue`, `types/index.ts`, `DialogContent.vue`, `DialogTitle.vue`, `useCurrentUrl.ts`, `TwoFactorRecoveryCodes.vue`, `UserInfo.vue`, `SheetContent.vue`, `MonthlySheetSources.vue`, `Badge.vue`, `useAppearance.ts`, `SidebarProvider.vue`, `global.d.ts`, `button/index.ts`, `Accounts/Index.vue`, `TwoFactorSetupModal.vue`?**
  _High betweenness centrality (0.105) - this node is a cross-community bridge._
- **Why does `GoogleSheetSyncService` connect `GoogleSheetSyncService` to `DashboardController`, `LeadController.php`, `LeadImportService`, `DailyLeadTabParser`, `LeadManagementTest.php`, `Illuminate\Console\Command`, `DashboardController.php`, `GoogleSheetSyncService.php`, `LeadController`, `DashboardTest.php`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._
- **Why does `reka-ui` connect `reka-ui` to `Sidebar.vue`, `vue`, `@vueuse/core`, `SelectContent.vue`, `package.json`, `InputOTPSlot.vue`, `dialog/index.ts`, `Popover.vue`, `@lucide/vue`, `Security.vue`, `Separator.vue`, `DialogContent.vue`, `DialogTitle.vue`, `UserInfo.vue`, `SheetContent.vue`, `Collapsible.vue`, `Badge.vue`, `SidebarProvider.vue`, `button/index.ts`, `tooltip/index.ts`?**
  _High betweenness centrality (0.034) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `config` to the rest of the system?**
  _745 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.060129509713228495 - nodes in this community are weakly interconnected._
- **Should `reka-ui` be split into smaller, more focused modules?**
  _Cohesion score 0.05102040816326531 - nodes in this community are weakly interconnected._
- **Should `LeadController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.08387096774193549 - nodes in this community are weakly interconnected._