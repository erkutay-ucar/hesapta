<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Giris::index');
$routes->get('giris', 'Giris::index');
$routes->post('giris', 'Giris::girisYap');
$routes->post('mutfak-giris', 'Giris::mutfakGirisYap');
$routes->get('cikis', 'Giris::cikis');

$routes->get('yonetim', 'Yonetim::index', ['filter' => ['auth', 'rol:manager']]);
$routes->get('masalar', 'Masalar::index', ['filter' => ['auth', 'rol:manager,cashier,waiter']]);
$routes->get('mutfak', 'Mutfak::index', ['filter' => ['auth', 'rol:kitchen']]);
$routes->get('mutfak/siparisler', 'Mutfak::siparisler', ['filter' => ['auth', 'rol:kitchen']]);
$routes->post('mutfak/hazir/(:num)', 'Mutfak::hazir/$1', ['filter' => ['auth', 'rol:kitchen']]);
$routes->get('ayarlar', 'Ayarlar::index', ['filter' => ['auth', 'rol:manager']]);
$routes->post('ayarlar/restoran', 'Ayarlar::restoranKaydet', ['filter' => ['auth', 'rol:manager']]);
$routes->post('ayarlar/mutfak-pin', 'Ayarlar::mutfakPinKaydet', ['filter' => ['auth', 'rol:manager']]);
$routes->post('ayarlar/pin', 'Ayarlar::pinKaydet', ['filter' => ['auth', 'rol:manager']]);
$routes->get('personeller', 'Personeller::index', ['filter' => ['auth', 'rol:manager']]);
$routes->get('personeller/ekle', 'Personeller::ekle', ['filter' => ['auth', 'rol:manager']]);
$routes->post('personeller/ekle', 'Personeller::kaydet', ['filter' => ['auth', 'rol:manager']]);
$routes->get('personeller/duzenle/(:num)', 'Personeller::duzenle/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('personeller/duzenle/(:num)', 'Personeller::guncelle/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('personeller/durum/(:num)', 'Personeller::durumDegistir/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->get('masa-yonetimi', 'MasaYonetimi::index', ['filter' => ['auth', 'rol:manager']]);
$routes->get('masa-yonetimi/ekle', 'MasaYonetimi::ekle', ['filter' => ['auth', 'rol:manager']]);
$routes->post('masa-yonetimi/ekle', 'MasaYonetimi::kaydet', ['filter' => ['auth', 'rol:manager']]);
$routes->get('masa-yonetimi/duzenle/(:num)', 'MasaYonetimi::duzenle/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('masa-yonetimi/duzenle/(:num)', 'MasaYonetimi::guncelle/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('masa-yonetimi/durum/(:num)', 'MasaYonetimi::durumDegistir/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('masa-yonetimi/sil/(:num)', 'MasaYonetimi::sil/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->get('masa/(:num)', 'Siparisler::masa/$1', ['filter' => ['auth', 'rol:manager,waiter']]);
$routes->post('masa/(:num)/siparis', 'Siparisler::kaydet/$1', ['filter' => ['auth', 'rol:manager,waiter']]);
$routes->post('masa/(:num)/iptal/(:num)', 'Siparisler::iptal/$1/$2', ['filter' => ['auth', 'rol:manager,waiter']]);
$routes->get('aktif-siparisler', 'Siparisler::aktif', ['filter' => ['auth', 'rol:manager']]);
$routes->get('gecmis-siparisler', 'GecmisSiparisler::index', ['filter' => ['auth', 'rol:manager']]);
$routes->get('gecmis-siparisler/(:num)', 'GecmisSiparisler::detay/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->get('qr-menu', 'QrMenu::index', ['filter' => ['auth', 'rol:manager']]);
$routes->get('qr-menu/indir', 'QrMenu::indir', ['filter' => ['auth', 'rol:manager']]);
$routes->get('menu', 'Menu::index');
$routes->get('masa/(:num)/hesap', 'Hesap::index/$1', ['filter' => ['auth', 'rol:manager,cashier']]);
$routes->post('masa/(:num)/odeme/urun', 'Hesap::urunleriOde/$1', ['filter' => ['auth', 'rol:manager,cashier']]);
$routes->get('kategoriler', 'Kategoriler::index', ['filter' => ['auth', 'rol:manager']]);
$routes->get('kategoriler/ekle', 'Kategoriler::ekle', ['filter' => ['auth', 'rol:manager']]);
$routes->post('kategoriler/ekle', 'Kategoriler::kaydet', ['filter' => ['auth', 'rol:manager']]);
$routes->get('kategoriler/duzenle/(:num)', 'Kategoriler::duzenle/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('kategoriler/duzenle/(:num)', 'Kategoriler::guncelle/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('kategoriler/durum/(:num)', 'Kategoriler::durumDegistir/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->get('urunler', 'Urunler::index', ['filter' => ['auth', 'rol:manager']]);
$routes->get('urunler/ekle', 'Urunler::ekle', ['filter' => ['auth', 'rol:manager']]);
$routes->post('urunler/ekle', 'Urunler::kaydet', ['filter' => ['auth', 'rol:manager']]);
$routes->get('urunler/duzenle/(:num)', 'Urunler::duzenle/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('urunler/duzenle/(:num)', 'Urunler::guncelle/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('urunler/durum/(:num)', 'Urunler::durumDegistir/$1', ['filter' => ['auth', 'rol:manager']]);
$routes->post('urunler/sil/(:num)', 'Urunler::sil/$1', ['filter' => ['auth', 'rol:manager']]);
