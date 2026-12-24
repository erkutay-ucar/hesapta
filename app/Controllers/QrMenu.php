<?php

namespace App\Controllers;

use chillerlan\QRCode\Output\QROutputInterface;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class QrMenu extends BaseController
{
    public function index()
    {
        $adres = site_url('menu');

        return view('qr_menu/index', [
            'baslik'    => 'QR Menü',
            'adres'     => $adres,
            'qrResmi'   => 'data:image/png;base64,' . base64_encode($this->qrOlustur($adres)),
            'yerelAdres' => str_contains($adres, 'localhost') || str_contains($adres, '127.0.0.1'),
        ]);
    }

    public function indir()
    {
        return $this->response->download('hesapta-qr-menu.png', $this->qrOlustur(site_url('menu')));
    }

    private function qrOlustur($adres)
    {
        $secenekler = new QROptions([
            'outputType'   => QROutputInterface::GDIMAGE_PNG,
            'outputBase64' => false,
            'scale'        => 12,
        ]);

        $qrKod = new QRCode($secenekler);

        return $qrKod->render($adres);
    }
}
