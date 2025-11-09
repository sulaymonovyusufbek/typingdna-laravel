<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function showResult($result)
    {
        return view('result', ['result' => $result]);
    }

}
