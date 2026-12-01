<?php
$state = isset($_SESSION['tes_big_five']) ? $_SESSION['tes_big_five'] : null;
$flashPesan = isset($_SESSION['pesan_tes']) ? $_SESSION['pesan_tes'] : '';
unset($_SESSION['pesan_tes']);
?>
<section class="page-intro">
    <p class="eyebrow">IPIP-BFM-25 Indonesia</p>
    <h1>Seberapa sesuai pernyataan ini denganmu?</h1>
    <p class="lede">Jawab 25 pernyataan dengan skala 1–5. Tidak ada jawaban benar atau salah.</p>
</section>

<?php if (!$state): ?>
    <section class="paper-card start-card" aria-labelledby="mulai-judul">
        <div class="card-content">
            <p class="section-kicker">Sebelum mulai</p>
            <h2 id="mulai-judul">Luangkan beberapa menit untuk refleksi.</h2>
            <p>Gunakan jawaban yang paling sesuai dengan dirimu. Jawaban tidak dikirim ke mana pun.</p>
            <form method="post" action="index.php?halaman=tes">
                <input type="hidden" name="aksi" value="mulai">
                <button class="button button-primary" type="submit">Mulai tes</button>
            </form>
            <p class="fine-print">Tes ini untuk mengenal diri dan mencoba-coba, bukan diagnosis.</p>
        </div>
    </section>
<?php elseif (!empty($state['antrean'])): ?>
    <?php
    $butirSaatIni = $state['antrean'][0];
    $nomor = count($state['riwayat']) + 1;
    $idSaatIni = $butirSaatIni[0];
    $jawabanTerpilih = isset($state['jawaban'][$idSaatIni]) ? (int) $state['jawaban'][$idSaatIni] : null;
    ?>
    <section class="paper-card question-card" aria-labelledby="teks-butir">
        <div class="card-content">
            <div class="question-meta">
                <p class="section-kicker">Pernyataan <?= e($nomor); ?> dari 25</p>
                <span><?= e((int) round(($nomor - 1) / 25 * 100)); ?>%</span>
            </div>
            <progress class="progress-track" value="<?= e($nomor - 1); ?>" max="25" aria-label="Kemajuan tes: pernyataan <?= e($nomor); ?> dari 25"></progress>
            <h2 class="statement" id="teks-butir"><?= e($butirSaatIni[2]); ?></h2>
            <p class="question-prompt">Seberapa sesuai ini menggambarkan dirimu?</p>

            <?php if ($flashPesan !== ''): ?>
                <p class="notice notice-error" role="alert"><?= e($flashPesan); ?></p>
            <?php endif; ?>

            <form method="post" action="index.php?halaman=tes" class="answer-form" data-form-tes>
                <input type="hidden" name="aksi" value="jawab">
                <fieldset>
                    <legend class="visually-hidden">Pilih nilai dari 1 sampai 5</legend>
                    <div class="scale-options">
                        <?php for ($nilai = 1; $nilai <= 5; $nilai++): ?>
                            <button class="scale-choice<?= $jawabanTerpilih === $nilai ? ' is-selected' : ''; ?>"
                                    type="submit" name="nilai" value="<?= e($nilai); ?>"
                                    aria-label="Nilai <?= e($nilai); ?><?= $jawabanTerpilih === $nilai ? ', terpilih' : ''; ?>"
                                    <?= $jawabanTerpilih === $nilai ? 'aria-pressed="true"' : 'aria-pressed="false"'; ?>>
                                <?= e($nilai); ?>
                            </button>
                        <?php endfor; ?>
                    </div>
                    <div class="scale-labels" aria-hidden="true">
                        <span>1 Sangat tidak sesuai</span>
                        <span>5 Sangat sesuai</span>
                    </div>
                </fieldset>
            </form>

            <div class="question-actions">
                <?php if ($nomor > 1): ?>
                    <form method="post" action="index.php?halaman=tes">
                        <input type="hidden" name="aksi" value="kembali">
                        <button class="button button-secondary" type="submit">Kembali ke pernyataan sebelumnya</button>
                    </form>
                <?php else: ?>
                    <button class="button button-secondary" type="button" disabled>Kembali ke pernyataan sebelumnya</button>
                <?php endif; ?>
                <p class="shortcut-hint">Pintasan opsional: tekan angka 1–5.</p>
            </div>
        </div>
    </section>
<?php else: ?>
    <?php
    $skor = hitungSkor($state['jawaban'], $dataButir);
    $dimensi = [
        'E' => ['Extraversion', 'Tingkat aktivitas dan energi dalam bergaul.'],
        'A' => ['Agreeableness', 'Sikap positif terhadap orang lain.'],
        'C' => ['Conscientiousness', 'Tingkat keteraturan dalam mencapai tujuan dan mengelola tugas.'],
        'S' => ['Emotional Stability', 'Tingkat kestabilan emosi. Skor lebih tinggi berarti emosi cenderung lebih stabil.'],
        'I' => ['Intellect', 'Keterbukaan intelektual.'],
    ];
    $teksSalin = 'Hasil tes Big Five (IPIP-BFM-25): ';
    $hasilSalin = [];
    foreach ($dimensi as $kode => $rincian) {
        $hasilSalin[] = $rincian[0] . ' ' . $skor[$kode] . '/25';
    }
    $teksSalin .= implode(', ', $hasilSalin);
    ?>
    <section class="page-intro">
        <p class="eyebrow">Selesai</p>
        <h1>Hasil tes</h1>
        <p class="lede">Skor menunjukkan posisi jawabanmu pada rentang skala untuk tiap dimensi.</p>
    </section>

    <section class="results-list" aria-label="Skor per dimensi">
        <?php foreach ($dimensi as $kode => $rincian): ?>
            <?php
            $nilaiDimensi = $skor[$kode];
            $persen = (($nilaiDimensi - 5) / 20) * 100;
            if ($persen < 40) {
                $posisi = 'di bagian bawah rentang skala';
            } elseif ($persen < 60) {
                $posisi = 'di bagian tengah rentang skala';
            } else {
                $posisi = 'di bagian atas rentang skala';
            }
            ?>
            <article class="paper-card result-card">
                <div class="card-content">
                    <div class="result-heading">
                        <h2><?= e($rincian[0]); ?></h2>
                        <strong><?= e($nilaiDimensi); ?> / 25</strong>
                    </div>
                    <div class="score-track" role="progressbar" aria-label="Skor <?= e($rincian[0]); ?>"
                         aria-valuemin="5" aria-valuemax="25" aria-valuenow="<?= e($nilaiDimensi); ?>">
                        <span style="width: <?= e($persen); ?>%"></span>
                    </div>
                    <p class="dimension-definition"><?= e($rincian[1]); ?></p>
                    <p class="score-position">Skormu berada <?= e($posisi); ?>.</p>
                </div>
            </article>
        <?php endforeach; ?>
    </section>

    <div class="result-actions">
        <button class="button button-primary" type="button" data-salin-hasil="<?= e($teksSalin); ?>">Salin hasil</button>
        <form method="post" action="index.php?halaman=tes">
            <input type="hidden" name="aksi" value="ulang">
            <button class="button button-secondary" type="submit">Ulangi tes</button>
        </form>
    </div>
    <p class="visually-hidden" id="status-salin" aria-live="polite"></p>
    <aside class="notice result-note">
        Posisi dilihat pada rentang skala, bukan dibandingkan dengan orang lain, karena skala ini belum punya norma untuk Indonesia. Ini gambaran diri, bukan label tetap.
    </aside>
<?php endif; ?>
