<?php

class Inventory {
    public function checkStock($paket) {
        echo "[Inventory] Mengecek ketersediaan bahan untuk '$paket'...\n";
        return true; 
    }
}

class Discount {
    public function apply($harga, $kode) {
        if ($kode) {
            echo "[Discount] Menggunakan voucher '$kode', dapat potongan!\n";
            return $harga - 50000;
        }
        return $harga;
    }
}

class Payment {
    public function process($jumlah) {
        echo "[Payment] Memproses pembayaran sebesar Rp " . number_format($jumlah, 0, ',', '.') . "...\n";
        return true; 
    }
}

class Shipping {
    public function arrange($paket) {
        echo "[Shipping] Mengatur jadwal pengiriman katering untuk '$paket'...\n";
    }
}

class Notification {
    public function sendEmail($email) {
        echo "[Notification] Mengirim email resi dan jadwal ke $email...\n";
    }
}

// CLIENT

// ORDERAN 1
echo "--- Memproses Order Pelanggan A ---\n";
$inventory1 = new Inventory();
$discount1 = new Discount();
$payment1 = new Payment();
$shipping1 = new Shipping();
$notification1 = new Notification();

$paketA = "Paket Katering Bulanan";
$hargaA = 600000;
$voucherA = "PROMO-MHS";
$emailA = "pelanggan.a@email.com";

if ($inventory1->checkStock($paketA)) {
    $hargaA = $discount1->apply($hargaA, $voucherA);
    if ($payment1->process($hargaA)) {
        $shipping1->arrange($paketA);
        $notification1->sendEmail($emailA);
        echo "Order Pelanggan A Berhasil!\n";
    }
}

// ORDERAN 2
echo "\n--- Memproses Order Pelanggan B ---\n";
$inventory2 = new Inventory();
$discount2 = new Discount();
$payment2 = new Payment();
$shipping2 = new Shipping();
$notification2 = new Notification();

$paketB = "Paket Katering Mingguan";
$hargaB = 150000;
$voucherB = null;
$emailB = "pelanggan.b@email.com";

if ($inventory2->checkStock($paketB)) {
    $hargaB = $discount2->apply($hargaB, $voucherB);
    if ($payment2->process($hargaB)) {
        $shipping2->arrange($paketB);
        $notification2->sendEmail($emailB);
        echo "Order Pelanggan B Berhasil!\n";
    }
}