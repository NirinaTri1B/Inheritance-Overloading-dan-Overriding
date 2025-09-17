<?php

// Soal 1: Buatlah class baru bernama 'pesawat' yang merupakan turunan dari class 'kendaraan'
class kendaraan {
    // Properti dasar kendaraan
    public $namaKendaraan;
    public $harga;
    
    // Metode untuk mengatur nama kendaraan
    public function setNamaKendaraan($nama) {
        $this->namaKendaraan = $nama;
    }

    // Metode untuk mengatur harga kendaraan
    public function setHarga($harga) {
        $this->harga = $harga;
    }
}

// Soal 2: Dalam class 'pesawat' yang telah dibuat, definisikan sebuah properti 'tinggiMaks' dengan sifat private 
// untuk menyatakan ketinggian maksimum pesawat dan 'kecepatanMaks' dengan sifat private untuk menyatakan kecepatan maksimum pesawat.
class pesawat extends kendaraan {
    // Properti private untuk tinggi dan kecepatan maksimum
    private $tinggiMaks;
    private $kecepatanMaks;

    // Soal 3: Buatlah sebuah method bernama 'setTinggiMaks()' untuk mensetting properti 'tinggiMaks' 
    // dan 'setKecepatanMaks()' untuk setting properti 'kecepatanMaks'.
    public function setTinggiMaks($tinggi) {
        $this->tinggiMaks = $tinggi;
    }

    public function setKecepatanMaks($kecepatan) {
        $this->kecepatanMaks = $kecepatan;
    }

    // Soal 4: Dalam class 'pesawat', buatlah method bernama 'bacaTinggiMaks()' untuk mengakses properti 'tinggiMaks'.
    public function bacaTinggiMaks() {
        return $this->tinggiMaks;
    }

    public function bacaKecepatanMaks() {
        return $this->kecepatanMaks;
    }

    // Soal 5: Dalam class 'pesawat', buatlah method bernama 'biayaOperasional()' untuk menentukan biaya operasional pesawat.
    // Soal 6: Berdasarkan ketentuan pada nomor 1 s/d 5, tentukan biaya operasional dari pesawat-pesawat ini.
    public function biayaOperasional() {
        // Logika perhitungan biaya operasional berdasarkan kondisi yang diberikan di soal
        if ($this->tinggiMaks > 5000 && $this->kecepatanMaks > 800) {
            $biaya = 0.30 * $this->harga;
        } elseif ($this->tinggiMaks >= 3000 && $this->kecepatanMaks >= 500 && $this->kecepatanMaks <= 800) {
            $biaya = 0.20 * $this->harga;
        } elseif ($this->tinggiMaks < 3000 && $this->kecepatanMaks < 500) {
            $biaya = 0.10 * $this->harga;
        } else {
            // Biaya operasional 5% jika tidak ada kondisi yang terpenuhi
            $biaya = 0.05 * $this->harga;
        }
        return $biaya;
    }
}

// Contoh implementasi dan output
// Membuat objek-objek pesawat
$boeing737 = new pesawat();
$boeing737->setNamaKendaraan("Boeing 737");
$boeing737->setHarga(2000000000); // 2.000 (juta)
$boeing737->setTinggiMaks(7500);
$boeing737->setKecepatanMaks(650);

$boeing747 = new pesawat();
$boeing747->setNamaKendaraan("Boeing 747");
$boeing747->setHarga(3500000000); // 3.500 (juta)
$boeing747->setTinggiMaks(5800);
$boeing747->setKecepatanMaks(750);

$cassa = new pesawat();
$cassa->setNamaKendaraan("Cassa");
$cassa->setHarga(750000000); // 750 (juta)
$cassa->setTinggiMaks(3500);
$cassa->setKecepatanMaks(500);

// Fungsi untuk mencetak hasil
function cetakBiayaOperasional($pesawat) {
    echo "Biaya operasional pesawat '" . $pesawat->namaKendaraan . "' dengan harga Rp " . number_format($pesawat->harga, 0, ',', '.') . " yang memiliki tinggi maksimum " . $pesawat->bacaTinggiMaks() . " feet dan kecepatan maksimum " . $pesawat->bacaKecepatanMaks() . " km/jam adalah Rp " . number_format($pesawat->biayaOperasional(), 0, ',', '.') . "<br><br>";
}

// Menampilkan output
cetakBiayaOperasional($boeing737);
cetakBiayaOperasional($boeing747);
cetakBiayaOperasional($cassa);

?>