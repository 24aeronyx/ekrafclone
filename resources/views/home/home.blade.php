<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <title>Home</title>
</head>

<body>
    <nav class="flex justify-between m-8">

        <label>EKRAF</label>
        <ul class="flex justify-between">
            <li>1</li>
            <li></li>
        </ul>
    </nav>
</body>

</html>