<?php
class Pegawai {
    private $nip;
    private $nama;
    private $status;
    protected $gajiPokok = 4000000;

    public function __construct($nip, $nama, $status = "tetap") {
        $this->nip = $nip;
        $this->nama = $nama;
        $this->status = $status;
    }

    // Menggunakan final agar NIP tidak bisa di-override oleh class anak
    final public function getNip() { return $this->nip; }
    public function getNama() { return $this->nama; }
    public function getStatus() { return $this->status; }
    
    public function setNama($nama) { $this->nama = $nama; }
    public function setStatus($status) { $this->status = $status; }
    
    public function hitungGaji() { return $this->gajiPokok; }
    
    public function getTipePegawai() {
        return "Pegawai Umum";
    }
}

// Class turunan 1: Pegawai Tetap
class PegawaiTetap extends Pegawai {
    public function hitungGaji() { 
        // Pegawai tetap mendapat tunjangan tambahan
        return $this->gajiPokok + 1500000; 
    }
    
    public function getTipePegawai() {
        return "Pegawai Tetap";
    }
}

// Class turunan 2: Pegawai Kontrak
class PegawaiKontrak extends Pegawai {
    public function hitungGaji() { 
        // Pegawai kontrak gaji pokok dikali persentase tertentu
        return $this->gajiPokok * 0.8; 
    }
    
    public function getTipePegawai() {
        return "Pegawai Kontrak";
    }
}

// Class turunan 3: Pegawai Freelance
class PegawaiFreelance extends Pegawai {
    public function hitungGaji() { 
        return $this->gajiPokok * 0.5; 
    }
    
    public function getTipePegawai() {
        return "Pegawai Freelance";
    }
}

// Class laporan bersifat final
final class LaporanPegawai {
    public function tampilkanTabel(array $dataPegawai) {
        echo "<style>
                table { border-collapse: collapse; width: 100%; font-family: Arial, sans-serif; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                th { background-color: #f2f2f2; }
              </style>";
        
        echo "<h2>Laporan Data Pegawai</h2>";
        echo "<table>";
        echo "<tr>
                <th>No</th>
                <th>Pegawai</th>
                <th>NIP</th>
                <th>Nama</th>
                <th>Status</th>
                <th>Total Gaji</th>
              </tr>";
        
        $no = 1;
        foreach ($dataPegawai as $peg) {
            echo "<tr>";
            echo "<td>" . $no++ . "</td>";
            echo "<td>" . $peg->getTipePegawai() . "</td>";
            echo "<td>" . $peg->getNip() . "</td>";
            echo "<td>" . $peg->getNama() . "</td>";
            echo "<td>" . $peg->getStatus() . "</td>";
            echo "<td>Rp " . number_format($peg->hitungGaji(), 0, ',', '.') . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    }
}

// Data objek pegawai sesuai permintaanmu
$dataPegawai = [
    new PegawaiTetap("67", "Prikitiw", "Serabutan"),
    new PegawaiKontrak("6767", "Apud", "Kantoran"),
    new PegawaiFreelance("676767", "Ahmad Habibi", "Wakil Presiden")
];

$laporan = new LaporanPegawai();
$laporan->tampilkanTabel($dataPegawai);
?>