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
    return number_format((float) $tutar, 2, ',', '.') . ' ₺';
}

function odeme_yontemi_adi($yontem)
{
    $yontemler = [
        'cash' => 'Nakit',
        'card' => 'Kart',
    ];

    return $yontemler[$yontem] ?? $yontem;
}
