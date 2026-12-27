<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{HomeController,AppointmentController,HelpdeskController,AdminController};
use App\Http\Middleware\AdminOnly;
Route::get('/',[HomeController::class,'index'])->name('home');
Route::post('/appointments',[AppointmentController::class,'store'])->middleware('throttle:10,1')->name('appointments.store');
Route::post('/helpdesk',[HelpdeskController::class,'store'])->middleware('throttle:10,1')->name('helpdesk.store');
Route::get('/admin/login',[AdminController::class,'login'])->name('admin.login');
Route::post('/admin/login',[AdminController::class,'authenticate'])->middleware('throttle:5,1')->name('admin.authenticate');
Route::middleware([AdminOnly::class])->prefix('admin')->name('admin.')->group(function(){Route::get('/',[AdminController::class,'dashboard'])->name('dashboard');Route::post('/logout',[AdminController::class,'logout'])->name('logout');Route::patch('/appointments/{appointment}',[AdminController::class,'appointmentStatus'])->name('appointments.status');Route::patch('/helpdesk/{helpdeskRequest}',[AdminController::class,'helpdeskStatus'])->name('helpdesk.status');Route::post('/fees',[AdminController::class,'feeStore'])->name('fees.store');Route::delete('/fees/{fee}',[AdminController::class,'feeDelete'])->name('fees.delete');});
