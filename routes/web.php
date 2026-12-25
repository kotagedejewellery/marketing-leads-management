<?php

use App\Http\Controllers\BodController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\EnsureBodAccess;
use App\Http\Middleware\EnsureLeadWorkspace;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware(['auth', EnsureBodAccess::class])->group(function () {
    Route::get('bod', [BodController::class, 'show'])->name('bod');
    Route::get('bod/export', [BodController::class, 'export'])->name('bod.export');
});

Route::middleware(['auth', EnsureLeadWorkspace::class])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('leads', [DashboardController::class, 'leads'])->name('leads.index');
    Route::post('leads', [LeadController::class, 'retiredLeadCreation'])->name('leads.store');
    Route::post('leads/import', [LeadController::class, 'retiredLeadCreation'])->middleware(EnsureAdmin::class)->name('leads.import');
    Route::post('leads/sync-google-sheet', [LeadController::class, 'syncGoogleSheet'])->middleware(EnsureAdmin::class)->name('leads.sync-google-sheet');
    Route::post('leads/assign', [LeadController::class, 'retiredAssignment'])->middleware(EnsureAdmin::class)->name('leads.assign');
    Route::post('leads/source-branch', [LeadController::class, 'setSourceBranch'])->middleware(EnsureAdmin::class)->name('leads.source-branch');
    Route::post('leads/collaborators', [LeadController::class, 'retiredCollaborators'])->middleware(EnsureAdmin::class)->name('leads.collaborators.add-selected');
    Route::patch('leads/{lead}/collaborators', [LeadController::class, 'retiredCollaborators'])->middleware(EnsureAdmin::class)->name('leads.collaborators.update');
    Route::post('leads/{lead}/start-assisting', [LeadController::class, 'retiredCollaborators'])->name('leads.start-assisting');
    Route::delete('leads/{lead}/stop-assisting', [LeadController::class, 'retiredCollaborators'])->name('leads.stop-assisting');
    Route::post('leads/archive', [LeadController::class, 'archiveSelected'])->middleware(EnsureAdmin::class)->name('leads.archive-selected');
    Route::post('leads/restore', [LeadController::class, 'restoreSelected'])->middleware(EnsureAdmin::class)->name('leads.restore-selected');
    Route::delete('leads', [LeadController::class, 'destroySelected'])->middleware(EnsureAdmin::class)->name('leads.destroy-selected');
    Route::get('leads/export', [DashboardController::class, 'exportLeads'])->middleware(EnsureAdmin::class)->name('leads.export');
    Route::get('leads/{lead}/history-preview', [LeadController::class, 'historyPreview'])->name('leads.history-preview');
    Route::get('leads/{lead}', [LeadController::class, 'show'])->name('leads.show');
    Route::patch('leads/{lead}', [LeadController::class, 'update'])->name('leads.update');
    Route::patch('leads/{lead}/source-cs', [LeadController::class, 'updateSourceCs'])->middleware(EnsureAdmin::class)->name('leads.source-cs');
    Route::get('leads/{lead}/source-cs-candidates', [LeadController::class, 'sourceCsCandidates'])->middleware(EnsureAdmin::class)->name('leads.source-cs-candidates');
    Route::patch('leads/{lead}/archive', [LeadController::class, 'archive'])->middleware(EnsureAdmin::class)->name('leads.archive');
    Route::patch('leads/{lead}/restore', [LeadController::class, 'restore'])->middleware(EnsureAdmin::class)->name('leads.restore');
    Route::delete('leads/{lead}', [LeadController::class, 'destroy'])->middleware(EnsureAdmin::class)->name('leads.destroy');
    Route::get('statistics', [DashboardController::class, 'statistics'])->name('statistics');
    Route::middleware(EnsureAdmin::class)->group(function () {
        Route::get('branches', [DashboardController::class, 'branches'])->name('branches.index');
        Route::post('branches', [DashboardController::class, 'storeBranch'])->name('branches.store');
        Route::patch('branches/{branch}', [DashboardController::class, 'updateBranch'])->name('branches.update');
        Route::post('branches/{branch}/preview-google-sheet', [DashboardController::class, 'previewBranchGoogleSheet'])->name('branches.preview-google-sheet');
        Route::post('branches/{branch}/preview-reconciliation', [DashboardController::class, 'previewBranchReconciliation'])->name('branches.preview-reconciliation');
        Route::post('branches/{branch}/apply-reconciliation', [DashboardController::class, 'applyBranchReconciliation'])->name('branches.apply-reconciliation');
        Route::post('branches/{branch}/archive-missing-leads', [DashboardController::class, 'archiveMissingBranchLeads'])->name('branches.archive-missing-leads');
        Route::post('branches/{branch}/accept-sheet-coverage', [DashboardController::class, 'acceptSheetCoverage'])->name('branches.accept-sheet-coverage');
        Route::post('branches/{branch}/replace-google-sheet', [DashboardController::class, 'replaceBranchGoogleSheet'])->name('branches.replace-google-sheet');
        Route::delete('branches/{branch}/google-sheet', [DashboardController::class, 'disconnectBranchGoogleSheet'])->name('branches.disconnect-google-sheet');
        Route::delete('branches/{branch}', [DashboardController::class, 'destroyBranch'])->name('branches.destroy');
        Route::post('branches/{branch}/sync-google-sheet', [DashboardController::class, 'syncBranchGoogleSheet'])->name('branches.sync-google-sheet');
        Route::post('branches/{branch}/monthly-sheets', [DashboardController::class, 'storeMonthlySheet'])->name('branches.monthly-sheets.store');
        Route::post('branches/{branch}/monthly-sheets/{source}/sync', [DashboardController::class, 'syncMonthlySheet'])->name('branches.monthly-sheets.sync');
        Route::patch('branches/{branch}/monthly-sheets/{source}', [DashboardController::class, 'replaceMonthlySheet'])->name('branches.monthly-sheets.replace');
        Route::get('accounts', [DashboardController::class, 'accounts'])->name('accounts.index');
        Route::post('accounts', [DashboardController::class, 'storeAccount'])->name('accounts.store');
        Route::post('accounts/names-without-account', [DashboardController::class, 'storeNameWithoutAccount'])->name('accounts.names-without-account.store');
        Route::delete('accounts/names-without-account/{name}', [DashboardController::class, 'destroyNameWithoutAccount'])->name('accounts.names-without-account.destroy');
        Route::patch('accounts/{account}', [DashboardController::class, 'updateAccount'])->name('accounts.update');
        Route::post('accounts/{account}/link-awaiting-leads', [DashboardController::class, 'linkAwaitingLeadsToAccount'])->name('accounts.link-awaiting-leads');
        Route::post('accounts/{account}/reconcile-source-leads', [DashboardController::class, 'reconcileSourceLeadsToAccount'])->name('accounts.reconcile-source-leads');
    });
});

require __DIR__.'/settings.php';
