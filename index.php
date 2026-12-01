<?php
session_start();
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/test-data.php';

$navItems = [
    'tes' => 'Tes',
    'modul' => 'Modul',
    'tentang' => 'Tentang',
];

$halaman = isset($_GET['halaman']) ? (string) $_GET['halaman'] : 'tes';
$halamanDiizinkan = ['tes', 'modul', 'tentang'];
if (!in_array($halaman, $halamanDiizinkan, true)) {
    $halaman = 'tes';
}

if ($halaman === 'tes' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = isset($_POST['aksi']) ? (string) $_POST['aksi'] : '';

    if ($aksi === 'mulai') {
        $_SESSION['tes_big_five'] = [
            'antrean' => acak($dataButir),
            'riwayat' => [],
            'jawaban' => [],
        ];
        unset($_SESSION['pesan_tes']);
    } elseif ($aksi === 'jawab' && isset($_SESSION['tes_big_five'])) {
        $state = $_SESSION['tes_big_five'];
        $nilai = filter_var(isset($_POST['nilai']) ? $_POST['nilai'] : null, FILTER_VALIDATE_INT);

        if ($nilai === false || $nilai < 1 || $nilai > 5) {
            $_SESSION['pesan_tes'] = 'Pilih satu nilai dari 1 sampai 5 untuk melanjutkan.';
        } elseif (!empty($state['antrean'])) {
            $butirSaatIni = $state['antrean'][0];
            $state['jawaban'][$butirSaatIni[0]] = $nilai;
            array_push($state['riwayat'], [
                'butir' => $butirSaatIni,
                'nilai' => $nilai,
            ]);
            array_shift($state['antrean']);
            $_SESSION['tes_big_five'] = $state;
            unset($_SESSION['pesan_tes']);
        }
    } elseif ($aksi === 'kembali' && isset($_SESSION['tes_big_five'])) {
        $state = $_SESSION['tes_big_five'];
        if (!empty($state['riwayat'])) {
            $sebelumnya = array_pop($state['riwayat']);
            array_unshift($state['antrean'], $sebelumnya['butir']);
            $_SESSION['tes_big_five'] = $state;
        }
        unset($_SESSION['pesan_tes']);
    } elseif ($aksi === 'ulang') {
        unset($_SESSION['tes_big_five'], $_SESSION['pesan_tes']);
    }

    header('Location: index.php?halaman=tes');
    exit;
}

$judulHalaman = [
    'tes' => 'Tes Big Five',
    'modul' => 'Modul Praktikum',
    'tentang' => 'Tentang tes',
][$halaman];

require __DIR__ . '/views/layout.php';
