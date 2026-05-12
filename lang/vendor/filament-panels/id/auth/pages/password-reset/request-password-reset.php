<?php

return [

    'title' => 'Reset Kata Sandi',

    'heading' => 'Lupa Kata Sandi?',

    'subheading' => 'Masukkan email Anda dan kami akan kirimkan link untuk reset kata sandi.',

    'actions' => [

        'login' => [
            'label' => 'kembali ke halaman masuk',
        ],

    ],

    'form' => [

        'email' => [
            'label' => 'Alamat Email',
        ],

        'actions' => [

            'request' => [
                'label' => 'Kirim Email Reset Kata Sandi',
            ],

        ],

    ],

    'notifications' => [

        'throttled' => [
            'title' => 'Terlalu banyak percobaan',
            'body' => 'Silakan coba lagi dalam :seconds detik.',
        ],

    ],

];
