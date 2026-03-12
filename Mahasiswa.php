<?php

class Mahasiswa 
{ 
    // Properti
    public $nim;
    public $nama; 
    public $programStudi; 

    // Method untuk mengisi data
    function setData($nim, $nama, $programStudi) 
    { 
        $this->nim = $nim; 
        $this->nama = $nama; 
        $this->programStudi = $programStudi; 
    } 

    // Method untuk mengambil data dalam bentuk array
    function getData() 
    { 
        return [ 
            'nim' => $this->nim, 
            'nama' => $this->nama, 
            'programStudi' => $this->programStudi 
        ]; 
    }

    // Method untuk menampilkan data secara langsung
    function tampilkanData()
    {
        echo "Nama: " . $this->nama . "<br>";
        echo "NIM: " . $this->nim . "<br>";
        echo "Program Studi: " . $this->programStudi . "<br>";
        echo "--------------------------<br>";
    }
}