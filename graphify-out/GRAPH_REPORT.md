# Graph Report - marketing-leads  (2026-12-02)

## Corpus Check
- 341 files · ~179,846 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 19, .example 2, .neon 1)

## Summary
- 2329 nodes · 4234 edges · 154 communities (96 shown, 58 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 22 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `163a937e`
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
- SelectContent.vue
- Leads/Index.vue
- User
- vue
- AppHeader.vue
- DeleteUser.vue
- lead-period.ts
- LeadManagementTest.php
- Statistics.vue
- DashboardController.php
- TestCase
- package.json
- Illuminate\Http\Client\Request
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
- web.php
- DashboardController
- GoogleSheetSyncService
- KGJ Leads
- GoogleSheetSyncService.php
- @inertiajs/vue3
- Illuminate\Foundation\Http\FormRequest
- aliases
- MarkOverdueLeadsForCrm.php
- scripts
- LeadOutcomeFactors
- Show.vue
- Inertia\Inertia
- UserFactory.php
- LeadQuickUpdate.vue
- VerificationNotificationTest.php
- LeadHistoryPopover.vue
- composer.json
- require-dev
- Laravel\Fortify\Features
- Product
- dependencies
- types/index.ts
- DailyLeadTabParser
- require
- AuthenticationTest
- SidebarMenuButton.vue
- TwoFactorSetupModal.vue
- ProfileUpdateTest
- Accounts/Index.vue
- DashboardTest.php
- @lucide/vue
- CsName
- Illuminate\Console\Command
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
- ProfileValidationRules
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
- resources_js_routes_index
- SecurityTest.php
- queueSave
- clearSelection
- button/index.ts
- AppServiceProvider.php
- Popover.vue
- SheetPresenceService
- Collapsible.vue
- ownerLabel
- LeadSaveFeedback.vue
- outcomeLabel
- app.ts
- dialog/index.ts
- resolveLeadConflict
- DialogContent.vue
- saveImmediately
- PasswordValidationRules
- createDesktopRowResizeObserver
- hasUnsavedChanges
- LeadEditState
- observeDesktopViewport
- Separator.vue
- deploy-production-test.sh
- FortifyServiceProvider
- SidebarMenuSkeleton.vue
- BootstrapAdmin.php
- DialogDescription.vue
- PopoverContent.vue
- Checkbox.vue

## God Nodes (most connected - your core abstractions)
1. `LeadManagementTest` - 166 edges
2. `vue` - 132 edges
3. `cn()` - 94 edges
4. `User` - 87 edges
5. `reka-ui` - 80 edges
6. `DashboardController` - 49 edges
7. `LeadController` - 49 edges
8. `GoogleSheetSyncService` - 49 edges
9. `@inertiajs/vue3` - 47 edges
10. `@vueuse/core` - 46 edges

## Surprising Connections (you probably didn't know these)
- `CreateNewUser` --mixes_in--> `PasswordValidationRules`  [EXTRACTED]
  app/Actions/Fortify/CreateNewUser.php → app/Concerns/PasswordValidationRules.php
- `PasswordUpdateRequest` --mixes_in--> `PasswordValidationRules`  [EXTRACTED]
  app/Http/Requests/Settings/PasswordUpdateRequest.php → app/Concerns/PasswordValidationRules.php
- `ProfileDeleteRequest` --mixes_in--> `PasswordValidationRules`  [EXTRACTED]
  app/Http/Requests/Settings/ProfileDeleteRequest.php → app/Concerns/PasswordValidationRules.php
- `ProfileUpdateRequest` --mixes_in--> `ProfileValidationRules`  [EXTRACTED]
  app/Http/Requests/Settings/ProfileUpdateRequest.php → app/Concerns/ProfileValidationRules.php
- `DashboardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/DashboardController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (154 total, 58 thin omitted)

### Community 0 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.06
Nodes (30): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+22 more)

### Community 1 - "reka-ui"
Cohesion: 0.04
Nodes (42): reka-ui, props, props, emits, forwarded, props, delegatedProps, emits (+34 more)

### Community 2 - "LeadController.php"
Cohesion: 0.06
Nodes (19): {closure#1}(), {closure#12}(), {closure#16}(), {closure#17}(), {closure#19}(), {closure#21}(), {closure#22}(), {closure#23}() (+11 more)

### Community 3 - "SheetContent.vue"
Cohesion: 0.08
Nodes (16): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+8 more)

### Community 4 - "@vueuse/core"
Cohesion: 0.05
Nodes (37): @vueuse/core, delegatedProps, props, delegatedProps, emits, forwarded, props, delegatedProps (+29 more)

### Community 5 - "Inertia\Response"
Cohesion: 0.13
Nodes (7): Controller, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Support\Facades\Auth, Inertia\Response

### Community 6 - "Illuminate\Http\Request"
Cohesion: 0.14
Nodes (10): {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}(), {closure#9}() (+2 more)

### Community 7 - "SelectContent.vue"
Cohesion: 0.05
Nodes (27): resources_js_components_ui_select_index_selectscrolldownbutton, resources_js_components_ui_select_index_selectscrollupbutton, emits, forwarded, props, delegatedProps, emits, forwarded (+19 more)

### Community 8 - "Leads/Index.vue"
Cohesion: 0.02
Nodes (75): resources_js_components_ui_sheet_index_sheetdescription, allVisibleSelected, archiveDialogOpen, branch, budget, crm, csUserId, currentJakartaMonth (+67 more)

### Community 9 - "User"
Cohesion: 0.09
Nodes (9): User, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Illuminate\Support\Carbon, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable, Laravel\Fortify\TwoFactorAuthenticatable (+1 more)

### Community 10 - "vue"
Cohesion: 0.05
Nodes (48): vue, props, props, props, props, props, props, props (+40 more)

### Community 11 - "AppHeader.vue"
Cohesion: 0.06
Nodes (36): auth, { isCurrentUrl, whenCurrentUrl }, mainNavItems, page, Props, rightNavItems, { isMobile, state }, page (+28 more)

### Community 12 - "DeleteUser.vue"
Cohesion: 0.15
Nodes (18): passwordInput, emit, handleDelete(), isDeleting, props, resources_js_components_ui_dialog_index_dialog, resources_js_components_ui_dialog_index_dialogclose, resources_js_components_ui_dialog_index_dialogcontent (+10 more)

### Community 13 - "lead-period.ts"
Cohesion: 0.23
Nodes (13): ref_node_assert, ref_node_test, currentMonth(), jakartaMonth(), monthBounds(), msUntilJakartaMonthChange(), periodOption(), previousMonth() (+5 more)

### Community 14 - "LeadManagementTest.php"
Cohesion: 0.07
Nodes (43): Carbon\Carbon, Illuminate\Http\UploadedFile, Inertia\Testing\AssertableInertia, Mockery, OpenSpout\Common\Entity\Cell, OpenSpout\Common\Entity\Row, OpenSpout\Writer\XLSX\Writer, {closure#22}() (+35 more)

### Community 15 - "Statistics.vue"
Cohesion: 0.13
Nodes (10): branch, outcomeDateFrom, outcomeDateTo, outcomePeriodText, outcomeReports, props, selectedBranchName, stages (+2 more)

### Community 16 - "DashboardController.php"
Cohesion: 0.07
Nodes (20): {closure#10}(), {closure#18}(), {closure#2}(), {closure#3}(), {closure#40}(), {closure#41}(), {closure#42}(), {closure#43}() (+12 more)

### Community 17 - "TestCase"
Cohesion: 0.11
Nodes (9): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, {closure#1}(), PasswordConfirmationTest, RegistrationTest, ExampleTest, TrustedProxyTest, TestCase (+1 more)

### Community 18 - "package.json"
Cohesion: 0.08
Nodes (27): overrides, vite, private, $schema, type, clsx, concurrently, @inertiajs/vite (+19 more)

### Community 19 - "Illuminate\Http\Client\Request"
Cohesion: 0.25
Nodes (8): Illuminate\Http\Client\Request, {closure#15}(), {closure#16}(), {closure#17}(), {closure#23}(), {closure#24}(), {closure#25}(), {closure#38}()

### Community 20 - "Branches/Index.vue"
Cohesion: 0.04
Nodes (22): Branch, branchToDelete, branchToDisconnect, copyStatus, editingId, fileInputKey, form, importCsOptions (+14 more)

### Community 22 - "compilerOptions"
Cohesion: 0.09
Nodes (21): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+13 more)

### Community 23 - "AppSidebar.vue"
Cohesion: 0.12
Nodes (24): footerNavItems, mainNavItems, Props, { isCurrentUrl }, resources_js_components_ui_sidebar_index_sidebar, resources_js_components_ui_sidebar_index_sidebarcontent, resources_js_components_ui_sidebar_index_sidebarfooter, resources_js_components_ui_sidebar_index_sidebargroup (+16 more)

### Community 27 - "InputOTPSlot.vue"
Cohesion: 0.11
Nodes (15): vue-input-otp, delegatedProps, emits, forwarded, props, delegatedProps, forwarded, props (+7 more)

### Community 28 - "bootstrap/app.php"
Cohesion: 0.28
Nodes (7): {closure#1}(), {closure#2}(), {closure#3}(), Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets

### Community 29 - "leads"
Cohesion: 0.05
Nodes (39): branches, lead_activity, lead_activity_lead_created_idx, lead_milestones, leads, leads_assigned_user_idx, leads_outcome_idx, leads_updated_at_idx (+31 more)

### Community 30 - "2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md"
Cohesion: 0.25
Nodes (7): Design Health Score, Design Specificity Verdict, Minor Observations, Overall Impression, Persona Red Flags, Priority Issues, What's Working

### Community 31 - "web.php"
Cohesion: 0.22
Nodes (6): EnsureAdmin, HandleAppearance, Closure, Illuminate\Support\Facades\Route, Illuminate\Support\Facades\View, Symfony\Component\HttpFoundation\Response

### Community 32 - "DashboardController"
Cohesion: 0.12
Nodes (4): {closure#17}(), {closure#24}(), DashboardController, Illuminate\Http\RedirectResponse

### Community 33 - "GoogleSheetSyncService"
Cohesion: 0.19
Nodes (4): {closure#11}(), GoogleSheetSyncService, LeadSourceDate, Illuminate\Http\Client\PendingRequest

### Community 34 - "KGJ Leads"
Cohesion: 0.11
Nodes (16): Auto deploy, Deploy manual, Migrasi dan backup, Panduan Deployment KGJ Leads, Production VPS 1, Admin, Alur kerja harian, Bantuan (+8 more)

### Community 35 - "GoogleSheetSyncService.php"
Cohesion: 0.08
Nodes (7): {closure#1}(), {closure#19}(), Google\Auth\Credentials\ServiceAccountCredentials, Illuminate\Http\Client\RequestException, Illuminate\Support\Facades\Cache, Illuminate\Support\Facades\Http, Throwable

### Community 36 - "@inertiajs/vue3"
Cohesion: 0.12
Nodes (17): ref_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller, @inertiajs/vue3, resources_js_actions_app_http_controllers_settings_profilecontroller, resources_js_actions_app_http_controllers_settings_securitycontroller, Props, Props, { isCurrentOrParentUrl }, sidebarNavItems (+9 more)

### Community 37 - "Illuminate\Foundation\Http\FormRequest"
Cohesion: 0.19
Nodes (7): PasswordUpdateRequest, ProfileDeleteRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest, Illuminate\Contracts\Validation\ValidationRule, Illuminate\Foundation\Http\FormRequest, Laravel\Fortify\InteractsWithTwoFactorState

### Community 38 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 39 - "MarkOverdueLeadsForCrm.php"
Cohesion: 0.38
Nodes (3): {closure#2}(), {closure#3}(), MarkOverdueLeadsForCrm

### Community 40 - "scripts"
Cohesion: 0.14
Nodes (14): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+6 more)

### Community 41 - "LeadOutcomeFactors"
Cohesion: 0.16
Nodes (5): {closure#1}(), UpdateLeadRequest, LeadBudgetRanges, LeadOutcomeFactors, Illuminate\Validation\Validator

### Community 42 - "Show.vue"
Cohesion: 0.07
Nodes (25): zod, budgetOptions, leadSchema, archiveDialogOpen, changeMilestone(), clientError, deleteDialogOpen, displayContact (+17 more)

### Community 43 - "Inertia\Inertia"
Cohesion: 0.16
Nodes (7): LoginResponse, LogoutResponse, Illuminate\Http\JsonResponse, Inertia\Inertia, Laravel\Fortify\Contracts\LoginResponse, Laravel\Fortify\Contracts\LogoutResponse, Laravel\Fortify\Fortify

### Community 44 - "UserFactory.php"
Cohesion: 0.18
Nodes (5): UserFactory, Illuminate\Database\Eloquent\Factories\Factory, Illuminate\Support\Str, Pdo\Mysql, static

### Community 46 - "LeadQuickUpdate.vue"
Cohesion: 0.08
Nodes (23): awaitingClosingFactor, emit, groups, hasClosingMilestone, hasConflict, hasFinalClosing, hasSaved, hasSavedClosing (+15 more)

### Community 47 - "VerificationNotificationTest.php"
Cohesion: 0.29
Nodes (3): Illuminate\Auth\Notifications\VerifyEmail, Illuminate\Support\Facades\Notification, VerificationNotificationTest

### Community 48 - "LeadHistoryPopover.vue"
Cohesion: 0.12
Nodes (15): elapsed(), error, followUpLabel, history, HistoryEntry, HistoryMeta, leadAge, loading (+7 more)

### Community 49 - "composer.json"
Cohesion: 0.17
Nodes (11): autoload-dev, psr-4, description, keywords, license, minimum-stability, name, prefer-stable (+3 more)

### Community 50 - "require-dev"
Cohesion: 0.17
Nodes (12): require-dev, fakerphp/faker, larastan/larastan, laravel/pail, laravel/pao, laravel/pint, laravel/sail, mockery/mockery (+4 more)

### Community 51 - "Laravel\Fortify\Features"
Cohesion: 0.17
Nodes (6): Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL, Laravel\Fortify\Features, {closure#1}(), TwoFactorChallengeTest

### Community 52 - "Product"
Cohesion: 0.18
Nodes (10): Capabilities and Constraints, Evidence on Hand, Operating Context, Platform, Positioning, Product, Product Principles, Product Purpose (+2 more)

### Community 54 - "dependencies"
Cohesion: 0.04
Nodes (42): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @laravel/passkeys, laravel-vite-plugin, @lucide/vue (+34 more)

### Community 55 - "types/index.ts"
Cohesion: 0.09
Nodes (23): className, Props, Props, Props, resources_js_components_ui_breadcrumb_index_breadcrumb, resources_js_components_ui_breadcrumb_index_breadcrumbitem, resources_js_components_ui_breadcrumb_index_breadcrumblink, resources_js_components_ui_breadcrumb_index_breadcrumblist (+15 more)

### Community 57 - "require"
Cohesion: 0.20
Nodes (10): require, google/auth, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder (+2 more)

### Community 59 - "SidebarMenuButton.vue"
Cohesion: 0.09
Nodes (18): SidebarMenuButtonVariants, delegatedProps, { isMobile, state }, props, props, SidebarMenuButtonProps, resources_js_components_ui_tooltip_index_tooltip, resources_js_components_ui_tooltip_index_tooltipcontent (+10 more)

### Community 60 - "TwoFactorSetupModal.vue"
Cohesion: 0.09
Nodes (20): ref_routes_two_factor_login, code, { copy, copied }, isOpen, modalConfig, pinInputContainerRef, Props, { qrCodeSvg, manualSetupKey, clearSetupData, fetchSetupData, errors } (+12 more)

### Community 62 - "Accounts/Index.vue"
Cohesion: 0.12
Nodes (12): Account, accountToLink, accountToReconcile, accountToToggle, cancel(), editingAccount, editingId, form (+4 more)

### Community 63 - "DashboardTest.php"
Cohesion: 0.08
Nodes (21): {closure#1}(), {closure#11}(), {closure#12}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+13 more)

### Community 64 - "@lucide/vue"
Cohesion: 0.13
Nodes (10): @lucide/vue, vue-sonner, Props, uniqueErrors, resources_js_components_ui_alert_index_alert, resources_js_components_ui_alert_index_alertdescription, resources_js_components_ui_alert_index_alerttitle, props (+2 more)

### Community 65 - "CsName"
Cohesion: 0.08
Nodes (16): {closure#14}(), {closure#27}(), {closure#30}(), {closure#34}(), {closure#35}(), {closure#36}(), {closure#37}(), {closure#38}() (+8 more)

### Community 66 - "Illuminate\Console\Command"
Cohesion: 0.24
Nodes (4): SyncGoogleLeads, SyncHistoricalGoogleLeads, Illuminate\Console\Command, RuntimeException

### Community 67 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 69 - "guardUnsavedChanges"
Cohesion: 0.20
Nodes (14): guardDateFilterChange(), applyDateRange(), applyDateStatus(), applyFilters(), applyFiltersNow(), clearFilters(), createLead(), createLeadNow() (+6 more)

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

### Community 79 - "ProfileValidationRules"
Cohesion: 0.25
Nodes (5): CreateNewUser, ProfileValidationRules, Illuminate\Validation\Rule, Illuminate\Validation\Rules\Unique, Laravel\Fortify\Contracts\CreatesNewUsers

### Community 80 - "TwoFactorRecoveryCodes.vue"
Cohesion: 0.11
Nodes (19): ref_routes_two_factor, { hasSetupData, clearTwoFactorAuthData }, Props, showSetupModal, isRecoveryCodesVisible, recoveryCodeSectionRef, { recoveryCodesList, fetchRecoveryCodes, errors }, resources_js_components_ui_card_index_card (+11 more)

### Community 81 - "useAppearance.ts"
Cohesion: 0.19
Nodes (15): { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery(), prefersDark() (+7 more)

### Community 82 - "Panduan Admin KGJ Leads"
Cohesion: 0.12
Nodes (14): Akun, Arsip, hasil akhir, dan laporan, Cabang, Google Sheets per cabang, Impor berkas, Kendala yang sering ditemui, Memeriksa data historis, Memulai pekerjaan harian (+6 more)

### Community 84 - "SidebarProvider.vue"
Cohesion: 0.15
Nodes (17): emits, isMobile, open, openMobile, props, setOpen(), setOpenMobile(), state (+9 more)

### Community 115 - "global.d.ts"
Cohesion: 0.22
Nodes (9): Auth, ComponentCustomProperties, GlobalDirectives, ImportMeta, ImportMetaEnv, InertiaConfig, @inertiajs/core, vite/client (+1 more)

### Community 116 - "Project agent rules"
Cohesion: 0.25
Nodes (7): Data and database safety, Docker runtime verification, Project agent rules, Project context, Required working order, Scope and compatibility, Validation and tools

### Community 118 - "resources_js_routes_index"
Cohesion: 0.16
Nodes (8): Props, page, { title = '', description = '' }, resources_js_routes_index, resources_js_routes_index_dashboard, resources_js_routes_index_home, resources_js_routes_index_login, resources_js_routes_index_register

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
Cohesion: 0.06
Nodes (37): ref_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller, ref_inertiajs_core, @laravel/passkeys, ref_routes_register, ref_routes_verification, emit, name, { register, isLoading, error, isSupported } (+29 more)

### Community 123 - "AppServiceProvider.php"
Cohesion: 0.24
Nodes (5): AppServiceProvider, {closure#1}(), Illuminate\Support\Facades\Date, Illuminate\Support\ServiceProvider, Illuminate\Validation\Rules\Password

### Community 124 - "Popover.vue"
Cohesion: 0.25
Nodes (5): emits, forwarded, props, forwardedProps, props

### Community 127 - "Collapsible.vue"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 129 - "LeadSaveFeedback.vue"
Cohesion: 0.40
Nodes (4): emit, label, props, SaveState

### Community 131 - "app.ts"
Cohesion: 0.32
Nodes (5): pages, initializeFlashToast(), Appearance, FlashToast, ResolvedAppearance

### Community 132 - "dialog/index.ts"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 137 - "DialogContent.vue"
Cohesion: 0.25
Nodes (6): delegatedProps, emits, forwarded, props, delegatedProps, props

### Community 138 - "saveImmediately"
Cohesion: 0.33
Nodes (6): changeMilestone(), changeOutcome(), reopenClosing(), saveImmediately(), saveOutcome(), setClosingOutcome()

### Community 139 - "PasswordValidationRules"
Cohesion: 0.38
Nodes (3): ResetUserPassword, PasswordValidationRules, Laravel\Fortify\Contracts\ResetsUserPasswords

### Community 145 - "Separator.vue"
Cohesion: 0.29
Nodes (4): resources_js_components_ui_separator_index_separator, delegatedProps, props, props

### Community 146 - "deploy-production-test.sh"
Cohesion: 0.50
Nodes (3): PATH, deploy-production-test.sh script, TEST_COMMANDS

### Community 148 - "SidebarMenuSkeleton.vue"
Cohesion: 0.25
Nodes (5): props, width, resources_js_components_ui_skeleton_index_skeleton, props, SkeletonProps

### Community 149 - "BootstrapAdmin.php"
Cohesion: 0.40
Nodes (3): BootstrapAdmin, Illuminate\Support\Facades\Hash, Illuminate\Support\Facades\Validator

### Community 150 - "DialogDescription.vue"
Cohesion: 0.50
Nodes (3): delegatedProps, forwardedProps, props

### Community 152 - "PopoverContent.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 160 - "Checkbox.vue"
Cohesion: 0.33
Nodes (4): delegatedProps, emits, forwarded, props

## Knowledge Gaps
- **715 isolated node(s):** `$schema`, `style`, `config`, `css`, `baseColor` (+710 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1116 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **58 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `LeadSaveFeedback.vue`, `reka-ui`, `app.ts`, `@vueuse/core`, `SheetContent.vue`, `SelectContent.vue`, `Leads/Index.vue`, `DialogContent.vue`, `AppHeader.vue`, `DeleteUser.vue`, `lead-period.ts`, `Statistics.vue`, `Separator.vue`, `package.json`, `SidebarMenuSkeleton.vue`, `Branches/Index.vue`, `DialogDescription.vue`, `AppSidebar.vue`, `PopoverContent.vue`, `InputOTPSlot.vue`, `Checkbox.vue`, `@inertiajs/vue3`, `Show.vue`, `LeadQuickUpdate.vue`, `LeadHistoryPopover.vue`, `types/index.ts`, `SidebarMenuButton.vue`, `TwoFactorSetupModal.vue`, `Accounts/Index.vue`, `@lucide/vue`, `MonthlySheetSources.vue`, `Badge.vue`, `TwoFactorRecoveryCodes.vue`, `useAppearance.ts`, `SidebarProvider.vue`, `global.d.ts`, `resources_js_routes_index`, `button/index.ts`?**
  _High betweenness centrality (0.121) - this node is a cross-community bridge._
- **Why does `reka-ui` connect `reka-ui` to `Checkbox.vue`, `SheetContent.vue`, `@vueuse/core`, `dialog/index.ts`, `SelectContent.vue`, `DialogContent.vue`, `vue`, `SidebarMenuButton.vue`, `Badge.vue`, `Separator.vue`, `package.json`, `SidebarProvider.vue`, `DialogDescription.vue`, `PopoverContent.vue`, `button/index.ts`, `InputOTPSlot.vue`, `Popover.vue`, `Collapsible.vue`?**
  _High betweenness centrality (0.046) - this node is a cross-community bridge._
- **Why does `@inertiajs/vue3` connect `@inertiajs/vue3` to `app.ts`, `Leads/Index.vue`, `vue`, `AppHeader.vue`, `DeleteUser.vue`, `Statistics.vue`, `package.json`, `Branches/Index.vue`, `AppSidebar.vue`, `Show.vue`, `LeadQuickUpdate.vue`, `LeadHistoryPopover.vue`, `types/index.ts`, `TwoFactorSetupModal.vue`, `Accounts/Index.vue`, `@lucide/vue`, `MonthlySheetSources.vue`, `TwoFactorRecoveryCodes.vue`, `resources_js_routes_index`, `button/index.ts`?**
  _High betweenness centrality (0.034) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `config` to the rest of the system?**
  _715 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.06363636363636363 - nodes in this community are weakly interconnected._
- **Should `reka-ui` be split into smaller, more focused modules?**
  _Cohesion score 0.04208065458796026 - nodes in this community are weakly interconnected._
- **Should `LeadController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.05555555555555555 - nodes in this community are weakly interconnected._