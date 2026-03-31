<?php
class Inventory {
    public function checkStock($paket) { 
        echo "[Inventory] Cek stok '$paket'...\n"; 
        return true; 
    }
}
class Payment {
    public function process($jumlah) { 
        echo "[Payment] Potong saldo Rp " . number_format($jumlah, 0, ',', '.') . "...\n";
        return true; 
    }
}
class Shipping {
    public function arrange($paket) {
        echo "[Shipping] Atur kurir untuk '$paket'...\n"; 
    }
}

// CLIENT
echo "--- ORDER 1: ICHSAN ---\n";
$inventory1 = new Inventory();
$payment1 = new Payment();
$shipping1 = new Shipping();

$paketIchsan = "Katering Bulanan";
$hargaIchsan = 600000;

if ($inventory1->checkStock($paketIchsan)) {
    if ($payment1->process($hargaIchsan)) {
        $shipping1->arrange($paketIchsan);
        echo "Order Katering Ichsan Berhasil!\n";
    }
}