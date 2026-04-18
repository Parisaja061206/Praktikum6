<?php
require_once 'Database.php';
if (!isset($_SESSION['admin'])) {
    header("Location: Login.php");
    exit();
}

$proyek = new Proyek();

// Handle Delete
if (isset($_GET['hapus'])) {
    $proyek->hapus($_GET['hapus']);
    header("Location: index.php");
    exit();
}

// Handle Simpan
if (isset($_POST['simpan'])) {
    $proyek->simpan($_POST['nama'], $_POST['desc'], $_FILES['berkas']);
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Kolaborasa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f4f1de; }
        .glass-card { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.3); }
        .earth-gradient { background: linear-gradient(135deg, #b9b28b 0%, #8e9775 100%); }
    </style>
</head>
<body class="text-[#3d4430] antialiased">

    <nav class="sticky top-0 z-50 px-8 py-5 flex justify-between items-center glass-card border-b border-[#b9b28b]/20">
        <div class="flex items-center gap-2">
            <div class="w-8 h-8 earth-gradient rounded-lg rotate-12"></div>
            <h1 class="text-2xl font-extrabold tracking-tighter">KOLABO<span class="text-[#8e9775]">RASA</span></h1>
        </div>
        <div class="flex items-center gap-6">
            <div class="hidden md:block text-right">
                <p class="text-[10px] uppercase tracking-[0.2em] font-bold opacity-50">Authorized Admin</p>
                <p class="text-sm font-semibold"><?= $_SESSION['admin'] ?></p>
            </div>
            <a href="logout.php" class="bg-[#3d4430] hover:bg-black text-white px-6 py-2.5 rounded-full text-xs font-bold transition-all shadow-lg active:scale-95">Sign Out</a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6 md:p-10 grid grid-cols-1 lg:grid-cols-12 gap-10">
        
        <aside class="lg:col-span-4">
            <div class="bg-white/80 p-8 rounded-[2.5rem] shadow-xl border border-[#b9b28b]/30 sticky top-28">
                <h3 class="text-xl font-extrabold mb-1 text-[#3d4430]">Create Project</h3>
                <p class="text-xs text-[#8e9775] mb-8 font-medium italic">Bagikan ide kolaborasimu hari ini.</p>
                
                <form method="POST" enctype="multipart/form-data" class="space-y-5">
                    <input type="text" name="nama" placeholder="Project Title" class="w-full bg-[#fdfcf7] border border-[#b9b28b]/20 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-[#8e9775]" required>
                    <textarea name="desc" placeholder="Brief description..." rows="3" class="w-full bg-[#fdfcf7] border border-[#b9b28b]/20 rounded-2xl px-5 py-4 outline-none focus:ring-2 focus:ring-[#8e9775]"></textarea>
                    
                    <div class="relative group h-24 border-2 border-dashed border-[#8e9775]/30 rounded-2xl flex items-center justify-center hover:border-[#8e9775] transition-all">
                        <input type="file" name="berkas" class="absolute inset-0 opacity-0 cursor-pointer" required>
                        <div class="text-center pointer-events-none">
                            <svg class="w-6 h-6 text-[#8e9775] mx-auto mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span class="text-[10px] font-bold text-[#8e9775] uppercase">Click to upload photo</span>
                        </div>
                    </div>
                    
                    <button type="submit" name="simpan" class="w-full earth-gradient text-white font-black py-5 rounded-2xl hover:brightness-110 shadow-xl shadow-[#8e9775]/20 transition-all uppercase tracking-widest text-xs">Simpan Proyek</button>
                </form>
            </div>
        </aside>

        <section class="lg:col-span-8">
            <h2 class="text-3xl font-black italic mb-8">Collections</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php 
                $list = $proyek->tampilSemua(); 
                while($d = $list->fetch_assoc()): 
                ?>
                <div class="group bg-[#fdfcf7] rounded-[2rem] overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 border border-[#b9b28b]/20">
                    
                    <div class="relative h-72 overflow-hidden p-4">
                        <div class="w-full h-full rounded-[1.5rem] overflow-hidden bg-[#e8f0fe]">
                            <img src="uploads/<?= $d['nama_file'] ?>" alt="<?= $d['nama_proyek'] ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>

                    <div class="px-8 pb-8 text-center">
                        <h4 class="text-2xl font-bold text-[#3d4430] mb-3"><?= $d['nama_proyek'] ?></h4>
                        <p class="text-sm text-gray-500 mb-8 line-clamp-3 leading-relaxed"><?= $d['deskripsi'] ?></p>

                        <div class="flex items-center justify-between gap-4">
                            <div class="flex gap-2 w-full">
                                <a href="update.php?id=<?= $d['id'] ?>" class="flex-1 bg-[#8e9775] text-white text-center py-3 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-[#7a8363] transition-colors shadow-sm">Update</a>
                                <a href="index.php?hapus=<?= $d['id'] ?>" onclick="return confirm('Hapus proyek ini?')" class="flex-1 border-2 border-red-400 text-red-500 text-center py-3 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-red-500 hover:text-white transition-all">Hapus</a>
                            </div>
                            
                            <div class="flex gap-2 text-[#8e9775] opacity-40">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" stroke-width="2"/></svg>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M14 10h4.757c1.246 0 2.25 1.004 2.25 2.25v6.75c0 1.246-1.004 2.25-2.25 2.25H5.243c-1.246 0-2.25-1.004-2.25-2.25v-6.75c0-1.246 1.004-2.25 2.25-2.25H10m4-6l-4 4m0 0l-4-4m4 4V4" stroke-width="2"/></svg>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </section>
    </main>
</body>
</html>