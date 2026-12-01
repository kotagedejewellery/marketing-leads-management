# Graph Report - marketing-leads  (2026-12-01)

## Corpus Check
- 338 files · ~175,233 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 25 file(s) not represented in the graph (top: (none) 19, .example 2, .neon 1)

## Summary
- 2270 nodes · 4125 edges · 154 communities (97 shown, 57 thin omitted)
- Extraction: 99% EXTRACTED · 1% INFERRED · 0% AMBIGUOUS · INFERRED: 22 edges (avg confidence: 0.85)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `277391a1`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Illuminate\Database\Schema\Blueprint
- reka-ui
- LeadController.php
- SidebarProvider.vue
- @vueuse/core
- Inertia\Response
- Illuminate\Http\Request
- SelectContent.vue
- Leads/Index.vue
- User
- vue
- AppHeader.vue
- AppLayout.vue
- lead-period.test.mjs
- LeadManagementTest.php
- @lucide/vue
- DashboardController.php
- TestCase
- package.json
- button/index.ts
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
- GoogleSheetSyncService.php
- DashboardController
- GoogleSheetSyncService
- KGJ Leads
- Statistics.vue
- Layout.vue
- PasswordValidationRules
- aliases
- UserInfo.vue
- scripts
- web.php
- Show.vue
- Illuminate\Support\Facades\DB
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
- tooltip/index.ts
- TwoFactorSetupModal.vue
- LeadOutcomeFactors
- Accounts/Index.vue
- DashboardTest.php
- devDependencies
- CsName
- UserMenuContent.vue
- config
- EmailVerificationTest
- guardUnsavedChanges
- SheetContent.vue
- PasswordResetTest.php
- psr-4
- laravel
- logging.php
- DatabaseSeeder.php
- Design
- Badge.vue
- console.php
- useCurrentUrl.ts
- TwoFactorRecoveryCodes.vue
- useAppearance.ts
- Panduan Admin KGJ Leads
- artisan
- app.ts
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
- @inertiajs/vue3
- SecurityTest.php
- queueSave
- clearSelection
- Breadcrumbs.vue
- dialog/index.ts
- Popover.vue
- SidebarMenuSkeleton.vue
- Collapsible.vue
- ownerLabel
- LeadSaveFeedback.vue
- outcomeLabel
- PasskeyVerify.vue
- .historyPreview
- resolveLeadConflict
- optionalDependencies
- saveImmediately
- PopoverContent.vue
- createDesktopRowResizeObserver
- hasUnsavedChanges
- LeadEditState
- observeDesktopViewport
- TooltipContent.vue
- deploy-production-test.sh
- Illuminate\Http\Client\Request
- scripts
- {closure#17}
- AlertError.vue
- vite.config.ts
- overrides

## God Nodes (most connected - your core abstractions)
1. `LeadManagementTest` - 151 edges
2. `vue` - 131 edges
3. `cn()` - 94 edges
4. `User` - 87 edges
5. `reka-ui` - 80 edges
6. `LeadController` - 48 edges
7. `DashboardController` - 46 edges
8. `@inertiajs/vue3` - 46 edges
9. `@vueuse/core` - 46 edges
10. `GoogleSheetSyncService` - 41 edges

## Surprising Connections (you probably didn't know these)
- `DashboardController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/DashboardController.php → app/Http/Controllers/Controller.php
- `LeadController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/LeadController.php → app/Http/Controllers/Controller.php
- `{closure#4}()` --calls--> `CsName`  [EXTRACTED]
  app/Http/Controllers/DashboardController.php → app/Support/CsName.php
- `{closure#14}()` --calls--> `CsName`  [EXTRACTED]
  app/Http/Controllers/DashboardController.php → app/Support/CsName.php
- `{closure#24}()` --calls--> `CsName`  [EXTRACTED]
  app/Http/Controllers/DashboardController.php → app/Support/CsName.php

## Import Cycles
- None detected.

## Communities (154 total, 57 thin omitted)

### Community 0 - "Illuminate\Database\Schema\Blueprint"
Cohesion: 0.07
Nodes (29): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+21 more)

### Community 1 - "reka-ui"
Cohesion: 0.05
Nodes (36): reka-ui, props, delegatedProps, props, props, emits, forwarded, props (+28 more)

### Community 2 - "LeadController.php"
Cohesion: 0.06
Nodes (17): {closure#1}(), {closure#12}(), {closure#16}(), {closure#17}(), {closure#20}(), {closure#21}(), {closure#22}(), {closure#23}() (+9 more)

### Community 3 - "SidebarProvider.vue"
Cohesion: 0.06
Nodes (33): resources_js_components_ui_sheet_index_sheet, resources_js_components_ui_sheet_index_sheetcontent, emits, forwarded, props, props, delegatedProps, props (+25 more)

### Community 4 - "@vueuse/core"
Cohesion: 0.06
Nodes (30): @vueuse/core, delegatedProps, props, navigationMenuTriggerStyle, delegatedProps, emits, forwarded, props (+22 more)

### Community 5 - "Inertia\Response"
Cohesion: 0.14
Nodes (8): Controller, ProfileController, SecurityController, Illuminate\Auth\Middleware\RequirePassword, Illuminate\Contracts\Auth\MustVerifyEmail, Illuminate\Support\Facades\Auth, Inertia\Inertia, Inertia\Response

### Community 6 - "Illuminate\Http\Request"
Cohesion: 0.11
Nodes (13): LoginResponse, {closure#1}(), {closure#10}(), {closure#11}(), {closure#2}(), {closure#3}(), {closure#4}(), {closure#5}() (+5 more)

### Community 7 - "SelectContent.vue"
Cohesion: 0.06
Nodes (21): resources_js_components_ui_select_index_selectscrolldownbutton, resources_js_components_ui_select_index_selectscrollupbutton, emits, forwarded, props, delegatedProps, emits, forwarded (+13 more)

### Community 8 - "Leads/Index.vue"
Cohesion: 0.02
Nodes (72): resources_js_components_ui_sheet_index_sheetdescription, allVisibleSelected, archiveDialogOpen, branch, budget, crm, csUserId, currentJakartaMonth (+64 more)

### Community 9 - "User"
Cohesion: 0.09
Nodes (9): User, Illuminate\Database\Eloquent\Factories\HasFactory, Illuminate\Foundation\Auth\User, Illuminate\Notifications\Notifiable, Illuminate\Support\Carbon, Laravel\Fortify\Contracts\PasskeyUser, Laravel\Fortify\PasskeyAuthenticatable, Laravel\Fortify\TwoFactorAuthenticatable (+1 more)

### Community 10 - "vue"
Cohesion: 0.04
Nodes (52): vue, props, props, props, props, props, props, props (+44 more)

### Community 11 - "AppHeader.vue"
Cohesion: 0.10
Nodes (19): auth, { isCurrentUrl, whenCurrentUrl }, mainNavItems, page, Props, rightNavItems, resources_js_components_ui_navigation_menu_index_navigationmenu, resources_js_components_ui_navigation_menu_index_navigationmenuitem (+11 more)

### Community 12 - "AppLayout.vue"
Cohesion: 0.14
Nodes (17): emit, handleDelete(), isDeleting, props, resources_js_components_ui_dialog_index_dialog, resources_js_components_ui_dialog_index_dialogclose, resources_js_components_ui_dialog_index_dialogcontent, resources_js_components_ui_dialog_index_dialogdescription (+9 more)

### Community 13 - "lead-period.test.mjs"
Cohesion: 0.25
Nodes (12): ref_node_assert, ref_node_test, jakartaMonth(), monthBounds(), msUntilJakartaMonthChange(), periodOption(), previousMonth(), periodValue (+4 more)

### Community 14 - "LeadManagementTest.php"
Cohesion: 0.07
Nodes (42): Illuminate\Http\UploadedFile, Inertia\Testing\AssertableInertia, Mockery, OpenSpout\Common\Entity\Cell, OpenSpout\Common\Entity\Row, OpenSpout\Writer\XLSX\Writer, {closure#21}(), {closure#25}() (+34 more)

### Community 15 - "@lucide/vue"
Cohesion: 0.07
Nodes (21): @lucide/vue, delegatedProps, emits, forwarded, props, delegatedProps, emits, forwarded (+13 more)

### Community 16 - "DashboardController.php"
Cohesion: 0.07
Nodes (19): {closure#10}(), {closure#2}(), {closure#3}(), {closure#37}(), {closure#38}(), {closure#39}(), {closure#40}(), {closure#5}() (+11 more)

### Community 17 - "TestCase"
Cohesion: 0.09
Nodes (10): Illuminate\Foundation\Testing\RefreshDatabase, Illuminate\Foundation\Testing\TestCase, {closure#1}(), PasswordConfirmationTest, RegistrationTest, ExampleTest, ProfileUpdateTest, TrustedProxyTest (+2 more)

### Community 18 - "package.json"
Cohesion: 0.09
Nodes (21): private, $schema, type, clsx, concurrently, @inertiajs/vite, @laravel/multiplex, @laravel/vite-plugin-wayfinder (+13 more)

### Community 19 - "button/index.ts"
Cohesion: 0.10
Nodes (25): ref_actions_laravel_passkeys_http_controllers_passkeyconfirmationcontroller, ref_routes_register, ref_routes_verification, resources_js_actions_app_http_controllers_settings_profilecontroller, passwordInput, emit, name, { register, isLoading, error, isSupported } (+17 more)

### Community 20 - "Branches/Index.vue"
Cohesion: 0.04
Nodes (21): Branch, branchToDelete, branchToDisconnect, copyStatus, editingId, fileInputKey, form, importCsOptions (+13 more)

### Community 22 - "compilerOptions"
Cohesion: 0.09
Nodes (21): compilerOptions, allowJs, esModuleInterop, forceConsistentCasingInFileNames, isolatedModules, jsx, jsxImportSource, lib (+13 more)

### Community 23 - "AppSidebar.vue"
Cohesion: 0.11
Nodes (24): footerNavItems, mainNavItems, Props, { isCurrentUrl }, { isMobile, state }, page, user, resources_js_components_ui_dropdown_menu_index_dropdownmenu (+16 more)

### Community 27 - "InputOTPSlot.vue"
Cohesion: 0.11
Nodes (15): vue-input-otp, delegatedProps, emits, forwarded, props, delegatedProps, forwarded, props (+7 more)

### Community 28 - "bootstrap/app.php"
Cohesion: 0.16
Nodes (9): HandleInertiaRequests, {closure#1}(), {closure#2}(), {closure#3}(), Illuminate\Foundation\Application, Illuminate\Foundation\Configuration\Exceptions, Illuminate\Foundation\Configuration\Middleware, Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets (+1 more)

### Community 29 - "leads"
Cohesion: 0.05
Nodes (38): branches, lead_activity, lead_activity_lead_created_idx, lead_milestones, leads, leads_assigned_user_idx, leads_outcome_idx, leads_updated_at_idx (+30 more)

### Community 30 - "2026-11-25T08-39-06Z__resources-js-pages-auth-login-vue.md"
Cohesion: 0.25
Nodes (7): Design Health Score, Design Specificity Verdict, Minor Observations, Overall Impression, Persona Red Flags, Priority Issues, What's Working

### Community 31 - "GoogleSheetSyncService.php"
Cohesion: 0.10
Nodes (7): {closure#12}(), Google\Auth\Credentials\ServiceAccountCredentials, Illuminate\Http\Client\RequestException, Illuminate\Support\Facades\Cache, Illuminate\Support\Facades\Http, RuntimeException, Throwable

### Community 33 - "GoogleSheetSyncService"
Cohesion: 0.16
Nodes (4): {closure#4}(), GoogleSheetSyncService, LeadSourceDate, Illuminate\Http\Client\PendingRequest

### Community 34 - "KGJ Leads"
Cohesion: 0.11
Nodes (16): Auto deploy, Deploy manual, Migrasi dan backup, Panduan Deployment KGJ Leads, Production VPS 1, Admin, Alur kerja harian, Bantuan (+8 more)

### Community 35 - "Statistics.vue"
Cohesion: 0.13
Nodes (10): branch, outcomeDateFrom, outcomeDateTo, outcomePeriodText, outcomeReports, props, selectedBranchName, stages (+2 more)

### Community 36 - "Layout.vue"
Cohesion: 0.16
Nodes (13): resources_js_actions_app_http_controllers_settings_securitycontroller, Props, { hasSetupData, clearTwoFactorAuthData }, Props, showSetupModal, resources_js_components_ui_button_index_button, { isCurrentOrParentUrl }, sidebarNavItems (+5 more)

### Community 37 - "PasswordValidationRules"
Cohesion: 0.09
Nodes (16): CreateNewUser, ResetUserPassword, PasswordValidationRules, ProfileValidationRules, PasswordUpdateRequest, ProfileDeleteRequest, ProfileUpdateRequest, TwoFactorAuthenticationRequest (+8 more)

### Community 38 - "aliases"
Cohesion: 0.12
Nodes (15): aliases, components, composables, lib, ui, utils, iconLibrary, $schema (+7 more)

### Community 39 - "UserInfo.vue"
Cohesion: 0.19
Nodes (11): resources_js_components_ui_avatar_index_avatar, resources_js_components_ui_avatar_index_avatarfallback, resources_js_components_ui_avatar_index_avatarimage, { getInitials }, Props, showAvatar, getInitial(), getInitials() (+3 more)

### Community 40 - "scripts"
Cohesion: 0.14
Nodes (14): scripts, ci:check, dev, lint, lint:check, post-autoload-dump, post-create-project-cmd, post-root-package-install (+6 more)

### Community 41 - "web.php"
Cohesion: 0.22
Nodes (6): EnsureAdmin, HandleAppearance, Closure, Illuminate\Support\Facades\Route, Illuminate\Support\Facades\View, Symfony\Component\HttpFoundation\Response

### Community 42 - "Show.vue"
Cohesion: 0.07
Nodes (25): zod, budgetOptions, leadSchema, archiveDialogOpen, changeMilestone(), clientError, deleteDialogOpen, displayContact (+17 more)

### Community 43 - "Illuminate\Support\Facades\DB"
Cohesion: 0.07
Nodes (15): BootstrapAdmin, {closure#2}(), {closure#3}(), MarkOverdueLeadsForCrm, SyncGoogleLeads, AppServiceProvider, {closure#1}(), FortifyServiceProvider (+7 more)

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
Cohesion: 0.25
Nodes (3): Laravel\Fortify\Features, {closure#1}(), TwoFactorChallengeTest

### Community 52 - "Product"
Cohesion: 0.18
Nodes (10): Capabilities and Constraints, Evidence on Hand, Operating Context, Platform, Positioning, Product, Product Principles, Product Purpose (+2 more)

### Community 54 - "dependencies"
Cohesion: 0.12
Nodes (17): dependencies, class-variance-authority, clsx, @inertiajs/vite, @inertiajs/vue3, @laravel/passkeys, laravel-vite-plugin, @lucide/vue (+9 more)

### Community 55 - "types/index.ts"
Cohesion: 0.12
Nodes (16): className, Props, Props, resources_js_components_ui_sidebar_index_sidebarinset, resources_js_components_ui_sidebar_index_sidebarprovider, resources_js_components_ui_sidebar_index_sidebartrigger, resources_js_components_ui_sonner_index_toaster, Props (+8 more)

### Community 57 - "require"
Cohesion: 0.20
Nodes (10): require, google/auth, inertiajs/inertia-laravel, laravel/chisel, laravel/fortify, laravel/framework, laravel/tinker, laravel/wayfinder (+2 more)

### Community 59 - "tooltip/index.ts"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 60 - "TwoFactorSetupModal.vue"
Cohesion: 0.10
Nodes (17): ref_routes_two_factor_login, code, { copy, copied }, isOpen, modalConfig, pinInputContainerRef, Props, { qrCodeSvg, manualSetupKey, clearSetupData, fetchSetupData, errors } (+9 more)

### Community 61 - "LeadOutcomeFactors"
Cohesion: 0.14
Nodes (6): {closure#19}(), {closure#1}(), UpdateLeadRequest, LeadBudgetRanges, LeadOutcomeFactors, Illuminate\Validation\Validator

### Community 62 - "Accounts/Index.vue"
Cohesion: 0.12
Nodes (12): Account, accountToLink, accountToReconcile, accountToToggle, cancel(), editingAccount, editingId, form (+4 more)

### Community 63 - "DashboardTest.php"
Cohesion: 0.09
Nodes (20): {closure#1}(), {closure#11}(), {closure#14}(), {closure#15}(), {closure#16}(), {closure#17}(), {closure#18}(), {closure#19}() (+12 more)

### Community 64 - "devDependencies"
Cohesion: 0.20
Nodes (10): devDependencies, concurrently, @laravel/vite-plugin-wayfinder, @tailwindcss/vite, @types/node, typescript, vite, vite-plus (+2 more)

### Community 65 - "CsName"
Cohesion: 0.11
Nodes (13): {closure#14}(), {closure#24}(), {closure#27}(), {closure#31}(), {closure#32}(), {closure#33}(), {closure#34}(), {closure#35}() (+5 more)

### Community 66 - "UserMenuContent.vue"
Cohesion: 0.22
Nodes (7): resources_js_components_ui_dropdown_menu_index_dropdownmenugroup, resources_js_components_ui_dropdown_menu_index_dropdownmenuitem, resources_js_components_ui_dropdown_menu_index_dropdownmenulabel, resources_js_components_ui_dropdown_menu_index_dropdownmenuseparator, Props, resources_js_routes_index_logout, resources_js_routes_profile_index_edit

### Community 67 - "config"
Cohesion: 0.29
Nodes (7): pestphp/pest-plugin, php-http/discovery, config, allow-plugins, optimize-autoloader, preferred-install, sort-packages

### Community 68 - "EmailVerificationTest"
Cohesion: 0.15
Nodes (4): Illuminate\Auth\Events\Verified, Illuminate\Support\Facades\Event, Illuminate\Support\Facades\URL, EmailVerificationTest

### Community 69 - "guardUnsavedChanges"
Cohesion: 0.21
Nodes (13): guardDateFilterChange(), applyDateRange(), applyDateStatus(), applyFilters(), applyFiltersNow(), clearFilters(), createLead(), createLeadNow() (+5 more)

### Community 70 - "SheetContent.vue"
Cohesion: 0.22
Nodes (7): delegatedProps, emits, forwarded, props, SheetContentProps, delegatedProps, props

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

### Community 79 - "useCurrentUrl.ts"
Cohesion: 0.33
Nodes (8): currentUrlReactive, page, useCurrentUrl(), isCurrentOrParentUrl(), isCurrentUrl(), whenCurrentUrl(), UseCurrentUrlReturn, toUrl()

### Community 80 - "TwoFactorRecoveryCodes.vue"
Cohesion: 0.13
Nodes (16): ref_routes_two_factor, isRecoveryCodesVisible, recoveryCodeSectionRef, { recoveryCodesList, fetchRecoveryCodes, errors }, resources_js_components_ui_card_index_card, resources_js_components_ui_card_index_cardcontent, resources_js_components_ui_card_index_carddescription, resources_js_components_ui_card_index_cardheader (+8 more)

### Community 81 - "useAppearance.ts"
Cohesion: 0.13
Nodes (19): vue-sonner, { appearance, updateAppearance }, tabs, appearance, getStoredAppearance(), handleSystemThemeChange(), initializeTheme(), mediaQuery() (+11 more)

### Community 82 - "Panduan Admin KGJ Leads"
Cohesion: 0.12
Nodes (14): Akun, Arsip, hasil akhir, dan laporan, Cabang, Google Sheets per cabang, Impor berkas, Kendala yang sering ditemui, Memeriksa data historis, Memulai pekerjaan harian (+6 more)

### Community 84 - "app.ts"
Cohesion: 0.25
Nodes (4): pages, initializeFlashToast(), priorityRows, props

### Community 115 - "ManagePasskeys.vue"
Cohesion: 0.12
Nodes (14): ref_actions_laravel_passkeys_http_controllers_passkeyregistrationcontroller, Props, Auth, Passkey, TwoFactorConfigContent, User, ComponentCustomProperties, GlobalDirectives (+6 more)

### Community 116 - "Project agent rules"
Cohesion: 0.25
Nodes (7): Data and database safety, Docker runtime verification, Project agent rules, Project context, Required working order, Scope and compatibility, Validation and tools

### Community 118 - "@inertiajs/vue3"
Cohesion: 0.17
Nodes (9): @inertiajs/vue3, Props, Props, page, { title = '', description = '' }, resources_js_routes_index, resources_js_routes_index_home, resources_js_routes_index_login (+1 more)

### Community 119 - "SecurityTest.php"
Cohesion: 0.20
Nodes (4): Illuminate\Support\Facades\Hash, {closure#1}(), {closure#2}(), SecurityTest

### Community 120 - "queueSave"
Cohesion: 0.22
Nodes (10): changedPayload(), flushPendingSave(), isDirty, persistSaveState(), queueSave(), retrySave(), save(), saveAfterTyping() (+2 more)

### Community 121 - "clearSelection"
Cohesion: 0.29
Nodes (7): archiveSelected(), clearSelection(), destroySelected(), restoreSelected(), restoreSelectedNow(), setSourceBranch(), toggleMobileSelectionMode()

### Community 122 - "Breadcrumbs.vue"
Cohesion: 0.25
Nodes (7): Props, resources_js_components_ui_breadcrumb_index_breadcrumb, resources_js_components_ui_breadcrumb_index_breadcrumbitem, resources_js_components_ui_breadcrumb_index_breadcrumblink, resources_js_components_ui_breadcrumb_index_breadcrumblist, resources_js_components_ui_breadcrumb_index_breadcrumbpage, resources_js_components_ui_breadcrumb_index_breadcrumbseparator

### Community 123 - "dialog/index.ts"
Cohesion: 0.06
Nodes (23): emits, forwarded, props, props, delegatedProps, emits, forwarded, props (+15 more)

### Community 124 - "Popover.vue"
Cohesion: 0.25
Nodes (5): emits, forwarded, props, forwardedProps, props

### Community 126 - "SidebarMenuSkeleton.vue"
Cohesion: 0.25
Nodes (5): props, width, resources_js_components_ui_skeleton_index_skeleton, props, SkeletonProps

### Community 127 - "Collapsible.vue"
Cohesion: 0.22
Nodes (5): emits, forwarded, props, props, props

### Community 129 - "LeadSaveFeedback.vue"
Cohesion: 0.40
Nodes (4): emit, label, props, SaveState

### Community 131 - "PasskeyVerify.vue"
Cohesion: 0.29
Nodes (5): ref_inertiajs_core, @laravel/passkeys, Props, { verify, isLoading, error, isSupported }, resources_js_components_ui_separator_index_separator

### Community 132 - ".historyPreview"
Cohesion: 0.40
Nodes (3): LogoutResponse, Illuminate\Http\JsonResponse, Laravel\Fortify\Contracts\LogoutResponse

### Community 137 - "optionalDependencies"
Cohesion: 0.25
Nodes (8): optionalDependencies, @laravel/multiplex, lightningcss-linux-x64-gnu, lightningcss-win32-x64-msvc, @rollup/rollup-linux-x64-gnu, @rollup/rollup-win32-x64-msvc, @tailwindcss/oxide-linux-x64-gnu, @tailwindcss/oxide-win32-x64-msvc

### Community 138 - "saveImmediately"
Cohesion: 0.33
Nodes (6): changeMilestone(), changeOutcome(), reopenClosing(), saveImmediately(), saveOutcome(), setClosingOutcome()

### Community 139 - "PopoverContent.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 145 - "TooltipContent.vue"
Cohesion: 0.40
Nodes (4): delegatedProps, emits, forwarded, props

### Community 146 - "deploy-production-test.sh"
Cohesion: 0.50
Nodes (3): PATH, deploy-production-test.sh script, TEST_COMMANDS

### Community 147 - "Illuminate\Http\Client\Request"
Cohesion: 0.25
Nodes (8): Illuminate\Http\Client\Request, {closure#14}(), {closure#15}(), {closure#16}(), {closure#22}(), {closure#23}(), {closure#24}(), {closure#37}()

### Community 148 - "scripts"
Cohesion: 0.29
Nodes (7): scripts, build, build:ssr, check, check:fix, dev, types:check

### Community 152 - "AlertError.vue"
Cohesion: 0.33
Nodes (5): Props, uniqueErrors, resources_js_components_ui_alert_index_alert, resources_js_components_ui_alert_index_alertdescription, resources_js_components_ui_alert_index_alerttitle

### Community 153 - "vite.config.ts"
Cohesion: 0.40
Nodes (4): laravel-vite-plugin, @tailwindcss/vite, vite-plus, @vitejs/plugin-vue

## Knowledge Gaps
- **704 isolated node(s):** `$schema`, `style`, `config`, `css`, `baseColor` (+699 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 1084 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **57 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `vue` connect `vue` to `LeadSaveFeedback.vue`, `reka-ui`, `SidebarProvider.vue`, `@vueuse/core`, `SelectContent.vue`, `Leads/Index.vue`, `AppHeader.vue`, `AppLayout.vue`, `PopoverContent.vue`, `lead-period.test.mjs`, `@lucide/vue`, `TooltipContent.vue`, `package.json`, `button/index.ts`, `Branches/Index.vue`, `AppSidebar.vue`, `AlertError.vue`, `InputOTPSlot.vue`, `Statistics.vue`, `Layout.vue`, `UserInfo.vue`, `Show.vue`, `LeadQuickUpdate.vue`, `LeadHistoryPopover.vue`, `types/index.ts`, `TwoFactorSetupModal.vue`, `Accounts/Index.vue`, `SheetContent.vue`, `Badge.vue`, `useCurrentUrl.ts`, `TwoFactorRecoveryCodes.vue`, `useAppearance.ts`, `app.ts`, `ManagePasskeys.vue`, `@inertiajs/vue3`, `dialog/index.ts`, `SidebarMenuSkeleton.vue`?**
  _High betweenness centrality (0.114) - this node is a cross-community bridge._
- **Why does `@inertiajs/vue3` connect `@inertiajs/vue3` to `PasskeyVerify.vue`, `Leads/Index.vue`, `vue`, `AppHeader.vue`, `AppLayout.vue`, `package.json`, `button/index.ts`, `Branches/Index.vue`, `AppSidebar.vue`, `Statistics.vue`, `Layout.vue`, `Show.vue`, `LeadQuickUpdate.vue`, `LeadHistoryPopover.vue`, `types/index.ts`, `TwoFactorSetupModal.vue`, `Accounts/Index.vue`, `UserMenuContent.vue`, `useCurrentUrl.ts`, `TwoFactorRecoveryCodes.vue`, `useAppearance.ts`, `app.ts`, `ManagePasskeys.vue`, `Breadcrumbs.vue`?**
  _High betweenness centrality (0.035) - this node is a cross-community bridge._
- **Why does `reka-ui` connect `reka-ui` to `SidebarProvider.vue`, `@vueuse/core`, `SheetContent.vue`, `SelectContent.vue`, `InputOTPSlot.vue`, `tooltip/index.ts`, `vue`, `PopoverContent.vue`, `Badge.vue`, `@lucide/vue`, `TooltipContent.vue`, `package.json`, `dialog/index.ts`, `Popover.vue`, `Collapsible.vue`?**
  _High betweenness centrality (0.030) - this node is a cross-community bridge._
- **What connects `$schema`, `style`, `config` to the rest of the system?**
  _704 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Illuminate\Database\Schema\Blueprint` be split into smaller, more focused modules?**
  _Cohesion score 0.06553911205073996 - nodes in this community are weakly interconnected._
- **Should `reka-ui` be split into smaller, more focused modules?**
  _Cohesion score 0.048265460030165915 - nodes in this community are weakly interconnected._
- **Should `LeadController.php` be split into smaller, more focused modules?**
  _Cohesion score 0.05975609756097561 - nodes in this community are weakly interconnected._