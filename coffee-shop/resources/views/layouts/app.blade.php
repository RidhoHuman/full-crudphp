<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Coffee Shop' }}</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    @yield('content')
    
    <!-- Back to Top Button -->
    <button id="back-to-top" class="hidden fixed bottom-6 right-6 bg-coffee-700 text-white p-3 rounded-full shadow-lg hover:bg-coffee-800 transition z-50">
        ↑
    </button>
    
    @if(session('success'))
    <script>
        showToast('{{ session('success') }}', 'success');
    </script>
    @endif
    
    @if(session('error'))
    <script>
        showToast('{{ session('error') }}', 'error');
    </script>
    @endif
</body>
</html>
