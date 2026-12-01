<?php
$daftarModul = [
    1 => ['Variabel, Tipe Data, dan Array', 'Data butir dan jawaban disimpan dalam array dan variabel.'],
    2 => ['Pengkondisian', 'If/else digunakan untuk membalik skor dan menentukan posisi skor.'],
    3 => ['Perulangan', 'Foreach digunakan untuk menjumlahkan skor per dimensi.'],
    4 => ['Function dan Method', 'Fungsi hitungSkor() dan acak() menangani penghitungan skor dan pengacakan butir.'],
    5 => ['Object Oriented Programming I', 'Class Butir dan turunannya ButirTerbalik menerapkan constructor dan extends.'],
    6 => ['Object Oriented Programming II', 'Properti private dengan getter dan setter serta method skor() yang berbeda menunjukkan encapsulation dan polymorphism.'],
    7 => ['Struktur Data Stack dan Queue', 'Antrean pernyataan memakai array_shift; riwayat Kembali memakai array_push dan array_pop di $_SESSION.'],
    8 => ['GUI Programming', 'Seluruh antarmuka tes disajikan sebagai GUI berbasis browser.'],
];
?>
<section class="page-intro">
    <p class="eyebrow">Belajar dari implementasi</p>
    <h1>Delapan modul praktikum</h1>
    <p class="lede">Peran konsep pemrograman yang digunakan dalam tes ini.</p>
</section>

<div class="module-list">
    <?php foreach ($daftarModul as $nomor => $modul): ?>
        <?php $materi = ['judul' => '', 'tujuan' => [], 'teori' => '', 'percobaan' => []]; ?>
        <article class="paper-card module-card">
            <div class="card-content">
                <p class="section-kicker">Modul <?= e($nomor); ?></p>
                <h2><?= e($modul[0]); ?></h2>
                <p><?= e($modul[1]); ?></p>
                <?php
                $judulMateri = isset($materi['judul']) ? trim((string) $materi['judul']) : '';
                $tujuanMateri = isset($materi['tujuan']) && is_array($materi['tujuan']) ? $materi['tujuan'] : [];
                $teoriMateri = isset($materi['teori']) ? trim((string) $materi['teori']) : '';
                $percobaanMateri = isset($materi['percobaan']) && is_array($materi['percobaan']) ? $materi['percobaan'] : [];
                $materiTerisi = $judulMateri !== '' || !empty($tujuanMateri) || $teoriMateri !== '' || !empty($percobaanMateri);
                ?>
                <?php if (!$materiTerisi): ?>
                    <p class="fine-print">Materi lengkap modul ini akan ditambahkan.</p>
                <?php else: ?>
                    <?php if ($judulMateri !== ''): ?><h3><?= e($judulMateri); ?></h3><?php endif; ?>
                    <?php if (!empty($tujuanMateri)): ?>
                        <ul>
                            <?php foreach ($tujuanMateri as $tujuan): ?><li><?= e($tujuan); ?></li><?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <?php if ($teoriMateri !== ''): ?><p><?= e($teoriMateri); ?></p><?php endif; ?>
                    <?php foreach ($percobaanMateri as $bahasa => $kode): ?>
                        <h3><?= e($bahasa); ?></h3>
                        <pre><code><?= e($kode); ?></code></pre>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </article>
    <?php endforeach; ?>
</div>
