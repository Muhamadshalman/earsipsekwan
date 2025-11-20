<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - E-ARSIP</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-600">

    <div class="bg-white rounded-xl shadow-lg p-8 w-full max-w-sm">
        <!-- Logo -->
        <div class="flex justify-center mb-4">
            <img src="{{ asset('images/Logo_DPRD_Kabupaten_Sukabumi.jpg') }}" alt="Logo DPRD"
                 class="w-20 h-20 object-contain">
        </div>

        <!-- Judul -->
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            Login E-ARSIP
        </h2>

        <!-- Pesan Error -->
        @if(session('error'))
            <div class="bg-red-100 text-red-600 p-2 rounded mb-4 text-sm text-center">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 text-sm mb-1">Email</label>
                <input type="email" name="email" placeholder="Masukkan email"
                       class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-400 outline-none" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm mb-1">Password</label>
                <input type="password" name="password" placeholder="Masukkan password"
                       class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-400 outline-none" required>
            </div>

            <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold py-2 rounded-lg hover:bg-blue-700 transition duration-200">
                Login
            </button>
        </form>

        <!-- Footer -->
        <p class="text-center text-xs text-gray-500 mt-6">
            &copy; {{ date('Y') }} Sekretariat DPRD Kab. Sukabumi
        </p>
    </div>

</body>
</html>

