<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,LearningSessionController,ExamController,IntegrationController};
Route::middleware(\App\Http\Middleware\SecurityHeaders::class)->group(function(){
Route::get('/',fn()=>view('rpg'))->name('home');
Route::get('/reset-password/{token}',fn()=>view('rpg'))->middleware('guest')->name('password.reset');
Route::post('/auth/forgot-password',[\App\Http\Controllers\AccountController::class,'forgot'])->middleware(['guest','throttle:5,1']);
Route::post('/auth/reset-password',[\App\Http\Controllers\AccountController::class,'reset'])->middleware(['guest','throttle:5,1']);
Route::middleware(['auth','throttle:10,1'])->group(function(){
 Route::post('/account/name',[\App\Http\Controllers\AccountController::class,'name'])->block(10,10);
 Route::post('/account/password',[\App\Http\Controllers\AccountController::class,'password'])->block(10,10);
 Route::post('/account/sus',[\App\Http\Controllers\AccountController::class,'sus'])->block(10,10);
});
Route::get('/auth/csrf',fn()=>response()->json(['csrf_token'=>csrf_token()])->header('Cache-Control','no-store'));
Route::prefix('auth')->group(function(){Route::middleware('guest')->group(function(){Route::post('/register',[AuthController::class,'register'])->middleware('throttle:5,1')->name('register');Route::post('/login',[AuthController::class,'login'])->middleware('throttle:5,1')->name('login.submit');});Route::middleware('auth')->group(function(){Route::get('/me',[AuthController::class,'me'])->name('auth.me');Route::post('/logout',[AuthController::class,'logout'])->block(10,10)->name('logout');});});
Route::prefix('learning')->middleware(['auth','throttle:180,1', \App\Http\Middleware\SecureLearning::class, \App\Http\Middleware\SyncGamification::class])->group(function(){
 Route::post('/character',[\App\Http\Controllers\CharacterController::class,'save'])->block(10,10)->name('learning.character');
 Route::get('/topics',[LearningSessionController::class,'topics'])->name('learning.topics');
 Route::post('/start',[IntegrationController::class,'startLearning'])->block(10,10)->name('learning.start');
 Route::post('/review/start',[IntegrationController::class,'startReview'])->block(10,10)->name('learning.review.start');
 Route::get('/review/summary',[LearningSessionController::class,'reviewSummary'])->name('learning.review.summary');
 Route::get('/current',[LearningSessionController::class,'current'])->block(10,10)->name('learning.current');
 foreach(['answer','retry','next'] as $action) Route::post('/'.$action,[LearningSessionController::class,$action])->block(10,10)->name('learning.'.$action);
 Route::get('/progress',[IntegrationController::class,'progress'])->block(10,10)->name('learning.progress');
 Route::get('/status',[IntegrationController::class,'status'])->block(10,10)->name('learning.status');
 Route::post('/skills',[IntegrationController::class,'skills'])->block(10,10)->name('learning.skills');
 Route::post('/cancel',[IntegrationController::class,'cancel'])->block(10,10)->name('learning.cancel');
 Route::prefix('exam')->group(function(){Route::get('/current',[ExamController::class,'current'])->block(10,10)->name('learning.exam.current');foreach(['start','answer','flag','submit'] as $action) Route::post('/'.$action,[ExamController::class,$action])->block(10,10)->name('learning.exam.'.$action);});
});

});
