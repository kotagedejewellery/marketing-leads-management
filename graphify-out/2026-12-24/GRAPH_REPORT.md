# Graph Report - marketing-leads  (2026-12-24)

## Corpus Check
- 372 files · ~199,935 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 28 file(s) not represented in the graph (top: (none) 19, .example 2, .css 2)

## Summary
- 2703 nodes · 4944 edges · 184 communities (109 shown, 75 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 26 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `a20504e3`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- UserMenuContent.vue
- reka-ui
- LeadController.php
- Sidebar.vue
- @vueuse/core
- Inertia\Response
- UserFactory.php
- @lucide/vue
- Leads/Index.vue
- User
- PasswordValidationRules
- DashboardController
- TwoFactorRecoveryCodes.vue
- MonthlySheetSources.vue
- LeadManagementTest.php
- lead-period.ts
- DashboardController.php
- Bod/Index.vue
- package.json
- BodDashboardTest.php
- Branches/Index.vue
- FortifyServiceProvider
- compilerOptions
- AppSidebar.vue
- Illuminate\Http\Request
- LeadManagementTest
- resources_js_routes_two_factor_index
- InputOTPSlot.vue
- bootstrap/app.php
- branches
- 2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md
- AppLogoIcon.vue
- .statistics
- AppHeader.vue
- Panduan Deployment KGJ Leads
- Fitur utama
- Laravel\Fortify\Features
- DialogContent.vue
- aliases
- Statistics.vue
- scripts
- BackfillStageTransitions.php
- Show.vue
- DailyLeadTabParser
- ProfileValidationRules
- LeadQuickUpdate.vue
- bod.ts
- LeadHistoryPopover.vue
- composer.json
- require-dev
- TestCase
- Product
- dependencies
- types/index.ts
- LeadOutcomeFactors
- require
- AuthenticationTest
- devDependencies
- AlertError.vue
- web.php
- BodReport.php
- DashboardTest.php
- tooltip/index.ts
- BodRing.vue
- Panduan CS KGJ Leads
- config
- EmailVerificationTest
- guardUnsavedChanges
- BodDashboardTest
- VerificationNotificationTest.php
- psr-4
- laravel
- logging.php
- DatabaseSeeder.php
- Design
- BodController.php
- console.php
- ResetUserPassword.php
- Illuminate\Http\Client\Request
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
- SecurityTest
- clearSelection
- BodPeriodPicker.vue
- SheetPresenceService
- Accounts/Index.vue
- PasswordResetTest.php
- TwoFactorSetupModal.vue
- createDesktopRowResizeObserver
- LeadSaveFeedback.vue
- outcomeLabel
- LeadImportService
- vue
- hasUnsavedChanges
- queueSave
- LeadEditState
- leads
- observeDesktopViewport
- ownerLabel
- resolveLeadConflict
- PopoverContent.vue
- README.md
- deploy-production-test.sh
- KGJ Leads
- GoogleSheetSyncService
- 027_wib_timestamps.sql
- @inertiajs/vue3
- popover/index.ts
- lead_source_occurrences
- UpdateLeadRequest.php
- Panduan Dashboard BOD
- Layout.vue
- BodNarrative
- Illuminate\Support\Facades\DB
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
- app.ts
- BodReport
- scripts
- leads_outcome_idx
- BodFactors.vue
- vite.config.ts
- lead-options.ts
- TooltipContent.vue
- Dashboard.vue
- Login.vue
- LeadSourceDate.php
- overrides

## God Nodes (most connected - your core abstractions)
1. `LeadManagementTest` - 170 edges
2. `vue` - 139 edges
3. `User` - 100 edges
4. `cn()` - 94 edges
5. `reka-ui` - 80 edges
6. `DashboardController` - 69 edges
7. `@inertiajs/vue3` - 49 edges
8. `GoogleSheetSyncService` - 48 edges
9. `@vueuse/core` - 48 edges
10. `@lucide/vue` - 46 edges

## Surprising Connections (you probably didn't know these)
- `{closure#10}()` --references--> `User`  [EXTRACTED]
  tests/Feature/BodDashboardTest.php → app/Models/User.php
- `{closure#9}()` --references--> `User`  [EXTRACTED]
  tests/Feature/BodDashboardTest.php → app/Models/User.php
- `{closure#90}()` --references--> `User`  [EXTRACTED]
  tests/Feature/LeadManagementTest.php → app/Models/User.php
- `leads_contact_key_unique` --indexes--> `leads`  [EXTRACTED]
  database/postgres/002_lead_contact_key.sql → database/postgres/001_schema.sql
- `leads_archived_at_idx` --indexes--> `leads`  [EXTRACTED]
  database/postgres/004_crud_lifecycle.sql → database/postgres/001_schema.sql

## Import Cycles
- None detected.

## Communities (184 total, 75 thin omitted)

### Community 0 - "UserMenuContent.vue"
Cohesion: 0.11
Nodes (18): resources_js_components_ui_avatar_index_avatar, resources_js_components_ui_avatar_index_avatarfallback, resources_js_components_ui_avatar_index_avatarimage, resources_js_components_ui_dropdown_menu_index_dropdownmenugroup, resources_js_components_ui_dropdown_menu_index_dropdownmenuitem, resources_js_components_ui_dropdown_menu_index_dropdownmenulabel, resources_js_components_ui_dropdown_menu_index_dropdownmenuseparator, { getInitials } (+10 more)

### Community 1 - "reka-ui"
Cohesion: 0.04
Nodes (43): reka-ui, delegatedProps, props, props, emits, forwarded, props, delegatedProps (+35 more)

### Community 2 - "LeadController.php"
Cohesion: 0.08
Nodes (15): {closure#1}(), {closure#11}(), {closure#15}(), {closure#16}(), {closure#20}(), {closure#21}(), {closure#22}(), {closure#23}() (+7 more)

### Community 3 - "Sidebar.vue"
Cohesion: 0.07
Nodes (20): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+12 more)

### Community 4 - "@vueuse/core"
Cohesion: 0.05
Nodes (39): @vueuse/core, delegatedProps, forwardedProps, props, delegatedProps, forwardedProps, props, emits (+31 more)

### Community 5 - "Inertia\Response"
Cohesion: 0.08
Nodes (11): BodController, Controller, ProfileController, SecurityController, PasswordUpdateRequest, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Support\Facades\Auth (+3 more)

### Community 6 - "UserFactory.php"
Cohesion: 0.18
Nodes (5): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Str, Pdo\Mysql, static

### Community 7 - "@lucide/vue"
Cohesion: 0.04
Nodes (39): @lucide/vue, props, delegatedProps, emits, forwarded, props, delegatedProps, emits (+31 more)

### Community 8 - "Leads/Index.vue"
Cohesion: 0.02
Nodes (78): allVisibleSelected, archiveDialogOpen, branch, budget, crm, csUserId, currentJakartaMonth, deleteDialogOpen (+70 more)

### Community 9 - "User"
Cohesion: 0.08
Nodes (9): User, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable, Laravel\Fortify\TwoFactorAuthenticatable, DashboardTest (+1 more)

### Community 10 - "PasswordValidationRules"
Cohesion: 0.19
Nodes (7): PasswordValidationRules, ProfileDeleteRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Laravel\Fortify\InteractsWithTwoFactorState

### Community 11 - "DashboardController"
Cohesion: 0.09
Nodes (5): {closure#18}(), {closure#25}(), {closure#8}(), DashboardController, Illuminate\Http\RedirectResponse

### Community 12 - "TwoFactorRecoveryCodes.vue"
Cohesion: 0.11
Nodes (19): ref_routes_two_factor, { hasSetupData, clearTwoFactorAuthData }, Props, showSetupModal, isRecoveryCodesVisible, recoveryCodeSectionRef, { recoveryCodesList, fetchRecoveryCodes, errors }, resources_js_components_ui_card_index_card (+11 more)

### Community 13 - "MonthlySheetSources.vue"
Cohesion: 0.14
Nodes (8): currentMonth(), editingSource, emit, form, props, replaceForm, Source, syncForm

### Community 14 - "LeadManagementTest.php"
Cohesion: 0.05
Nodes (49): Carbon\Carbon, Inertia\Testing\AssertableInertia, Mockery, {closure#23}(), {closure#27}(), {closure#28}(), {closure#29}(), {closure#30}() (+41 more)

### Community 15 - "lead-period.ts"
Cohesion: 0.22
Nodes (14): isReversedRange(), jakartaMonth(), monthBounds(), msUntilJakartaMonthChange(), periodOption(), previousMonth(), reversedRangeMessage, currentReviewArchiveHeld (+6 more)

### Community 16 - "DashboardController.php"
Cohesion: 0.04
Nodes (35): {closure#11}(), {closure#15}(), {closure#19}(), {closure#2}(), {closure#28}(), {closure#3}(), {closure#31}(), {closure#36}() (+27 more)

### Community 17 - "Bod/Index.vue"
Cohesion: 0.07
Nodes (32): resources_css_bod, filterQuery(), age, branchChoice, branchName, counts, currentTab, dataTime (+24 more)

### Community 18 - "package.json"
Cohesion: 0.09
Nodes (21): private, $schema, type, clsx, concurrently, @inertiajs/vite, @laravel/multiplex, @laravel/vite-plugin-wayfinder (+13 more)

### Community 19 - "BodDashboardTest.php"
Cohesion: 0.13
Nodes (9): {closure#1}(), {closure#10}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#6}(), {closure#7}() (+1 more)

### Community 20 - "Branches/Index.vue"
Cohesion: 0.04
Nodes (20): Branch, branchToDelete, branchToDisconnect, copyStatus, editingId, form, importCsOptions, props (+12 more)

### Community 21 - "FortifyServiceProvider"
Cohesion: 0.24
Nodes (3): AppServiceProvider, FortifyServiceProvider, Illuminate\Support\ServiceProvider

### Community 22 - "compilerOptions"
Cohesion: 0.09
Nodes (21): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+13 more)

### Community 23 - "AppSidebar.vue"
Cohesion: 0.11
Nodes (24): footerNavItems, mainNavItems, Props, { isCurrentUrl }, { isMobile, state }, page, user, resources_js_components_ui_dropdown_menu_index_dropdownmenu (+16 more)

### Community 24 - "Illuminate\Http\Request"
Cohesion: 0.08
Nodes (17): LeadController, LoginResponse, LogoutResponse, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}() (+9 more)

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

### Community 31 - "AppLogoIcon.vue"
Cohesion: 0.25
Nodes (4): Props, page, { title = '', description = '' }, resources_js_routes_index_home

### Community 33 - "AppHeader.vue"
Cohesion: 0.09
Nodes (21): auth, { isCurrentUrl, whenCurrentUrl }, mainNavItems, page, Props, rightNavItems, resources_js_components_ui_navigation_menu_index_navigationmenu, resources_js_components_ui_navigation_menu_index_navigationmenuitem (+13 more)

### Community 34 - "Panduan Deployment KGJ Leads"
Cohesion: 0.29
Nodes (6): Auto deploy, Deploy manual, Mengisi perpindahan tahap dari riwayat (sekali jalan), Migrasi dan backup, Panduan Deployment KGJ Leads, Production VPS 1

### Community 35 - "Fitur utama"
Cohesion: 0.13
Nodes (15): Arsip, Daftar lead, Dashboard BOD, Dashboard prioritas kerja, Detail dan riwayat lead, Fitur utama, Follow-up dan pengambilalihan CRM, Hasil akhir: Closing atau Loss (+7 more)

### Community 36 - "Laravel\Fortify\Features"
Cohesion: 0.13
Nodes (8): Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL, Laravel\Fortify\Features, {closure#1}(), TwoFactorChallengeTest, {closure#1}(), {closure#2}()

### Community 37 - "DialogContent.vue"
Cohesion: 0.25
Nodes (6): delegatedProps, emits, forwarded, props, delegatedProps, props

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
Cohesion: 0.15
Nodes (7): BackfillStageTransitions, {closure#1}(), {closure#3}(), {closure#5}(), stdClass, StageTransitionRecorder, Carbon\CarbonInterface

### Community 42 - "Show.vue"
Cohesion: 0.07
Nodes (22): archiveDialogOpen, changeMilestone(), clientError, deleteDialogOpen, displayContact, displayName, focusFirstError(), form (+14 more)

### Community 43 - "DailyLeadTabParser"
Cohesion: 0.09
Nodes (9): {closure#2}(), {closure#3}(), MarkOverdueLeadsForCrm, SyncGoogleLeads, SyncHistoricalGoogleLeads, DailyLeadTabParser, Illuminate\Console\Command, RuntimeException (+1 more)

### Community 44 - "ProfileValidationRules"
Cohesion: 0.25
Nodes (5): CreateNewUser, ProfileValidationRules, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique, Laravel\Fortify\Contracts\CreatesNewUsers

### Community 46 - "LeadQuickUpdate.vue"
Cohesion: 0.07
Nodes (29): awaitingClosingFactor, changeMilestone(), changeOutcome(), emit, groups, hasClosingMilestone, hasConflict, hasFinalClosing (+21 more)

### Community 47 - "bod.ts"
Cohesion: 0.12
Nodes (19): ref_node_assert, ref_node_test, highest, props, highest, props, sorted, SortKey (+11 more)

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
Nodes (22): vue-sonner, className, Props, Props, Props, resources_js_components_ui_breadcrumb_index_breadcrumb, resources_js_components_ui_breadcrumb_index_breadcrumbitem, resources_js_components_ui_breadcrumb_index_breadcrumblink (+14 more)

### Community 56 - "LeadOutcomeFactors"
Cohesion: 0.20
Nodes (3): {closure#18}(), {closure#10}(), LeadOutcomeFactors

### Community 57 - "require"
Cohesion: 0.20
Nodes (10): require, google/auth, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder (+2 more)

### Community 59 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 60 - "AlertError.vue"
Cohesion: 0.14
Nodes (11): class-variance-authority, Props, uniqueErrors, props, resources_js_components_ui_alert_index_alert, resources_js_components_ui_alert_index_alertdescription, resources_js_components_ui_alert_index_alerttitle, AlertVariants (+3 more)

### Community 61 - "web.php"
Cohesion: 0.18
Nodes (7): EnsureAdmin, EnsureBodAccess, EnsureLeadWorkspace, HandleAppearance, Closure, Illuminate\Support\Facades\View, Symfony\Component\HttpFoundation\Response

### Community 63 - "DashboardTest.php"
Cohesion: 0.07
Nodes (25): {closure#1}(), {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#14}(), {closure#17}(), {closure#18}() (+17 more)

### Community 64 - "tooltip/index.ts"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 65 - "BodRing.vue"
Cohesion: 0.14
Nodes (17): brilliant, active, facets, hovered, largest, marker, pickAt(), picked (+9 more)

### Community 66 - "Panduan CS KGJ Leads"
Cohesion: 0.25
Nodes (8): 1. Mulai dari Dashboard, 2. Cari dan filter lead, 3. Perbarui perkembangan lead, 4. Atur follow-up dan hasil akhir, 5. Tambah lead melalui spreadsheet, 6. Laporan dan pengaturan akun, Daftar screenshot untuk melengkapi panduan, Panduan CS KGJ Leads

### Community 67 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 69 - "guardUnsavedChanges"
Cohesion: 0.22
Nodes (13): guardDateFilterChange(), applyDateRange(), applyDateStatus(), applyFilters(), applyFiltersNow(), clearFilters(), goToPage(), guardUnsavedChanges() (+5 more)

### Community 71 - "VerificationNotificationTest.php"
Cohesion: 0.29
Nodes (3): Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, VerificationNotificationTest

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
Cohesion: 0.11
Nodes (7): {closure#7}(), LeadComparisonExport, stdClass, CsvDownload, Generator, Illuminate\Support\Carbon, Symfony\Component\HttpFoundation\StreamedResponse

### Community 78 - "console.php"
Cohesion: 0.40
Nodes (3): Illuminate\Foundation\Inspiring, Illuminate\Support\Facades\Artisan, Illuminate\Support\Facades\Schedule

### Community 79 - "ResetUserPassword.php"
Cohesion: 0.25
Nodes (5): ResetUserPassword, BootstrapAdmin, Illuminate\Support\Facades\Hash, Illuminate\Support\Facades\Validator, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 80 - "Illuminate\Http\Client\Request"
Cohesion: 0.25
Nodes (8): Illuminate\Http\Client\Request, {closure#16}(), {closure#17}(), {closure#18}(), {closure#24}(), {closure#25}(), {closure#26}(), {closure#53}()

### Community 81 - "useAppearance.ts"
Cohesion: 0.19
Nodes (15): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+7 more)

### Community 82 - "Panduan Admin KGJ Leads"
Cohesion: 0.15
Nodes (13): Akun, Arsip, hasil akhir, dan laporan, Cabang, Google Sheets per cabang, Kendala yang sering ditemui, Membandingkan lead awal dan setelah follow-up, Memeriksa data historis, Memulai pekerjaan harian (+5 more)

### Community 84 - "SidebarProvider.vue"
Cohesion: 0.15
Nodes (17): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+9 more)

### Community 115 - "global.d.ts"
Cohesion: 0.22
Nodes (9): Auth, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core, vite/client (+1 more)

### Community 116 - "Project agent rules"
Cohesion: 0.22
Nodes (8): Data and database safety, Docker, Project agent rules, Project context, Required working order, Runtime verification, Scope and compatibility, Validation and tools

### Community 118 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.06
Nodes (32): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+24 more)

### Community 121 - "clearSelection"
Cohesion: 0.29
Nodes (7): archiveSelected(), clearSelection(), destroySelected(), restoreSelected(), restoreSelectedNow(), setSourceBranch(), toggleMobileSelectionMode()

### Community 122 - "BodPeriodPicker.vue"
Cohesion: 0.18
Nodes (11): apply(), emit, from, invalid, open, props, to, resources_js_components_ui_popover_index_popover (+3 more)

### Community 124 - "Accounts/Index.vue"
Cohesion: 0.06
Nodes (33): emits, forwarded, props, props, props, resources_js_components_ui_collapsible_index_collapsible, resources_js_components_ui_collapsible_index_collapsiblecontent, resources_js_components_ui_collapsible_index_collapsibletrigger (+25 more)

### Community 127 - "TwoFactorSetupModal.vue"
Cohesion: 0.05
Nodes (41): ref_routes_two_factor_login, resources_js_actions_app_http_controllers_settings_profilecontroller, passwordInput, isLoggingOut, isLogoutDialogOpen, emit, handleDelete(), isDeleting (+33 more)

### Community 129 - "LeadSaveFeedback.vue"
Cohesion: 0.40
Nodes (4): emit, label, props, SaveState

### Community 132 - "vue"
Cohesion: 0.04
Nodes (56): vue, props, props, props, props, props, props, props (+48 more)

### Community 137 - "queueSave"
Cohesion: 0.22
Nodes (10): changedPayload(), flushPendingSave(), isDirty, persistSaveState(), queueSave(), retrySave(), save(), saveAfterTyping() (+2 more)

### Community 139 - "leads"
Cohesion: 0.17
Nodes (12): lead_activity, lead_activity_lead_created_idx, lead_milestones, leads, leads_assigned_user_idx, leads_outcome_idx, leads_updated_at_idx, leads_active_stage_updated_idx (+4 more)

### Community 144 - "PopoverContent.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 146 - "deploy-production-test.sh"
Cohesion: 0.50
Nodes (3): PATH, deploy-production-test.sh script, TEST_COMMANDS

### Community 147 - "KGJ Leads"
Cohesion: 0.33
Nodes (6): Alur kerja harian, Hak akses, KGJ Leads, Panduan dan bantuan, Siapa yang menggunakan?, Tujuan sistem

### Community 148 - "GoogleSheetSyncService"
Cohesion: 0.07
Nodes (11): {closure#1}(), {closure#11}(), {closure#19}(), GoogleSheetSyncService, LeadSourceDate, Google\Auth\Credentials\ServiceAccountCredentials, Illuminate\Http\Client\PendingRequest, Illuminate\Http\Client\RequestException (+3 more)

### Community 152 - "@inertiajs/vue3"
Cohesion: 0.07
Nodes (40): ref_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller, ref_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller, ref_inertiajs_core, @inertiajs/vue3, @laravel/passkeys, ref_routes_register, ref_routes_verification, resources_js_actions_app_http_controllers_settings_securitycontroller (+32 more)

### Community 153 - "popover/index.ts"
Cohesion: 0.25
Nodes (5): emits, forwarded, props, forwardedProps, props

### Community 155 - "lead_source_occurrences"
Cohesion: 0.33
Nodes (5): lead_source_occurrences, lead_source_occurrences_lead_idx, lead_sync_runs, lead_sync_runs_branch_completed_idx, lead_source_occurrences_spreadsheet_branch_idx

### Community 156 - "UpdateLeadRequest.php"
Cohesion: 0.28
Nodes (4): {closure#1}(), UpdateLeadRequest, LeadBudgetRanges, Illuminate\Validation\Validator

### Community 157 - "Panduan Dashboard BOD"
Cohesion: 0.33
Nodes (6): Ekspor CSV, Jika ada kendala, Membaca angka, Memilih data, Panduan Dashboard BOD, Tiga bagian

### Community 158 - "Layout.vue"
Cohesion: 0.15
Nodes (16): currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn, { isCurrentOrParentUrl } (+8 more)

### Community 160 - "Illuminate\Support\Facades\DB"
Cohesion: 0.32
Nodes (5): {closure#1}(), Carbon\CarbonImmutable, Illuminate\Support\Facades\Date, Illuminate\Support\Facades\DB, Illuminate\Validation\Rules\Password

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

### Community 172 - "app.ts"
Cohesion: 0.32
Nodes (5): pages, initializeFlashToast(), Appearance, FlashToast, ResolvedAppearance

### Community 174 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 176 - "BodFactors.vue"
Cohesion: 0.29
Nodes (6): expanded, props, recorded, title, visible, Outcome

### Community 177 - "vite.config.ts"
Cohesion: 0.40
Nodes (4): laravel-vite-plugin, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

### Community 178 - "lead-options.ts"
Cohesion: 0.50
Nodes (3): zod, budgetOptions, leadSchema

### Community 179 - "TooltipContent.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 181 - "Login.vue"
Cohesion: 0.40
Nodes (3): emailInput, form, passwordInput

## Knowledge Gaps
- **803 isolated node(s):** `$schema`, `style`, `config`, `css`, `baseColor` (+798 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1285 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **75 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `UserMenuContent.vue`, `LeadSaveFeedback.vue`, `reka-ui`, `Sidebar.vue`, `@vueuse/core`, `@lucide/vue`, `Leads/Index.vue`, `TwoFactorRecoveryCodes.vue`, `MonthlySheetSources.vue`, `lead-period.ts`, `PopoverContent.vue`, `Bod/Index.vue`, `package.json`, `Branches/Index.vue`, `AppSidebar.vue`, `@inertiajs/vue3`, `InputOTPSlot.vue`, `Layout.vue`, `AppLogoIcon.vue`, `AppHeader.vue`, `DialogContent.vue`, `Statistics.vue`, `Show.vue`, `app.ts`, `LeadQuickUpdate.vue`, `bod.ts`, `BodFactors.vue`, `LeadHistoryPopover.vue`, `TooltipContent.vue`, `Dashboard.vue`, `Login.vue`, `types/index.ts`, `AlertError.vue`, `BodRing.vue`, `useAppearance.ts`, `SidebarProvider.vue`, `global.d.ts`, `BodPeriodPicker.vue`, `Accounts/Index.vue`, `TwoFactorSetupModal.vue`?**
  _High betweenness centrality (0.109) - this node is a cross-community bridge._
- **Why does `@inertiajs/vue3` connect `@inertiajs/vue3` to `UserMenuContent.vue`, `vue`, `@lucide/vue`, `Leads/Index.vue`, `TwoFactorRecoveryCodes.vue`, `MonthlySheetSources.vue`, `Bod/Index.vue`, `package.json`, `Branches/Index.vue`, `AppSidebar.vue`, `Layout.vue`, `AppLogoIcon.vue`, `AppHeader.vue`, `Statistics.vue`, `Show.vue`, `app.ts`, `LeadQuickUpdate.vue`, `LeadHistoryPopover.vue`, `Dashboard.vue`, `Login.vue`, `types/index.ts`, `Accounts/Index.vue`, `TwoFactorSetupModal.vue`?**
  _High betweenness centrality (0.042) - this node is a cross-community bridge._
- **Why does `GoogleSheetSyncService` connect `GoogleSheetSyncService` to `LeadController.php`, `LeadImportService`, `DashboardController`, `DailyLeadTabParser`, `LeadManagementTest.php`, `DashboardController.php`, `Illuminate\Http\Request`, `DashboardTest.php`?**
  _High betweenness centrality (0.038) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `config` to the rest of the system?**
  _803 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `UserMenuContent.vue` be split into smaller, more focused modules?**
  _Cohesion score 0.11255411255411256 - nodes in this community are weakly interconnected._
- **Should `reka-ui` be split into smaller, more focused modules?**
  _Cohesion score 0.04124293785310734 - nodes in this community are weakly interconnected._
- **Should `LeadController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.07765151515151515 - nodes in this community are weakly interconnected._