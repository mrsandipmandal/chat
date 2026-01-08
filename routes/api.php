<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::post('/login', [ApiController::class,'login']);
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route::get('/service-list-data', [ApiController::class, 'service_list_data']);

Route::get('/getBlock', [ApiController::class,'get_block']);
Route::get('/getGp', [ApiController::class,'get_gp']);
Route::get('/getProjectBlock', [ApiController::class,'get_project_block']);
Route::get('/getMouza', [ApiController::class,'get_mouza']);
Route::get('/getMouza1', [ApiController::class,'get_mouza1']);
Route::get('/getMouzaSet', [ApiController::class,'get_mouza_set']);
Route::get('/getMouzaproj', [ApiController::class,'get_mouza_project_wise']);
Route::get('/getval', [ApiController::class,'get_val']);
Route::get('/getRemainingData', [ApiController::class,'get_remaining_data']);
Route::get('/getAdvocateData', [ApiController::class,'get_advocate']);

Route::get('/getPlot', [ApiController::class,'get_plot']);
Route::get('/getvalbeni', [ApiController::class,'get_val_beni']);
Route::get('/ntrVal', [ApiController::class,'ntr_val']);

Route::get('/getBank', [ApiController::class,'get_bank']);
Route::get('/spot-edits', [ApiController::class,'spot_edits']);
Route::get('/payment-update/{sl}', [ApiController::class,'payment_updates']);
Route::get('/beneficiary-date-assign', [ApiController::class,'beneficiary_date_assign']);
Route::get('/beneficiary-date-assign-for_handover', [ApiController::class,'beneficiary_date_assign_for_handover']);
Route::get('/advocate-payments/{blno}', [ApiController::class,'advocate_payments']);

/* Dashboard Data */
Route::get('/dash-filter', [ApiController::class,'dashboard_filter']);


// Route::middleware('auth:sanctum')->group(function () {
//     Route::post('/dashboard', [ApiController::class,'dashboard']);
//     Route::post('/logoff', [ApiController::class,'logoff']);
//     /* Tax Collecter */
//     Route::get('/vehicle-check', [ApiController::class,'check_vehicle']);
// });
