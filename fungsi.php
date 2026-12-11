<?php
// fungsi.php - konstanta dan fungsi bersama

if (!defined("NAMA_APLIKASI")) {
    define("NAMA_APLIKASI", "Perpus Mini");
}

// Pilihan urutan katalog. ORDER BY tidak bisa memakai placeholder,
// jadi nilai dari pengguna hanya dipakai sebagai KUNCI daftar putih ini.
const URUTAN_BUKU = [
    "judul" => ["label" => "Judul (A-Z)",      "sql" => "b.judul ASC"],
    "tahun" => ["label" => "Tahun terbaru",    "sql" => "b.tahun DESC, b.judul ASC"],
    "stok"  => ["label" => "Stok tersedikit",  "sql" => "b.stok ASC, b.judul ASC"],
];


function normalisasiUrut(string $urut): string
{
    return array_key_exists($urut, URUTAN_BUKU) ? $urut : "judul";
}


function urlKatalog(int $kategoriId, string $kunci, string $urut): string
{
    $query = [];

    if ($kategoriId > 0) {
        $query["kategori"] = $kategoriId;
    }
    if ($kunci !== "") {
        $query["cari"] = $kunci;
    }
    if ($urut !== "judul") {
        $query["urut"] = $urut;
    }

    return "index.php" . ($query === [] ? "" : "?" . http_build_query($query));
}


function labelStok(int $stok): string
{
    if ($stok <= 0) {
        return "Habis";
    }
    if ($stok <= 2) {
        return "Menipis";
    }
    return "Tersedia";
}


function ambilKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query($koneksi, "SELECT id, nama FROM kategori ORDER BY nama");

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[$baris["id"]] = $baris["nama"];
    }

    return $daftar;
}


function ambilBuku(
    mysqli $koneksi,
    int $kategoriId = 0,
    string $kunci = "",
    string $urut = "judul"
): array {
    $pola = "%" . $kunci . "%";
    $orderBy = URUTAN_BUKU[normalisasiUrut($urut)]["sql"];

    $sql = "SELECT b.id, b.judul, b.penulis, b.tahun, b.stok, b.diubah_pada, b.rak, k.nama AS kategori
            FROM buku b
            JOIN kategori k ON k.id = b.kategori_id
            WHERE (? = 0 OR b.kategori_id = ?)
              AND (b.judul LIKE ? OR b.penulis LIKE ?)
            ORDER BY " . $orderBy;

    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "iiss", $kategoriId, $kategoriId, $pola, $pola);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}


function ambilRingkasan(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS judul, COALESCE(SUM(stok), 0) AS stok FROM buku"
    );

    return mysqli_fetch_assoc($hasil);
}


// Tugas 3: jumlah buku tiap kategori dengan GROUP BY.
// LEFT JOIN supaya kategori yang belum punya buku tetap tampil dengan jumlah 0.
function ambilKategoriJumlah(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT k.id, k.nama,
                COUNT(b.id) AS jumlah,
                COALESCE(SUM(b.stok), 0) AS stok
         FROM kategori k
         LEFT JOIN buku b ON b.kategori_id = k.id
         GROUP BY k.id, k.nama
         ORDER BY k.nama"
    );

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}

    // fetch_assoc memberi null bila kosong, sedangkan tipe kembaliannya array|false.
    function hitungPinjaman(mysqli $koneksi, int $bukuId): int
{
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT COUNT(*) AS jumlah
           FROM pinjaman
          WHERE buku_id = ? AND tanggal_kembali IS NULL"
    );
    mysqli_stmt_bind_param($stmt, "i", $bukuId);
    mysqli_stmt_execute($stmt);

    $baris = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    return (int) $baris["jumlah"];
}

function tokenCsrf(): string
{
    if (empty($_SESSION["token"])) {
        $_SESSION["token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["token"];
}

function tokenSah(): bool
{
    $kirim = $_POST["token"] ?? "";

    if (!isset($_SESSION["token"]) || $kirim === "") {
        return false;
    }

    return hash_equals($_SESSION["token"], $kirim);
}

function ambilBukuSatu(mysqli $koneksi, int $id): array|false
{
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT id, judul, penulis, kategori_id, tahun, stok
           FROM buku WHERE id = ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    // mysqli_fetch_assoc mengembalikan null bila baris tidak ada,
    // jadi diubah ke false agar sesuai tipe array|false.
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?? false;
}

function catatLog(mysqli $koneksi, string $aksi, string $keterangan): void
{
    $id = isset($_SESSION["id"]) ? (int) $_SESSION["id"] : null;

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO log_aktivitas (pengguna_id, aksi, keterangan)
         VALUES (?, ?, ?)"
    );
    mysqli_stmt_bind_param($stmt, "iss", $id, $aksi, $keterangan);
    mysqli_stmt_execute($stmt);
}

function ambilLog(mysqli $koneksi, int $batas = 20): array
{
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT l.aksi, l.keterangan, l.waktu, p.nama
           FROM log_aktivitas l
           LEFT JOIN pengguna p ON p.id = l.pengguna_id
          ORDER BY l.id DESC
          LIMIT ?"
    );
    mysqli_stmt_bind_param($stmt, "i", $batas);
    mysqli_stmt_execute($stmt);

    $daftar = [];
    $hasil = mysqli_stmt_get_result($stmt);
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}


