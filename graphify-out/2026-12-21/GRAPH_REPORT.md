# Graph Report - marketing-leads  (2026-12-21)

## Corpus Check
- 344 files · ~178,509 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 19, .example 2, .neon 1)

## Summary
- 2312 nodes · 4175 edges · 152 communities (89 shown, 63 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 22 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `684bda66`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Database\Schema\Blueprint
- reka-ui
- LeadController.php
- Sidebar.vue
- @vueuse/core
- ProfileController.php
- Illuminate\Http\Request
- @lucide/vue
- Leads/Index.vue
- User
- DashboardController
- AppHeader.vue
- Illuminate\Database\Query\Builder
- lead-period.ts
- LeadManagementTest.php
- lead-options.ts
- DashboardController.php
- TestCase
- package.json
- {closure#18}
- Branches/Index.vue
- LeadImportService
- compilerOptions
- AppSidebar.vue
- LeadController
- LeadManagementTest
- resources_js_routes_two_factor_index
- InputOTPSlot.vue
- bootstrap/app.php
- leads
- 2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md
- HandleAppearance.php
- Illuminate\Http\RedirectResponse
- GoogleSheetSyncService
- KGJ Leads
- Layout.vue
- PasswordValidationRules
- aliases
- Statistics.vue
- scripts
- LeadOutcomeFactors
- Show.vue
- GoogleSheetSyncService.php
- useCurrentUrl.ts
- LeadQuickUpdate.vue
- VerificationNotificationTest.php
- LeadHistoryPopover.vue
- composer.json
- require-dev
- Laravel\Fortify\Features
- Product
- dependencies
- types/index.ts
- devDependencies
- require
- AuthenticationTest
- TwoFactorSetupModal.vue
- Illuminate\Support\Facades\DB
- Accounts/Index.vue
- DashboardTest.php
- LeadImportService.php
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
- AlertError.vue
- console.php
- TwoFactorRecoveryCodes.vue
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
- @inertiajs/vue3
- app.ts
- optionalDependencies
- Collapsible.vue
- ownerLabel
- LeadSaveFeedback.vue
- outcomeLabel
- Dashboard.vue
- vue
- resolveLeadConflict
- Breadcrumbs.vue
- scripts
- NavUser.vue
- createDesktopRowResizeObserver
- hasUnsavedChanges
- LeadEditState
- observeDesktopViewport
- vite.config.ts
- deploy-production-test.sh
- Login.vue
- 027_wib_timestamps.sql
- overrides
- SheetPresenceService
- dialog/index.ts
- cell
- formulacell
- row
- uploadedfile

## God Nodes (most connected - your core abstractions)
1. `LeadManagementTest` - 154 edges
2. `vue` - 132 edges
3. `cn()` - 94 edges
4. `User` - 87 edges
5. `reka-ui` - 80 edges
6. `DashboardController` - 50 edges
7. `GoogleSheetSyncService` - 48 edges
8. `@inertiajs/vue3` - 47 edges
9. `@vueuse/core` - 46 edges
10. `@lucide/vue` - 40 edges

## Surprising Connections (you probably didn't know these)
- `{closure#3}()` --calls--> `CsName`  [EXTRACTED]
  app/Services/LeadImportService.php → app/Support/CsName.php
- `{closure#4}()` --calls--> `CsName`  [EXTRACTED]
  app/Services/LeadImportService.php → app/Support/CsName.php
- `{closure#9}()` --calls--> `CsName`  [EXTRACTED]
  app/Services/LeadImportService.php → app/Support/CsName.php
- `DashboardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/DashboardController.php → app/Http/Controllers/Controller.php
- `LeadController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/LeadController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (152 total, 63 thin omitted)

### Community 0 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.06
Nodes (30): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+22 more)

### Community 1 - "reka-ui"
Cohesion: 0.05
Nodes (40): reka-ui, emits, forwarded, props, delegatedProps, emits, forwarded, props (+32 more)

### Community 2 - "LeadController.php"
Cohesion: 0.08
Nodes (12): {closure#11}(), {closure#15}(), {closure#16}(), {closure#18}(), {closure#20}(), {closure#21}(), {closure#22}(), {closure#23}() (+4 more)

### Community 3 - "Sidebar.vue"
Cohesion: 0.07
Nodes (23): resources_js_components_ui_sheet_index_sheet, resources_js_components_ui_sheet_index_sheetcontent, emits, forwarded, props, props, delegatedProps, emits (+15 more)

### Community 4 - "@vueuse/core"
Cohesion: 0.05
Nodes (35): @vueuse/core, delegatedProps, props, emits, modelValue, props, delegatedProps, props (+27 more)

### Community 5 - "ProfileController.php"
Cohesion: 0.10
Nodes (7): Controller, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Support\Facades\Auth, Illuminate\Support\Facades\Route

### Community 6 - "Illuminate\Http\Request"
Cohesion: 0.14
Nodes (16): LoginResponse, LogoutResponse, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}() (+8 more)

### Community 7 - "@lucide/vue"
Cohesion: 0.05
Nodes (31): @lucide/vue, delegatedProps, emits, forwarded, props, resources_js_components_ui_select_index_selectscrolldownbutton, resources_js_components_ui_select_index_selectscrollupbutton, emits (+23 more)

### Community 8 - "Leads/Index.vue"
Cohesion: 0.02
Nodes (73): resources_js_components_ui_sheet_index_sheetdescription, allVisibleSelected, archiveDialogOpen, branch, budget, crm, csUserId, currentJakartaMonth (+65 more)

### Community 9 - "User"
Cohesion: 0.09
Nodes (9): User, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Illuminate\Support\Carbon, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable, Laravel\Fortify\TwoFactorAuthenticatable (+1 more)

### Community 11 - "AppHeader.vue"
Cohesion: 0.09
Nodes (25): auth, { isCurrentUrl, whenCurrentUrl }, mainNavItems, page, Props, rightNavItems, props, resources_js_components_ui_avatar_index_avatar (+17 more)

### Community 12 - "Illuminate\Database\Query\Builder"
Cohesion: 0.11
Nodes (18): {closure#10}(), {closure#2}(), {closure#3}(), {closure#41}(), {closure#42}(), {closure#43}(), {closure#44}(), {closure#5}() (+10 more)

### Community 13 - "lead-period.ts"
Cohesion: 0.23
Nodes (13): ref_node_assert, ref_node_test, currentMonth(), jakartaMonth(), monthBounds(), msUntilJakartaMonthChange(), periodOption(), previousMonth() (+5 more)

### Community 14 - "LeadManagementTest.php"
Cohesion: 0.06
Nodes (51): Carbon\Carbon, Illuminate\Http\Client\Request, Inertia\Testing\AssertableInertia, Mockery, {closure#14}(), {closure#15}(), {closure#16}(), {closure#21}() (+43 more)

### Community 15 - "lead-options.ts"
Cohesion: 0.50
Nodes (3): zod, budgetOptions, leadSchema

### Community 16 - "DashboardController.php"
Cohesion: 0.07
Nodes (13): {closure#11}(), {closure#15}(), {closure#19}(), {closure#28}(), {closure#31}(), {closure#35}(), {closure#36}(), {closure#37}() (+5 more)

### Community 17 - "TestCase"
Cohesion: 0.08
Nodes (11): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, {closure#1}(), PasswordConfirmationTest, RegistrationTest, DatabaseTimezoneTest, ExampleTest, ProfileUpdateTest (+3 more)

### Community 18 - "package.json"
Cohesion: 0.09
Nodes (21): private, $schema, type, clsx, concurrently, @inertiajs/vite, @laravel/multiplex, @laravel/vite-plugin-wayfinder (+13 more)

### Community 20 - "Branches/Index.vue"
Cohesion: 0.04
Nodes (20): Branch, branchToDelete, branchToDisconnect, copyStatus, editingId, form, importCsOptions, props (+12 more)

### Community 21 - "LeadImportService"
Cohesion: 0.15
Nodes (4): {closure#6}(), LeadImportService, LeadSourceDate, DateTimeImmutable

### Community 22 - "compilerOptions"
Cohesion: 0.09
Nodes (21): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+13 more)

### Community 23 - "AppSidebar.vue"
Cohesion: 0.16
Nodes (16): footerNavItems, mainNavItems, Props, { isCurrentUrl }, resources_js_components_ui_sidebar_index_sidebar, resources_js_components_ui_sidebar_index_sidebarcontent, resources_js_components_ui_sidebar_index_sidebarfooter, resources_js_components_ui_sidebar_index_sidebargroup (+8 more)

### Community 27 - "InputOTPSlot.vue"
Cohesion: 0.11
Nodes (15): vue-input-otp, delegatedProps, emits, forwarded, props, delegatedProps, forwarded, props (+7 more)

### Community 28 - "bootstrap/app.php"
Cohesion: 0.16
Nodes (9): HandleInertiaRequests, {closure#1}(), {closure#2}(), {closure#3}(), Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets (+1 more)

### Community 29 - "leads"
Cohesion: 0.05
Nodes (39): branches, lead_activity, lead_activity_lead_created_idx, lead_milestones, leads, leads_assigned_user_idx, leads_outcome_idx, leads_updated_at_idx (+31 more)

### Community 30 - "2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md"
Cohesion: 0.25
Nodes (7): Design Health Score, Design Specificity Verdict, Minor Observations, Overall Impression, Persona Red Flags, Priority Issues, What's Working

### Community 31 - "HandleAppearance.php"
Cohesion: 0.36
Nodes (5): EnsureAdmin, HandleAppearance, Closure, Illuminate\Support\Facades\View, Symfony\Component\HttpFoundation\Response

### Community 33 - "GoogleSheetSyncService"
Cohesion: 0.16
Nodes (6): {closure#1}(), {closure#11}(), {closure#19}(), GoogleSheetSyncService, Illuminate\Http\Client\PendingRequest, Throwable

### Community 34 - "KGJ Leads"
Cohesion: 0.11
Nodes (16): Auto deploy, Deploy manual, Migrasi dan backup, Panduan Deployment KGJ Leads, Production VPS 1, Admin, Alur kerja harian, Bantuan (+8 more)

### Community 36 - "Layout.vue"
Cohesion: 0.12
Nodes (15): resources_js_components_ui_dropdown_menu_index_dropdownmenugroup, resources_js_components_ui_dropdown_menu_index_dropdownmenuitem, resources_js_components_ui_dropdown_menu_index_dropdownmenulabel, resources_js_components_ui_dropdown_menu_index_dropdownmenuseparator, Props, { isCurrentOrParentUrl }, sidebarNavItems, resources_js_routes_appearance_index (+7 more)

### Community 37 - "PasswordValidationRules"
Cohesion: 0.07
Nodes (19): CreateNewUser, ResetUserPassword, PasswordValidationRules, ProfileValidationRules, PasswordUpdateRequest, ProfileDeleteRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest (+11 more)

### Community 38 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 39 - "Statistics.vue"
Cohesion: 0.13
Nodes (10): branch, outcomeDateFrom, outcomeDateTo, outcomePeriodText, outcomeReports, props, selectedBranchName, stages (+2 more)

### Community 40 - "scripts"
Cohesion: 0.14
Nodes (14): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+6 more)

### Community 41 - "LeadOutcomeFactors"
Cohesion: 0.13
Nodes (7): {closure#1}(), UpdateLeadRequest, LeadBudgetRanges, LeadOutcomeFactors, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique, Illuminate\Validation\Validator

### Community 42 - "Show.vue"
Cohesion: 0.07
Nodes (22): archiveDialogOpen, changeMilestone(), clientError, deleteDialogOpen, displayContact, displayName, focusFirstError(), form (+14 more)

### Community 43 - "GoogleSheetSyncService.php"
Cohesion: 0.07
Nodes (7): DailyLeadTabParser, Google\Auth\Credentials\ServiceAccountCredentials, Illuminate\Http\Client\RequestException, Illuminate\Support\Facades\Cache, Illuminate\Support\Facades\Http, RuntimeException, DailyLeadTabParserTest

### Community 44 - "useCurrentUrl.ts"
Cohesion: 0.33
Nodes (8): currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn, toUrl()

### Community 46 - "LeadQuickUpdate.vue"
Cohesion: 0.07
Nodes (29): awaitingClosingFactor, changeMilestone(), changeOutcome(), emit, groups, hasClosingMilestone, hasConflict, hasFinalClosing (+21 more)

### Community 47 - "VerificationNotificationTest.php"
Cohesion: 0.29
Nodes (3): Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, VerificationNotificationTest

### Community 48 - "LeadHistoryPopover.vue"
Cohesion: 0.07
Nodes (24): elapsed(), error, followUpLabel, history, HistoryEntry, HistoryMeta, leadAge, loading (+16 more)

### Community 49 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 50 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 51 - "Laravel\Fortify\Features"
Cohesion: 0.25
Nodes (3): Laravel\Fortify\Features, {closure#1}(), TwoFactorChallengeTest

### Community 52 - "Product"
Cohesion: 0.18
Nodes (10): Capabilities and Constraints, Evidence on Hand, Operating Context, Platform, Positioning, Product, Product Principles, Product Purpose (+2 more)

### Community 54 - "dependencies"
Cohesion: 0.12
Nodes (17): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @laravel/passkeys, laravel-vite-plugin, @lucide/vue (+9 more)

### Community 55 - "types/index.ts"
Cohesion: 0.19
Nodes (11): className, Props, Props, resources_js_components_ui_sidebar_index_sidebarinset, resources_js_components_ui_sidebar_index_sidebarprovider, resources_js_components_ui_sidebar_index_sidebartrigger, Props, Props (+3 more)

### Community 56 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 57 - "require"
Cohesion: 0.20
Nodes (10): require, google/auth, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder (+2 more)

### Community 60 - "TwoFactorSetupModal.vue"
Cohesion: 0.06
Nodes (37): ref_routes_two_factor_login, emit, handleDelete(), isDeleting, props, code, { copy, copied }, isOpen (+29 more)

### Community 61 - "Illuminate\Support\Facades\DB"
Cohesion: 0.12
Nodes (11): BootstrapAdmin, {closure#2}(), {closure#3}(), MarkOverdueLeadsForCrm, SyncGoogleLeads, SyncHistoricalGoogleLeads, Carbon\CarbonImmutable, Illuminate\Console\Command (+3 more)

### Community 62 - "Accounts/Index.vue"
Cohesion: 0.12
Nodes (12): Account, accountToLink, accountToReconcile, accountToToggle, cancel(), editingAccount, editingId, form (+4 more)

### Community 63 - "DashboardTest.php"
Cohesion: 0.08
Nodes (21): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}() (+13 more)

### Community 65 - "LeadImportService.php"
Cohesion: 0.22
Nodes (3): {closure#3}(), {closure#4}(), {closure#9}()

### Community 66 - "Panduan CS KGJ Leads"
Cohesion: 0.22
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

### Community 77 - "AlertError.vue"
Cohesion: 0.14
Nodes (11): class-variance-authority, Props, uniqueErrors, props, resources_js_components_ui_alert_index_alert, resources_js_components_ui_alert_index_alertdescription, resources_js_components_ui_alert_index_alerttitle, AlertVariants (+3 more)

### Community 78 - "console.php"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 80 - "TwoFactorRecoveryCodes.vue"
Cohesion: 0.11
Nodes (19): ref_routes_two_factor, { hasSetupData, clearTwoFactorAuthData }, Props, showSetupModal, isRecoveryCodesVisible, recoveryCodeSectionRef, { recoveryCodesList, fetchRecoveryCodes, errors }, resources_js_components_ui_card_index_card (+11 more)

### Community 81 - "useAppearance.ts"
Cohesion: 0.19
Nodes (15): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+7 more)

### Community 82 - "Panduan Admin KGJ Leads"
Cohesion: 0.13
Nodes (13): Akun, Arsip, hasil akhir, dan laporan, Cabang, Google Sheets per cabang, Kendala yang sering ditemui, Memeriksa data historis, Memulai pekerjaan harian, Mengelola cabang dan akun (+5 more)

### Community 84 - "SidebarProvider.vue"
Cohesion: 0.06
Nodes (34): SidebarMenuButtonVariants, delegatedProps, { isMobile, state }, props, props, SidebarMenuButtonProps, emits, isMobile (+26 more)

### Community 115 - "global.d.ts"
Cohesion: 0.22
Nodes (9): Auth, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core, vite/client (+1 more)

### Community 116 - "Project agent rules"
Cohesion: 0.22
Nodes (8): Data and database safety, Docker, Project agent rules, Project context, Required working order, Runtime verification, Scope and compatibility, Validation and tools

### Community 118 - "UserFactory.php"
Cohesion: 0.18
Nodes (5): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Str, Pdo\Mysql, static

### Community 119 - "SecurityTest.php"
Cohesion: 0.22
Nodes (3): {closure#1}(), {closure#2}(), SecurityTest

### Community 120 - "queueSave"
Cohesion: 0.22
Nodes (10): changedPayload(), flushPendingSave(), isDirty, persistSaveState(), queueSave(), retrySave(), save(), saveAfterTyping() (+2 more)

### Community 121 - "clearSelection"
Cohesion: 0.29
Nodes (7): archiveSelected(), clearSelection(), destroySelected(), restoreSelected(), restoreSelectedNow(), setSourceBranch(), toggleMobileSelectionMode()

### Community 122 - "@inertiajs/vue3"
Cohesion: 0.06
Nodes (46): ref_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller, ref_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller, ref_inertiajs_core, @inertiajs/vue3, @laravel/passkeys, ref_routes_register, ref_routes_verification, resources_js_actions_app_http_controllers_settings_profilecontroller (+38 more)

### Community 123 - "app.ts"
Cohesion: 0.24
Nodes (7): vue-sonner, pages, initializeFlashToast(), Appearance, AppVariant, FlashToast, ResolvedAppearance

### Community 126 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 127 - "Collapsible.vue"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 129 - "LeadSaveFeedback.vue"
Cohesion: 0.40
Nodes (4): emit, label, props, SaveState

### Community 132 - "vue"
Cohesion: 0.04
Nodes (54): vue, props, props, props, props, props, props, props (+46 more)

### Community 137 - "Breadcrumbs.vue"
Cohesion: 0.25
Nodes (7): Props, resources_js_components_ui_breadcrumb_index_breadcrumb, resources_js_components_ui_breadcrumb_index_breadcrumbitem, resources_js_components_ui_breadcrumb_index_breadcrumblink, resources_js_components_ui_breadcrumb_index_breadcrumblist, resources_js_components_ui_breadcrumb_index_breadcrumbpage, resources_js_components_ui_breadcrumb_index_breadcrumbseparator

### Community 138 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 139 - "NavUser.vue"
Cohesion: 0.25
Nodes (7): { isMobile, state }, page, user, resources_js_components_ui_dropdown_menu_index_dropdownmenu, resources_js_components_ui_dropdown_menu_index_dropdownmenucontent, resources_js_components_ui_dropdown_menu_index_dropdownmenutrigger, resources_js_components_ui_sidebar_index_usesidebar

### Community 145 - "vite.config.ts"
Cohesion: 0.40
Nodes (4): laravel-vite-plugin, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 146 - "deploy-production-test.sh"
Cohesion: 0.50
Nodes (3): PATH, deploy-production-test.sh script, TEST_COMMANDS

### Community 149 - "Login.vue"
Cohesion: 0.22
Nodes (5): resources_js_components_ui_sonner_index_toaster, props, emailInput, form, passwordInput

### Community 160 - "dialog/index.ts"
Cohesion: 0.06
Nodes (22): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+14 more)

## Knowledge Gaps
- **718 isolated node(s):** `$schema`, `style`, `config`, `css`, `baseColor` (+713 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1119 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **63 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `LeadSaveFeedback.vue`, `reka-ui`, `Sidebar.vue`, `@vueuse/core`, `Dashboard.vue`, `@lucide/vue`, `Leads/Index.vue`, `AppHeader.vue`, `NavUser.vue`, `lead-period.ts`, `package.json`, `Branches/Index.vue`, `Login.vue`, `InputOTPSlot.vue`, `dialog/index.ts`, `Statistics.vue`, `Show.vue`, `useCurrentUrl.ts`, `LeadQuickUpdate.vue`, `LeadHistoryPopover.vue`, `types/index.ts`, `TwoFactorSetupModal.vue`, `Accounts/Index.vue`, `MonthlySheetSources.vue`, `AlertError.vue`, `TwoFactorRecoveryCodes.vue`, `useAppearance.ts`, `SidebarProvider.vue`, `global.d.ts`, `@inertiajs/vue3`, `app.ts`?**
  _High betweenness centrality (0.120) - this node is a cross-community bridge._
- **Why does `reka-ui` connect `reka-ui` to `dialog/index.ts`, `Sidebar.vue`, `vue`, `@vueuse/core`, `@lucide/vue`, `AppHeader.vue`, `AlertError.vue`, `LeadHistoryPopover.vue`, `package.json`, `SidebarProvider.vue`, `@inertiajs/vue3`, `InputOTPSlot.vue`, `Collapsible.vue`?**
  _High betweenness centrality (0.047) - this node is a cross-community bridge._
- **Why does `@inertiajs/vue3` connect `@inertiajs/vue3` to `Dashboard.vue`, `vue`, `@lucide/vue`, `Leads/Index.vue`, `Breadcrumbs.vue`, `AppHeader.vue`, `NavUser.vue`, `package.json`, `Branches/Index.vue`, `Login.vue`, `AppSidebar.vue`, `Layout.vue`, `Statistics.vue`, `Show.vue`, `useCurrentUrl.ts`, `LeadQuickUpdate.vue`, `LeadHistoryPopover.vue`, `types/index.ts`, `TwoFactorSetupModal.vue`, `Accounts/Index.vue`, `MonthlySheetSources.vue`, `TwoFactorRecoveryCodes.vue`, `app.ts`?**
  _High betweenness centrality (0.040) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `config` to the rest of the system?**
  _718 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.06363636363636363 - nodes in this community are weakly interconnected._
- **Should `reka-ui` be split into smaller, more focused modules?**
  _Cohesion score 0.04612159329140461 - nodes in this community are weakly interconnected._
- **Should `LeadController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.08266129032258064 - nodes in this community are weakly interconnected._