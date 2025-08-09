<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KosKu')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-[#0046FF] text-white p-4 flex justify-between">
        <a href="{{ route('dashboard') }}" class="text-lg font-bold">KosKu</a>
        <div>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-red-500 px-3 py-1 rounded-full hover:bg-red-600">Logout</button>
            </form>
        </div>
    </nav>

    <div>
        @yield('content')
    </div>
</body>
</html>