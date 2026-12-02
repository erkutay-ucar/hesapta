<?php

namespace App\Controllers;

use App\Models\MasaModel;
use App\Models\OdemeModel;
use App\Models\SiparisKalemiModel;
use App\Models\SiparisModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Hesap extends BaseController
{
    public function index($id)
    {
        $masa = $this->masayiBul($id);
        $kalemler = $this->acikKalemleriGetir($masa['id']);

        if (empty($kalemler)) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', 'Bu masada açık hesap yok.');
        }

        return view('hesap/index', [
            'baslik'      => $masa['name'] . ' - Hesap',
            'masa'        => $masa,
            'kalemler'    => $kalemler,
            'toplamTutar' => $this->toplamiHesapla($kalemler),
        ]);
    }

    public function odemeAl($id)
    {
        $masa = $this->masayiBul($id);

        $kurallar = [
            'method' => [
                'rules'  => 'required|in_list[cash,card]',
                'errors' => [
                    'required' => 'Ödeme yöntemini seçin.',
                    'in_list'  => 'Geçersiz ödeme yöntemi.',
                ],
            ],
        ];

        if (! $this->validate($kurallar)) {
            return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('hatalar', $this->validator->getErrors());
        }

        $siparisModel = new SiparisModel();
        $acikSiparisler = $siparisModel->where('table_id', $masa['id'])->where('is_closed', 0)->findAll();

        if (empty($acikSiparisler)) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', 'Bu masada açık hesap yok.');
        }

        $siparisIdleri = array_column($acikSiparisler, 'id');
        $kalemler = $this->acikKalemleriGetir($masa['id']);
        $toplamTutar = $this->toplamiHesapla($kalemler);
        $yontem = $this->request->getPost('method');

        $db = \Config\Database::connect();
        $db->transStart();

        $odemeModel = new OdemeModel();
        $odemeId = $odemeModel->insert([
            'table_name' => $masa['name'],
            'user_id'    => session('kullanici_id'),
            'amount'     => $toplamTutar,
            'method'     => $yontem,
        ]);

        $siparisModel->whereIn('id', $siparisIdleri)->set([
            'is_closed'  => 1,
            'payment_id' => $odemeId,
        ])->update();

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('hata', 'Ödeme kaydedilemedi. Tekrar deneyin.');
        }

        return redirect()->to('masalar')->with('basari', $masa['name'] . ': ' . para($toplamTutar) . ' ' . odeme_yontemi_adi($yontem) . ' ile ödendi. Masa boşaldı.');
    }

    private function masayiBul($id)
    {
        $masaModel = new MasaModel();
        $masa = $masaModel->where('is_active', 1)->find($id);

        if (! $masa) {
            throw PageNotFoundException::forPageNotFound('Masa bulunamadı.');
        }

        return $masa;
    }

    private function acikKalemleriGetir($masaId)
    {
        $kalemModel = new SiparisKalemiModel();

        return $kalemModel
            ->select('order_items.*, products.name AS product_name')
            ->join('orders', 'orders.id = order_items.order_id')
            ->join('products', 'products.id = order_items.product_id')
            ->where('orders.table_id', $masaId)
            ->where('orders.is_closed', 0)
            ->orderBy('order_items.id')
            ->findAll();
    }

    private function toplamiHesapla($kalemler)
    {
        $toplamTutar = 0;

        foreach ($kalemler as $kalem) {
            if ($kalem['is_cancelled'] == 0) {
                $toplamTutar += $kalem['quantity'] * $kalem['unit_price'];
            }
        }

        return $toplamTutar;
    }
}
