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

    public function iptal($masaId, $kalemId)
    {
        $masa = $this->masayiBul($masaId);

        $kalemModel = new SiparisKalemiModel();
        $kalem = $kalemModel
            ->select('order_items.*, products.name AS product_name')
            ->join('orders', 'orders.id = order_items.order_id')
            ->join('products', 'products.id = order_items.product_id')
            ->where('order_items.id', $kalemId)
            ->where('orders.table_id', $masa['id'])
            ->where('orders.is_closed', 0)
            ->first();

        if (! $kalem) {
            throw PageNotFoundException::forPageNotFound('Sipariş kalemi bulunamadı.');
        }

        if ($kalem['is_cancelled'] == 1) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', $kalem['product_name'] . ' zaten iptal edilmiş.');
        }

        if ($kalem['paid_quantity'] > 0) {
            return redirect()->to('masa/' . $masa['id'])->with('hata', $kalem['product_name'] . ' için ödeme alındığı için iptal edilemez.');
        }

        $kalemModel->update($kalem['id'], ['is_cancelled' => 1]);

        $mesaj = $kalem['quantity'] . ' x ' . $kalem['product_name'] . ' iptal edildi.';

        if ($this->hesapBittiyseKapat($masa['id'])) {
            return redirect()->to('masalar')->with('basari', $masa['name'] . ': ' . $mesaj . ' Ödenecek ürün kalmadı, masa boşaldı.');
        }

        return redirect()->to('masa/' . $masa['id'])->with('basari', $mesaj);
    }

    public function aktif()
    {
        $siparisModel = new SiparisModel();
        $siparisler = $siparisModel
            ->select('orders.*, users.name AS garson_adi')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.is_closed', 0)
            ->orderBy('orders.table_name')
            ->orderBy('orders.id')
            ->findAll();

        $kalemModel = new SiparisKalemiModel();
        $masalar = [];

        foreach ($siparisler as $siparis) {
            $masaId = $siparis['table_id'];

            if (! isset($masalar[$masaId])) {
                $masalar[$masaId] = [
                    'id'             => $masaId,
                    'name'           => $siparis['table_name'],
                    'acilis'         => $siparis['created_at'],
                    'toplam'         => 0,
                    'hazirlaniyor'   => 0,
                    'kalemler'       => [],
                ];
            }

            if ($siparis['status'] === 'preparing') {
                $masalar[$masaId]['hazirlaniyor']++;
            }

            $kalemler = $kalemModel
                ->select('order_items.*, products.name AS product_name')
                ->join('products', 'products.id = order_items.product_id')
                ->where('order_items.order_id', $siparis['id'])
                ->findAll();

            foreach ($kalemler as $kalem) {
                if ($kalem['is_cancelled'] == 0) {
                    $masalar[$masaId]['toplam'] += $kalem['quantity'] * $kalem['unit_price'];
                }

                $kalem['garson_adi'] = $siparis['garson_adi'];
                $masalar[$masaId]['kalemler'][] = $kalem;
            }
        }

        return view('siparisler/aktif', [
            'baslik'  => 'Aktif Siparişler',
            'masalar' => $masalar,
        ]);
    }

    private function hesapBittiyseKapat($masaId)
    {
        $siparisModel = new SiparisModel();
        $acikSiparisler = $siparisModel->where('table_id', $masaId)->where('is_closed', 0)->findAll();

        if (empty($acikSiparisler)) {
            return false;
        }

        $siparisIdleri = array_column($acikSiparisler, 'id');

        $kalemModel = new SiparisKalemiModel();
        $kalemler = $kalemModel->whereIn('order_id', $siparisIdleri)->where('is_cancelled', 0)->findAll();

        $toplam = 0;

        foreach ($kalemler as $kalem) {
            $toplam += $kalem['quantity'] * $kalem['unit_price'];
        }

        $odemeModel = new OdemeModel();
        $odenen = $odemeModel->selectSum('amount')->where('table_id', $masaId)->where('bill_closed', 0)->first();

        if (round($toplam - (float) ($odenen['amount'] ?? 0), 2) > 0) {
            return false;
        }

        $sonOdeme = $odemeModel->where('table_id', $masaId)->where('bill_closed', 0)->orderBy('id', 'DESC')->first();

        $siparisModel->whereIn('id', $siparisIdleri)->set([
            'is_closed'  => 1,
            'payment_id' => $sonOdeme['id'] ?? null,
        ])->update();

        $odemeModel->where('table_id', $masaId)->where('bill_closed', 0)->set(['bill_closed' => 1])->update();

        return true;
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
