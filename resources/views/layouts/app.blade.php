<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'E-Arsip')</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Header -->
    <x-header />

    <!-- Container utama -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white p-4">
            <ul class="space-y-2">
                <li><a href="{{ route('arsips.index') }}" class="block p-2 hover:bg-blue-100 rounded"> Dashboard</a></li>
                <li><a href="{{ route('upload.spj')}}" class="block p-2 hover:bg-blue-100 rounded"> Upload SPJ</a></li>
                <li><a href="{{ route('riwayat.upload')}}" class="block p-2 hover:bg-blue-100 rounded"> Riwayat Upload</a></li>
                <li><a href="{{ route('profil')}}" class="block p-2 hover:bg-blue-100 rounded"> Profil</a></li>
                <li><a href="#" class="block p-2 hover:bg-blue-100 rounded"> Logout</a></li>
            </ul>
        </aside>

        <!-- Konten -->
        <main class="flex-1 p-6 bg-gray-50">
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <x-footer />

</body>
</html>
