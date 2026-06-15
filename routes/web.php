<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultationController;
use App\Models\Consultation;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/consultation', [ConsultationController::class, 'store']);

Route::get('/admin', function () {

    $data = Consultation::latest()->get();

    return view('admin', compact('data'));

});