<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\SiparisKalemiModel;
use App\Models\UrunModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Urunler extends BaseController
{
    public function index()
    {
        $urunModel = new UrunModel();
        $urunModel
            ->select('products.*, categories.name AS kategori_adi, categories.is_active AS kategori_aktif')
            ->join('categories', 'categories.id = products.category_id')
            ->orderBy('categories.name')
            ->orderBy('products.is_active', 'DESC')
            ->orderBy('products.name');

        $seciliKategori = null;
        $kategoriId = $this->request->getGet('kategori');

        if ($kategoriId) {
            $kategoriModel = new KategoriModel();
            $seciliKategori = $kategoriModel->find($kategoriId);

            if ($seciliKategori) {
                $urunModel->where('products.category_id', $seciliKategori['id']);
            }
        }

        $urunler = $urunModel->findAll();

        $kategoriyeGore = [];

        foreach ($urunler as $urun) {
            $kategoriyeGore[$urun['kategori_adi']][] = $urun;
        }

        return view('urunler/index', [
            'baslik'         => 'Ürünler',
            'kategoriyeGore' => $kategoriyeGore,
            'seciliKategori' => $seciliKategori,
        ]);
    }

    public function ekle()
    {
        $kategoriModel = new KategoriModel();
        $kategoriler = $kategoriModel->where('is_active', 1)->orderBy('name')->findAll();

        return view('urunler/ekle', [
            'baslik'      => 'Ürün Ekle',
            'kategoriler' => $kategoriler,
        ]);
    }

    public function kaydet()
    {
        $veri = $this->formVerisi();

        if (! $this->validateData($veri, $this->kurallar())) {
            return redirect()->to('urunler/ekle')->withInput()->with('hatalar', $this->validator->getErrors());
        }

        $veri['image'] = $this->resmiKaydet();
        $veri['is_active'] = 1;

        $urunModel = new UrunModel();
        $urunModel->insert($veri);

        return redirect()->to('urunler')->with('basari', 'Ürün eklendi.');
    }

    public function duzenle($id)
    {
        $urun = $this->urunuBul($id);

        $kategoriModel = new KategoriModel();
        $kategoriler = $kategoriModel
            ->groupStart()
                ->where('is_active', 1)
                ->orWhere('id', $urun['category_id'])
            ->groupEnd()
            ->orderBy('name')
            ->findAll();

        return view('urunler/duzenle', [
            'baslik'      => 'Ürün Düzenle',
            'urun'        => $urun,
            'kategoriler' => $kategoriler,
        ]);
    }

    public function guncelle($id)
    {
        $urun = $this->urunuBul($id);
        $veri = $this->formVerisi();

        if (! $this->validateData($veri, $this->kurallar())) {
            return redirect()->to('urunler/duzenle/' . $urun['id'])->withInput()->with('hatalar', $this->validator->getErrors());
        }

        $yeniResim = $this->resmiKaydet();

        if ($yeniResim) {
            $this->resmiSil($urun['image']);
            $veri['image'] = $yeniResim;
        } elseif ($this->request->getPost('resmi_kaldir')) {
            $this->resmiSil($urun['image']);
            $veri['image'] = null;
        }

        $urunModel = new UrunModel();
        $urunModel->update($urun['id'], $veri);

        return redirect()->to('urunler')->with('basari', 'Ürün kaydedildi.');
    }

    public function durumDegistir($id)
    {
        $urun = $this->urunuBul($id);

        if ($urun['is_active'] == 1) {
            $yeniDurum = 0;
            $mesaj = 'Ürün pasif yapıldı. Sipariş ekranında görünmeyecek.';
        } else {
            $yeniDurum = 1;
            $mesaj = 'Ürün tekrar aktif yapıldı.';
        }

        $urunModel = new UrunModel();
        $urunModel->update($urun['id'], ['is_active' => $yeniDurum]);

        return redirect()->to('urunler')->with('basari', $mesaj);
    }

    public function sil($id)
    {
        $urun = $this->urunuBul($id);

        $kalemModel = new SiparisKalemiModel();
        $acikSiparisteVar = $kalemModel
            ->join('orders', 'orders.id = order_items.order_id')
            ->where('order_items.product_id', $urun['id'])
            ->where('orders.is_closed', 0)
            ->countAllResults();

        if ($acikSiparisteVar > 0) {
            return redirect()->to('urunler/duzenle/' . $urun['id'])->with('hata', $urun['name'] . ' açık bir hesapta olduğu için silinemez.');
        }

        $this->resmiSil($urun['image']);

        $urunModel = new UrunModel();
        $urunModel->delete($urun['id']);

        return redirect()->to('urunler')->with('basari', $urun['name'] . ' silindi.');
    }

    private function formVerisi()
    {
        return [
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
            'category_id' => $this->request->getPost('category_id'),
            'price'       => str_replace(',', '.', trim((string) $this->request->getPost('price'))),
        ];
    }

    private function kurallar()
    {
        return [
            'name' => [
                'rules'  => 'required|max_length[150]',
                'errors' => [
                    'required'   => 'Ürün adı boş bırakılamaz.',
                    'max_length' => 'Ürün adı en fazla 150 karakter olabilir.',
                ],
            ],
            'description' => [
                'rules'  => 'permit_empty|max_length[500]',
                'errors' => [
                    'max_length' => 'Açıklama en fazla 500 karakter olabilir.',
                ],
            ],
            'category_id' => [
                'rules'  => 'required|is_not_unique[categories.id]',
                'errors' => [
                    'required'      => 'Kategori seçin.',
                    'is_not_unique' => 'Geçersiz kategori.',
                ],
            ],
            'resim' => [
                'rules'  => 'is_image[resim]|max_size[resim,2048]|mime_in[resim,image/jpeg,image/png,image/webp]',
                'errors' => [
                    'is_image' => 'Seçilen dosya bir resim değil.',
                    'max_size' => 'Fotoğraf en fazla 2 MB olabilir.',
                    'mime_in'  => 'Fotoğraf JPG, PNG veya WEBP olmalıdır.',
                ],
            ],
            'price' => [
                'rules'  => 'required|decimal|greater_than[0]|less_than[100000]',
                'errors' => [
                    'required'     => 'Fiyat boş bırakılamaz.',
                    'decimal'      => 'Fiyat sayı olmalıdır (örneğin 45 veya 45,50).',
                    'greater_than' => 'Fiyat 0\'dan büyük olmalıdır.',
                    'less_than'    => 'Fiyat 100.000 ₺\'den küçük olmalıdır.',
                ],
            ],
        ];
    }

    private function resmiKaydet()
    {
        $resim = $this->request->getFile('resim');

        if (! $resim || ! $resim->isValid() || $resim->hasMoved()) {
            return null;
        }

        $dosyaAdi = $resim->getRandomName();
        $resim->move(FCPATH . 'uploads/urunler', $dosyaAdi);

        return $dosyaAdi;
    }

    private function resmiSil($dosyaAdi)
    {
        if ($dosyaAdi && is_file(FCPATH . 'uploads/urunler/' . $dosyaAdi)) {
            unlink(FCPATH . 'uploads/urunler/' . $dosyaAdi);
        }
    }

    private function urunuBul($id)
    {
        $urunModel = new UrunModel();
        $urun = $urunModel->find($id);

        if (! $urun) {
            throw PageNotFoundException::forPageNotFound('Ürün bulunamadı.');
        }

        return $urun;
    }
}
