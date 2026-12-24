<?php

namespace App\Controllers;

use App\Models\SiparisKalemiModel;
use App\Models\SiparisModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Mutfak extends BaseController
{
    public function index()
    {
        return view('mutfak/index');
    }

    public function siparisler()
    {
        $siparisModel = new SiparisModel();
        $siparisler = $siparisModel
            ->select('orders.*, users.name AS garson_adi')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->where('orders.status', 'preparing')
            ->where('orders.is_closed', 0)
            ->orderBy('orders.id')
            ->findAll();

        $kalemModel = new SiparisKalemiModel();
        $sonuc = [];

        foreach ($siparisler as $siparis) {
            $kalemler = $kalemModel
                ->select('order_items.quantity, order_items.note, order_items.is_cancelled, products.name AS urun_adi')
                ->join('products', 'products.id = order_items.product_id')
                ->where('order_items.order_id', $siparis['id'])
                ->orderBy('order_items.id')
                ->findAll();

            $iptalOlmayan = 0;

            foreach ($kalemler as $kalem) {
                if ($kalem['is_cancelled'] == 0) {
                    $iptalOlmayan++;
                }
            }

            if ($iptalOlmayan === 0) {
                continue;
            }

            $sonuc[] = [
                'id'       => $siparis['id'],
                'masa'     => $siparis['table_name'],
                'garson'   => $siparis['garson_adi'],
                'saat'     => date('H:i', strtotime($siparis['created_at'])),
                'dakika'   => (int) floor((time() - strtotime($siparis['created_at'])) / 60),
                'kalemler' => $kalemler,
            ];
        }

        return $this->response->setJSON($sonuc);
    }

    public function hazir($id)
    {
        $siparisModel = new SiparisModel();
        $siparis = $siparisModel->find($id);

        if (! $siparis) {
            throw PageNotFoundException::forPageNotFound('Sipariş bulunamadı.');
        }

        if ($siparis['status'] === 'preparing') {
            $siparisModel->update($siparis['id'], ['status' => 'ready']);
        }

        return redirect()->to('mutfak')->with('basari', $siparis['table_name'] . ' siparişi hazır.');
    }
}
