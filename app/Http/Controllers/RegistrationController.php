<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __invoke(): View
    {
        $googleFormUrl = trim((string) Setting::getValue('google_form_url', ''));

        return view('registration', compact('googleFormUrl'));
    }
}
