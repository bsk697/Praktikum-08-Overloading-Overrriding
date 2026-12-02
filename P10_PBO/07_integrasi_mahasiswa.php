<?php
class Mahasiswa {
    private $nim;
    private $nama;
    protected $ukt = 5000000;
    public function __construct($nim, $nama) {
        $this->nim = $nim;
        $this->nama = $nama;
    }
    final public function getNim() { return $this->nim; }
    public function getNama() { return $this->nama; }
    public function setNama($nama) { $this->nama = $nama; }
    public function hitungUKT() { return $this->ukt; }
}
class MahasiswaReguler extends Mahasiswa {
    public function hitungUKT() { return $this->ukt; }
}
class MahasiswaBeasiswa extends Mahasiswa {
    public function hitungUKT() { return $this->ukt * 0.6; }
}
final class LaporanMahasiswa {
    public function tampilkan(Mahasiswa $mhs) {
        echo "NIM : " . $mhs->getNim() . "<br>";
        echo "Nama : " . $mhs->getNama() . "<br>";
        echo "UKT : Rp " . number_format(
            $mhs->hitungUKT(), 0, ',', '.'
        );
        echo "<hr>";
    }
}
$data = [
    new MahasiswaReguler("2530521025", "RSY"),
    new MahasiswaBeasiswa("110607", "FNA"),
    new MahasiswaReguler("2530521000", "AHZ")
];
$laporan = new LaporanMahasiswa();
foreach ($data as $mhs) {
    $laporan->tampilkan($mhs);
}
