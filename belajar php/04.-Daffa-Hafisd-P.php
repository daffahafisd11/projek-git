<?php

//======================================================================
// 1. KOMENTAR, VARIABEL, ECHO, DAN PRINT
//======================================================================

/*
    Nama        : Daffa Hafisd P
    Kelas       : XI PPLG 2
    No.Absen    : 4
*/

// Variabel digunakan untuk menyimpan data. Diawali dengan tanda '$'.
$salam = "Selamat Datang di Dunia PHP!"; // Variabel dengan tipe data String

// 'echo' dan 'print' digunakan untuk menampilkan output ke layar.
// Keduanya sangat mirip, namun echo sedikit lebih cepat.
echo "<h1>" . $salam . "</h1>"; // Menampilkan variabel $salam dengan tag H1 HTML
print "<p>Mari kita mulai belajar dasar-dasar PHP.</p>";
echo "<hr>";


//======================================================================
// 2. TIPE DATA
//======================================================================

echo "<h2>--- Tipe Data ---</h2>";

// a. String (Teks)
$nama = "Budi Hartono";
echo "Nama: " . $nama . "<br>";

// b. Integer (Bilangan Bulat)
$umur = 25;
echo "Umur: " . $umur . " tahun<br>";

// c. Float (Bilangan Desimal)
$nilai_ipk = 3.85;
echo "IPK: " . $nilai_ipk . "<br>";

// d. Boolean (Nilai Kebenaran: true atau false)
$sudah_menikah = false; // Nilainya bisa true atau false
echo "Status Menikah: " . ($sudah_menikah ? 'Sudah' : 'Belum') . "<br>"; // Contoh penggunaan percabangan singkat

// e. Array (Kumpulan nilai dalam satu variabel)
$hobi = ["Membaca", "Bermain Musik", "Olahraga"];
echo "Hobi pertama: " . $hobi[0] . "<br>"; // Indeks array dimulai dari 0


// f. NULL (Variabel tanpa nilai)
$pekerjaan = null;
echo "Pekerjaan: " . $pekerjaan . "<br>"; // Tidak akan menampilkan apa-apa
echo "<hr>";

//======================================================================
// 3. OPERATOR
//======================================================================

echo "<h2>--- Operator ---</h2>";

// a. Operator Aritmatika
$angka1 = 10;
$angka2 = 5;
$hasil_tambah = $angka1 + $angka2;
echo "$angka1 + $angka2 = " . $hasil_tambah . "<br>"; // Penjumlahan: 15
echo "$angka1 * $angka2 = " . ($angka1 * $angka2) . "<br>"; // Perkalian: 50

// b. Operator Perbandingan (Hasilnya adalah Boolean: true atau false)
$cek_umur = $umur > 20; // Apakah umur lebih besar dari 20?
echo "Apakah umur > 20? " . ($cek_umur ? 'Ya, Benar' : 'Tidak, Salah') . "<br>"; // Hasilnya: true (Benar)

$angka1_sama_angka2 = ($angka1 == $angka2); // Apakah angka1 sama dengan angka2?
echo "Apakah $angka1 == $angka2? " . ($angka1_sama_angka2 ? 'Ya' : 'Tidak') . "<br>"; // Hasilnya: false (Tidak)

// c. Operator Logika (Menggabungkan kondisi)
$lulus_ujian = true;
$hadir_wawancara = true;
$diterima_kerja = $lulus_ujian && $hadir_wawancara; // '&&' artinya DAN (kedua kondisi harus true)
echo "Apakah diterima kerja? " . ($diterima_kerja ? 'Ya' : 'Tidak') . "<br>"; // Hasilnya: true (Ya)
echo "<hr>";


//======================================================================
// 4. PERCABANGAN (IF-ELSE)
//======================================================================

echo "<h2>--- Percabangan (If-Else) ---</h2>";
$nilai_ujian = 85;
echo "Nilai ujian: $nilai_ujian <br>";

if ($nilai_ujian >= 80) {
echo "Predikat: A (Sangat Baik)";
} elseif ($nilai_ujian >= 70) {
echo "Predikat: B (Baik)";
} else {
echo "Predikat: C (Cukup)";
}
echo "<hr>";


//======================================================================
// 5. PERULANGAN (FOR LOOP)
//======================================================================

echo "<h2>--- Perulangan (For Loop) ---</h2>";
echo "Menghitung dari 1 sampai 5: <br>";
for ($i = 1; $i <= 5; $i++) {
echo "Angka ke-" . $i . "<br>";
}
echo "<hr>";


//======================================================================
// 6. FUNGSI (FUNCTION)
//======================================================================

echo "<h2>--- Fungsi ---</h2>";

// Membuat fungsi untuk menyapa
// Fungsi adalah blok kode yang dapat digunakan berulang kali.
// '$nama_pengguna' adalah parameter (input untuk fungsi).
function sapaPengguna($nama_pengguna) {
$pesan = "Halo, " . $nama_pengguna . "! Selamat belajar PHP.";
return $pesan; // 'return' memberikan nilai kembali dari fungsi
}

// Memanggil fungsi dan menyimpan hasilnya di variabel
$sapaan_untuk_budi = sapaPengguna("Budi");
echo $sapaan_untuk_budi . "<br>";

// Memanggil fungsi dengan input yang berbeda
echo sapaPengguna("Citra") . "<br>";
echo "<hr>";


//======================================================================
// 7. ARRAY LANJUTAN (ASSOCIATIVE & PERULANGAN DENGAN FOREACH)
//======================================================================

echo "<h2>--- Array Lanjutan (Associative Array) ---</h2>";

// Array Associative menggunakan 'key' (kunci) yang kita tentukan sendiri, bukan indeks angka.
$data_mahasiswa = [
"nama" => "Dewi Lestari",
"nim" => "12345678",
"jurusan" => "Teknik Informatika",
"aktif" => true
];

// Mengakses datanya menggunakan key
echo "Nama Mahasiswa: " . $data_mahasiswa["nama"] . "<br>";
echo "Jurusan: " . $data_mahasiswa["jurusan"] . "<br>";

// Menggunakan perulangan 'foreach' untuk menampilkan semua isi array
echo "<h3>Profil Lengkap:</h3>";
foreach ($data_mahasiswa as $key => $value) {
// Jika nilainya boolean, kita ubah jadi teks 'Ya' atau 'Tidak'
if (is_bool($value)) {
$value = $value ? 'Ya' : 'Tidak';
}
echo ucfirst($key) . ": " . $value . "<br>"; // ucfirst() untuk membuat huruf pertama jadi kapital
}

?>