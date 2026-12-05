<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Kategoriler extends BaseController
{
    public function index()
    {
        $kategoriModel = new KategoriModel();
        $kategoriler = $kategoriModel
            ->select('categories.*, COUNT(products.id) AS urun_sayisi')
            ->join('products', 'products.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.name')
            ->findAll();

        $aktifKategoriler = [];
        $pasifKategoriler = [];

        foreach ($kategoriler as $kategori) {
            if ($kategori['is_active'] == 1) {
                $aktifKategoriler[] = $kategori;
            } else {
                $pasifKategoriler[] = $kategori;
            }
        }

        return view('kategoriler/index', [
            'baslik'           => 'Kategoriler',
            'aktifKategoriler' => $aktifKategoriler,
            'pasifKategoriler' => $pasifKategoriler,
        ]);
    }

    public function ekle()
    {
        return view('kategoriler/ekle', ['baslik' => 'Kategori Ekle']);
    }

    public function kaydet()
    {
        $kurallar = [
            'name' => [
                'rules'  => 'required|max_length[100]|is_unique[categories.name]',
                'errors' => [
                    'required'   => 'Kategori adı boş bırakılamaz.',
                    'max_length' => 'Kategori adı en fazla 100 karakter olabilir.',
                    'is_unique'  => 'Bu isimde bir kategori zaten var.',
                ],
            ],
        ];

        if (! $this->validate($kurallar)) {
            return redirect()->to('kategoriler/ekle')->withInput()->with('hatalar', $this->validator->getErrors());
        }

        $kategoriModel = new KategoriModel();
        $kategoriModel->insert([
            'name'      => trim((string) $this->request->getPost('name')),
            'is_active' => 1,
        ]);

        return redirect()->to('kategoriler')->with('basari', 'Kategori eklendi.');
    }

    public function duzenle($id)
    {
        $kategori = $this->kategoriyiBul($id);

        return view('kategoriler/duzenle', [
            'baslik'   => 'Kategori Düzenle',
            'kategori' => $kategori,
        ]);
    }

    public function guncelle($id)
    {
        $kategori = $this->kategoriyiBul($id);

        $kurallar = [
            'name' => [
                'rules'  => 'required|max_length[100]|is_unique[categories.name,id,' . $kategori['id'] . ']',
                'errors' => [
                    'required'   => 'Kategori adı boş bırakılamaz.',
                    'max_length' => 'Kategori adı en fazla 100 karakter olabilir.',
                    'is_unique'  => 'Bu isimde başka bir kategori var.',
                ],
            ],
        ];

        if (! $this->validate($kurallar)) {
            return redirect()->to('kategoriler/duzenle/' . $kategori['id'])->withInput()->with('hatalar', $this->validator->getErrors());
        }

        $kategoriModel = new KategoriModel();
        $kategoriModel->update($kategori['id'], [
            'name' => trim((string) $this->request->getPost('name')),
        ]);

        return redirect()->to('kategoriler')->with('basari', 'Kategori kaydedildi.');
    }

    public function durumDegistir($id)
    {
        $kategori = $this->kategoriyiBul($id);

        if ($kategori['is_active'] == 1) {
            $yeniDurum = 0;
            $mesaj = 'Kategori pasif yapıldı. Ürünleri sipariş ekranında görünmeyecek.';
        } else {
            $yeniDurum = 1;
            $mesaj = 'Kategori tekrar aktif yapıldı.';
        }

        $kategoriModel = new KategoriModel();
        $kategoriModel->update($kategori['id'], ['is_active' => $yeniDurum]);

        return redirect()->to('kategoriler')->with('basari', $mesaj);
    }

    private function kategoriyiBul($id)
    {
        $kategoriModel = new KategoriModel();
        $kategori = $kategoriModel->find($id);

        if (! $kategori) {
            throw PageNotFoundException::forPageNotFound('Kategori bulunamadı.');
        }

        return $kategori;
    }
}
