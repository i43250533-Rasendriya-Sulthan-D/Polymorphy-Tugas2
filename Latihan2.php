<?php

// 1. Interface (Kontrak)
// Interface memastikan semua kelas notifikasi wajib memiliki fungsi kirim()
interface Notifikasi {
    public function kirim();
}

// 2. Implementasi: Email
class Email implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui Email<br>";
    }
}

// 3. Implementasi: SMS
class SMS implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui SMS<br>";
    }
}

// 4. Implementasi: WhatsApp
class WhatsApp implements Notifikasi {
    public function kirim() {
        echo "Notifikasi dikirim melalui WhatsApp<br>";
    }
}

// --- EKSEKUSI PROGRAM ---
$notifEmail = new Email();
$notifSMS = new SMS();
$notifWA = new WhatsApp();

$notifEmail->kirim();
$notifSMS->kirim();
$notifWA->kirim();

?>