<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\AdminOrganizationController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\OrganizationRequestController;
use App\Http\Controllers\EducationLevelController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\FeeSettingController;
use App\Http\Controllers\StudentPaymentController;
use App\Http\Controllers\OrganizationSettingController;
use App\Http\Controllers\ExtraFeeTypeController;
use App\Http\Controllers\SequenceSettingController;
use App\Http\Controllers\SequenceController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\StudentPromotionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role === 'super_admin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/etablissement/demande', [OrganizationRequestController::class, 'create'])->name('organization-requests.create');
Route::post('/etablissement/demande', [OrganizationRequestController::class, 'store'])->name('organization-requests.store');
Route::get('/etablissement/demande/success', [OrganizationRequestController::class, 'success'])->name('organization-requests.success');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);

Route::middleware(['auth', 'superadmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminOrganizationController::class, 'dashboard'])->name('dashboard');

    Route::get('/organization-requests', [OrganizationRequestController::class, 'index'])->name('organization-requests.index');
    Route::post('/organization-requests/{organizationRequest}/approve', [OrganizationRequestController::class, 'approve'])->name('organization-requests.approve');
    Route::post('/organization-requests/{organizationRequest}/reject', [OrganizationRequestController::class, 'reject'])->name('organization-requests.reject');

    Route::get('/organizations', [AdminOrganizationController::class, 'index'])->name('organizations.index');
    Route::get('/organizations/create', [AdminOrganizationController::class, 'create'])->name('organizations.create');
    Route::post('/organizations', [AdminOrganizationController::class, 'store'])->name('organizations.store');
    Route::patch('/organizations/{organization}/toggle-block', [AdminOrganizationController::class, 'toggleBlock'])->name('organizations.toggle-block');
    Route::delete('/organizations/{organization}', [AdminOrganizationController::class, 'destroy'])->name('organizations.destroy');

    Route::get('/organizations/{organization}/users', [AdminOrganizationController::class, 'users'])->name('organizations.users');
    Route::get('/organizations/{organization}/users/create', [AdminOrganizationController::class, 'createUser'])->name('organizations.users.create');
    Route::post('/organizations/{organization}/users', [AdminOrganizationController::class, 'storeUser'])->name('organizations.users.store');
    Route::patch('/organizations/{organization}/users/{user}/toggle-block', [AdminOrganizationController::class, 'toggleUserBlock'])->name('organizations.users.toggle-block');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [SubscriptionController::class, 'dashboard'])->name('dashboard');
    Route::get('/plans', [SubscriptionController::class, 'index'])->name('plans.index');
    Route::post('/subscriptions', [SubscriptionController::class, 'subscribe'])->name('subscriptions.store');
});

// Routes Admin Organisation — gestion des niveaux
Route::middleware(['auth', 'orgadmin'])->group(function () {
    Route::get('/niveaux', [EducationLevelController::class, 'index'])->name('levels.index');
    Route::get('/niveaux/creer', [EducationLevelController::class, 'create'])->name('levels.create');
    Route::post('/niveaux', [EducationLevelController::class, 'store'])->name('levels.store');
    Route::get('/niveaux/{level}/editer', [EducationLevelController::class, 'edit'])->name('levels.edit');
    Route::put('/niveaux/{level}', [EducationLevelController::class, 'update'])->name('levels.update');
    Route::delete('/niveaux/{level}', [EducationLevelController::class, 'destroy'])->name('levels.destroy');

    // Matières par niveau
    Route::get('/niveaux/{level}/matieres', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/niveaux/{level}/matieres/ajouter', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/niveaux/{level}/matieres', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('/niveaux/{level}/matieres/{subject}/editer', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::put('/niveaux/{level}/matieres/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/niveaux/{level}/matieres/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

    // Paramètres de l'établissement
    Route::get('/parametres', [OrganizationSettingController::class, 'edit'])->name('org.settings');
    Route::put('/parametres', [OrganizationSettingController::class, 'update'])->name('org.settings.update');
    Route::delete('/parametres/logo', [OrganizationSettingController::class, 'destroyLogo'])->name('org.settings.logo.destroy');

    // Autres frais paramétrables (fournitures, tenue, transport...)
    Route::get('/autres-frais', [ExtraFeeTypeController::class, 'index'])->name('extra-fees.index');
    Route::get('/autres-frais/creer', [ExtraFeeTypeController::class, 'create'])->name('extra-fees.create');
    Route::post('/autres-frais', [ExtraFeeTypeController::class, 'store'])->name('extra-fees.store');
    Route::get('/autres-frais/{extraFee}/editer', [ExtraFeeTypeController::class, 'edit'])->name('extra-fees.edit');
    Route::put('/autres-frais/{extraFee}', [ExtraFeeTypeController::class, 'update'])->name('extra-fees.update');
    Route::delete('/autres-frais/{extraFee}', [ExtraFeeTypeController::class, 'destroy'])->name('extra-fees.destroy');

    // Paramétrage des frais inscription/pension
    Route::get('/frais', [FeeSettingController::class, 'index'])->name('fee-settings.index');
    Route::get('/frais/creer', [FeeSettingController::class, 'create'])->name('fee-settings.create');
    Route::post('/frais', [FeeSettingController::class, 'store'])->name('fee-settings.store');
    Route::get('/frais/{feeSetting}/editer', [FeeSettingController::class, 'edit'])->name('fee-settings.edit');
    Route::put('/frais/{feeSetting}', [FeeSettingController::class, 'update'])->name('fee-settings.update');
    Route::delete('/frais/{feeSetting}', [FeeSettingController::class, 'destroy'])->name('fee-settings.destroy');

    // Paramétrage des séquences (nombre par niveau)
    Route::get('/sequences', [SequenceSettingController::class, 'index'])->name('sequences.index');
    Route::get('/sequences/creer', [SequenceSettingController::class, 'create'])->name('sequences.create');
    Route::post('/sequences', [SequenceSettingController::class, 'store'])->name('sequences.store');
    Route::get('/sequences/{sequenceSetting}/editer', [SequenceSettingController::class, 'edit'])->name('sequences.edit');
    Route::put('/sequences/{sequenceSetting}', [SequenceSettingController::class, 'update'])->name('sequences.update');
    Route::delete('/sequences/{sequenceSetting}', [SequenceSettingController::class, 'destroy'])->name('sequences.destroy');

    // Actions sur une séquence (ouvrir / fermer la période de composition)
    Route::post('/sequences/{sequence}/open', [SequenceController::class, 'open'])->name('sequences.open');
    Route::post('/sequences/{sequence}/close', [SequenceController::class, 'close'])->name('sequences.close');
    Route::patch('/sequences/{sequence}', [SequenceController::class, 'update'])->name('sequences.sequence.update');

    // Saisie des notes (compositions)
    Route::get('/compositions', [GradeController::class, 'index'])->name('grades.index');
    Route::get('/compositions/{sequence}/{classroom}/saisie', [GradeController::class, 'saisie'])->name('grades.saisie');
    Route::post('/compositions/{sequence}/{classroom}/saisie', [GradeController::class, 'store'])->name('grades.store');
    Route::get('/compositions/{sequence}/recap', [GradeController::class, 'recapSequence'])->name('grades.recap');

    // Promotions & Passage de classe
    Route::get('/promotions', [StudentPromotionController::class, 'index'])->name('promotions.index');
    Route::get('/promotions/{setting}/{classroom}', [StudentPromotionController::class, 'classroomResults'])->name('promotions.classroom');
    Route::post('/promotions/{setting}/{classroom}/decisions', [StudentPromotionController::class, 'saveDecisions'])->name('promotions.save');
    Route::post('/promotions/{setting}/{classroom}/transfert', [StudentPromotionController::class, 'transferStudents'])->name('promotions.transfer');
    Route::post('/promotions/{setting}/{classroom}/bouclage', [StudentPromotionController::class, 'bulkTransfer'])->name('promotions.bulk-transfer');

    // Bulletins scolaires — PDF (séquence + trimestriel)
    // ⚠ La route trimestre doit être AVANT les routes avec {sequence} pour éviter un conflit de pattern
    Route::get('/bulletins/trimestre/{setting}/{trimestre}/{classroom}/pdf', [BulletinController::class, 'pdfTrimestre'])->name('bulletins.pdf.trimestre');
    Route::get('/bulletins', [BulletinController::class, 'index'])->name('bulletins.index');
    Route::get('/bulletins/{sequence}/{student}/pdf', [BulletinController::class, 'pdfStudent'])->name('bulletins.pdf.student');
    Route::get('/bulletins/{sequence}/{classroom}/classe/pdf', [BulletinController::class, 'pdfClassroom'])->name('bulletins.pdf.classroom');
});

Route::middleware(['auth', 'organization'])->group(function () {
    Route::get('/classrooms', [ClassroomController::class, 'index'])->name('classrooms.index');
    Route::get('/classrooms/create', [ClassroomController::class, 'create'])->name('classrooms.create');
    Route::post('/classrooms', [ClassroomController::class, 'store'])->name('classrooms.store');
    Route::get('/classrooms/{classroom}', [ClassroomController::class, 'show'])->name('classrooms.show');
    Route::get('/classrooms/{classroom}/edit', [ClassroomController::class, 'edit'])->name('classrooms.edit');
    Route::put('/classrooms/{classroom}', [ClassroomController::class, 'update'])->name('classrooms.update');
    Route::delete('/classrooms/{classroom}', [ClassroomController::class, 'destroy'])->name('classrooms.destroy');

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
    Route::patch('/students/{student}/changer-classe', [StudentController::class, 'moveClassroom'])->name('students.move-classroom');

    // Suivi financier
    Route::get('/paiements', [StudentPaymentController::class, 'dashboard'])->name('payments.dashboard');
    Route::get('/students/{student}/paiements', [StudentPaymentController::class, 'student'])->name('payments.student');
    Route::post('/students/{student}/paiements', [StudentPaymentController::class, 'store'])->name('payments.store');
    Route::delete('/paiements/{payment}', [StudentPaymentController::class, 'destroy'])->name('payments.destroy');
    // Facture PDF élève
    Route::get('/students/{student}/facture-pdf', [StudentPaymentController::class, 'invoicePdf'])->name('payments.invoice.pdf');
});
