<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    public function indexQR()
    {
      return view('qrcode');
    }
}
