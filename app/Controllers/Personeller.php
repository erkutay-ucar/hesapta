<?php

namespace App\Controllers;

use App\Models\KullaniciModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Personeller extends BaseController
{
    public function index()
    {
        $kullaniciModel = new KullaniciModel();
        $personeller = $kullaniciModel
            ->whereIn('role', array_keys(personel_rolleri()))
            ->orderBy('is_active', 'DESC')
            ->orderBy('name')
            ->findAll();

        return view('personeller/index', [
            'baslik'      => 'Personeller',
            'personeller' => $personeller,
        ]);
    }

    public function ekle()
    {
        return view('personeller/ekle', ['baslik' => 'Personel Ekle']);
    }

    public function kaydet()
    {
        $kurallar = $this->bilgiKurallari('is_unique[users.tc]');
        $kurallar['pin'] = $this->pinKurali('required');

        if (! $this->validate($kurallar)) {
            return redirect()->to('personeller/ekle')->withInput()->with('hatalar', $this->validator->getErrors());
        }

        $kullaniciModel = new KullaniciModel();
        $kullaniciModel->insert([
            'role'          => $this->request->getPost('role'),
            'name'          => trim((string) $this->request->getPost('name')),
            'tc'            => $this->request->getPost('tc'),
            'password_hash' => password_hash($this->request->getPost('pin'), PASSWORD_DEFAULT),
            'is_active'     => 1,
        ]);

        return redirect()->to('personeller')->with('basari', 'Personel eklendi.');
    }

    public function duzenle($id)
    {
        $personel = $this->personeliBul($id);

        return view('personeller/duzenle', [
            'baslik'   => 'Personel Düzenle',
            'personel' => $personel,
            'kendisi'  => $personel['id'] == session('kullanici_id'),
        ]);
    }

    public function guncelle($id)
    {
        $personel = $this->personeliBul($id);
        $kendisi = $personel['id'] == session('kullanici_id');

        if ($kendisi) {
            $rol = $personel['role'];
        } else {
            $rol = $this->request->getPost('role');
        }

        $kurallar = $this->bilgiKurallari('is_unique[users.tc,id,' . $personel['id'] . ']');
        $kurallar['pin'] = $this->pinKurali('permit_empty');

        if (! $this->validate($kurallar)) {
            return redirect()->to('personeller/duzenle/' . $personel['id'])->withInput()->with('hatalar', $this->validator->getErrors());
        }

        $veri = [
            'role' => $rol,
            'name' => trim((string) $this->request->getPost('name')),
            'tc'   => $this->request->getPost('tc'),
        ];

        $pin = (string) $this->request->getPost('pin');

        if ($pin !== '') {
            $veri['password_hash'] = password_hash($pin, PASSWORD_DEFAULT);
        }

        $kullaniciModel = new KullaniciModel();
        $kullaniciModel->update($personel['id'], $veri);

        if ($kendisi) {
            session()->set('kullanici_adi', $veri['name']);
        }

        return redirect()->to('personeller')->with('basari', 'Personel bilgileri kaydedildi.');
    }

    public function durumDegistir($id)
    {
        $personel = $this->personeliBul($id);

        if ($personel['id'] == session('kullanici_id')) {
            return redirect()->to('personeller')->with('hata', 'Kendi hesabınızı pasif yapamazsınız.');
        }

        if ($personel['is_active'] == 1) {
            $yeniDurum = 0;
            $mesaj = $personel['name'] . ' pasif yapıldı. Artık giriş yapamaz.';
        } else {
            $yeniDurum = 1;
            $mesaj = $personel['name'] . ' tekrar aktif yapıldı.';
        }

        $kullaniciModel = new KullaniciModel();
        $kullaniciModel->update($personel['id'], ['is_active' => $yeniDurum]);

        return redirect()->to('personeller')->with('basari', $mesaj);
    }

    private function bilgiKurallari($benzersizKurali)
    {
        return [
            'name' => [
                'rules'  => 'required|max_length[100]',
                'errors' => [
                    'required'   => 'Ad soyad boş bırakılamaz.',
                    'max_length' => 'Ad soyad en fazla 100 karakter olabilir.',
                ],
            ],
            'tc' => [
                'rules'  => 'required|exact_length[11]|is_natural|' . $benzersizKurali,
                'errors' => [
                    'required'     => 'T.C. kimlik numarası boş bırakılamaz.',
                    'exact_length' => 'T.C. kimlik numarası 11 haneli olmalıdır.',
                    'is_natural'   => 'T.C. kimlik numarası yalnızca rakamlardan oluşmalıdır.',
                    'is_unique'    => 'Bu T.C. kimlik numarası ile kayıtlı bir personel zaten var.',
                ],
            ],
            'role' => [
                'rules'  => 'required|in_list[' . implode(',', array_keys(personel_rolleri())) . ']',
                'errors' => [
                    'required' => 'Rol seçin.',
                    'in_list'  => 'Geçersiz rol.',
                ],
            ],
        ];
    }

    private function pinKurali($ilkKural)
    {
        return [
            'rules'  => $ilkKural . '|exact_length[6]|is_natural',
            'errors' => [
                'required'     => 'PIN boş bırakılamaz.',
                'exact_length' => 'PIN 6 haneli olmalıdır.',
                'is_natural'   => 'PIN yalnızca rakamlardan oluşmalıdır.',
            ],
        ];
    }

    private function personeliBul($id)
    {
        $kullaniciModel = new KullaniciModel();
        $personel = $kullaniciModel->whereIn('role', array_keys(personel_rolleri()))->find($id);

        if (! $personel) {
            throw PageNotFoundException::forPageNotFound('Personel bulunamadı.');
        }

        return $personel;
    }
}
