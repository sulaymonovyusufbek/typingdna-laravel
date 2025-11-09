<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'clientId' => app('App\Services\TypingDNA')->getDataAttributes()['clientId'],
        'applicationId' => app('App\Services\TypingDNA')->getDataAttributes()['applicationId'],
        'payload' => app('App\Services\TypingDNA')->getDataAttributes()['payload']
    ]);
});

Route::get('/result', function (Request $request) {
    $otp = $request->input('otp');
    return view('result', ['result' => app('App\Services\TypingDNA')->getResult($otp)]);
});
