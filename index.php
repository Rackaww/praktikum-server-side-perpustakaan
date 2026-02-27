<?php
require 'connection.php';

$stmt = $pdo->query("SELECT * FROM buku ORDER BY id DESC");
$buku = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris Buku | Perpustakaan Pusat</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#f8fafc] text-[#1e293b]">

    <div class="max-w-6xl mx-auto px-6 py-12">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 border-b border-slate-200 pb-8">
            <div>
                <h1 class="text-4xl font-bold text-[#0f172a] tracking-tight">Inventaris Buku</h1>
                <p class="text-slate-500 mt-2 text-lg">Manajemen koleksi buku Perpustakaan Pusat</p>
            </div>
            <a href="tambah.php" class="mt-4 md:mt-0 inline-flex items-center px-6 py-3 bg-[#2563eb] hover:bg-[#1d4ed8] text-white font-bold rounded-xl transition-all shadow-lg shadow-blue-200 group">
                <svg class="w-5 h-5 mr-2 transform group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Buku Baru
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200">
                            <th class="px-6 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider">No</th>
                            <th class="px-6 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider">ISBN</th>
                            <th class="px-6 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider">Judul Buku</th>
                            <th class="px-6 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider">Penulis</th>
                            <th class="px-6 py-5 text-sm font-bold text-slate-600 uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $no = 1; foreach($buku as $row): ?>
                        <tr class="hover:bg-blue-50/40 transition-colors group">
                            <td class="px-6 py-5 text-sm text-slate-400 font-medium"><?= $no++; ?></td>
                            <td class="px-6 py-5 text-sm font-mono text-blue-600"><?= htmlspecialchars($row['isbn']); ?></td>
                            <td class="px-6 py-5 text-sm font-bold text-slate-800"><?= htmlspecialchars($row['judul']); ?></td>
                            <td class="px-6 py-5 text-sm text-slate-600 italic"><?= htmlspecialchars($row['penulis']); ?></td>
                            <td class="px-6 py-5 text-sm">
                                <div class="flex justify-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="edit.php?id=<?= $row['id']; ?>" class="px-4 py-2 bg-amber-50 text-amber-700 font-semibold rounded-lg border border-amber-200 hover:bg-amber-100 transition-all">
                                        Edit
                                    </a>
                                    <button onclick="confirmDelete(<?= $row['id']; ?>, '<?= addslashes(htmlspecialchars($row['judul'])); ?>')" 
                                            class="px-4 py-2 bg-red-50 text-red-700 font-semibold rounded-lg border border-red-200 hover:bg-red-100 transition-all">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if(empty($buku)): ?>
                <div class="p-20 text-center">
                    <div class="inline-flex p-4 rounded-full bg-slate-50 mb-4">
                        <svg class="w-12 h-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18 18.246 18.477 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <p class="text-slate-400 italic text-lg">Belum ada koleksi buku yang terdaftar.</p>
                </div>
            <?php endif; ?>
        </div>
        
        <p class="text-center text-slate-400 text-xs mt-10">© 2026 Perpustakaan Bagian Inventaris • Raka Faiz</p>
    </div>

    <script>
        function confirmDelete(id, judul) {
            Swal.fire({
                title: 'Hapus Buku?',
                text: "Buku \"" + judul + "\" akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                background: '#ffffff',
                customClass: {
                    popup: 'rounded-[2rem]',
                    confirmButton: 'rounded-xl px-6 py-3 font-bold',
                    cancelButton: 'rounded-xl px-6 py-3 font-bold'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    
                    window.location.href = 'hapus.php?id=' + id;
                }
            })
        }
    </script>
</body>
</html>