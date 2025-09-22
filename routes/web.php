<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\auth\AuthController;
use App\Http\Controllers\PortofolioController;
use App\Http\Controllers\FieldExperienceController;
use App\Http\Controllers\SkillTypeController;
use App\Http\Controllers\TechController;
use App\Http\Controllers\CvController;


Route::get('/', [Home::class, 'index']);
Route::get('/portofolio', [Home::class, 'portofolio']);
Route::get('/contact', [Home::class, 'contact']);


Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // CRUD PORTOFOLIO
    Route::get('/portofolio', [PortofolioController::class, 'index'])->name('portofolio.index');
    Route::post('/portofolio', [PortofolioController::class, 'store'])->name('portofolio.store');
    Route::put('/portofolio/{id}', [PortofolioController::class, 'update'])->name('portofolio.update');
    Route::get('/portofolio/delete/{id}', [PortofolioController::class, 'destroy'])->name('portofolio.delete');
    Route::delete('/image/{id}', [PortofolioController::class, 'destroyImage'])->name('portofolio.image.delete');

    // CRUD FIELD EXPERIENCE
    Route::get('/field-experience', [FieldExperienceController::class, 'index'])->name('field-experience.index');
    Route::post('/field-experience', [FieldExperienceController::class, 'store'])->name('field-experience.store');
    Route::put('/field-experience/{id}', [FieldExperienceController::class, 'update'])->name('field-experience.update');
    Route::get('/field-experience/delete/{id}', [FieldExperienceController::class, 'destroy'])->name('field-experience.delete');

    // CRUD Skill Types
    Route::get('/skill-types', [SkillTypeController::class, 'index'])->name('skilltype.index');
    Route::post('/skill-types', [SkillTypeController::class, 'store'])->name('skilltype.store');
    Route::put('/skill-types/{id}', [SkillTypeController::class, 'update'])->name('skilltype.update');
    Route::get('/skill-types/delete/{id}', [SkillTypeController::class, 'destroy'])->name('skilltype.delete');

    // CRUD Tech
    Route::get('/tech', [TechController::class, 'index'])->name('tech.index');
    Route::post('/tech', [TechController::class, 'store'])->name('tech.store');
    Route::put('/tech/{id}', [TechController::class, 'update'])->name('tech.update');
    Route::get('/tech/delete/{id}', [TechController::class, 'destroy'])->name('tech.delete');

    // CRUD CV
    Route::get('/cv', [CvController::class, 'index'])->name('cv.index');
    Route::post('/cv', [CvController::class, 'store'])->name('cv.store');
    Route::put('/cv/{id}', [CvController::class, 'update'])->name('cv.update');
    Route::get('/cv/delete/{id}', [CvController::class, 'destroy'])->name('cv.delete');
    Route::get('/cv/download/{id}', [CvController::class, 'download'])->name('cv.download');
    Route::get('/cv/preview/{id}', [CvController::class, 'preview'])->name('cv.preview');
    Route::get('/cv/activate/{id}', [CvController::class, 'activate'])->name('cv.activate');



});


Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('auth.login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');



Route::get('/portfolio/field/{id}', [Home::class, 'portfolioByField'])->name('portfolio.byField');

