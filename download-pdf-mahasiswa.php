<?php
session_start();

// Batasi halaman sebelum login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login Dulu!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// Batasi halaman sesuai level user
if ($_SESSION['level'] != 1 && $_SESSION['level'] != 3) {
    echo "<script>
            alert('Maaf, Anda Tidak Punya Akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

require 'config/app.php';
require 'vendor/autoload.php';

// Inisialisasi variabel $content
$content = ''; // Variabel $content harus diinisialisasi

// Ambil data mahasiswa
$data_barang = select("SELECT * FROM mahasiswa");

// Menambahkan style CSS
$content .= '<style type="text/css">
  .gambar {
     width: 50px;
}
</style>';

// Membuat tabel HTML
$content .= '
<page>
  <table border="1" align="center">
    <tr>
      <th>No</th>
      <th>Nama</th>
      <th>Program Studi</th>
      <th>Jenis Kelamin</th>
      <th>Telepon</th>
      <th>Email</th>
      <th>Foto</th>
    </tr>';

$no = 1;
foreach ($data_barang as $barang) {
    $content .= '
    <tr>
      <td>' . $no++ . '</td>
      <td>' . $barang['nama'] . '</td>
      <td>' . $barang['prodi'] . '</td>
      <td>' . $barang['jk'] . '</td>
      <td>' . $barang['telepon'] . '</td>
      <td>' . $barang['email'] . '</td>
      <td><img src="assets/img/' .$barang['foto'] . '" class="gambar" width="60"></td>
    </tr>';
}

$content .= '</table>
</page>';


require_once __DIR__ . '/vendor/autoload.php'; // pastikan path-nya sesuai

use Spipu\Html2Pdf\Html2Pdf; // gunakan namespace dan class yang benar

$content = '<h1>Contoh Laporan Mahasiswa</h1><p>Isi laporan di sini.</p>'; // contoh konten HTML

$html2pdf = new Html2Pdf(); // Huruf besar: Html2Pdf, bukan html2pdf
$html2pdf->writeHTML($content);
$html2pdf->output('Laporan-mahasiswa.pdf', 'D'); // 'D' untuk langsung download
