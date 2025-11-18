<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('shooter/style.css') }}">
    <title>Shoter Game</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<script>
    const baseUrl = @json(asset('shooter'));
</script>

<body>
    <a href="{{ route('dashboard') }}" class="absolute top-5 left-5 px-5 py-5 rounded-full bg-[#011025]">
        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
            class="bi bi-arrow-left font-bold text-white" viewBox="0 0 16 16">
            <path fill-rule="evenodd"
                d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
        </svg>
    </a>
    <div class="app">
        <a href="{{ route('dashboard') }}" class="absolute top-5 left-5 px-5 py-5 rounded-full bg-[#011025]">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
                class="bi bi-arrow-left font-bold" viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                    d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
            </svg>
        </a>
        <div id="welcome-screen" class="">
            <div class="welcome-form">
                <img src="{{ asset('shooter/asset/shooter.png') }}" alt="" class="logo">
                <input type="text" class="form-control" placeholder="Input Username..." id="username-input">
                <select type="text" class="form-control" placeholder="Input level..." id="level-input">
                    <option value="" disabled selected>Select level</option>
                    <option value="easy">Easy</option>
                    <option value="medium">Medium</option>
                    <option value="hard">Hard</option>
                </select>
                <div class="guns-choice">
                    <div class="gun">
                        <img src="{{ asset('shooter/asset/gun1.png') }}" alt="GUN 1" class="gun-image">
                        <input type="radio" class="radio gun-choice" name="gun" value="gun1">
                    </div>
                    <div class="gun">
                        <img src="{{ asset('shooter/asset/gun2.png') }}" alt="GUN 2" class="gun-image">
                        <input type="radio" class="radio gun-choice" name="gun" value="gun2">
                    </div>
                </div>
                <div class="target-choice">
                    <div class="gun">
                        <img src="{{ asset('shooter/asset/target1.png') }}" alt="TARGET 1" class="target-image">
                        <input type="radio" class="radio target-choose" name="target-choice" value="target1">
                    </div>
                    <div class="gun">
                        <img src="{{ asset('shooter/asset/target2.png') }}" alt="TARGET 2" class="target-image">
                        <input type="radio" class="radio target-choose" name="target-choice" value="target2">
                    </div>
                    <div class="gun">
                        <img src="{{ asset('shooter/asset/target3.png') }}" alt="TARGET 3" class="target-image">
                        <input type="radio" class="radio target-choose" name="target-choice" value="target3">
                    </div>
                </div>

                <div class="buttons">
                    <button class="play-btn" disabled>Play game</button>
                    <button class="instruction-btn" id="instruction-btn">Instruction</button>
                </div>
            </div>
            <div class="game-instruction" id="game-instruction">
                <div class="instruction-title">
                    <p>How to play game</p>
                </div>
                <div class="instruction-text">
                    <button id="close" class="close">X</button>
                    <ol>
                        <li>Input Username</li>
                        <li>Point the pointer at the target</li>
                        <li>Click to shoot </li>
                        <li>Get as many points as possible</li>
                        <li>Enjoy!</li>
                    </ol>
                </div>
            </div>
        </div>
        <div id="game-screen" class="hide">
            <div class="game-area">
                <div class="game-stats">
                    <span id="player-name"></span>
                    <span>Score: <span id="score"></span></span>
                    <span>Time: <span id="time"></span></span>
                </div>
                <div class="targets">
                </div>

                <img src="{{ asset('shooter/asset/gun2.png') }}" alt="Gun" class="player-gun">
                <img src="{{ asset('shooter/asset/pointer.png') }}" alt="" class="crosshair">
                <img src="{{ asset('shooter/asset/boom.png') }}" class="boom">

                <div class="pause-modal hide">
                    <h3>PAUSED</h3>
                    <button id="continue">Continue</button>
                </div>

                <div class="gameover-modal hide">
                    <div class="">
                        <h3>Game Over</h3>
                        <button id="save">Save Score</button>
                        <button id="restart">Restart</button>
                    </div>
                </div>
            </div>
            <div class="leaderboard"></div>
        </div>
    </div>
    <script src="{{ asset('shooter/script.js') }}"></script>
</body>

</html>
