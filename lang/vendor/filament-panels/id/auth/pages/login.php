<?php

return [

    'title' => 'Masuk',

    'heading' => 'Masuk ke Akun Anda',

    'subheading' => 'atau :action.',

    'actions' => [

        'register' => [
            'label' => 'daftar akun baru',
        ],

        'request_password_reset' => [
            'label' => 'Lupa kata sandi?',
        ],

    ],

    'form' => [

        'email' => [
            'label' => 'Alamat Email',
        ],

        'password' => [
            'label' => 'Kata Sandi',
        ],

        'remember' => [
            'label' => 'Ingat saya',
        ],

        'actions' => [

            'authenticate' => [
                'label' => 'Masuk',
            ],

        ],

    ],

    'messages' => [

        'failed' => 'Email atau kata sandi yang Anda masukkan salah.',

    ],

    'notifications' => [

        'throttled' => [
            'title' => 'Terlalu banyak percobaan login',
            'body' => 'Silakan coba lagi dalam :seconds detik.',
        ],

    ],

];
