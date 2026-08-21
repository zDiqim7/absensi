<?php

return [
    /*
    | Waktu default sesi absensi masuk. Dipakai saat sesi harian dibuat
    | otomatis pada scan pertama hari itu. Admin dapat menutup/membuka
    | kembali sesi dari halaman monitoring.
    */
    'session' => [
        'opens_at' => '05:30',
        'late_after' => '07:00',
        'closes_at' => '09:00',
    ],
];
