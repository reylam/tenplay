<html>

<head>
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab" rel="stylesheet">
    <title>RPG</title>
    <link href="{{ asset('fantasy-rpg/css/style.css') }}" rel="stylesheet" />
    <link href="{{ asset('fantasy-rpg/css/top-bar.css') }}" rel="stylesheet" />
    <link href="{{ asset('fantasy-rpg/css/game-bar.css') }}" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function loadGame() {
            document.getElementById('main-screen').style.display = 'none';
            document.getElementById('game-screen').style.display = 'block';
        }
    </script>
</head>

<body onload="loadGame()">
    <div id="main-screen">
        <h1 style="text-align: center">LOADING....</h1>
    </div>
    <div id="game-screen">
        <a href="{{ route('dashboard') }}" class="absolute top-5 left-5 px-5 py-5 rounded-full bg-[#011025] z-20">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor"
                class="bi bi-arrow-left font-bold" viewBox="0 0 16 16">
                <path fill-rule="evenodd"
                    d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8" />
            </svg>
        </a>

        <div id="wyvern-action">
            <span><span id="wyvern-action-move">Dark Claw</span></span>
            <!--<img src="assets/images/aqua-thumb.png" width="50px;" style="margin-top: 10px;"/>-->
        </div>

        <img id="wyvern-char" class="character-in-game" src="{{ asset('fantasy-rpg/assets/images/wyvern.png') }}" />

        <img id="kazuma-char" class="character-in-game"
            src="{{ asset('fantasy-rpg/assets/images/Kazuma-anime.png') }}" />
        <img id="megumin-char" class="character-in-game"
            src="{{ asset('fantasy-rpg/assets/images/Megumin-anime.png') }}" />
        <img id="aqua-char" class="character-in-game" src="{{ asset('fantasy-rpg/assets/images/Aqua-anime.png') }}" />

        <img id="pow-sfx" class="sfx-image" src="{{ asset('fantasy-rpg/assets/images/pow.png') }}" height="100px" />
        <img id="pow-sfx-2" class="sfx-image" src="{{ asset('fantasy-rpg/assets/images/pow.png') }}" height="100px" />
        <img id="pow-sfx-3" class="sfx-image" src="{{ asset('fantasy-rpg/assets/images/pow.png') }}" height="100px" />

        <h5 id="megumin-to-wyvern-damage" class="wyvern-damage">500</h5>
        <h5 id="aqua-to-wyvern-damage" class="wyvern-damage">200</h5>
        <h5 id="kazuma-to-wyvern-damage" class="wyvern-damage">100</h5>

        <h5 id="to-megumin-damage" class="char-damage">500</h5>
        <h5 id="to-aqua-damage" class="char-damage">500</h5>
        <h5 id="to-kazuma-damage" class="char-damage">500</h5>

        <div id="game-top-bar">

            <div id="final-move"></div>

            <div class="character-stat">
                <img id="megumin-thumb" class="character-avatar"
                    src="{{ asset('fantasy-rpg/assets/images/megumin-thumb.png') }}">
                <span>
                    <h4>MEGUMIN</h4>
                    <div id="megumin-hp-bar" class="hp-bar"></div>
                    <span>
                        <span id="megumin-hp"></span>
                        <span style="margin: 0 10px;">/</span>
                        <span id="megumin-max-hp"></span>
                    </span>
                </span>
            </div>
            <div class="character-stat">
                <img id="aqua-thumb" class="character-avatar"
                    src="{{ asset('fantasy-rpg/assets/images/aqua-thumb.png') }}">
                <span>
                    <h4>AQUA</h4>
                    <div id="aqua-hp-bar" class="hp-bar"></div>
                    <span>
                        <span id="aqua-hp"></span>
                        <span style="margin: 0 10px;">/</span>
                        <span id="aqua-max-hp"></span>
                    </span>
                </span>
            </div>
            <div class="character-stat">
                <img id="kazuma-thumb" class="character-avatar"
                    src="{{ asset('fantasy-rpg/assets/images/kazuma-thumb.png') }}">
                <span>
                    <h4>KAZUMA</h4>
                    <div id="kazuma-hp-bar" class="hp-bar"></div>
                    <span>
                        <span id="kazuma-hp"></span>
                        <span style="margin: 0 10px;">/</span>
                        <span id="kazuma-max-hp"></span>
                    </span>
                </span>
            </div>

            <div class="boss-stat">
                <span>
                    <h4>WYVERNOS</h4>
                    <div id="wyvern-hp-bar" class="boss-hp-bar"></div>
                    <span>
                        <span id="wyvern-hp"></span>
                        <span style="margin: 0 10px;">/</span>
                        <span id="wyvern-max-hp"></span>
                    </span>
                </span>
                <img class="character-avatar" src="{{ asset('fantasy-rpg/assets/images/wyvern-thumb.png') }}"
                    style="float: right;">
            </div>

            <div id="notification-window"></div>
        </div>

        <div id="game-menu-bar">
            <div id="megumin-menu" class="menu-actions">
                <h3>Megumin</h3>
                <button id="action-explosion">Ledakan</button>
                <button id="action-mega-blast">Mega Blast</button>
                <button id="action-mana-recharge">Isi Mana (1 Kali)</button>
            </div>

            <div id="aqua-menu" class="menu-actions">
                <h3>Aqua</h3>
                <button id="action-smack">Tonjok/Tampar</button>
                <button id="action-heal">Sembuhkan</button>
                <button id="action-salvation">Salvation (1 Kali)</button>
            </div>

            <div id="kazuma-menu" class="menu-actions">
                <h3>Kazuma</h3>
                <button id="action-stab">Cucuk</button>
                <button id="action-steal">Curi HP</button>
                <button id="action-dakunes-shield">Perisai Kegelapan (1 Kali)</button>
            </div>
        </div>

    </div>


    <div id="tutorial-screen">
    </div>

    <div id="win-screen">
        <h1 style="text-align: center; font-size: 4em;">YOU WIN!</h1>
        <button class="playButton" onclick="location.reload()">Play Again</button>
    </div>

    <div id="lose-screen">
        <h1 style="text-align: center; font-size: 4em;">GAME OVER</h1>
        <button class="playButton" onclick="location.reload()">Play Again</button>
    </div>

    <div id="tutorial-real-screen">
        <div id="tutorial-scrollable">
            <h1>Dunia Fantasi: Sang Raja Wyvern</h1>
            <p>Lagendia adalah kerajaan yang makmur dan damai. Namun suatu hari, wyvern datang dan merusak kerajaan
                tersebut.
                Kini, tiga petualang pemberani harus menghentikan serangan-serangan wyvern.</p>
            <p>
                Tujuan Anda adalah untuk Mengalahkan <b>Wyvernos, Sang Raja Wyvern.</b>
                <br />
                <img src="{{ asset('fantasy-rpg/assets/images/wyvern.png') }}" width="300px;"
                    style="margin: 20px;" />
            </p>
            <p style="width: 100% !important;">
                <img src="{{ asset('fantasy-rpg/assets/images/megumin-thumb.png') }}" width="100px"
                    style="float: left; margin: 20px; border: 1px solid rgba(0,0,0, .3); border-radius: 20px;" />
                <img src="{{ asset('fantasy-rpg/assets/images/aqua-thumb.png') }}" width="100px;"
                    style="float: left; margin: 20px; border: 1px solid rgba(0,0,0, .3); border-radius: 20px;" />
                <img src="{{ asset('fantasy-rpg/assets/images/kazuma-thumb.png') }}" width="100px;"
                    style="float: left; margin: 20px; border: 1px solid rgba(0,0,0, .3); border-radius: 20px;" />
            </p>
            <br /><br /><br /><br /><br />
            <p>
            <h2>Anggota Party</h2>
            <ul>
                <li>
                    Megumin, sang archmage yang menguasai sihir ledakan
                    <h4>Keterampilan Megumin</h4>
                    <ul>
                        <li>Explosion: Memberikan kerusakan besar kepada musuh</li>
                        <li>Mega Blast: Memberikan kerusakan luar biasa kepada musuh</li>
                        <li>Mana Recharge: Mengaktifkan semua keterampilan, mengabaikan cooldown</li>
                    </ul>
                    <br />
                </li>
                <li>
                    Aqua, sang archpriest yang menguasai sihir penyembuhan
                    <h4>Keterampilan Aqua</h4>
                    <ul>
                        <li>Smash: Memberikan kerusakan kecil kepada musuh</li>
                        <li>Heal: Menyembuhkan sejumlah HP kecil untuk party (juga menghidupkan anggota yang mati)</li>
                        <li>Salvation: Menyembuhkan HP seluruh party secara penuh</li>
                    </ul>
                    <br />
                </li>
                <li>
                    Kazuma, sang pencuri yang menguasai pertarungan jarak dekat dan Life Drain
                    <h4>Keterampilan Kazuma</h4>
                    <ul>
                        <li>Stab: Memberikan kerusakan sedang kepada musuh</li>
                        <li>Heal: Memberikan kerusakan sedang kepada musuh dan menyembuhkan dirinya sendiri</li>
                        <li>Dakunes' Shield: Seluruh anggota party tidak dapat terkena kerusakan selama 10 detik</li>
                    </ul>
                </li>
            </ul>
            </p>

            <p>
            <h2>Wyvernos</h2>
            <ul>
                <li>Wing Flap: Memberikan kerusakan sedang kepada satu anggota party</li>
                <li>Dark Claw: Memberikan kerusakan besar kepada satu anggota party</li>
                <li>Black Miasma: Memberikan kerusakan kecil kepada seluruh anggota party dan memblokir keterampilan
                    melee
                    anggota. Jika Anda beruntung, beberapa keterampilan mungkin tidak bisa digunakan lagi.</li>
                <li>Ancient Hellfire: Memberikan kerusakan besar kepada seluruh anggota party</li>
            </ul>
            <br />
            </p>

            <button id="play-game" class="playButton">Mulai Pertempuran</button>
        </div>
    </div>


    <audio id="intro-bgm" autoplay loop>
        <source src="{{ asset('fantasy-rpg/assets/sounds/320-reviving-hollow-bastion.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="lose-bgm" loop>
        <source src="{{ asset('fantasy-rpg/assets/sounds/301-dearly-beloved.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="win-bgm" loop>
        <source src="{{ asset('fantasy-rpg/assets/sounds/314-sora.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="battle-bgm" loop>
        <source src="{{ asset('fantasy-rpg/assets/sounds/524-sinister-shadows.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="hit-sound">
        <source src="{{ asset('fantasy-rpg/assets/sounds/hit-sound.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="explode-sound">
        <source src="{{ asset('fantasy-rpg/assets/sounds/explode-sound.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="explosion-sound">
        <source src="{{ asset('fantasy-rpg/assets/sounds/explosion-sound.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="heal-sound">
        <source src="{{ asset('fantasy-rpg/assets/sounds/heal-sound.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="bomb-sound">
        <source src="{{ asset('fantasy-rpg/assets/sounds/bomb-sound.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="roar-sound">
        <source src="{{ asset('fantasy-rpg/assets/sounds/roar-sound.mp3') }}" type="audio/mp3">
    </audio>

    <audio id="stab-sound">
        <source src="{{ asset('fantasy-rpg/assets/sounds/stab-sound.mp3') }}" type="audio/mp3">
    </audio>

    <script src="{{ asset('fantasy-rpg/js/config.js') }}"></script>
    <script src="{{ asset('fantasy-rpg/js/states.js') }}"></script>
    <script src="{{ asset('fantasy-rpg/js/actions.js') }}"></script>
</body>

</html>
