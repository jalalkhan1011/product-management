<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Product Management')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('css')
</head>

<body class="bg-gray-100 font-sans text-gray-800">

    <!-- Header / Navbar -->
    <header class="bg-white shadow p-4">
        <div class="container mx-auto flex flex-wrap justify-between items-center">
            <!-- Logo / Title -->
            <h1 class="text-xl font-bold">Product Management</h1>

            <!-- Menu: Always Visible -->
            <nav class="flex flex-wrap gap-4 mt-2 md:mt-0">
                <a href="{{ url('/') }}" class="text-blue-500 hover:underline">Home</a>
                <a href="{{ route('products.index') }}" class="text-blue-500 hover:underline">Products</a>
                <a href="{{ route('categories.index') }}" class="text-blue-500 hover:underline">Category</a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-4 mt-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white shadow-inner text-center p-4 mt-6">
        &copy; {{ date('Y') }} My Laravel App
    </footer>
    @stack('js')
</body>

</html>
