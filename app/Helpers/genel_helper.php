<?php

function personel_rolleri()
{
    return [
        'manager' => 'Müdür',
        'cashier' => 'Kasiyer',
        'waiter'  => 'Garson',
    ];
}

function rol_adi($rol)
{
    $roller = personel_rolleri();
    $roller['kitchen'] = 'Mutfak';

    return $roller[$rol] ?? $rol;
}

function ana_sayfa_adresi($rol)
{
    $adresler = [
        'manager' => 'yonetim',
        'cashier' => 'masalar',
        'waiter'  => 'masalar',
        'kitchen' => 'mutfak',
    ];

    return $adresler[$rol] ?? '/';
}

function para($tutar)
{
    return number_format((float) $tutar, 2, ',', '.') . "\u{00A0}₺";
}

function odeme_yontemi_adi($yontem)
{
    $yontemler = [
        'cash' => 'Nakit',
        'card' => 'Kart',
    ];

    return $yontemler[$yontem] ?? $yontem;
}

function urun_resmi($urun, $sinif = 'urun-resmi')
{
    if (! empty($urun['image'])) {
        return '<img src="' . base_url('uploads/urunler/' . $urun['image']) . '" alt="' . esc($urun['name']) . '" class="' . $sinif . '">';
    }

    $harf = mb_strtoupper(mb_substr($urun['name'], 0, 1));

    return '<div class="' . $sinif . ' urun-harfi">' . esc($harf) . '</div>';
}
