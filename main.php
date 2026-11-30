<?php
session_start();

// Model barang menggunakan prinsip enkapsulasi OOP.
class Barang
{
    private string $nama;
    private float $harga;
    private int $jumlah;

    public function __construct(string $nama, float $harga, int $jumlah)
    {
        $this->nama = $nama;
        $this->harga = $harga;
        $this->jumlah = $jumlah;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getHarga(): float
    {
        return $this->harga;
    }

    public function getJumlah(): int
    {
        return $this->jumlah;
    }

    public function getSubtotal(): float
    {
        return $this->harga * $this->jumlah;
    }
}

// Mengelola keranjang dan perhitungan transaksi.
class Kasir
{
    /** @var Barang[] */
    private array $daftarBelanja = [];

    public function __construct(array $dataBelanja = [])
    {
        foreach ($dataBelanja as $data) {
            $this->daftarBelanja[] = new Barang(
                (string) $data['nama'],
                (float) $data['harga'],
                (int) $data['jumlah']
            );
        }
    }

    public function tambahBarang(Barang $barang): void
    {
        $this->daftarBelanja[] = $barang;
    }

    /** @return Barang[] */
    public function getDaftarBelanja(): array
    {
        return $this->daftarBelanja;
    }

    public function getSubtotal(): float
    {
        $subtotal = 0;
        foreach ($this->daftarBelanja as $barang) {
            $subtotal += $barang->getSubtotal();
        }
        return $subtotal;
    }

    public function getTotalBayar(): float
    {
        $subtotal = $this->getSubtotal();
        return $subtotal >= 100000 ? $subtotal * 0.9 : $subtotal;
    }

    public function toSessionData(): array
    {
        $data = [];
        foreach ($this->daftarBelanja as $barang) {
            $data[] = [
                'nama' => $barang->getNama(),
                'harga' => $barang->getHarga(),
                'jumlah' => $barang->getJumlah(),
            ];
        }
        return $data;
    }
}

if (!isset($_SESSION['daftar_belanja']) || !is_array($_SESSION['daftar_belanja'])) {
    $_SESSION['daftar_belanja'] = [];
}

$kasir = new Kasir($_SESSION['daftar_belanja']);
$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'reset') {
        $_SESSION['daftar_belanja'] = [];
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($aksi === 'tambah') {
        $nama = trim((string) ($_POST['nama'] ?? ''));
        $hargaInput = trim((string) ($_POST['harga'] ?? ''));
        $jumlahInput = trim((string) ($_POST['jumlah'] ?? ''));
        $harga = filter_var($hargaInput, FILTER_VALIDATE_FLOAT);
        $jumlah = filter_var($jumlahInput, FILTER_VALIDATE_INT);

        if ($nama === '' || $harga === false || $jumlah === false) {
            $pesanError = 'Nama barang, harga, dan jumlah harus diisi dengan benar.';
        } elseif ($harga <= 0 || $jumlah <= 0) {
            $pesanError = 'Harga dan jumlah harus lebih dari 0.';
        } else {
            $kasir->tambahBarang(new Barang($nama, (float) $harga, (int) $jumlah));
            $_SESSION['daftar_belanja'] = $kasir->toSessionData();
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit;
        }
    }
}

function rupiah(float $nilai): string
{
    return 'Rp ' . number_format($nilai, 0, ',', '.');
}

function aman(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Program Kasir Sederhana - Kelompok 43</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 32px 16px; background: #f3f5f8; color: #202938; font-family: Arial, sans-serif; }
        main { max-width: 760px; margin: auto; }
        h1 { margin-top: 0; text-align: center; }
        .card { margin-bottom: 20px; padding: 22px; background: white; border-radius: 12px; box-shadow: 0 3px 14px #17203312; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .field:first-child { grid-column: 1 / -1; }
        label { display: block; margin-bottom: 6px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #cbd2dc; border-radius: 6px; font-size: 1rem; }
        .actions { display: flex; gap: 10px; margin-top: 16px; }
        button { padding: 10px 15px; border: 0; border-radius: 6px; cursor: pointer; font-size: 1rem; }
        .add { background: #1769d2; color: white; }
        .reset { background: #e8edf3; color: #263345; }
        .error { padding: 10px; border-radius: 6px; background: #fff0f0; color: #a32121; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 6px; border-bottom: 1px solid #e6e9ee; text-align: left; }
        th:last-child, td:last-child { text-align: right; }
        .total { margin: 18px 0 0; text-align: right; font-size: 1.25rem; font-weight: bold; }
        .discount { margin: 8px 0 0; text-align: right; color: #526174; }
        .empty { color: #687588; text-align: center; }
        @media (max-width: 520px) { .form-grid { grid-template-columns: 1fr; } .field:first-child { grid-column: auto; } .card { padding: 16px; } }
    </style>
</head>
<body>
<main>
    <h1>Program Kasir Sederhana</h1>
    <section class="card">
        <h2>Tambah Barang</h2>
        <?php if ($pesanError !== ''): ?>
            <p class="error"><?= aman($pesanError) ?></p>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="aksi" value="tambah">
            <div class="form-grid">
                <div class="field">
                    <label for="nama">Nama Barang</label>
                    <input id="nama" name="nama" type="text" maxlength="120" required value="<?= aman((string) ($_POST['nama'] ?? '')) ?>">
                </div>
                <div class="field">
                    <label for="harga">Harga Satuan (Rp)</label>
                    <input id="harga" name="harga" type="number" min="1" step="any" required value="<?= aman((string) ($_POST['harga'] ?? '')) ?>">
                </div>
                <div class="field">
                    <label for="jumlah">Jumlah Beli</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" step="1" required value="<?= aman((string) ($_POST['jumlah'] ?? '')) ?>">
                </div>
            </div>
            <div class="actions">
                <button class="add" type="submit">Tambah ke Keranjang</button>
            </div>
        </form>
    </section>

    <section class="card">
        <h2>Struk Belanja</h2>
        <?php if (count($kasir->getDaftarBelanja()) === 0): ?>
            <p class="empty">Keranjang masih kosong.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Barang</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php foreach ($kasir->getDaftarBelanja() as $barang): ?>
                    <tr>
                        <td><?= aman($barang->getNama()) ?></td>
                        <td><?= $barang->getJumlah() ?></td>
                        <td><?= rupiah($barang->getHarga()) ?></td>
                        <td><?= rupiah($barang->getSubtotal()) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <p class="discount">Subtotal: <?= rupiah($kasir->getSubtotal()) ?></p>
            <p class="discount">
                <?= $kasir->getSubtotal() >= 100000 ? 'Diskon 10% diterapkan' : 'Diskon 10% untuk belanja minimal Rp 100.000' ?>
            </p>
            <p class="total">Total Bayar: <?= rupiah($kasir->getTotalBayar()) ?></p>
            <form method="post" class="actions">
                <input type="hidden" name="aksi" value="reset">
                <button class="reset" type="submit">Reset Transaksi</button>
            </form>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
