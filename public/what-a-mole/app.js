const squares = document.querySelectorAll(".square");
const timeLeft = document.querySelector("#time-left");
const score = document.querySelector("#score");

let result = 0;
let hitPosition;
let currentTime = 60;
let timerId = null;

// Variabel tambahan untuk pre-game countdown
let preGameTime = 3; // Hitungan mundur sebelum game dimulai
const preGameTimer = document.createElement("h2");
document.body.insertBefore(preGameTimer, document.querySelector(".grid"));
preGameTimer.style.display = "none"; // Sembunyikan countdown awalnya

// Buat tombol Play Game
const playButton = document.createElement("button");
playButton.textContent = "Play Game";
playButton.style.display = "block";
playButton.style.margin = "20px auto";
playButton.style.padding = "10px 20px";
playButton.style.fontSize = "1.2rem";
playButton.style.cursor = "pointer";
document.body.insertBefore(playButton, document.querySelector(".grid"));

function randomSquare() {
    // Reset semua kotak
    squares.forEach((square) => {
        square.classList.remove("mole");
        square.style.backgroundImage = ""; // Reset background
    });

    // Pilih kotak acak
    let randomSquare = squares[Math.floor(Math.random() * squares.length)];
    randomSquare.classList.add("mole");
    randomSquare.style.backgroundImage = `url(${baseUrl}/mole.jpg)`;
    randomSquare.style.backgroundSize = "cover";
    randomSquare.style.backgroundPosition = "center";

    hitPosition = randomSquare.id;
}

squares.forEach((square) => {
    square.addEventListener("mousedown", () => {
        if (square.id === hitPosition) {
            result++;
            score.textContent = result;
            hitPosition = null;
        }
    });
});

function moveMole() {
    timerId = setInterval(randomSquare, 500); // Mole bergerak setiap 500ms
}

function countDown() {
    currentTime--;
    timeLeft.textContent = currentTime;

    if (currentTime === 0) {
        clearInterval(countDownTimerId);
        clearInterval(timerId);
        alert("GAME OVER! Your final score is " + result);
    }
}

// Fungsi untuk hitungan mundur sebelum game dimulai
function preGameCountDown() {
    preGameTimer.textContent = `Game starts in: ${preGameTime}`;
    preGameTime--;

    if (preGameTime < 0) {
        clearInterval(preGameTimerId);
        preGameTimer.style.display = "none"; // Sembunyikan countdown
        moveMole();
        countDownTimerId = setInterval(countDown, 1000); // Mulai countdown waktu game
    }
}

// Tambahkan event listener pada tombol Play Game
playButton.addEventListener("click", () => {
    preGameTime = 3; // Reset waktu pre-game countdown
    currentTime = 60; // Reset waktu permainan
    result = 0; // Reset skor
    score.textContent = result;
    timeLeft.textContent = currentTime;

    preGameTimer.style.display = "block"; // Tampilkan countdown
    playButton.style.display = "none"; // Sembunyikan tombol Play Game
    preGameTimerId = setInterval(preGameCountDown, 1000);
});
