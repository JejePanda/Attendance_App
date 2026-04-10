<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Attendance</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-purple-600 to-indigo-700 min-h-screen flex items-center justify-center">

    <div class="bg-white/10 backdrop-blur-lg p-8 rounded-2xl shadow-2xl w-96 border border-white/20">

        <!-- TITLE -->
        <h2 class="text-2xl font-bold text-white text-center mb-2">Create Account 🚀</h2>
        <p class="text-center text-gray-200 mb-6 text-sm">Daftar untuk mulai absensi</p>

        <!-- FORM -->
        <form method="POST" action="/register">
            @csrf

            <!-- NAME -->
            <div class="mb-4">
                <label class="text-white text-sm">Nama</label>
                <input type="text" name="name"
                    class="w-full mt-1 p-2 rounded bg-white/20 text-white placeholder-gray-300 outline-none focus:ring-2 focus:ring-purple-400"
                    placeholder="Masukkan nama">
            </div>

            <!-- EMAIL -->
            <div class="mb-4">
                <label class="text-white text-sm">Email</label>
                <input type="email" name="email"
                    class="w-full mt-1 p-2 rounded bg-white/20 text-white placeholder-gray-300 outline-none focus:ring-2 focus:ring-purple-400"
                    placeholder="Masukkan email">
            </div>

            <!-- PASSWORD -->
            <div class="mb-4">
                <label class="text-white text-sm">Password</label>
                <input type="password" name="password"
                    class="w-full mt-1 p-2 rounded bg-white/20 text-white placeholder-gray-300 outline-none focus:ring-2 focus:ring-purple-400"
                    placeholder="Masukkan password">
            </div>

            <!-- BUTTON -->
            <button class="w-full bg-white text-purple-600 font-semibold py-2 rounded-lg hover:bg-gray-200 transition">
                Register
            </button>
        </form>

        <!-- LINK -->
        <p class="text-center text-gray-200 mt-4 text-sm">
            Sudah punya akun?
            <a href="/login" class="text-white font-semibold hover:underline">Login</a>
        </p>

    </div>

</body>
</html>