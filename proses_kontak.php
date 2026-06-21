<?php
// Menyambungkan dengan file koneksi database Anda
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mengamankan input dari user untuk mencegah SQL Injection
    $nama  = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $email = mysqli_real_escape_string($conn, $_POST['email_user']);
    $pesan = mysqli_real_escape_string($conn, $_POST['isi_pesan']);

    // Validasi sederhana agar data tidak kosong
    if (!empty($nama) && !empty($email) && !empty($pesan)) {
        
        // Query untuk memasukkan data ke tabel kontak_pesan
        $query = "INSERT INTO kontak_pesan (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')";
        
        if (mysqli_query($conn, $query)) {
            // Jika berhasil, beri notifikasi lewat JavaScript lalu balik ke halaman utama
            echo "<script>
                    alert('Pesan Anda berhasil dikirim! Terima kasih.');
                    window.location.href = 'pert4.php#contact';
                  </script>";
            exit();
        } else {
            echo "Gagal mengirim pesan: " . mysqli_error($conn);
        }
        
    } else {
        echo "<script>
                alert('Mohon isi semua kolom form!');
                window.location.href = 'pert4.php#contact';
              </script>";
        exit();
    }
} else {
    // Jika file diakses langsung tanpa lewat form, tendang balik ke index
    header("Location: pert4.php");
    exit();
}
?>