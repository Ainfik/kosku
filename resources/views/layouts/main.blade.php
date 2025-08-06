<!-- resources/views/layouts/main.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KosKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-blue-900 text-white p-4">
            <h1 class="text-2xl font-bold mb-8">KosKu</h1>
            <ul class="space-y-4">
                <li><a href="/dashboard" class="hover:text-gray-300">🏠 Dashboard</a></li>
                <li><a href="#" class="hover:text-gray-300">🛏️ Kamar</a></li>
                @if(auth()->user()->role === 'admin')
                    <li><a href="#" class="hover:text-gray-300">👥 Penyewa</a></li>
                    <li><a href="#" class="hover:text-gray-300">💳 Pembayaran</a></li>
                    <li><a href="#" class="hover:text-gray-300">⚙️ Pengaturan</a></li>
                @endif
                <li><form method="POST" action="/logout">@csrf <button class="hover:text-gray-300">🚪 Logout</button></form></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-6">
            @yield('content')
        </div>
    </div>
</body>
</html>