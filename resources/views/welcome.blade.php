<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lead Management')</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-600">Lead Management</a>

            <div class="flex space-x-6 text-gray-700 font-medium">
                <a href="{{ route('leads.index') }}" class="hover:text-blue-600">Dashboard</a>
                <a href="{{ route('leads.create') }}" class="hover:text-blue-600">Add Lead</a>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main class="max-w-5xl mx-auto mt-10 px-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-md mt-16">
        <div class="max-w-7xl mx-auto px-6 py-4 text-center text-gray-600">
            © {{ date('Y') }} Lead Management System. All Rights Reserved.
        </div>
    </footer>

</body>
</html>
