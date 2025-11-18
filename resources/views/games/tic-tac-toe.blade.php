<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Game - {{ $game->title }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Atma:wght@300;400;500;600;700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&family=Source+Code+Pro:ital,wght@0,200..900;1,200..900&display=swap"
        rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            display: flex;
            justify-content: center;
            flex-direction: column;
            align-items: center;
            text-align: center;
            background-color: #1d2649;
            height: 100vh;
            font-family: 'Atma';
            color: white;
        }

        .box {
            font-size: 90px;
            color: #011025;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #app {
            background-color: #011025;
            width: 600px;
            height: 600px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        #square {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .box {
            background-color: #1d2649;
            box-shadow: 0px 0px 10px;
            width: 200px;
            height: 200px;
        }

        .color {
            color: white;
            font-size: 50px;
            font-weight: 500;
        }

        .hide {
            display: none !important;
        }

        .game-arena {
            display: flex;
            flex-direction: column;
            gap: 3rem
        }

        .dashboard {
            width: 600px;
            padding: 5rem;
            border-radius: 10px;
            background-color: #011025;
        }
    </style>
</head>

<body>
    <a href="{{ route('dashboard') }}" class="absolute top-5 left-5 px-5 py-5 rounded-full bg-[#011025]">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
            class="bi bi-arrow-left font-bold" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
        </svg>
    </a>
    <div class="dashboard" id="dashboard">
        <div class="text-center">
            <p class="text-4xl font-bold mb-4">Welcome to TicTacToe</p>
            <form id="playerForm" onsubmit="event.preventDefault(); startGame();" class="w-full p-5">
                <div class="mb-4 flex items-center">
                    <label for="player1" class="block text-xl font-medium mr-4">Player 1</label>
                    <input type="text" id="player1" name="player1"
                        class="border border-gray-300 rounded px-3 py-2 w-full bg-transparent focus:outline-none"
                        placeholder="Enter Player 1 Name" class="bg-transparent" required />
                </div>
                <div class="mb-4 flex items-center">
                    <label for="player2" class="block text-xl font-medium mr-4">Player 2</label>
                    <input type="text" id="player2" name="player2"
                        class="border border-gray-300 rounded px-3 py-2 w-full bg-transparent focus:outline-none"
                        placeholder="Enter Player 2 Name" class="bg-transparent" required />
                </div>
                <div class="mb-4 flex items-center">
                    <label for="player2" class="block text-xl font-medium mr-4">Point</label>
                    <input type="number" id="scoreTarget" name="scoreTarget"
                        class="border border-gray-300 rounded px-3 py-2 w-full bg-transparent focus:outline-none"
                        placeholder="Target Point!" class="bg-transparent" required />
                </div>
                <button type="submit" id="startButton"
                    class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded w-full" disabled>
                    Start Game
                </button>
            </form>
        </div>
    </div>

    <div class="game-arena hide">
        <h1 class="color">TicTacToe</h1>
        <div id="app">
            <div id="square">
                <div class="box"></div>
                <div class="box"></div>
                <div class="box"></div>
                <div class="box"></div>
                <div class="box"></div>
                <div class="box"></div>
                <div class="box"></div>
                <div class="box"></div>
                <div class="box"></div>
            </div>
        </div>
        <div class="absolute right-0 top-0 w-[200px] bg-[#011025] h-screen flex flex-col gap-3 justify-center p-5">
            <div>
                <p class="text-[35px] font-bold">
                    <span id="usernamePlayer1"></span>: <span class="text-red-800">X</span>
                </p>
                <p class="text-[25px]">Score: <span id="scorePlayer1">0</span></p>
            </div>
            <div>
                <p class="text-[35px] font-bold">
                    <span id="usernamePlayer2"></span>: <span class="text-green-800">O</span>
                </p>
                <p class="text-[25px]">Score: <span id="scorePlayer2">0</span></p>
            </div>
        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('#player1, #player2, #scoreTarget');
        const startButton = document.getElementById('startButton');

        // Validasi input secara real-time
        inputs.forEach(input => {
            input.addEventListener('input', () => {
                const player1 = document.getElementById('player1').value.trim();
                const player2 = document.getElementById('player2').value.trim();
                const scoreTarget = parseInt(document.getElementById('scoreTarget').value);

                // Aktifkan tombol jika input valid
                startButton.disabled = !(player1 && player2 && scoreTarget >= 1 && scoreTarget <= 100);
            });
        });

        let boxes = document.querySelectorAll('.box');
        let turn = "X";
        let scorePlayer1 = 0;
        let scorePlayer2 = 0;
        let scoreTarget;
        let gameActive = true;

        function startGame() {
            const player1 = document.getElementById('player1').value.trim();
            const player2 = document.getElementById('player2').value.trim();
            scoreTarget = parseInt(document.getElementById('scoreTarget').value);

            if (!player1 || !player2 || !scoreTarget || scoreTarget < 1 || scoreTarget > 100) {
                alert('Please enter valid player names and score target (1-100)!');
                return;
            }

            document.getElementById('dashboard').classList.add('hide');
            document.querySelector('.game-arena').classList.remove('hide');

            document.getElementById('usernamePlayer1').innerText = player1;
            document.getElementById('usernamePlayer2').innerText = player2;
        }

        boxes.forEach(box => {
            box.addEventListener('click', () => {
                if (!gameActive || box.innerText !== '')
                    return; // Cegah klik jika game selesai atau kotak terisi
                box.innerText = turn;

                if (turn === 'X') {
                    box.style.backgroundColor = '#d5f785';
                    box.style.transform = "scale(1.02)";
                    box.style.transition = ".5s";
                } else {
                    box.style.backgroundColor = '#011025';
                    box.style.color = "white";
                    box.style.transform = "scale(0.97)";
                    box.style.transition = ".5s";
                }

                checkWin();
                turn = turn === 'X' ? 'O' : 'X'; // Ganti giliran
            });
        });

        function checkWin() {
            const winPatterns = [
                [0, 1, 2],
                [3, 4, 5],
                [6, 7, 8], // Rows
                [0, 3, 6],
                [1, 4, 7],
                [2, 5, 8], // Columns
                [0, 4, 8],
                [2, 4, 6] // Diagonals
            ];

            let winner = null;

            for (const pattern of winPatterns) {
                const [a, b, c] = pattern;
                if (
                    boxes[a].innerText &&
                    boxes[a].innerText === boxes[b].innerText &&
                    boxes[b].innerText === boxes[c].innerText
                ) {
                    winner = boxes[a].innerText;

                    [boxes[a], boxes[b], boxes[c]].forEach(box => {
                        box.style.border = '3px solid gold';
                        box.style.boxShadow = '0 0 15px gold';
                    });
                    break;
                }
            }

            if (winner) {
                if (winner === 'X') {
                    scorePlayer1++;
                    document.getElementById('scorePlayer1').innerText = scorePlayer1;
                } else {
                    scorePlayer2++;
                    document.getElementById('scorePlayer2').innerText = scorePlayer2;
                }

                resetBoard();

                if (scorePlayer1 >= scoreTarget) {
                    setTimeout(() => alert(`${document.getElementById('usernamePlayer1').innerText} wins the game!`), 700);
                    window.location.reload();
                } else if (scorePlayer2 >= scoreTarget) {
                    setTimeout(() => alert(`${document.getElementById('usernamePlayer2').innerText} wins the game!`), 700);
                    window.location.reload();
                }

                return;
            }

            if (Array.from(boxes).every(box => box.innerText)) {
                alert("It's a draw! No points awarded.");
                resetBoard();
            }
        }

        function resetBoard() {
            setTimeout(() => {
                boxes.forEach(box => {
                    box.innerText = ''; // Kosongkan teks
                    box.style.backgroundColor = '#1d2649'; // Reset warna latar belakang
                    box.style.color = 'white'; // Reset warna teks
                    box.style.transform = 'scale(1)'; // Reset skala
                    box.style.transition = 'none'; // Reset transisi
                    box.style.border = '';
                    box.style.boxShadow = '';
                });
                turn = 'X'; // Kembalikan giliran ke pemain pertama
            }, 600)
        }
    </script>

</body>

</html>
