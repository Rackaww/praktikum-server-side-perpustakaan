<?php
require 'connection.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->execute([$id]);
$buku = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$buku) {
    die("Data buku tidak ditemukan!");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isbn = $_POST['isbn'];
    $judul = $_POST['judul'];
    $penulis = $_POST['penulis'];

    $sql = "UPDATE buku SET isbn = ?, judul = ?, penulis = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    
    if ($stmt->execute([$isbn, $judul, $penulis, $id])) {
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
    <title>Edit Buku | Perpustakaan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#f1f5f9] min-h-screen flex items-center justify-center p-6" style="font-family: 'Plus Jakarta Sans', sans-serif;">
    <div class="w-full max-w-lg">
        <a href="index.php" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-blue-600 mb-8 transition-colors group">
            <svg class="w-5 h-5 mr-2 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Batal dan Kembali
        </a>

        <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/60 p-10 border border-slate-100 text-slate-800">
            <div class="mb-10">
                <span class="px-3 py-1 bg-blue-50 text-blue-600 text-xs font-bold rounded-full uppercase tracking-wider">Mode Edit</span>
                <h2 class="text-3xl font-bold text-[#0f172a] mt-3">Perbarui Buku</h2>
                <p class="text-slate-500 mt-2">Silakan ubah informasi pada kolom di bawah ini.</p>
            </div>

            <form method="POST" action="" class="space-y-6">
                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Nomor ISBN</label>
                    <input type="text" name="isbn" value="<?= htmlspecialchars($buku['isbn']) ?>" required 
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Judul Buku</label>
                    <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required 
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-sm font-bold text-slate-700 ml-1">Penulis</label>
                    <input type="text" name="penulis" value="<?= htmlspecialchars($buku['penulis']) ?>" required 
                           class="w-full px-5 py-4 rounded-2xl bg-slate-50 border border-slate-200 focus:bg-white focus:ring-4 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all">
                </div>

                <button type="submit" class="w-full py-5 bg-amber-500 hover:bg-amber-600 text-white font-bold rounded-2xl transition-all shadow-lg shadow-amber-100 mt-4 active:scale-[0.98]">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</body>
</html>