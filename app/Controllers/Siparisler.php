<?php

namespace App\Controllers;

use App\Models\MasaModel;
use App\Models\OdemeModel;
use App\Models\SiparisKalemiModel;
use App\Models\SiparisModel;
use App\Models\UrunModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Siparisler extends BaseController
{
    public function masa($id)
    {
        $masa = $this->masayiBul($id);

        $siparisModel = new SiparisModel();
        $siparisler = $siparisModel->where('table_id', $masa['id'])->where('is_closed', 0)->orderBy('id')->findAll();

        $kalemModel = new SiparisKalemiModel();
        $toplamTutar = 0;

        foreach ($siparisler as $sira => $siparis) {
            $kalemler = $kalemModel
                ->select('order_items.*, products.name AS product_name')
                ->join('products', 'products.id = order_items.product_id')
                ->where('order_items.order_id', $siparis['id'])
                ->orderBy('order_items.id')
                ->findAll();

            foreach ($kalemler as $kalem) {
                if ($kalem['is_cancelled'] == 0) {
                    $toplamTutar += $kalem['quantity'] * $kalem['unit_price'];
                }
            }

            $siparisler[$sira]['kalemler'] = $kalemler;
        }

        $odemeModel = new OdemeModel();
        $odenen = $odemeModel->selectSum('amount')->where('table_id', $masa['id'])->where('bill_closed', 0)->first();
        $odenenTutar = (float) ($odenen['amount'] ?? 0);

        $urunModel = new UrunModel();
        $urunler = $urunModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.is_active', 1)
            ->where('categories.is_active', 1)
            ->orderBy('categories.name')
            ->orderBy('products.name')
            ->findAll();

        return view('siparisler/masa', [
            'baslik'      => $masa['name'],
            'masa'        => $masa,
            'siparisler'  => $siparisler,
            'toplamTutar' => $toplamTutar,
            'odenenTutar' => $odenenTutar,
            'urunler'     => $urunler,
        ]);
    }

    public function kaydet($id)
    {
        $masa = $this->masayiBul($id);

        $adetler = $this->request->getPost('adet') ?? [];
        $notlar = $this->request->getPost('not') ?? [];

        $secilenler = [];

        foreach ($adetler as $urunId => $adet) {
            $adet = (int) $adet;

            if ($adet < 0 || $adet > 99) {
                return redirect()->to('masa/' . $masa['id'])->with('hata', 'Adet 0 ile 99 arasında olmalıdır.');
            }

            if ($adet > 0) {
                $secilenler[(int) $urunId] = $adet;
            }
        }

        if (empty($secilenler)) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', 'Sipariş için en az bir ürün seçin.');
        }

        $urunModel = new UrunModel();
        $urunler = $urunModel->whereIn('id', array_keys($secilenler))->where('is_active', 1)->findAll();

        if (count($urunler) !== count($secilenler)) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', 'Seçilen ürünlerden biri artık satışta değil. Sayfayı yenileyip tekrar deneyin.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $siparisModel = new SiparisModel();
        $siparisId = $siparisModel->insert([
            'table_id'   => $masa['id'],
            'table_name' => $masa['name'],
            'user_id'    => session('kullanici_id'),
            'status'     => 'preparing',
            'is_closed'  => 0,
        ]);

        $kalemModel = new SiparisKalemiModel();

        foreach ($urunler as $urun) {
            $not = trim((string) ($notlar[$urun['id']] ?? ''));

            $kalemModel->insert([
                'order_id'     => $siparisId,
                'product_id'   => $urun['id'],
                'quantity'     => $secilenler[$urun['id']],
                'unit_price'   => $urun['price'],
                'note'         => $not === '' ? null : mb_substr($not, 0, 255),
                'is_cancelled' => 0,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', 'Sipariş kaydedilemedi. Tekrar deneyin.');
        }

        return redirect()->to('masa/' . $masa['id'])->with('basari', 'Sipariş mutfağa gönderildi.');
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
}
