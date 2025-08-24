<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Newsletter Subscription</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md bg-blue-400 rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold mb-4 text-center">
            Subscribe to our newsletter
        </h1>
        <livewire:newsletter-form />
    </div>

    @livewireScripts

</body>
</html>
