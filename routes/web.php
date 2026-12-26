<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CaseMonitoringController;
use App\Http\Controllers\DetectionRuleController;
use App\Http\Controllers\AuditTrailController;
use App\Http\Controllers\InvestigatorDashboardController;
use App\Http\Controllers\InvestigationCaseController;
use App\Http\Controllers\EvidenceController;
use App\Http\Controllers\IntegrityVerificationController;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\InvestigationReportController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/investigator/dashboard', [InvestigatorDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.dashboard');

    // User Management
Route::get('/user-management', [UserController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('users.index');

Route::get('/user-management/create', [UserController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('users.create');

Route::post('/user-management', [UserController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('users.store');

    // Edit User
Route::get('/user-management/{user}/edit', [UserController::class, 'edit'])
    ->middleware(['auth', 'verified'])
    ->name('users.edit');

// Update User
Route::put('/user-management/{user}', [UserController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('users.update');

// Toggle account status
Route::patch('/user-management/{user}/toggle-status', [UserController::class, 'toggleStatus'])
    ->middleware(['auth', 'verified'])
    ->name('users.toggleStatus');

// Case Monitoring
Route::get('/case-monitoring', [CaseMonitoringController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('cases.index');

Route::get('/case-monitoring/{case}', [CaseMonitoringController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('cases.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/detection-rules', [DetectionRuleController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('detection-rules.index');

Route::patch('/detection-rules/{rule}/toggle-status', [DetectionRuleController::class, 'toggleStatus'])
    ->middleware(['auth', 'verified'])
    ->name('detection-rules.toggleStatus');

Route::get('/detection-rules/create', [DetectionRuleController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('detection-rules.create');

Route::post('/detection-rules', [DetectionRuleController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('detection-rules.store');

Route::get('/detection-rules/{rule}/edit', [DetectionRuleController::class, 'edit'])
    ->middleware(['auth', 'verified'])
    ->name('detection-rules.edit');

Route::put('/detection-rules/{rule}', [DetectionRuleController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('detection-rules.update');


// Audit Trail
Route::get('/audit-trail', [AuditTrailController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('audit-trail.index');

// Investigator Case Creation
Route::get('/investigator/cases/create', [InvestigationCaseController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.create');

Route::post('/investigator/cases', [InvestigationCaseController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.store');

Route::get('/investigator/cases', [InvestigationCaseController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.index');

Route::get('/investigator/cases', [InvestigationCaseController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.index');

Route::get('/investigator/cases/create', [InvestigationCaseController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.create');

Route::post('/investigator/cases', [InvestigationCaseController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.store');

Route::get('/investigator/cases/{case}', [InvestigationCaseController::class, 'show'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.show');

// Edit Investigator Case
Route::get('/investigator/cases/{case}/edit', [InvestigationCaseController::class, 'edit'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.edit');

// Update Investigator Case
Route::put('/investigator/cases/{case}', [InvestigationCaseController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.update');

// Update Investigator Case Status
Route::patch('/investigator/cases/{case}/status', [InvestigationCaseController::class, 'updateStatus'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.cases.updateStatus');

// Investigator Evidence Management
Route::get('/investigator/evidence', [EvidenceController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.evidence.index');

// Upload Digital Evidence
Route::get('/investigator/evidence/cases/{case}/create', [EvidenceController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.evidence.create');

// Store Uploaded Digital Evidence
Route::post('/investigator/evidence/cases/{case}', [EvidenceController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.evidence.store');

Route::get('/investigator/evidence/cases/{case}', [EvidenceController::class, 'showCase'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.evidence.case');

Route::get('/investigator/evidence/{evidence}/metadata', [EvidenceController::class, 'showMetadata'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.evidence.metadata');

// Verify Integrity
Route::get(
    '/investigator/analysis/evidence/{evidence}/verify-integrity',
    [IntegrityVerificationController::class, 'show']
)->middleware(['auth', 'verified'])
    ->name('investigator.analysis.verify-integrity.show');

Route::post(
    '/investigator/analysis/evidence/{evidence}/verify-integrity',
    [IntegrityVerificationController::class, 'verify']
)->middleware(['auth', 'verified'])
    ->name('investigator.analysis.verify-integrity');

// Investigator Analysis
Route::get('/investigator/analysis', [AnalysisController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.analysis.index');

Route::get('/investigator/analysis/cases/{case}', [AnalysisController::class, 'showCase'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.analysis.case');

Route::get(
    '/investigator/analysis/evidence/{evidence}/methods',
    [AnalysisController::class, 'methods']
)->middleware(['auth', 'verified'])
    ->name('investigator.analysis.methods');

Route::post(
    '/investigator/analysis/evidence/{evidence}/rule-based',
    [AnalysisController::class, 'runRuleBased']
)->middleware(['auth', 'verified'])
    ->name('investigator.analysis.rule-based');

Route::get(
    '/investigator/analysis/evidence/{evidence}/rule-based/results',
    [AnalysisController::class, 'showRuleBasedResults']
)->middleware(['auth', 'verified'])
    ->name('investigator.analysis.rule-based.results');

// AI-Based Media Analysis
Route::post(
    '/investigator/analysis/evidence/{evidence}/ai-media',
    [AnalysisController::class, 'runAiMedia']
)->middleware(['auth', 'verified'])
    ->name('investigator.analysis.ai-media');

Route::get(
    '/investigator/analysis/evidence/{evidence}/ai-media/results',
    [AnalysisController::class, 'showAiMediaResults']
)->middleware(['auth', 'verified'])
    ->name('investigator.analysis.ai-media.results');

Route::get(
    '/investigator/analysis/evidence/{evidence}/ai-media/preview',
    [AnalysisController::class, 'showAiMediaPreview']
)->middleware(['auth', 'verified'])
    ->name('investigator.analysis.ai-media.preview');

// Investigator Report Writing
Route::get('/investigator/reports', [InvestigationReportController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.reports.index');

Route::get('/investigator/reports/create/{case}', [InvestigationReportController::class, 'create'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.reports.create');

Route::post('/investigator/reports/{case}', [InvestigationReportController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.reports.store');

Route::get('/investigator/reports/{report}/edit', [InvestigationReportController::class, 'edit'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.reports.edit');

Route::put('/investigator/reports/{report}', [InvestigationReportController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.reports.update');

Route::post('/investigator/reports/{report}/generate',
    [InvestigationReportController::class, 'generate'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.reports.generate');

Route::get('/investigator/reports/{report}/preview',
    [InvestigationReportController::class, 'preview'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.reports.preview');

Route::get('/investigator/reports/{report}/download',
    [InvestigationReportController::class, 'download'])
    ->middleware(['auth', 'verified'])
    ->name('investigator.reports.download');

require __DIR__.'/auth.php';
