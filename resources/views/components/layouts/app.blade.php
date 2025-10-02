<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Server Simulation' }}</title>

    @vite('resources/css/app.css')
    @livewireStyles
</head>
<body class="bg-gray-100">

    <!-- konten akan masuk di sini -->
    {{ $slot }}

    @livewireScripts
    @vite('resources/js/app.js')
</body>
</html>
