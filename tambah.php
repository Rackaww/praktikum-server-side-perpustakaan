<?php
require 'connection.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isbn = $_POST['isbn'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];
    $sql = "INSERT INTO buku (isbn, judul, penulis) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$isbn, $judul, $penulis])) {
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku | Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#f1f5f9] min-h-screen flex items-center justify-center p-6" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <div class="w-full max-w-lg">
        <a href="index.php" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 mb-8 transition-colors group">
            <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar Inventaris
        </a>

        <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/60 p-10 border border-slate-100">
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-[#0f172a]">Tambah Koleksi</h2>
                <p class="text-slate-500 mt-2">Lengkapi formulir di bawah untuk mendaftarkan buku baru.</p>
            </div>

            <form method="POST" action="" class="space-y-6">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Nomor ISBN</label>
                    <input type="text" name="isbn" placeholder="978xxxxxxxxxx" required 
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all placeholder:text-slate-300">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Judul Lengkap</label>
                    <input type="text" name="judul" placeholder="Contoh: Filosofi Teras" required 
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all placeholder:text-slate-300">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Nama Penulis</label>
                    <input type="text" name="penulis" placeholder="Nama pengarang buku" required 
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all placeholder:text-slate-300">
                </div>

                <button type="submit" class="w-full py-5 bg-[#2563eb] hover:bg-[#1d4ed8] text-white font-bold rounded-2xl transition-all shadow-lg shadow-blue-200 mt-4 active:scale-[0.98]">
                    Simpan ke Inventaris
                </button>
            </form>
        </div>
        <p class="text-center text-slate-400 text-xs mt-10">© 2026 Perpustakaan Bagian Inventaris • Admin Panel</p>
    </div>
</body>
</html>