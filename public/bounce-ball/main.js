const btnStartGame = document.getElementById("start-game");
const inputName = document.getElementById("name");
const inputLevel = document.getElementById("level");

let playerName;
let level;
let time;
let dx;
let dy;
let bg;

function validateInputs() {
    const levelValue = inputLevel.value;
    btnStartGame.disabled = !levelValue;
}

inputLevel.addEventListener("change", validateInputs);

btnStartGame.addEventListener("click", function (event) {
    event.preventDefault();
    console.log("input level", inputLevel.value);

    level = inputLevel.value;

    if (level == "easy") {
        time = 30;
        dx = dy = 5;
    } else if (level == "medium") {
        time = 20;
        dx = 10;
        dy = 7;
    } else if (level == "hard") {
        time = 15;
        dx = 12;
        dy = 7;
    }
    homeScreen.classList.add("hide");
    gameScreen.classList.remove("hide");

    startGame();
});

const homeScreen = document.getElementById("home-screen");
const gameScreen = document.getElementById("game-screen");
const canvas = document.getElementById("canvas");
const ctx = canvas.getContext("2d");
let isPaused = false;

function startGame() {
    bg = new Image();
    bg.src = `${baseUrl}/assets/bg2.avif`;

    window.addEventListener("keydown", (event) => {
        const playerSpeed = 5;
        if (event.key == "ArrowLeft") {
            player1.dx = -playerSpeed;
        } else if (event.key == "ArrowRight") {
            player1.dx = playerSpeed;
        } else if (event.key == "a") {
            player2.dx = -playerSpeed;
        } else if (event.key == "d") {
            player2.dx = playerSpeed;
        } else if (event.key == "Escape") {
            isPaused = !isPaused;
        }
    });

    window.addEventListener("keyup", (event) => {
        const playerSpeed = 0;
        if (event.key == "ArrowLeft") {
            player1.dx = 0;
        } else if (event.key == "ArrowRight") {
            player1.dx = 0;
        } else if (event.key == "a") {
            player2.dx = 0;
        } else if (event.key == "d") {
            player2.dx = 0;
        }
    });

    let intervalTime = setInterval(() => {
        if (isPaused == true) {
            return;
        }
        time--;
        if (time <= 0) {
            gameover();
            clearInterval(intervalTime);
        }
    }, 1000);

    bg.onload = () => {
        setInterval(() => {
            if (isPaused == true) {
                return;
            }
            ball.x += dx;
            ball.y += dy;
            player1.x += player1.dx;
            player2.x += player2.dx;

            if (player1.x < 0) {
                player1.x = 0;
            }

            if (player1.x + player1.w > canvas.width) {
                player1.x = canvas.width - player1.w;
            }

            if (player2.x < 0) {
                player2.x = 0;
            }

            if (player2.x + player2.w > canvas.width) {
                player2.x = canvas.width - player2.w;
            }

            if (ball.x + ball.r > canvas.width || ball.x < 0) {
                dx *= -1;
            }

            function resetBallPost1() {
                dx = dy = 0;
                ball.x = canvas.width / 2;
                ball.y = canvas.height / 2;
                setTimeout(function () {
                    if (level == "easy") {
                        dy = 5;
                        setTimeout(() => {
                            dx = 5;
                        }, 550);
                    } else if (level == "medium") {
                        dy = 7;
                        setTimeout(() => {
                            dx = 5;
                        }, 550);
                    } else {
                        dy = 15;
                        setTimeout(() => {
                            dx = 5;
                        }, 550);
                    }
                }, 500);
            }

            function resetBallPost2() {
                dx = dy = 0;
                ball.x = canvas.width / 2;
                ball.y = canvas.height / 2;
                setTimeout(function () {
                    if (level == "easy") {
                        dy = -5;
                        setTimeout(() => {
                            dx = 5;
                        }, 550);
                    } else if (level == "medium") {
                        dy = -7;
                        setTimeout(() => {
                            dx = 5;
                        }, 550);
                    } else {
                        dy = -15;
                        setTimeout(() => {
                            dx = 5;
                        }, 550);
                    }
                }, 500);
            }

            if (ball.y + ball.r > canvas.height) {
                player2.score++;
                resetBallPost2();
            }
            if (ball.y < 0) {
                player1.score++;
                resetBallPost1();
            }

            if (
                ball.y < player2.y + player2.h &&
                ball.x > player2.x &&
                ball.x < player2.x + player2.w &&
                ball.y > player2.y
            ) {
                dy *= -1;
            } else if (
                ball.y > player1.y &&
                ball.x > player1.x &&
                ball.x < player1.x + player1.w &&
                ball.y < player1.y + player1.h
            ) {
                dy *= -1;
            }
            draw();
        }, 1000 / 60);
    };
}

function gameover() {
    alert(
        `Game Over! \n player 1 score : ${player1.score} \n player 2 score : ${player2.score}`
    );
    window.location.reload();
}

const player1 = {
    x: canvas.width / 2 - 100,
    y: canvas.height - 100,
    w: 200,
    h: 30,
    score: 0,
    dx: 0,
};

const player2 = {
    x: canvas.width / 2 - 100,
    y: 100,
    w: 200,
    h: 30,
    score: 0,
    dx: 0,
};

const ball = {
    x: canvas.width / 2,
    y: canvas.height / 2,
    r: 10,
};
function draw() {
    ctx.drawImage(bg, 0, 0, canvas.width, canvas.height);
    ctx.fillStyle = "white";
    ctx.beginPath();
    ctx.rect(player1.x, player1.y, player1.w, player1.h);
    ctx.rect(player2.x, player2.y, player2.w, player2.h);
    ctx.fill();

    ctx.fillStyle = "black";
    ctx.font = "25px Arial";
    ctx.fillText(
        player1.score,
        player1.x + player1.w / 2,
        player1.y + player1.h / 1.3
    );

    ctx.font = "25px Arial";
    ctx.fillText(
        player2.score,
        player2.x + player2.w / 2,
        player2.y + player2.h / 1.3
    );

    ctx.beginPath();
    ctx.fillStyle = "red";
    ctx.arc(ball.x, ball.y, ball.r, 0, Math.PI * 2);
    ctx.fill();
    ctx.closePath();

    ctx.fillStyle = "white";
    ctx.font = "30px Arial";
    ctx.fillText("Time: " + time, canvas.width / 2 - 60, 50);
}
