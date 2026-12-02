<?php
class Mahasiswa {
    private $nim;
    private $nama;
    private $status;
    protected $ukt = 5000000;

    public function __construct($nim, $nama, $status = "premium") {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->status = $status;
    }

    final public function getNim() { return $this->nim; }
    public function getNama() { return $this->nama; }
    public function getStatus() { return $this->status; }
    
    public function setNama($nama) { $this->nama = $nama; }
    public function setStatus($status) { $this->status = $status; }
    
    public function hitungUKT() { return $this->ukt; }
    
    // Method untuk menampilkan tipe mahasiswa
    public function getTipe() {
        return "Mahasiswa";
    }
}

class MahasiswaReguler extends Mahasiswa {
    public function hitungUKT() { return $this->ukt; }
    
    public function getTipe() {
        return "Mahasiswa Reguler";
    }
}

class MahasiswaBeasiswa extends Mahasiswa {
    public function hitungUKT() { return $this->ukt * 0.6; }
    
    public function getTipe() {
        return "Mahasiswa Beasiswa";
    }
}

// Tambahan class untuk Mahasiswa International (UKT lebih mahal, misal 2x lipat)
class MahasiswaInternational extends Mahasiswa {
    public function hitungUKT() { return $this->ukt * 2; }
    
    public function getTipe() {
        return "Mahasiswa International";
    }
}

final class LaporanMahasiswa {
    public function tampilkan(Mahasiswa $mhs) {
        echo "Mahasiswa : " . $mhs->getTipe() . "<br>";
        echo "NIM           : " . $mhs->getNim() . "<br>";
        echo "Nama          : " . $mhs->getNama() . "<br>";
        echo "Status        : " . $mhs->getStatus() . "<br>";
        echo "UKT           : Rp " . number_format($mhs->hitungUKT(), 0, ',', '.');
        echo "<hr>";
    }
}

// Data objek, AHZ diubah menggunakan MahasiswaInternational
$data = [
    new MahasiswaReguler("2530521025", "RSY", "premium"),
    new MahasiswaBeasiswa("110607", "FNA", "ultra premium"),
    new MahasiswaInternational("2530521000", "AHZ", "pertamax")
];

$laporan = new LaporanMahasiswa();
foreach ($data as $mhs) {
    $laporan->tampilkan($mhs);
}
?>