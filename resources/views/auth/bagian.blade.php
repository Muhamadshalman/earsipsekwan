<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Bagian - E-Arsip</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-lg shadow-lg w-96 text-center">
        <h2 class="text-xl font-bold mb-6">Pilih Bagian Anda</h2>

        <form action="{{ route('bagian.post') }}" method="POST">
            @csrf
            <select name="bagian" class="border w-full p-2 rounded mb-4" required>
                <option value="">-- Pilih Bagian --</option>
                <option value="Umum">Umum</option>
                <option value="Keuangan">Keuangan</option>
                <option value="Persidangan">Persidangan</option>
                <option value="Fasilitasi">Fasilitasi</option>
            </select>

            <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Masuk Dashboard</button>
        </form>
    </div>
</body>
</html>
