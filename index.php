<?php
include "Mahasiswa.php"; 

// Objek Pertama di materi
$mahasiswaTI = new Mahasiswa(); 
$mahasiswaTI->setData('A11.2000.00001', 'Fulan', 'Teknik Informatika'); 
echo "Hasil print_r Objek 1:<br>";
print_r($mahasiswaTI->getData()); 
echo "<br><br>";

// Latihan 1 Membuat 2 Objek Baru
// Objek Kedua
$mahasiswaSI = new Mahasiswa();
$mahasiswaSI->setData('A12.2023.12345', 'Budi Santoso', 'Sistem Informasi');

// Objek Ketiga
$mahasiswaDKV = new Mahasiswa();
$mahasiswaDKV->setData('A14.2023.54321', 'Siti Aminah', 'DKV');

// Memanggil Method tampilkanData() 
echo "Daftar Mahasiswa:<br>";
$mahasiswaTI->tampilkanData();
$mahasiswaSI->tampilkanData();
$mahasiswaDKV->tampilkanData();
?>