<?php

namespace App\Controllers;

use App\Models\MasaModel;
use App\Models\SiparisModel;

class Masalar extends BaseController
{
    public function index()
    {
        $masaModel = new MasaModel();
        $masalar = $masaModel->where('is_active', 1)->orderBy('name')->findAll();

        $siparisModel = new SiparisModel();
        $acikSiparisler = $siparisModel->select('table_id, status')->where('is_closed', 0)->findAll();

        $doluMasaIdleri = [];
        $mutfaktakiMasaIdleri = [];
        $hazirMasaIdleri = [];

        foreach ($acikSiparisler as $siparis) {
            $doluMasaIdleri[] = $siparis['table_id'];

            if ($siparis['status'] === 'preparing') {
                $mutfaktakiMasaIdleri[] = $siparis['table_id'];
            } else {
                $hazirMasaIdleri[] = $siparis['table_id'];
            }
        }

        return view('masalar/index', [
            'baslik'               => 'Masalar',
            'masalar'              => $masalar,
            'doluMasaIdleri'       => $doluMasaIdleri,
            'mutfaktakiMasaIdleri' => $mutfaktakiMasaIdleri,
            'hazirMasaIdleri'      => $hazirMasaIdleri,
        ]);
    }
}
