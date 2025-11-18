<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumberjack</title>
    <link rel="stylesheet" href="{{ asset('lumberjack/css/style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<script>
    const baseUrl = @json(asset('lumberjack'));
</script>

<body>
    <a href="{{ route('dashboard') }}" class="absolute top-5 left-5 px-5 py-5 rounded-full bg-[#011025]">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
            class="bi bi-arrow-left font-bold" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
        </svg>
    </a>
    <div id="app">
        <a href="{{ route('dashboard') }}" class="absolute top-5 left-5 px-5 py-5 rounded-full bg-[#011025]">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
                class="bi bi-arrow-left font-bold" viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                    d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
            </svg>
        </a>
        <div class="game">
            <canvas id="canvas"></canvas>
        </div>
        <div class="control">
            <button class='btn-control' id="move-left">LEFT</button>
            <button class='btn-control' id="move-right">RIGHT</button>
        </div>
    </div>
    <script src="{{ asset('lumberjack/js/Helper.js') }}"></script>
    <script src="{{ asset('lumberjack/js/Helper.js') }}"></script>
    <script src="{{ asset('lumberjack/js/Person.js') }}"></script>
    <script src="{{ asset('lumberjack/js/Tree.js') }}"></script>
    <script src="{{ asset('lumberjack/js/Lumberjack.js') }}"></script>
    <script src="{{ asset('lumberjack/js/main.js') }}"></script>
</body>

</html>
