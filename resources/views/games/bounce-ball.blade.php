<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Game - Bounch Ball</title>
    <link rel="stylesheet" href="{{ asset('bounce-ball/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Atma:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        const baseUrl = @json(asset('bounce-ball'));
    </script>
</head>

<body>
    <a href="{{ route('dashboard') }}" class="absolute top-5 left-5 px-5 py-5 rounded-full bg-[#011025]">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
            class="bi bi-arrow-left font-bold" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
        </svg>
    </a>
    <div id="home-screen">
        <div class="card">
            <h1 class="bounch">Bounch Ball</h1>
            <form action="">

                <label for="level">Select Level</label>
                <select id="level">
                    <option value="">Choose Level</option>
                    <option value="easy">Easy</option>
                    <option value="medium">Medium</option>
                    <option value="hard">Hard</option>
                </select>

                <button type="button" id="start-game" disabled>Start Game</button>
            </form>
        </div>
    </div>

    <div id="game-screen" class="hide">
        <canvas id="canvas" width="1000" height="600"></canvas>
    </div>

    <script src="{{ asset('bounce-ball/main.js') }}"></script>
</body>

</html>
