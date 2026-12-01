<?php

// Modul 5 (OOP I) dan Modul 6 (OOP II): class butir dengan enkapsulasi dan polymorphism.
class Butir
{
    private string $id;
    private string $dimensi;
    private string $teks;

       public function __construct(string $id, string $dimensi, string $teks)
    {
        $this->id = $id;
        $this->dimensi = $dimensi;
        $this->teks = $teks;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function setId(string $id): void
    {
        $this->id = $id;
    }

    public function getDimensi(): string
    {
        return $this->dimensi;
    }

    public function setDimensi(string $dimensi): void
    {
        $this->dimensi = $dimensi;
    }

    public function getTeks(): string
    {
        return $this->teks;
    }

    public function setTeks(string $teks): void
    {
        $this->teks = $teks;
    }

    public function skor(int $jawaban): int
    {
        return $jawaban;
    }
}

// Modul 5 dan 6: turunan ini membalik nilai melalui method skor() yang dioverride.
class ButirTerbalik extends Butir
{
    public function skor(int $jawaban): int
    {
        return 6 - $jawaban;
    }
}

function e($nilai): string
{
    return htmlspecialchars((string) $nilai, ENT_QUOTES, 'UTF-8');
}

// Modul 4 (Function dan Method): mengacak salinan data butir untuk antrean tes.
function acak(array $data): array
{
    shuffle($data);
    return $data;
}

// Modul 2 (Pengkondisian), Modul 3 (Perulangan), dan Modul 4: hitung skor tiap dimensi.
function hitungSkor(array $jawaban, array $data): array
{
    $skorDimensi = [
        'E' => 0,
        'A' => 0,
        'C' => 0,
        'S' => 0,
        'I' => 0,
    ];

    foreach ($data as $baris) {
        $id = $baris[0];
        $dimensi = $baris[1];
        $teks = $baris[2];
        $terbalik = $baris[3];

        if (!isset($jawaban[$id])) {
            continue;
        }

        if ($terbalik) {
            $butir = new ButirTerbalik($id, $dimensi, $teks);
        } else {
            $butir = new Butir($id, $dimensi, $teks);
        }
        $skorDimensi[$butir->getDimensi()] += $butir->skor((int) $jawaban[$id]);
    }

    return $skorDimensi;
}

// Modul 1 (Variabel, Tipe Data, Array): butir disimpan sebagai array berisi data bertipe sederhana.
