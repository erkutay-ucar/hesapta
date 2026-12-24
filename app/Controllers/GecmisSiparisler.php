<?php

namespace App\Controllers;

use App\Models\OdemeModel;
use App\Models\SiparisKalemiModel;
use App\Models\SiparisModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use DateTime;

class GecmisSiparisler extends BaseController
{
    public function index()
    {
        $tarih = (string) $this->request->getGet('tarih');
        $gun = DateTime::createFromFormat('Y-m-d', $tarih);

        if (! $gun || $gun->format('Y-m-d') !== $tarih) {
            $tarih = date('Y-m-d');
        }

        $odemeModel = new OdemeModel();
        $odemeler = $odemeModel
            ->select('payments.*, users.name AS alan_kisi')
            ->join('users', 'users.id = payments.user_id', 'left')
            ->where('payments.created_at >=', $tarih . ' 00:00:00')
            ->where('payments.created_at <=', $tarih . ' 23:59:59')
            ->orderBy('payments.id')
            ->findAll();

        $toplamlar = ['toplam' => 0, 'cash' => 0, 'card' => 0];

        foreach ($odemeler as $odeme) {
            $toplamlar['toplam'] += $odeme['amount'];
            $toplamlar[$odeme['method']] += $odeme['amount'];
        }

        return view('gecmis/index', [
            'baslik'    => 'Geçmiş Siparişler',
            'tarih'     => $tarih,
            'onceki'    => date('Y-m-d', strtotime($tarih . ' -1 day')),
            'sonraki'   => date('Y-m-d', strtotime($tarih . ' +1 day')),
            'odemeler'  => $odemeler,
            'toplamlar' => $toplamlar,
        ]);
    }

    public function detay($id)
    {
        $odemeModel = new OdemeModel();
        $odeme = $odemeModel
            ->select('payments.*, users.name AS alan_kisi')
            ->join('users', 'users.id = payments.user_id', 'left')
            ->where('payments.id', $id)
            ->first();

        if (! $odeme) {
            throw PageNotFoundException::forPageNotFound('Ödeme bulunamadı.');
        }

        $siparisModel = new SiparisModel();
        $hesapAcik = false;

        if ($odeme['table_id'] === null) {
            $siparisler = $siparisModel->where('payment_id', $odeme['id'])->findAll();
            $hesabinOdemeleri = [$odeme];
        } else {
            $kapanis = $siparisModel->selectMin('payment_id')->where('table_id', $odeme['table_id'])->where('payment_id >=', $odeme['id'])->first();
            $kapanisId = $kapanis['payment_id'] ?? null;

            if ($kapanisId) {
                $siparisler = $siparisModel->where('payment_id', $kapanisId)->findAll();

                $oncekiKapanis = $siparisModel->selectMax('payment_id')->where('table_id', $odeme['table_id'])->where('payment_id <', $kapanisId)->first();
                $baslangicId = $oncekiKapanis['payment_id'] ?? 0;

                $hesabinOdemeleri = $odemeModel
                    ->select('payments.*, users.name AS alan_kisi')
                    ->join('users', 'users.id = payments.user_id', 'left')
                    ->where('payments.table_id', $odeme['table_id'])
                    ->where('payments.id >', $baslangicId)
                    ->where('payments.id <=', $kapanisId)
                    ->orderBy('payments.id')
                    ->findAll();
            } else {
                $hesapAcik = true;
                $siparisler = $siparisModel->where('table_id', $odeme['table_id'])->where('is_closed', 0)->findAll();

                $hesabinOdemeleri = $odemeModel
                    ->select('payments.*, users.name AS alan_kisi')
                    ->join('users', 'users.id = payments.user_id', 'left')
                    ->where('payments.table_id', $odeme['table_id'])
                    ->where('payments.bill_closed', 0)
                    ->orderBy('payments.id')
                    ->findAll();
            }
        }

        $kalemler = [];
        $toplam = 0;

        if (! empty($siparisler)) {
            $kalemModel = new SiparisKalemiModel();
            $kalemler = $kalemModel
                ->select('order_items.*, products.name AS product_name, users.name AS garson_adi')
                ->join('products', 'products.id = order_items.product_id')
                ->join('orders', 'orders.id = order_items.order_id')
                ->join('users', 'users.id = orders.user_id', 'left')
                ->whereIn('order_items.order_id', array_column($siparisler, 'id'))
                ->orderBy('order_items.id')
                ->findAll();

            foreach ($kalemler as $kalem) {
                if ($kalem['is_cancelled'] == 0) {
                    $toplam += $kalem['quantity'] * $kalem['unit_price'];
                }
            }
        }

        return view('gecmis/detay', [
            'baslik'           => 'Ödeme Detayı',
            'odeme'            => $odeme,
            'kalemler'         => $kalemler,
            'toplam'           => $toplam,
            'hesabinOdemeleri' => $hesabinOdemeleri,
            'hesapAcik'        => $hesapAcik,
        ]);
    }
}
