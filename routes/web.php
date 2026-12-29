<?php

use App\Http\Controllers\CampusTrainingController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\StudentRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/trainings', [PageController::class, 'trainings'])->name('trainings');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// Dedicated Program Pages
Route::get('/programs/ai-data-science', [PageController::class, 'aiDataScience'])->name('programs.ai-data-science');
Route::get('/programs/full-stack-development', [PageController::class, 'fullStack'])->name('programs.full-stack');
Route::get('/programs/ai-powered-software-testing', [PageController::class, 'aiTesting'])->name('programs.ai-testing');
Route::get('/programs/ai-powered-devops-cloud', [PageController::class, 'devopsCloud'])->name('programs.devops-cloud');
Route::get('/programs/ai-powered-python-automation', [PageController::class, 'pythonAutomation'])->name('programs.python-automation');
Route::get('/programs/ai-powered-cyber-security', [PageController::class, 'cyberSecurity'])->name('programs.cyber-security');
Route::get('/programs/ai-security-llm-protection', [PageController::class, 'aiSecurity'])->name('programs.ai-security');
Route::get('/programs/other-it-trainings', [PageController::class, 'otherIt'])->name('programs.other-it');

// Campus / College Training Program Pages & Live Project Proposal
Route::get('/campus-training/six-months-live-projects', [CampusTrainingController::class, 'sixMonths'])->name('campus.six-months');
Route::get('/campus-training/ai-enabled-java-full-stack', [CampusTrainingController::class, 'javaFullStack'])->name('campus.java-full-stack');
Route::get('/campus-training/generative-ai-development', [CampusTrainingController::class, 'generativeAi'])->name('campus.generative-ai');
Route::get('/campus-training/ai-software-testing-automation', [CampusTrainingController::class, 'testingAutomation'])->name('campus.testing-automation');
Route::get('/campus-training/python-ai-machine-learning', [CampusTrainingController::class, 'pythonMl'])->name('campus.python-ml');
Route::get('/campus-training/coding-placement-readiness', [CampusTrainingController::class, 'codingPlacement'])->name('campus.coding-placement');
Route::get('/campus-training/faculty-tech-transformation', [CampusTrainingController::class, 'facultyTransformation'])->name('campus.faculty-transformation');
Route::post('/campus-training/proposal', [CampusTrainingController::class, 'storeProposal'])
    ->middleware('throttle:enquiry')
    ->name('campus.proposal.store');

// Career Transformation Program -> Student Registration Form & Signed Records
Route::get('/career-transformation', [StudentRegistrationController::class, 'create'])->name('career.registration');
Route::post('/career-transformation', [StudentRegistrationController::class, 'store'])
    ->middleware('throttle:enquiry')
    ->name('career.registration.store');
Route::get('/career-transformation/record/{registration}/view', [StudentRegistrationController::class, 'show'])
    ->middleware('signed')
    ->name('career.registration.view');
Route::get('/career-transformation/record/{registration}/download', [StudentRegistrationController::class, 'downloadPdf'])
    ->middleware('signed')
    ->name('career.registration.pdf');

// Legal Pages
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/disclaimer', [PageController::class, 'disclaimer'])->name('disclaimer');

// Security Captcha & Public Form Endpoints
Route::get('/captcha/image', [CaptchaController::class, 'image'])
    ->middleware('throttle:captcha')
    ->name('captcha.image');

Route::post('/enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:enquiry')
    ->name('enquiries.store');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:enquiry')
    ->name('contact.store');

Route::post('/consultations', [ConsultationController::class, 'store'])
    ->middleware('throttle:enquiry')
    ->name('consultations.store');
