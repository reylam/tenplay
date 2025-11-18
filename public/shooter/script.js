let closeBtn = document.getElementById("close");
let instructionScreen = document.getElementById("game-instruction");
let instructionBtn = document.getElementById("instruction-btn");
let inputUsername = document.getElementById("username-input");
let playBtn = document.querySelector(".play-btn");
let continueBtn = document.getElementById("continue");

const shootSound = new Audio(`${baseUrl}/asset/audio/shoot.mp3`);
const hitSound = new Audio(`${baseUrl}/asset/audio/hit.mp3`);

closeBtn.addEventListener("click", () => {
    instructionScreen.classList.add("hide");
});

instructionBtn.addEventListener("click", () => {
    instructionScreen.classList.toggle("hide");
});

inputUsername.addEventListener("input", () => {
    if (inputUsername.value === "") {
        playBtn.disabled = true;
    } else {
        playBtn.disabled = false;
    }
});
let targets = [];

let timeElement = document.getElementById("time");
let scoreElement = document.getElementById("score");
let nameElement = document.getElementById("player-name");
let croshairElement = document.querySelector(".crosshair");
let gameArea = document.querySelector(".game-area");
let gunPlayer = document.querySelector(".player-gun");

function startGame() {
    scoreElement.innerText = score;
    nameElement.innerText = playerName;
    timeElement.innerText = time;
    startTimer();

    generateRandomTarget();
    createRandomTarget();
    createRandomTarget();
    createRandomTarget();

    window.addEventListener("mousemove", (e) => {
        let mousePositionX = e.clientX - gameArea.offsetLeft - 20;
        let mousePositionY = e.clientY - gameArea.offsetTop - 20;

        croshairElement.style.left = mousePositionX + "px";
        croshairElement.style.top = mousePositionY + "px";
    });

    window.addEventListener("keypress", () => {
        const currentSrc = gunPlayer.src;

        if (currentSrc.includes("gun1.png")) {
            gunPlayer.src = `${baseUrl}/asset/gun2.png`;
        } else {
            gunPlayer.src = `${baseUrl}/asset/gun1.png`;
        }
    });

    window.addEventListener("keydown", (e) => {
        if (e.key == "Escape") togglePause();
    });

    gameArea.addEventListener("click", (e) => {
        if (isPaused === true) return;
        const clickElement = e.target;

        if (clickElement.classList.contains("game-area")) {
            shootSound.play();
            time -= 5;
            timeElement.innerText = time;
        }
    });
}

let isPaused = false;

function togglePause() {
    if (isPaused == true) {
        isPaused = false;

        document.querySelector(".pause-modal").classList.add("hide");
    } else {
        isPaused = true;
        document.querySelector(".pause-modal").classList.remove("hide");
    }
}

continueBtn.addEventListener("click", () => {
    togglePause();
});

function randomNumberBetween(min, max) {
    return Math.random() * (max - min) + min;
}

let targetElement = document.querySelector(".targets");

function createRandomTarget() {
    let targetSelect = document.querySelector(".target-choose:checked").value;
    let randomTop = randomNumberBetween(40, 445) + "px";
    let randomLeft = randomNumberBetween(0, 750) + "px";
    let newTarget = document.createElement("img");

    newTarget.classList.add("target");
    newTarget.src = `${baseUrl}/asset/${targetSelect}.png`;
    newTarget.style.top = randomTop;
    newTarget.style.left = randomLeft;
    targets.push(newTarget);
    targetElement.appendChild(newTarget);

    newTarget.addEventListener("click", () => {
        if (isPaused === true) return;
        shootSound.play();
        score++;
        scoreElement.innerText = score;

        // Tampilkan boom
        let boomElement = document.querySelector(".boom");
        boomElement.classList.add("show");

        boomElement.style.top = croshairElement.style.top;
        boomElement.style.left = croshairElement.style.left;
        setTimeout(() => {
            newTarget.remove();
            boomElement.classList.remove("show");
        }, 200);
    });
}

function generateRandomTarget() {
    setInterval(() => {
        if (isPaused === true) return;
        createRandomTarget();
    }, 3000);
}

function startTimer() {
    let interval = setInterval(() => {
        if (isPaused === true) return;
        time--;
        timeElement.innerText = time;
        if (time <= 0) {
            clearInterval(interval);
            gameOver();
        }
    }, 1000);
}

function gameOver() {
    isPaused = true;
    document.querySelector(".gameover-modal").classList.remove("hide");
}

const saveScore = document.getElementById("save");
const restart = document.getElementById("restart");

restart.addEventListener("click", () => {
    window.location.reload();
});

save.addEventListener("click", () => {
    const scoresString = localStorage.getItem("scores");

    const scores = JSON.parse(scoresString);

    const data = {
        playerName,
        score,
    };

    if (!scores) scores = [];
    scores.push(data);

    localStorage.setItem("scores", JSON.stringify(scores));

    alert("Score Saved");
});
let score = 0;

let welcomeScreen = document.getElementById("welcome-screen");
let gameScreen = document.getElementById("game-screen");
let level = document.getElementById("level-input");

playBtn.addEventListener("click", () => {
    let gunChoice = document.querySelector(".gun-choice:checked").value;
    gunPlayer.src = `${baseUrl}/asset/${gunChoice}.png`;

    welcomeScreen.classList.add("hide");

    if (level.value === "easy") time = 30;
    else if (level.value == "medium") time = 20;
    else if (level.value == "hard") time = 15;
    else time = 30;

    playerName = document.getElementById("username-input").value;

    gameScreen.classList.remove("hide");
    startGame();
});
