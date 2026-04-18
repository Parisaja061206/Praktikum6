<?php 
require_once 'Database.php'; 
if (isset($_SESSION['admin'])) header("Location: index.php");

$error = "";
if (isset($_POST['btn_login'])) {
    if (Database::login($_POST['user'], $_POST['pass'])) {
        header("Location: index.php");
    } else {
        $error = "Akses Ditolak: Nama atau Password Salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Kolaborasa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background-color: #b9b28b; } /* Warna dasar khaki dari gambar */
    </style>
</head>
<body class="flex items-center justify-center h-screen">
    <div class="bg-[#c8c2a1] p-10 rounded-[2rem] shadow-2xl w-[450px] border border-[#8e9775]/30">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-[#3d4430]">Welcome Back!</h2>
        </div>
        
        <?php if(isset($error)): ?>
            <div class="bg-red-100 border border-red-200 text-red-700 p-3 rounded-xl mb-6 text-sm italic">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-[#3d4430] mb-2">Nama</label>
                    <input type="text" name="user" class="w-full bg-[#e8f0fe] border-none px-4 py-3 rounded-xl focus:ring-2 focus:ring-[#8e9775] outline-none transition-all shadow-inner" placeholder="Masukkan Nama" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#3d4430] mb-2">Password</label>
                    <input type="password" name="pass" class="w-full bg-white border-none px-4 py-3 rounded-xl focus:ring-2 focus:ring-[#8e9775] outline-none transition-all shadow-sm" placeholder="••••••••" required>
                </div>
                
                <div class="flex items-center gap-2 text-[#3d4430] text-sm">
                    <input type="checkbox" id="remember" class="accent-[#8e9775]">
                    <label for="remember">Remember Me</label>
                </div>

                <button type="submit" name="btn_login" class="w-full bg-[#8e9775] hover:bg-[#7a8363] text-white font-bold py-3 rounded-xl shadow-lg transition-all active:scale-95">
                    Login
                </button>

                <div class="relative flex py-2 items-center">
                    <div class="flex-grow border-t border-[#8e9775]/30"></div>
                    <span class="flex-shrink mx-4 text-[#3d4430] text-xs uppercase font-bold">Or</span>
                    <div class="flex-grow border-t border-[#8e9775]/30"></div>
                </div>

                <button type="button" class="w-full bg-white text-gray-700 font-semibold py-3 rounded-xl shadow-md border border-gray-100 flex items-center justify-center gap-2 hover:bg-gray-50 transition-all">
                    <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/action/google.svg" width="18">
                    Sign in with Google
                </button>
            </div>
        </form>
        
        <p class="mt-8 text-center text-sm text-[#3d4430]">
            Don't have an Account? <a href="#" class="font-bold hover:underline">Sign up</a>
        </p>
    </div>
</body>
</html>