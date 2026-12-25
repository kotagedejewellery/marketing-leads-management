# Graph Report - marketing-leads  (2026-12-25)

## Corpus Check
- 377 files · ~207,117 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 28 file(s) not represented in the graph (top: (none) 19, .example 2, .css 2)

## Summary
- 2827 nodes · 5194 edges · 181 communities (110 shown, 71 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 29 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `0e696417`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- BodCsTable.vue
- reka-ui
- LeadController.php
- Sidebar.vue
- @vueuse/core
- @lucide/vue
- UserFactory.php
- SelectContent.vue
- Leads/Index.vue
- User
- LeadImportService.php
- Illuminate\Http\Request
- TwoFactorRecoveryCodes.vue
- MonthlySheetSources.vue
- LeadManagementTest.php
- guardUnsavedChanges
- DashboardController.php
- Bod/Index.vue
- package.json
- BodDashboardTest.php
- Branches/Index.vue
- PasswordValidationRules
- compilerOptions
- AppSidebar.vue
- LeadController
- LeadManagementTest
- resources_js_routes_two_factor_index
- InputOTPSlot.vue
- bootstrap/app.php
- branches
- 2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md
- Inertia\Response
- @inertiajs/vue3
- AppHeader.vue
- Panduan Deployment KGJ Leads
- Fitur utama
- GoogleSheetSyncService.php
- dialog/index.ts
- aliases
- Statistics.vue
- scripts
- Illuminate\Support\Facades\DB
- Show.vue
- DailyLeadTabParser
- DashboardController
- LeadQuickUpdate.vue
- BodFactors.vue
- LeadHistoryPopover.vue
- composer.json
- require-dev
- TestCase
- Product
- dependencies
- types/index.ts
- DeleteUser.vue
- require
- AuthenticationTest
- devDependencies
- TwoFactorSetupModal.vue
- web.php
- BodReport.php
- DashboardTest.php
- TooltipContent.vue
- BodRing.vue
- Panduan CS KGJ Leads
- config
- EmailVerificationTest
- resources_js_routes_index
- BodDashboardTest
- BodNarrative
- psr-4
- laravel
- logging.php
- DatabaseSeeder.php
- Design
- BodController.php
- console.php
- Badge.vue
- NavUser.vue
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
- Illuminate\Database\Schema\Blueprint
- SecurityTest.php
- clearSelection
- BodCsReport
- TwoFactorChallengeTest.php
- Accounts/Index.vue
- Laravel\Fortify\Features
- BodBranchTable.vue
- createDesktopRowResizeObserver
- LeadSaveFeedback.vue
- outcomeLabel
- LeadImportService
- vue
- hasUnsavedChanges
- Illuminate\Console\Command
- LeadEditState
- leads
- observeDesktopViewport
- ownerLabel
- resolveLeadConflict
- Illuminate\Http\Client\Request
- bod.ts
- deploy-production-test.sh
- KGJ Leads
- GoogleSheetSyncService
- 027_wib_timestamps.sql
- button/index.ts
- popover/index.ts
- lead_source_occurrences
- LeadOutcomeFactors
- Panduan Dashboard BOD
- Layout.vue
- Collapsible.vue
- SheetContent.vue
- lead_collaborators
- branch_source_events
- lead_stage_transitions
- lead_sheet_origins
- cell
- formulacell
- row
- uploadedfile
- users
- optionalDependencies
- leads_contact_key_unique
- README.md
- BodReport
- scripts
- leads_outcome_idx
- VerificationNotificationTest
- vite.config.ts
- lead-period.ts
- PopoverContent.vue
- overrides

## God Nodes (most connected - your core abstractions)
1. `LeadManagementTest` - 170 edges
2. `vue` - 142 edges
3. `User` - 102 edges
4. `cn()` - 94 edges
5. `reka-ui` - 80 edges
6. `DashboardController` - 67 edges
7. `@inertiajs/vue3` - 50 edges
8. `GoogleSheetSyncService` - 48 edges
9. `@lucide/vue` - 48 edges
10. `@vueuse/core` - 48 edges

## Surprising Connections (you probably didn't know these)
- `{closure#11}()` --references--> `User`  [EXTRACTED]
  tests/Feature/BodDashboardTest.php → app/Models/User.php
- `{closure#12}()` --references--> `User`  [EXTRACTED]
  tests/Feature/BodDashboardTest.php → app/Models/User.php
- `{closure#90}()` --references--> `User`  [EXTRACTED]
  tests/Feature/LeadManagementTest.php → app/Models/User.php
- `{closure#3}()` --calls--> `CsName`  [EXTRACTED]
  app/Services/LeadImportService.php → app/Support/CsName.php
- `{closure#4}()` --calls--> `CsName`  [EXTRACTED]
  app/Services/LeadImportService.php → app/Support/CsName.php

## Import Cycles
- None detected.

## Communities (181 total, 71 thin omitted)

### Community 0 - "BodCsTable.vue"
Cohesion: 0.11
Nodes (18): allCauses, causes, choose(), chosen, chosenKey, COLUMNS, detail, hasSmall (+10 more)

### Community 1 - "reka-ui"
Cohesion: 0.05
Nodes (36): reka-ui, props, delegatedProps, props, props, emits, forwarded, props (+28 more)

### Community 2 - "LeadController.php"
Cohesion: 0.07
Nodes (17): {closure#1}(), {closure#11}(), {closure#15}(), {closure#16}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#22}() (+9 more)

### Community 3 - "Sidebar.vue"
Cohesion: 0.09
Nodes (15): emits, forwarded, props, props, delegatedProps, props, props, props (+7 more)

### Community 4 - "@vueuse/core"
Cohesion: 0.06
Nodes (30): @vueuse/core, delegatedProps, props, navigationMenuTriggerStyle, delegatedProps, emits, forwarded, props (+22 more)

### Community 5 - "@lucide/vue"
Cohesion: 0.07
Nodes (21): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+13 more)

### Community 6 - "UserFactory.php"
Cohesion: 0.18
Nodes (5): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Str, Pdo\Mysql, static

### Community 7 - "SelectContent.vue"
Cohesion: 0.06
Nodes (21): resources_js_components_ui_select_index_selectscrolldownbutton, resources_js_components_ui_select_index_selectscrollupbutton, emits, forwarded, props, delegatedProps, emits, forwarded (+13 more)

### Community 8 - "Leads/Index.vue"
Cohesion: 0.02
Nodes (78): allVisibleSelected, archiveDialogOpen, branch, budget, crm, csUserId, currentJakartaMonth, deleteDialogOpen (+70 more)

### Community 9 - "User"
Cohesion: 0.08
Nodes (9): User, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable, Laravel\Fortify\TwoFactorAuthenticatable, DashboardTest (+1 more)

### Community 10 - "LeadImportService.php"
Cohesion: 0.22
Nodes (3): {closure#3}(), {closure#4}(), {closure#9}()

### Community 11 - "Illuminate\Http\Request"
Cohesion: 0.08
Nodes (15): {closure#8}(), LoginResponse, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}() (+7 more)

### Community 12 - "TwoFactorRecoveryCodes.vue"
Cohesion: 0.12
Nodes (19): ref_routes_two_factor, { hasSetupData, clearTwoFactorAuthData }, Props, showSetupModal, isRecoveryCodesVisible, recoveryCodeSectionRef, { recoveryCodesList, fetchRecoveryCodes, errors }, resources_js_components_ui_card_index_card (+11 more)

### Community 13 - "MonthlySheetSources.vue"
Cohesion: 0.14
Nodes (8): currentMonth(), editingSource, emit, form, props, replaceForm, Source, syncForm

### Community 14 - "LeadManagementTest.php"
Cohesion: 0.05
Nodes (49): Carbon\Carbon, Inertia\Testing\AssertableInertia, Mockery, {closure#23}(), {closure#27}(), {closure#28}(), {closure#29}(), {closure#30}() (+41 more)

### Community 15 - "guardUnsavedChanges"
Cohesion: 0.22
Nodes (13): guardDateFilterChange(), applyDateRange(), applyDateStatus(), applyFilters(), applyFiltersNow(), clearFilters(), goToPage(), guardUnsavedChanges() (+5 more)

### Community 16 - "DashboardController.php"
Cohesion: 0.03
Nodes (48): {closure#11}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#28}(), {closure#3}(), {closure#31}(), {closure#36}() (+40 more)

### Community 17 - "Bod/Index.vue"
Cohesion: 0.07
Nodes (33): resources_css_bod, filterQuery(), age, branchChoice, branchName, counts, currentTab, dataTime (+25 more)

### Community 18 - "package.json"
Cohesion: 0.09
Nodes (22): private, $schema, type, clsx, concurrently, @inertiajs/vite, @laravel/multiplex, @laravel/vite-plugin-wayfinder (+14 more)

### Community 19 - "BodDashboardTest.php"
Cohesion: 0.05
Nodes (11): {closure#1}(), {closure#11}(), {closure#12}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}() (+3 more)

### Community 20 - "Branches/Index.vue"
Cohesion: 0.04
Nodes (20): Branch, branchToDelete, branchToDisconnect, copyStatus, editingId, form, importCsOptions, props (+12 more)

### Community 21 - "PasswordValidationRules"
Cohesion: 0.08
Nodes (18): CreateNewUser, ResetUserPassword, PasswordValidationRules, ProfileValidationRules, PasswordUpdateRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest, {closure#1}() (+10 more)

### Community 22 - "compilerOptions"
Cohesion: 0.09
Nodes (21): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+13 more)

### Community 23 - "AppSidebar.vue"
Cohesion: 0.16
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
Cohesion: 0.20
Nodes (7): branches, branches_google_spreadsheet_id_unique, leads_source_branch_idx, cs_source_name_aliases, cs_source_name_aliases_user_idx, sheet_presence_snapshots, branch_monthly_sheets

### Community 30 - "2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md"
Cohesion: 0.25
Nodes (7): Design Health Score, Design Specificity Verdict, Minor Observations, Overall Impression, Persona Red Flags, Priority Issues, What's Working

### Community 31 - "Inertia\Response"
Cohesion: 0.08
Nodes (12): Controller, ProfileController, SecurityController, ProfileDeleteRequest, LogoutResponse, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Support\Facades\Auth (+4 more)

### Community 32 - "@inertiajs/vue3"
Cohesion: 0.13
Nodes (11): @inertiajs/vue3, pages, nav, page, user, initializeFlashToast(), emailInput, form (+3 more)

### Community 33 - "AppHeader.vue"
Cohesion: 0.07
Nodes (32): auth, { isCurrentUrl, whenCurrentUrl }, mainNavItems, page, Props, rightNavItems, resources_js_components_ui_avatar_index_avatar, resources_js_components_ui_avatar_index_avatarfallback (+24 more)

### Community 34 - "Panduan Deployment KGJ Leads"
Cohesion: 0.29
Nodes (6): Auto deploy, Deploy manual, Mengisi perpindahan tahap dari riwayat (sekali jalan), Migrasi dan backup, Panduan Deployment KGJ Leads, Production VPS 1

### Community 35 - "Fitur utama"
Cohesion: 0.13
Nodes (15): Arsip, Daftar lead, Dashboard BOD, Dashboard prioritas kerja, Detail dan riwayat lead, Fitur utama, Follow-up dan pengambilalihan CRM, Hasil akhir: Closing atau Loss (+7 more)

### Community 36 - "GoogleSheetSyncService.php"
Cohesion: 0.09
Nodes (6): {closure#19}(), Google\Auth\Credentials\ServiceAccountCredentials, Illuminate\Http\Client\RequestException, Illuminate\Support\Facades\Cache, Illuminate\Support\Facades\Http, Throwable

### Community 37 - "dialog/index.ts"
Cohesion: 0.06
Nodes (23): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+15 more)

### Community 38 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 39 - "Statistics.vue"
Cohesion: 0.06
Nodes (38): resources_js_components_ui_sheet_index_sheetdescription, appliedCsName, appliedFilters(), branch, byOrigin(), csAccountFor(), csAccountGroups, csUserId (+30 more)

### Community 40 - "scripts"
Cohesion: 0.14
Nodes (14): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+6 more)

### Community 41 - "Illuminate\Support\Facades\DB"
Cohesion: 0.06
Nodes (16): BackfillStageTransitions, {closure#1}(), {closure#3}(), {closure#5}(), stdClass, AppServiceProvider, {closure#1}(), FortifyServiceProvider (+8 more)

### Community 42 - "Show.vue"
Cohesion: 0.07
Nodes (25): zod, budgetOptions, leadSchema, archiveDialogOpen, changeMilestone(), clientError, deleteDialogOpen, displayContact (+17 more)

### Community 44 - "DashboardController"
Cohesion: 0.13
Nodes (4): {closure#18}(), {closure#25}(), DashboardController, Illuminate\Http\RedirectResponse

### Community 46 - "LeadQuickUpdate.vue"
Cohesion: 0.07
Nodes (39): awaitingClosingFactor, changedPayload(), changeMilestone(), changeOutcome(), emit, flushPendingSave(), groups, hasClosingMilestone (+31 more)

### Community 47 - "BodFactors.vue"
Cohesion: 0.17
Nodes (14): highest, props, measures, props, expanded, props, recorded, title (+6 more)

### Community 48 - "LeadHistoryPopover.vue"
Cohesion: 0.08
Nodes (25): apply(), emit, from, invalid, open, props, to, elapsed() (+17 more)

### Community 49 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 50 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 51 - "TestCase"
Cohesion: 0.08
Nodes (11): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, {closure#1}(), PasswordConfirmationTest, RegistrationTest, DatabaseTimezoneTest, ExampleTest, ProfileUpdateTest (+3 more)

### Community 52 - "Product"
Cohesion: 0.18
Nodes (10): Capabilities and Constraints, Evidence on Hand, Operating Context, Platform, Positioning, Product, Product Principles, Product Purpose (+2 more)

### Community 54 - "dependencies"
Cohesion: 0.12
Nodes (17): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @laravel/passkeys, laravel-vite-plugin, @lucide/vue (+9 more)

### Community 55 - "types/index.ts"
Cohesion: 0.10
Nodes (23): className, Props, Props, Props, resources_js_components_ui_breadcrumb_index_breadcrumb, resources_js_components_ui_breadcrumb_index_breadcrumbitem, resources_js_components_ui_breadcrumb_index_breadcrumblink, resources_js_components_ui_breadcrumb_index_breadcrumblist (+15 more)

### Community 56 - "DeleteUser.vue"
Cohesion: 0.19
Nodes (15): passwordInput, isLoggingOut, isLogoutDialogOpen, emit, handleDelete(), isDeleting, props, resources_js_components_ui_dialog_index_dialog (+7 more)

### Community 57 - "require"
Cohesion: 0.20
Nodes (10): require, google/auth, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder (+2 more)

### Community 59 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 60 - "TwoFactorSetupModal.vue"
Cohesion: 0.08
Nodes (22): ref_routes_two_factor_login, Props, uniqueErrors, code, { copy, copied }, isOpen, modalConfig, pinInputContainerRef (+14 more)

### Community 61 - "web.php"
Cohesion: 0.18
Nodes (7): EnsureAdmin, EnsureBodAccess, EnsureLeadWorkspace, HandleAppearance, Closure, Illuminate\Support\Facades\View, Symfony\Component\HttpFoundation\Response

### Community 62 - "BodReport.php"
Cohesion: 0.09
Nodes (5): {closure#10}(), {closure#11}(), {closure#7}(), LeadCountSql, StageMoves

### Community 63 - "DashboardTest.php"
Cohesion: 0.07
Nodes (26): {closure#1}(), {closure#10}(), {closure#11}(), {closure#13}(), {closure#14}(), {closure#17}(), {closure#18}(), {closure#19}() (+18 more)

### Community 64 - "TooltipContent.vue"
Cohesion: 0.14
Nodes (9): emits, forwarded, props, delegatedProps, emits, forwarded, props, props (+1 more)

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

### Community 69 - "resources_js_routes_index"
Cohesion: 0.16
Nodes (8): Props, page, { title = '', description = '' }, resources_js_routes_index, resources_js_routes_index_dashboard, resources_js_routes_index_home, resources_js_routes_index_login, resources_js_routes_index_register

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
Cohesion: 0.12
Nodes (5): BodController, {closure#7}(), {closure#9}(), CsvDownload, Symfony\Component\HttpFoundation\StreamedResponse

### Community 78 - "console.php"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 79 - "Badge.vue"
Cohesion: 0.24
Nodes (6): class-variance-authority, props, AlertVariants, delegatedProps, props, BadgeVariants

### Community 80 - "NavUser.vue"
Cohesion: 0.25
Nodes (7): { isMobile, state }, page, user, resources_js_components_ui_dropdown_menu_index_dropdownmenu, resources_js_components_ui_dropdown_menu_index_dropdownmenucontent, resources_js_components_ui_dropdown_menu_index_dropdownmenutrigger, resources_js_components_ui_sidebar_index_usesidebar

### Community 81 - "useAppearance.ts"
Cohesion: 0.19
Nodes (15): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+7 more)

### Community 82 - "Panduan Admin KGJ Leads"
Cohesion: 0.15
Nodes (13): Akun, Arsip, hasil akhir, dan laporan, Cabang, Google Sheets per cabang, Kendala yang sering ditemui, Membandingkan lead awal dan setelah follow-up, Memeriksa data historis, Memulai pekerjaan harian (+5 more)

### Community 84 - "SidebarProvider.vue"
Cohesion: 0.16
Nodes (16): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+8 more)

### Community 115 - "global.d.ts"
Cohesion: 0.16
Nodes (12): Auth, Passkey, TwoFactorConfigContent, User, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv (+4 more)

### Community 116 - "Project agent rules"
Cohesion: 0.22
Nodes (8): Data and database safety, Docker, Project agent rules, Project context, Required working order, Runtime verification, Scope and compatibility, Validation and tools

### Community 118 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.06
Nodes (31): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+23 more)

### Community 119 - "SecurityTest.php"
Cohesion: 0.22
Nodes (3): {closure#1}(), {closure#2}(), SecurityTest

### Community 121 - "clearSelection"
Cohesion: 0.29
Nodes (7): archiveSelected(), clearSelection(), destroySelected(), restoreSelected(), restoreSelectedNow(), setSourceBranch(), toggleMobileSelectionMode()

### Community 124 - "Accounts/Index.vue"
Cohesion: 0.08
Nodes (28): resources_js_components_ui_collapsible_index_collapsible, resources_js_components_ui_collapsible_index_collapsiblecontent, resources_js_components_ui_collapsible_index_collapsibletrigger, Account, accountsUsingName(), accountToLink, accountToReconcile, accountToToggle (+20 more)

### Community 126 - "Laravel\Fortify\Features"
Cohesion: 0.13
Nodes (5): Illuminate\Auth\Notifications\ResetPassword, Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, Laravel\Fortify\Features, PasswordResetTest

### Community 127 - "BodBranchTable.vue"
Cohesion: 0.22
Nodes (7): highest, props, sorted, SortKey, Counts, heat(), STAGES

### Community 129 - "LeadSaveFeedback.vue"
Cohesion: 0.40
Nodes (4): emit, label, props, SaveState

### Community 132 - "vue"
Cohesion: 0.04
Nodes (58): vue, props, props, props, props, props, props, props (+50 more)

### Community 137 - "Illuminate\Console\Command"
Cohesion: 0.11
Nodes (10): BootstrapAdmin, {closure#2}(), {closure#3}(), MarkOverdueLeadsForCrm, SyncGoogleLeads, SyncHistoricalGoogleLeads, Illuminate\Console\Command, Illuminate\Support\Facades\Hash (+2 more)

### Community 139 - "leads"
Cohesion: 0.17
Nodes (12): lead_activity, lead_activity_lead_created_idx, lead_milestones, leads, leads_assigned_user_idx, leads_outcome_idx, leads_updated_at_idx, leads_active_stage_updated_idx (+4 more)

### Community 144 - "Illuminate\Http\Client\Request"
Cohesion: 0.25
Nodes (8): Illuminate\Http\Client\Request, {closure#16}(), {closure#17}(), {closure#18}(), {closure#24}(), {closure#25}(), {closure#26}(), {closure#53}()

### Community 145 - "bod.ts"
Cohesion: 0.12
Nodes (17): ref_node_assert, ref_node_test, hasMoves, highest, incomplete, props, CsCounts, CsReport (+9 more)

### Community 146 - "deploy-production-test.sh"
Cohesion: 0.50
Nodes (3): PATH, deploy-production-test.sh script, TEST_COMMANDS

### Community 147 - "KGJ Leads"
Cohesion: 0.33
Nodes (6): Alur kerja harian, Hak akses, KGJ Leads, Panduan dan bantuan, Siapa yang menggunakan?, Tujuan sistem

### Community 148 - "GoogleSheetSyncService"
Cohesion: 0.16
Nodes (5): {closure#1}(), {closure#11}(), GoogleSheetSyncService, LeadSourceDate, Illuminate\Http\Client\PendingRequest

### Community 152 - "button/index.ts"
Cohesion: 0.07
Nodes (37): ref_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller, ref_inertiajs_core, @laravel/passkeys, ref_routes_register, ref_routes_verification, resources_js_actions_app_http_controllers_settings_profilecontroller, emit, name (+29 more)

### Community 153 - "popover/index.ts"
Cohesion: 0.25
Nodes (5): emits, forwarded, props, forwardedProps, props

### Community 155 - "lead_source_occurrences"
Cohesion: 0.33
Nodes (5): lead_source_occurrences, lead_source_occurrences_lead_idx, lead_sync_runs, lead_sync_runs_branch_completed_idx, lead_source_occurrences_spreadsheet_branch_idx

### Community 156 - "LeadOutcomeFactors"
Cohesion: 0.17
Nodes (6): {closure#15}(), LeadComparisonExport, stdClass, LeadOutcomeFactors, Generator, Illuminate\Support\Carbon

### Community 157 - "Panduan Dashboard BOD"
Cohesion: 0.25
Nodes (8): Ekspor CSV, Empat bagian, Jika ada kendala, Membaca angka, Memilih data, Menu CS, Panduan Dashboard BOD, Perpindahan tahap

### Community 158 - "Layout.vue"
Cohesion: 0.11
Nodes (19): ref_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller, resources_js_actions_app_http_controllers_settings_securitycontroller, Props, Props, currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl() (+11 more)

### Community 159 - "Collapsible.vue"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 160 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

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

### Community 170 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 174 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 177 - "vite.config.ts"
Cohesion: 0.40
Nodes (4): laravel-vite-plugin, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 179 - "lead-period.ts"
Cohesion: 0.22
Nodes (14): isReversedRange(), jakartaMonth(), monthBounds(), msUntilJakartaMonthChange(), periodOption(), previousMonth(), reversedRangeMessage, currentReviewArchiveHeld (+6 more)

### Community 181 - "PopoverContent.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

## Knowledge Gaps
- **826 isolated node(s):** `$schema`, `style`, `config`, `css`, `baseColor` (+821 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1349 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **71 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `BodCsTable.vue`, `LeadSaveFeedback.vue`, `reka-ui`, `Sidebar.vue`, `@vueuse/core`, `@lucide/vue`, `SelectContent.vue`, `Leads/Index.vue`, `TwoFactorRecoveryCodes.vue`, `MonthlySheetSources.vue`, `bod.ts`, `package.json`, `Bod/Index.vue`, `Branches/Index.vue`, `button/index.ts`, `InputOTPSlot.vue`, `Layout.vue`, `@inertiajs/vue3`, `AppHeader.vue`, `SheetContent.vue`, `dialog/index.ts`, `Statistics.vue`, `Show.vue`, `LeadQuickUpdate.vue`, `BodFactors.vue`, `LeadHistoryPopover.vue`, `lead-period.ts`, `PopoverContent.vue`, `types/index.ts`, `DeleteUser.vue`, `TwoFactorSetupModal.vue`, `TooltipContent.vue`, `BodRing.vue`, `resources_js_routes_index`, `Badge.vue`, `NavUser.vue`, `useAppearance.ts`, `SidebarProvider.vue`, `global.d.ts`, `Accounts/Index.vue`, `BodBranchTable.vue`?**
  _High betweenness centrality (0.115) - this node is a cross-community bridge._
- **Why does `GoogleSheetSyncService` connect `GoogleSheetSyncService` to `LeadController.php`, `LeadImportService`, `GoogleSheetSyncService.php`, `Illuminate\Console\Command`, `DailyLeadTabParser`, `DashboardController`, `LeadManagementTest.php`, `DashboardController.php`, `LeadController`, `DashboardTest.php`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **Why does `User` connect `User` to `UserFactory.php`, `Illuminate\Http\Request`, `LeadManagementTest.php`, `DashboardController.php`, `BodDashboardTest.php`, `PasswordValidationRules`, `.seedFollowUpLeads`, `BodReport`, `.user`, `VerificationNotificationTest`, `TestCase`, `AuthenticationTest`, `BodReport.php`, `DashboardTest.php`, `EmailVerificationTest`, `BodDashboardTest`, `DatabaseSeeder.php`, `SecurityTest.php`, `BodCsReport`, `TwoFactorChallengeTest.php`, `Laravel\Fortify\Features`?**
  _High betweenness centrality (0.041) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `config` to the rest of the system?**
  _826 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `BodCsTable.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.10952380952380952 - nodes in this community are weakly interconnected._
- **Should `reka-ui` be split into smaller, more focused modules?**
  _Cohesion score 0.04716981132075472 - nodes in this community are weakly interconnected._
- **Should `LeadController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.06543385490753911 - nodes in this community are weakly interconnected._