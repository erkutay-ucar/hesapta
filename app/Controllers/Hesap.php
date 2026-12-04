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

        $odemeModel = new OdemeModel();
        $odemeler = $odemeModel->where('table_id', $masa['id'])->where('bill_closed', 0)->orderBy('id')->findAll();

        $toplamTutar = $this->toplamiHesapla($kalemler);
        $odenenTutar = $this->odenenTutar($masa['id']);

        return view('hesap/index', [
            'baslik'      => $masa['name'] . ' - Hesap',
            'masa'        => $masa,
            'kalemler'    => $kalemler,
            'odemeler'    => $odemeler,
            'toplamTutar' => $toplamTutar,
            'odenenTutar' => $odenenTutar,
            'kalanTutar'  => round($toplamTutar - $odenenTutar, 2),
        ]);
    }

    public function kalaniOde($id)
    {
        $masa = $this->masayiBul($id);

        if (! $this->validate($this->yontemKurali())) {
            return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('hatalar', $this->validator->getErrors());
        }

        $kalemler = $this->acikKalemleriGetir($masa['id']);

        if (empty($kalemler)) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', 'Bu masada açık hesap yok.');
        }

        $kalanTutar = round($this->toplamiHesapla($kalemler) - $this->odenenTutar($masa['id']), 2);
        $yontem = $this->request->getPost('method');

        return $this->odemeyiKaydet($masa, $kalanTutar, $yontem, []);
    }

    public function urunleriOde($id)
    {
        $masa = $this->masayiBul($id);

        if (! $this->validate($this->yontemKurali())) {
            return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('hatalar', $this->validator->getErrors());
        }

        $kalemler = $this->acikKalemleriGetir($masa['id']);

        if (empty($kalemler)) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', 'Bu masada açık hesap yok.');
        }

        $secilenler = $this->request->getPost('odenecek') ?? [];
        $odenecekAdetler = [];
        $tutar = 0;

        foreach ($kalemler as $kalem) {
            $adet = (int) ($secilenler[$kalem['id']] ?? 0);

            if ($adet === 0) {
                continue;
            }

            $odenmemis = $kalem['quantity'] - $kalem['paid_quantity'];

            if ($kalem['is_cancelled'] == 1 || $adet < 0 || $adet > $odenmemis) {
                return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('hata', $kalem['product_name'] . ' için en fazla ' . $odenmemis . ' adet seçilebilir.');
            }

            $odenecekAdetler[$kalem['id']] = $kalem['paid_quantity'] + $adet;
            $tutar += $adet * $kalem['unit_price'];
        }

        $tutar = round($tutar, 2);

        if ($tutar <= 0) {
            return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('hata', 'Ödenecek en az bir ürün seçin.');
        }

        $kalanTutar = round($this->toplamiHesapla($kalemler) - $this->odenenTutar($masa['id']), 2);

        if ($tutar > $kalanTutar) {
            return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('hata', 'Seçilen ürünlerin tutarı (' . para($tutar) . ') kalan tutardan (' . para($kalanTutar) . ') fazla.');
        }

        return $this->odemeyiKaydet($masa, $tutar, $this->request->getPost('method'), $odenecekAdetler);
    }

    public function payiOde($id)
    {
        $masa = $this->masayiBul($id);

        $kurallar = $this->yontemKurali();
        $kurallar['kisi'] = [
            'rules'  => 'required|is_natural_no_zero|less_than_equal_to[20]',
            'errors' => [
                'required'           => 'Kişi sayısını girin.',
                'is_natural_no_zero' => 'Kişi sayısı 1 veya daha fazla olmalıdır.',
                'less_than_equal_to' => 'Kişi sayısı en fazla 20 olabilir.',
            ],
        ];

        if (! $this->validate($kurallar)) {
            return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('hatalar', $this->validator->getErrors());
        }

        $kalemler = $this->acikKalemleriGetir($masa['id']);

        if (empty($kalemler)) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', 'Bu masada açık hesap yok.');
        }

        $kalanTutar = round($this->toplamiHesapla($kalemler) - $this->odenenTutar($masa['id']), 2);
        $kisi = (int) $this->request->getPost('kisi');

        if ($kisi === 1) {
            $pay = $kalanTutar;
        } else {
            $pay = round($kalanTutar / $kisi, 2);
        }

        return $this->odemeyiKaydet($masa, $pay, $this->request->getPost('method'), []);
    }

    private function odemeyiKaydet($masa, $tutar, $yontem, $odenecekAdetler)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $odemeModel = new OdemeModel();
        $odemeId = $odemeModel->insert([
            'table_id'    => $masa['id'],
            'table_name'  => $masa['name'],
            'user_id'     => session('kullanici_id'),
            'amount'      => $tutar,
            'method'      => $yontem,
            'bill_closed' => 0,
        ]);

        $kalemModel = new SiparisKalemiModel();

        foreach ($odenecekAdetler as $kalemId => $odenenAdet) {
            $kalemModel->update($kalemId, ['paid_quantity' => $odenenAdet]);
        }

        $kalemler = $this->acikKalemleriGetir($masa['id']);
        $kalanTutar = round($this->toplamiHesapla($kalemler) - $this->odenenTutar($masa['id']), 2);
        $hesapKapandi = $kalanTutar <= 0;

        if ($hesapKapandi) {
            $siparisModel = new SiparisModel();
            $acikSiparisler = $siparisModel->where('table_id', $masa['id'])->where('is_closed', 0)->findAll();
            $siparisIdleri = array_column($acikSiparisler, 'id');

            $db->table('order_items')->whereIn('order_id', $siparisIdleri)->set('paid_quantity', 'quantity', false)->update();

            $siparisModel->whereIn('id', $siparisIdleri)->set([
                'is_closed'  => 1,
                'payment_id' => $odemeId,
            ])->update();

            $odemeModel->where('table_id', $masa['id'])->where('bill_closed', 0)->set(['bill_closed' => 1])->update();
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('hata', 'Ödeme kaydedilemedi. Tekrar deneyin.');
        }

        $mesaj = para($tutar) . ' ' . odeme_yontemi_adi($yontem) . ' ile alındı.';

        if ($hesapKapandi) {
            return redirect()->to('masalar')->with('basari', $masa['name'] . ': ' . $mesaj . ' Hesap kapandı, masa boşaldı.');
        }

        return redirect()->to('masa/' . $masa['id'] . '/hesap')->with('basari', $mesaj . ' Kalan: ' . para($kalanTutar));
    }

    private function yontemKurali()
    {
        return [
            'method' => [
                'rules'  => 'required|in_list[cash,card]',
                'errors' => [
                    'required' => 'Ödeme yöntemini seçin.',
                    'in_list'  => 'Geçersiz ödeme yöntemi.',
                ],
            ],
        ];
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

        return round($toplamTutar, 2);
    }

    private function odenenTutar($masaId)
    {
        $odemeModel = new OdemeModel();
        $sonuc = $odemeModel->selectSum('amount')->where('table_id', $masaId)->where('bill_closed', 0)->first();

        return round((float) ($sonuc['amount'] ?? 0), 2);
    }
}
