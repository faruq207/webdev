<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <x-admin.navbar />

    <div class="flex">
        <x-admin.sidebar />

        <div class="flex-1">

            <x-admin.header>
                {{ $title }} 
            </x-admin.header>

            <main class="p-6">
                {{ $slot }}
            </main>

        </div>
    </div>

</body>
</html>
