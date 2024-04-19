<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class CronsController extends Controller
{
    public function sendEmailsJob()
    {
        $exitCode = Artisan::call('queue:work', []);

        return $exitCode;
    }
}
