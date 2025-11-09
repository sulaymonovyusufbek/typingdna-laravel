<?php
namespace App\Services;

class TypingDNA
{
    public function getDataAttributes()
    {
        $typingDNAVerifyClient = new TypingDNAVerifyClient(
            env('TYPINGDNA_CLIENTID'),
            env('TYPINGDNA_APPID'),
            env('TYPINGDNA_SECRET')
        );

        $typingDNADataAttributes = $typingDNAVerifyClient->getDataAttributes([
            "email" => env('TYPINGDNA_EMAIL'),
            "language" => "EN",
            "flow" => "STANDARD",
        ]);

        return $typingDNADataAttributes;
    }

    public function getResult($otp)
    {
        $typingDNAVerifyClient = new TypingDNAVerifyClient(
            env('TYPINGDNA_CLIENTID'),
            env('TYPINGDNA_APPID'),
            env('TYPINGDNA_SECRET')
        );

        $response = $typingDNAVerifyClient->validateOTP([
            'email' => env('TYPINGDNA_EMAIL'),
        ], $otp);

        if ($response['success'] == 1)
            return "✅ Authentication Successful";
        else
            return "❌ Authentication Failed";
    }
}
