<?php

// 1. INTERFACE DISKON
// Menerapkan Dependency Inversion Principle (DIP)

interface Diskon
{
    public function hitung(float $total): float;
}

// 2. CLASS DISKON PELAJAR
// Menerapkan Single Responsibility Principle

class DiskonPelajar implements Diskon
{
    public function hitung(float $total): float
    {
        return $total * 0.90;
    }
}

// 3. CLASS DISKON MEMBER
class DiskonMember implements Diskon
{
    public function hitung(float $total): float
    {
        return $total - 5000;
    }
}

// 4. CLASS TANPA DISKON
class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total;
    }
}

// 5. CLASS KASIR
// Bergantung pada interface Diskon
// Menerapkan DIP dan OCP
class Kasir
{
    public function bayar(float $total, Diskon $diskon): float
    {
        return $diskon->hitung($total);
    }
}

// 6. SERVICE TRANSAKSI
// Dependency Injection melalui constructor

class TransaksiService
{
    private Kasir $kasir;

    public function __construct(Kasir $kasir)
    {
        $this->kasir = $kasir;
    }

    public function prosesPembayaran(
        float $total,
        Diskon $diskon
    ): float {
        return $this->kasir->bayar($total, $diskon);
    }
}

// 7. PROGRAM UTAMA
$kasir = new Kasir();

// Dependency Injection Kasir ke TransaksiService
$transaksi = new TransaksiService($kasir);

$totalBelanja = 100000;

$diskonPelajar = new DiskonPelajar();
$diskonMember = new DiskonMember();
$tanpaDiskon = new TanpaDiskon();

// Menghitung pembayaran
$bayarPelajar = $transaksi->prosesPembayaran(
    $totalBelanja,
    $diskonPelajar
);

$bayarMember = $transaksi->prosesPembayaran(
    $totalBelanja,
    $diskonMember
);

$bayarNormal = $transaksi->prosesPembayaran(
    $totalBelanja,
    $tanpaDiskon
);

// 8. MENAMPILKAN HASIL
function rupiah(float $nominal): string
{
    return 'Rp ' . number_format(
        $nominal,
        0,
        ',',
        '.'
    );
}

echo "<h2>PROGRAM KASIR - LAB 13 SOLID</h2>";

echo "<h3>Hasil Transaksi</h3>";

echo "Total Belanja: " .
    htmlspecialchars(rupiah($totalBelanja)) . "<br>";

echo "Diskon Pelajar: " .
    htmlspecialchars(rupiah($bayarPelajar)) . "<br>";

echo "Diskon Member: " .
    htmlspecialchars(rupiah($bayarMember)) . "<br>";

echo "Tanpa Diskon: " .
    htmlspecialchars(rupiah($bayarNormal)) . "<br>";

?>
