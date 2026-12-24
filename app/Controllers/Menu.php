<?php

namespace App\Controllers;

use App\Models\AyarModel;
use App\Models\UrunModel;

class Menu extends BaseController
{
    public function index()
    {
        $ayarModel = new AyarModel();
        $ayar = $ayarModel->first();

        $urunModel = new UrunModel();
        $urunler = $urunModel
            ->select('products.*, categories.name AS kategori_adi')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.is_active', 1)
            ->where('categories.is_active', 1)
            ->orderBy('categories.name')
            ->orderBy('products.name')
            ->findAll();

        $kategoriyeGore = [];

        foreach ($urunler as $urun) {
            $kategoriyeGore[$urun['kategori_adi']][] = $urun;
        }

        return view('menu/index', [
            'ayar'           => $ayar,
            'kategoriyeGore' => $kategoriyeGore,
        ]);
    }
}
