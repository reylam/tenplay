<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Game - Flappy Bird</title>
    <link href="https://fonts.googleapis.com/css?family=Squada+One&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        const baseUrl = @json(asset('flappy-bird'));
    </script>
    <link rel="stylesheet" href="{{ asset('flappy-bird/style.css') }}">
</head>

<body>
    <a href="{{ route('dashboard') }}" class="absolute top-5 left-5 px-5 py-5 rounded-full bg-[#011025]">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
            class="bi bi-arrow-left font-bold" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
        </svg>
    </a>
    <canvas id="canvas" width="276" height="414"></canvas>
    <script src="{{ asset('flappy-bird/game.js') }}"></script>
</body>

</html>
