# Graph Report - marketing-leads  (2026-12-22)

## Corpus Check
- 348 files · ~187,121 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 19, .example 2, .neon 1)

## Summary
- 2452 nodes · 4445 edges · 175 communities (104 shown, 71 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 24 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `cfb89419`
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
- ProfileUpdateTest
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
- ResetUserPassword.php
- LeadHistoryPopover.vue
- composer.json
- require-dev
- TestCase
- Product
- dependencies
- types/index.ts
- PopoverContent.vue
- require
- AuthenticationTest
- useCurrentUrl.ts
- TwoFactorRecoveryCodes.vue
- UserInfo.vue
- Illuminate\Http\Request
- DashboardTest.php
- SheetContent.vue
- Illuminate\Support\Facades\DB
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
- UserMenuContent.vue
- Project agent rules
- Illuminate\Http\Client\Request
- SecurityTest.php
- queueSave
- clearSelection
- lead-options.ts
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
- vite.config.ts
- LeadEditState
- leads
- observeDesktopViewport
- ownerLabel
- resolveLeadConflict
- README.md
- deploy-production-test.sh
- KGJ Leads
- GoogleSheetSyncService.php
- VerificationNotificationTest.php
- 027_wib_timestamps.sql
- button/index.ts
- ProfileValidationRules
- lead_source_occurrences
- TooltipContent.vue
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
- overrides
- AlertError.vue
- Login.vue

## God Nodes (most connected - your core abstractions)
1. `LeadManagementTest` - 163 edges
2. `vue` - 132 edges
3. `cn()` - 94 edges
4. `User` - 88 edges
5. `reka-ui` - 80 edges
6. `DashboardController` - 66 edges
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

## Communities (175 total, 71 thin omitted)

### Community 0 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.06
Nodes (32): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+24 more)

### Community 1 - "reka-ui"
Cohesion: 0.05
Nodes (36): reka-ui, props, delegatedProps, props, props, emits, forwarded, props (+28 more)

### Community 2 - "LeadController.php"
Cohesion: 0.05
Nodes (20): {closure#11}(), {closure#15}(), {closure#16}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#22}(), {closure#23}() (+12 more)

### Community 3 - "Sidebar.vue"
Cohesion: 0.09
Nodes (15): emits, forwarded, props, props, delegatedProps, props, props, props (+7 more)

### Community 4 - "@vueuse/core"
Cohesion: 0.06
Nodes (30): @vueuse/core, delegatedProps, props, navigationMenuTriggerStyle, delegatedProps, emits, forwarded, props (+22 more)

### Community 5 - "Inertia\Response"
Cohesion: 0.10
Nodes (11): Controller, ProfileController, SecurityController, ProfileDeleteRequest, LogoutResponse, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Support\Facades\Auth (+3 more)

### Community 6 - "UserFactory.php"
Cohesion: 0.18
Nodes (5): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Str, Pdo\Mysql, static

### Community 7 - "SelectContent.vue"
Cohesion: 0.06
Nodes (21): resources_js_components_ui_select_index_selectscrolldownbutton, resources_js_components_ui_select_index_selectscrollupbutton, emits, forwarded, props, delegatedProps, emits, forwarded (+13 more)

### Community 8 - "Leads/Index.vue"
Cohesion: 0.02
Nodes (76): allVisibleSelected, archiveDialogOpen, branch, budget, crm, csUserId, currentJakartaMonth, deleteDialogOpen (+68 more)

### Community 9 - "User"
Cohesion: 0.09
Nodes (8): User, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable, Laravel\Fortify\TwoFactorAuthenticatable, DashboardTest

### Community 10 - "PasswordValidationRules"
Cohesion: 0.19
Nodes (7): PasswordValidationRules, PasswordUpdateRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Laravel\Fortify\InteractsWithTwoFactorState

### Community 11 - "AppHeader.vue"
Cohesion: 0.09
Nodes (21): auth, { isCurrentUrl, whenCurrentUrl }, mainNavItems, page, Props, rightNavItems, resources_js_components_ui_navigation_menu_index_navigationmenu, resources_js_components_ui_navigation_menu_index_navigationmenuitem (+13 more)

### Community 12 - "FortifyServiceProvider"
Cohesion: 0.24
Nodes (3): AppServiceProvider, FortifyServiceProvider, Illuminate\Support\ServiceProvider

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
Cohesion: 0.04
Nodes (36): {closure#11}(), {closure#14}(), {closure#17}(), {closure#18}(), {closure#2}(), {closure#24}(), {closure#27}(), {closure#3}() (+28 more)

### Community 18 - "package.json"
Cohesion: 0.09
Nodes (22): private, $schema, type, clsx, concurrently, @inertiajs/vite, @laravel/multiplex, @laravel/vite-plugin-wayfinder (+14 more)

### Community 19 - "@inertiajs/vue3"
Cohesion: 0.11
Nodes (13): @inertiajs/vue3, pages, Props, page, { title = '', description = '' }, initializeFlashToast(), priorityRows, props (+5 more)

### Community 20 - "Branches/Index.vue"
Cohesion: 0.04
Nodes (20): Branch, branchToDelete, branchToDisconnect, copyStatus, editingId, form, importCsOptions, props (+12 more)

### Community 22 - "compilerOptions"
Cohesion: 0.09
Nodes (21): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+13 more)

### Community 23 - "AppSidebar.vue"
Cohesion: 0.11
Nodes (22): footerNavItems, mainNavItems, Props, { isCurrentUrl }, { isMobile, state }, page, user, resources_js_components_ui_dropdown_menu_index_dropdownmenu (+14 more)

### Community 24 - "LeadController"
Cohesion: 0.12
Nodes (3): {closure#5}(), LeadController, Illuminate\Http\JsonResponse

### Community 27 - "InputOTPSlot.vue"
Cohesion: 0.11
Nodes (15): vue-input-otp, delegatedProps, emits, forwarded, props, delegatedProps, forwarded, props (+7 more)

### Community 28 - "bootstrap/app.php"
Cohesion: 0.09
Nodes (15): EnsureAdmin, HandleAppearance, HandleInertiaRequests, {closure#1}(), {closure#2}(), {closure#3}(), Closure, Illuminate\Foundation\Application (+7 more)

### Community 29 - "branches"
Cohesion: 0.15
Nodes (9): branches, branches_google_spreadsheet_id_unique, leads_source_branch_idx, cs_source_name_aliases, cs_source_name_aliases_user_idx, sheet_presence_snapshots, lead_activity_automatic_archive_recent_idx, lead_sheet_origins (+1 more)

### Community 30 - "2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md"
Cohesion: 0.25
Nodes (7): Design Health Score, Design Specificity Verdict, Minor Observations, Overall Impression, Persona Red Flags, Priority Issues, What's Working

### Community 31 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 32 - "DashboardController"
Cohesion: 0.10
Nodes (3): {closure#8}(), DashboardController, Illuminate\Http\RedirectResponse

### Community 33 - "GoogleSheetSyncService"
Cohesion: 0.16
Nodes (5): {closure#1}(), {closure#11}(), GoogleSheetSyncService, LeadSourceDate, Illuminate\Http\Client\PendingRequest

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
Cohesion: 0.15
Nodes (11): ref_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller, resources_js_actions_app_http_controllers_settings_securitycontroller, Props, Props, { isCurrentOrParentUrl }, sidebarNavItems, Props, resources_js_routes_appearance_index (+3 more)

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
Nodes (8): BackfillStageTransitions, {closure#1}(), {closure#3}(), {closure#5}(), StageTransitionRecorder, Carbon\CarbonInterface, Illuminate\Support\Carbon, stdClass

### Community 42 - "Show.vue"
Cohesion: 0.07
Nodes (22): archiveDialogOpen, changeMilestone(), clientError, deleteDialogOpen, displayContact, displayName, focusFirstError(), form (+14 more)

### Community 44 - "@lucide/vue"
Cohesion: 0.07
Nodes (20): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+12 more)

### Community 46 - "LeadQuickUpdate.vue"
Cohesion: 0.07
Nodes (29): awaitingClosingFactor, changeMilestone(), changeOutcome(), emit, groups, hasClosingMilestone, hasConflict, hasFinalClosing (+21 more)

### Community 47 - "ResetUserPassword.php"
Cohesion: 0.25
Nodes (5): ResetUserPassword, BootstrapAdmin, Illuminate\Support\Facades\Hash, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 48 - "LeadHistoryPopover.vue"
Cohesion: 0.08
Nodes (20): elapsed(), error, followUpLabel, history, HistoryEntry, HistoryMeta, leadAge, loading (+12 more)

### Community 49 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 50 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 51 - "TestCase"
Cohesion: 0.08
Nodes (14): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, Illuminate\Support\Facades\RateLimiter, Laravel\Fortify\Features, {closure#1}(), PasswordConfirmationTest, RegistrationTest, {closure#1}() (+6 more)

### Community 52 - "Product"
Cohesion: 0.18
Nodes (10): Capabilities and Constraints, Evidence on Hand, Operating Context, Platform, Positioning, Product, Product Principles, Product Purpose (+2 more)

### Community 54 - "dependencies"
Cohesion: 0.12
Nodes (17): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @laravel/passkeys, laravel-vite-plugin, @lucide/vue (+9 more)

### Community 55 - "types/index.ts"
Cohesion: 0.11
Nodes (20): className, Props, Props, Props, resources_js_components_ui_breadcrumb_index_breadcrumb, resources_js_components_ui_breadcrumb_index_breadcrumbitem, resources_js_components_ui_breadcrumb_index_breadcrumblink, resources_js_components_ui_breadcrumb_index_breadcrumblist (+12 more)

### Community 56 - "PopoverContent.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 57 - "require"
Cohesion: 0.20
Nodes (10): require, google/auth, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder (+2 more)

### Community 59 - "useCurrentUrl.ts"
Cohesion: 0.33
Nodes (8): currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn, toUrl()

### Community 60 - "TwoFactorRecoveryCodes.vue"
Cohesion: 0.12
Nodes (19): ref_routes_two_factor, { hasSetupData, clearTwoFactorAuthData }, Props, showSetupModal, isRecoveryCodesVisible, recoveryCodeSectionRef, { recoveryCodesList, fetchRecoveryCodes, errors }, resources_js_components_ui_card_index_card (+11 more)

### Community 61 - "UserInfo.vue"
Cohesion: 0.19
Nodes (11): resources_js_components_ui_avatar_index_avatar, resources_js_components_ui_avatar_index_avatarfallback, resources_js_components_ui_avatar_index_avatarimage, { getInitials }, Props, showAvatar, getInitial(), getInitials() (+3 more)

### Community 62 - "Illuminate\Http\Request"
Cohesion: 0.09
Nodes (16): {closure#44}(), LoginResponse, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}() (+8 more)

### Community 63 - "DashboardTest.php"
Cohesion: 0.07
Nodes (23): {closure#11}(), {closure#12}(), {closure#13}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}(), {closure#2}() (+15 more)

### Community 64 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

### Community 65 - "Illuminate\Support\Facades\DB"
Cohesion: 0.32
Nodes (5): {closure#1}(), Carbon\CarbonImmutable, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\DB, Illuminate\Validation\Rules\Password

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
Cohesion: 0.20
Nodes (7): class-variance-authority, props, props, AlertVariants, delegatedProps, props, BadgeVariants

### Community 78 - "console.php"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 79 - "Illuminate\Console\Command"
Cohesion: 0.16
Nodes (7): {closure#2}(), {closure#3}(), MarkOverdueLeadsForCrm, SyncGoogleLeads, SyncHistoricalGoogleLeads, Illuminate\Console\Command, RuntimeException

### Community 80 - "SidebarMenuSkeleton.vue"
Cohesion: 0.25
Nodes (5): props, width, resources_js_components_ui_skeleton_index_skeleton, props, SkeletonProps

### Community 81 - "useAppearance.ts"
Cohesion: 0.14
Nodes (19): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+11 more)

### Community 82 - "Panduan Admin KGJ Leads"
Cohesion: 0.17
Nodes (12): Akun, Arsip, hasil akhir, dan laporan, Cabang, Google Sheets per cabang, Kendala yang sering ditemui, Memeriksa data historis, Memulai pekerjaan harian, Mengelola cabang dan akun (+4 more)

### Community 84 - "SidebarProvider.vue"
Cohesion: 0.16
Nodes (16): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+8 more)

### Community 115 - "UserMenuContent.vue"
Cohesion: 0.10
Nodes (18): resources_js_components_ui_dropdown_menu_index_dropdownmenugroup, resources_js_components_ui_dropdown_menu_index_dropdownmenuitem, resources_js_components_ui_dropdown_menu_index_dropdownmenulabel, resources_js_components_ui_dropdown_menu_index_dropdownmenuseparator, Props, resources_js_routes_profile_index, Auth, Passkey (+10 more)

### Community 116 - "Project agent rules"
Cohesion: 0.22
Nodes (8): Data and database safety, Docker, Project agent rules, Project context, Required working order, Runtime verification, Scope and compatibility, Validation and tools

### Community 118 - "Illuminate\Http\Client\Request"
Cohesion: 0.25
Nodes (8): Illuminate\Http\Client\Request, {closure#15}(), {closure#16}(), {closure#17}(), {closure#23}(), {closure#24}(), {closure#25}(), {closure#52}()

### Community 119 - "SecurityTest.php"
Cohesion: 0.22
Nodes (3): {closure#1}(), {closure#2}(), SecurityTest

### Community 120 - "queueSave"
Cohesion: 0.22
Nodes (10): changedPayload(), flushPendingSave(), isDirty, persistSaveState(), queueSave(), retrySave(), save(), saveAfterTyping() (+2 more)

### Community 121 - "clearSelection"
Cohesion: 0.29
Nodes (7): archiveSelected(), clearSelection(), destroySelected(), restoreSelected(), restoreSelectedNow(), setSourceBranch(), toggleMobileSelectionMode()

### Community 122 - "lead-options.ts"
Cohesion: 0.50
Nodes (3): zod, budgetOptions, leadSchema

### Community 123 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 124 - "Accounts/Index.vue"
Cohesion: 0.06
Nodes (33): emits, forwarded, props, props, props, resources_js_components_ui_collapsible_index_collapsible, resources_js_components_ui_collapsible_index_collapsiblecontent, resources_js_components_ui_collapsible_index_collapsibletrigger (+25 more)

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
Nodes (47): vue, props, props, props, props, props, props, props (+39 more)

### Community 137 - "vite.config.ts"
Cohesion: 0.40
Nodes (4): laravel-vite-plugin, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 139 - "leads"
Cohesion: 0.42
Nodes (9): lead_activity, lead_activity_lead_created_idx, lead_milestones, leads, leads_assigned_user_idx, leads_outcome_idx, leads_updated_at_idx, users (+1 more)

### Community 146 - "deploy-production-test.sh"
Cohesion: 0.50
Nodes (3): PATH, deploy-production-test.sh script, TEST_COMMANDS

### Community 147 - "KGJ Leads"
Cohesion: 0.33
Nodes (6): Alur kerja harian, Hak akses, KGJ Leads, Panduan dan bantuan, Siapa yang menggunakan?, Tujuan sistem

### Community 148 - "GoogleSheetSyncService.php"
Cohesion: 0.09
Nodes (6): {closure#19}(), Google\Auth\Credentials\ServiceAccountCredentials, Illuminate\Http\Client\RequestException, Illuminate\Support\Facades\Cache, Illuminate\Support\Facades\Http, Throwable

### Community 149 - "VerificationNotificationTest.php"
Cohesion: 0.29
Nodes (3): Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, VerificationNotificationTest

### Community 152 - "button/index.ts"
Cohesion: 0.07
Nodes (37): ref_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller, ref_inertiajs_core, @laravel/passkeys, ref_routes_register, ref_routes_verification, resources_js_actions_app_http_controllers_settings_profilecontroller, emit, name (+29 more)

### Community 153 - "ProfileValidationRules"
Cohesion: 0.25
Nodes (5): CreateNewUser, ProfileValidationRules, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique, Laravel\Fortify\Contracts\CreatesNewUsers

### Community 155 - "lead_source_occurrences"
Cohesion: 0.33
Nodes (5): lead_source_occurrences, lead_source_occurrences_lead_idx, lead_sync_runs, lead_sync_runs_branch_completed_idx, lead_source_occurrences_spreadsheet_branch_idx

### Community 157 - "TooltipContent.vue"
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

### Community 179 - "AlertError.vue"
Cohesion: 0.33
Nodes (5): Props, uniqueErrors, resources_js_components_ui_alert_index_alert, resources_js_components_ui_alert_index_alertdescription, resources_js_components_ui_alert_index_alerttitle

### Community 181 - "Login.vue"
Cohesion: 0.33
Nodes (3): emailInput, form, passwordInput

## Knowledge Gaps
- **748 isolated node(s):** `$schema`, `style`, `config`, `css`, `baseColor` (+743 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1174 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **71 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `LeadSaveFeedback.vue`, `reka-ui`, `Sidebar.vue`, `@vueuse/core`, `SelectContent.vue`, `Leads/Index.vue`, `AppHeader.vue`, `lead-period.ts`, `DeleteUser.vue`, `package.json`, `@inertiajs/vue3`, `Branches/Index.vue`, `AppSidebar.vue`, `button/index.ts`, `InputOTPSlot.vue`, `TooltipContent.vue`, `dialog/index.ts`, `Statistics.vue`, `Show.vue`, `@lucide/vue`, `LeadQuickUpdate.vue`, `LeadHistoryPopover.vue`, `AlertError.vue`, `Login.vue`, `types/index.ts`, `PopoverContent.vue`, `useCurrentUrl.ts`, `TwoFactorRecoveryCodes.vue`, `UserInfo.vue`, `SheetContent.vue`, `MonthlySheetSources.vue`, `Badge.vue`, `SidebarMenuSkeleton.vue`, `useAppearance.ts`, `SidebarProvider.vue`, `UserMenuContent.vue`, `Accounts/Index.vue`, `TwoFactorSetupModal.vue`?**
  _High betweenness centrality (0.115) - this node is a cross-community bridge._
- **Why does `reka-ui` connect `reka-ui` to `dialog/index.ts`, `SheetContent.vue`, `Sidebar.vue`, `vue`, `@vueuse/core`, `SelectContent.vue`, `@lucide/vue`, `Badge.vue`, `LeadHistoryPopover.vue`, `package.json`, `SidebarProvider.vue`, `button/index.ts`, `PopoverContent.vue`, `InputOTPSlot.vue`, `Accounts/Index.vue`, `TooltipContent.vue`, `tooltip/index.ts`?**
  _High betweenness centrality (0.043) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `EmailVerificationTest`, `UserFactory.php`, `PasswordResetTest.php`, `DatabaseSeeder.php`, `.user`, `LeadManagementTest.php`, `ResetUserPassword.php`, `ProfileUpdateTest`, `TestCase`, `VerificationNotificationTest.php`, `SecurityTest.php`, `ProfileValidationRules`, `AuthenticationTest`, `Illuminate\Http\Request`, `DashboardTest.php`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `config` to the rest of the system?**
  _748 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.060129509713228495 - nodes in this community are weakly interconnected._
- **Should `reka-ui` be split into smaller, more focused modules?**
  _Cohesion score 0.048265460030165915 - nodes in this community are weakly interconnected._
- **Should `LeadController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.050980392156862744 - nodes in this community are weakly interconnected._