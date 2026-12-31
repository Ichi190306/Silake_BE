<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __invoke(): View
    {
        $rawWhatsapp = (string) Setting::getValue('whatsapp_number', '0812-3456-7890');
        $digits = preg_replace('/\D+/', '', $rawWhatsapp) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        }

        $whatsappUrl = $digits !== '' ? 'https://wa.me/'.$digits : null;

        return view('contact', compact('whatsappUrl'));
    }
}
