<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Services\TypingDNA;

Route::get('/', function () {
    $service = new TypingDNA();
    $data = $service->getDataAttributes();

    return view('welcome', [
        'clientId' => $data['clientId'],
        'applicationId' => $data['applicationId'],
        'payload' => $data['payload']
    ]);
});

Route::get('/result', function (Request $request) {
    $otp = $request->input('otp');
    $service = new TypingDNA();
    $result = $service->getResult($otp);

    return view('result', ['result' => $result]);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
