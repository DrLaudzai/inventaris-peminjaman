<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    public function download(Request $request)
    {
        $url = urldecode($request->query('url'));

        // nama file unik
        $filename = 'qrcodes/QR-' . time() . '.png';

        // generate QR code PNG
        $qr = QrCode::format('png')->size(300)->generate($url);

        // simpan ke storage/app/public/qrcodes/
        Storage::put('public/' . $filename, $qr);

        // path publik
        $filePath = storage_path('app/public/' . $filename);

        // kembalikan file agar langsung didownload user
        return response()->download($filePath, basename($filename));
    }
}

