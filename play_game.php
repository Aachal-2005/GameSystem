
<?php
require_once "db.php";
require_once "auth.php";

require_login();

if (!isset($_GET['id'])) {
    die("Game ID not found!");
}

$game_id = (int)$_GET['id'];

$stmt = $pdo->prepare(
    "SELECT * FROM games WHERE id = ? AND status = 'active'"
);
$stmt->execute([$game_id]);
$game = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$game) {
    die("Game not found!");
}

$gameName = $game['game_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($gameName) ?> | GameZone</title>

<style>
* { box-sizing: border-box; }

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #17132d;
    color: white;
    text-align: center;
}

header {
    background: #251d46;
    padding: 15px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

header a {
    color: white;
    text-decoration: none;
}

.container {
    max-width: 900px;
    margin: 30px auto;
    padding: 15px;
}

.game-box {
    background: #251d46;
    border-radius: 15px;
    padding: 20px;
    min-height: 400px;
}

button {
    background: #9b5cff;
    color: white;
    border: none;
    padding: 11px 18px;
    border-radius: 8px;
    cursor: pointer;
    margin: 5px;
    font-size: 15px;
}

button:hover { background: #7438d8; }

#score {
    font-size: 23px;
    margin: 15px;
    color: #f4d35e;
}

canvas {
    background: white;
    border-radius: 10px;
    max-width: 100%;
    touch-action: manipulation;
}

.grid {
    display: grid;
    grid-template-columns: repeat(6, 48px);
    gap: 5px;
    justify-content: center;
    margin: 20px auto;
}

.cell {
    width: 48px;
    height: 48px;
    border-radius: 7px;
    font-size: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.board2048 {
    display: grid;
    grid-template-columns: repeat(4, 65px);
    gap: 7px;
    justify-content: center;
    background: #776e65;
    padding: 8px;
    border-radius: 10px;
    width: max-content;
    margin: 20px auto;
}

.tile {
    width: 65px;
    height: 65px;
    background: #eee4da;
    color: #333;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
    font-weight: bold;
}

.chessboard {
    display: grid;
    grid-template-columns: repeat(8, 42px);
    justify-content: center;
    margin: 20px auto;
}

.chesscell {
    height: 42px;
    width: 42px;
    font-size: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    margin: 0;
    padding: 0;
    border-radius: 0;
}

.light { background: #f0d9b5; color: #222; }
.dark { background: #b58863; color: #222; }

.control-btn {
    min-width: 90px;
    font-size: 19px;
}

@media(max-width:500px) {
    .grid {
        grid-template-columns: repeat(6, 40px);
        gap: 3px;
    }
    .cell {
        width: 40px;
        height: 40px;
    }
    .chessboard {
        grid-template-columns: repeat(8, 36px);
    }
    .chesscell {
        width: 36px;
        height: 36px;
        font-size: 21px;
    }
}
</style>
</head>

<body>

<header>
    <h2>🎮 GameZone</h2>
    <a href="home.php">← Back to Home</a>
</header>

<div class="container">
    <h1><?= htmlspecialchars($gameName) ?></h1>

    <div class="game-box">
        <div id="score">Score: 0</div>

        <div id="gameArea">
            <h2>Welcome to <?= htmlspecialchars($gameName) ?>!</h2>
            <p>Click Start Game to play.</p>
            <button onclick="startGame()">Start Game</button>
        </div>
    </div>
</div>

<script>

let score = 0;
let gameStarted = false;
let animationId = null;
let keyHandler = null;

const gameId = <?= $game_id ?>;
const area = document.getElementById("gameArea");

function updateScore() {
    document.getElementById("score").innerText = "Score: " + score;
}

function startGame() {

    score = 0;
    gameStarted = true;

    if (animationId) cancelAnimationFrame(animationId);
    if (keyHandler) document.removeEventListener("keydown", keyHandler);

    animationId = null;
    keyHandler = null;
    updateScore();

    const games = {
        1: startSubwayRunner,
        2: startTemple,
        3: startCandy,
        4: startArrowEscape,
        5: startCarRacing,
        6: startCarrom,
        7: startChess,
        8: startLudo,
        9: startBubble,
        10: start2048
    };

    if (games[gameId]) {
        games[gameId]();
    } else {
        area.innerHTML = "<h2>Game not found!</h2>";
    }
}

function finishGame() {

    if (!gameStarted) return;

    gameStarted = false;

    if (animationId) cancelAnimationFrame(animationId);
    if (keyHandler) document.removeEventListener("keydown", keyHandler);

    animationId = null;
    keyHandler = null;

    fetch("save_game_result.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "points=" + score
    })
    .then(response => response.text())
    .then(data => {

        if (data.trim() !== "Score saved successfully!") {
            throw new Error(data);
        }

        alert("🎉 Score saved successfully! Your score: " + score);

        area.innerHTML = `
            <h2>🎉 Game Completed!</h2>
            <h3>Your Score: ${score}</h3>
            <button onclick="startGame()">Play Again</button>
            <button onclick="location.href='home.php'">Home</button>
        `;
    })
    .catch(error => {
        alert("Unable to save score: " + error.message);
        gameStarted = true;
    });
}

function gameButtons() {
    return `<button onclick="finishGame()">Save Score & Finish</button>`;
}

// 1. SUBWAY RUNNER

function startSubwayRunner() {

    area.innerHTML = `
        <h2>🏃 Subway Runner</h2>
        <p>Press SPACE / UP ARROW or tap to jump.</p>
        <canvas id="c" width="700" height="300"></canvas>
        <p id="msg">Keep Running!</p>
        ${gameButtons()}
    `;

    const c = document.getElementById("c");
    const ctx = c.getContext("2d");

    let y = 220, velocity = 0, jumping = false;
    let obstacles = [], frame = 0, dead = false;

    function jump() {
        if (!dead && !jumping) {
            velocity = -13;
            jumping = true;
        }
    }

    keyHandler = e => {
        if (e.code === "Space" || e.code === "ArrowUp") {
            e.preventDefault();
            jump();
        }
    };

    document.addEventListener("keydown", keyHandler);
    c.addEventListener("click", jump);

    function draw() {
        if (!gameStarted || dead) return;

        ctx.fillStyle = "#cceaff";
        ctx.fillRect(0, 0, 700, 300);
        ctx.fillStyle = "#555";
        ctx.fillRect(0, 270, 700, 30);

        y += velocity;
        velocity += 0.7;

        if (y >= 220) {
            y = 220;
            velocity = 0;
            jumping = false;
        }

        ctx.fillStyle = "#8b42ed";
        ctx.fillRect(80, y, 35, 50);

        frame++;

        if (frame % 85 === 0) {
            obstacles.push({x:700, y:225});
        }

        obstacles.forEach(o => {
            o.x -= 5;
            ctx.fillStyle = "#e63946";
            ctx.fillRect(o.x, o.y, 30, 45);

            if (80 < o.x + 30 && 115 > o.x &&
                y < o.y + 45 && y + 50 > o.y) {
                dead = true;
            }
        });

        obstacles = obstacles.filter(o => o.x > -40);

        if (frame % 10 === 0) {
            score++;
            updateScore();
        }

        if (dead) {
            document.getElementById("msg").innerText =
                "💥 Game Over! Score: " + score;
            return;
        }

        animationId = requestAnimationFrame(draw);
    }

    draw();
}

// 2. TEMPLE ADVENTURE

function startTemple() {

    area.innerHTML = `
        <h2>🏛 Temple Adventure</h2>
        <p>Move with arrow keys and collect coins. Avoid rocks!</p>
        <canvas id="c" width="500" height="400"></canvas>
        <p id="msg">Collect the coins!</p>
        ${gameButtons()}
    `;

    const c = document.getElementById("c");
    const ctx = c.getContext("2d");

    let player = {x:230,y:320};
    let coins = [];
    let rocks = [];
    let frame = 0;
    let dead = false;

    function spawn() {
        coins.push({x:30+Math.random()*420,y:-20});
        if (frame % 2 === 0) {
            rocks.push({x:30+Math.random()*420,y:-30});
        }
    }

    keyHandler = e => {
        if (!gameStarted || dead) return;
        if (e.key === "ArrowLeft") player.x -= 20;
        if (e.key === "ArrowRight") player.x += 20;
        if (e.key === "ArrowUp") player.y -= 20;
        if (e.key === "ArrowDown") player.y += 20;
        player.x = Math.max(0,Math.min(450,player.x));
        player.y = Math.max(0,Math.min(350,player.y));
    };

    document.addEventListener("keydown",keyHandler);

    function draw() {
        if (!gameStarted || dead) return;

        ctx.fillStyle = "#e9d7b0";
        ctx.fillRect(0,0,500,400);

        ctx.fillStyle = "#a66b32";
        ctx.fillRect(160,30,180,100);
        ctx.fillStyle = "#704020";
        ctx.fillRect(185,65,130,65);

        frame++;
        if (frame % 55 === 0) spawn();

        ctx.font = "30px Arial";
        ctx.fillText("🧍",player.x,player.y+25);

        coins.forEach(o => {
            o.y += 3;
            ctx.fillText("🪙",o.x,o.y);

            if (Math.abs(player.x-o.x)<30 &&
                Math.abs(player.y-o.y)<30) {
                o.y = 500;
                score += 10;
                updateScore();
            }
        });

        rocks.forEach(o => {
            o.y += 4;
            ctx.fillText("🪨",o.x,o.y);

            if (Math.abs(player.x-o.x)<25 &&
                Math.abs(player.y-o.y)<25) {
                dead = true;
            }
        });

        coins = coins.filter(o=>o.y<420);
        rocks = rocks.filter(o=>o.y<420);

        if (dead) {
            document.getElementById("msg").innerText =
                "💥 Game Over! Score: " + score;
            return;
        }

        animationId = requestAnimationFrame(draw);
    }

    draw();
}

// 3. CANDY CRUSH

function startCandy() {

    area.innerHTML = `
        <h2>🍬 Candy Crush Puzzle</h2>
        <p>Click two neighbouring candies to swap them.</p>
        <div id="candyBoard" class="grid"></div>
        <p id="msg">Match candies to earn points!</p>
        ${gameButtons()}
    `;

    const colors = ["🍬","🍭","🍫","🍒","🍇","🍊"];
    let board = [];

    for (let i=0;i<36;i++) {
        board.push(Math.floor(Math.random()*6));
    }

    let selected = -1;

    function render() {
        const b = document.getElementById("candyBoard");
        b.innerHTML = "";

        board.forEach((v,i)=>{
            const cell = document.createElement("button");
            cell.className = "cell";
            cell.style.background = "#ffffff";
            cell.textContent = colors[v];
            cell.onclick = ()=>selectCandy(i);
            b.appendChild(cell);
        });
    }

    function selectCandy(i) {
        if (!gameStarted) return;

        if (selected === -1) {
            selected = i;
            document.querySelectorAll(".cell")[i].style.outline =
                "3px solid yellow";
            return;
        }

        const adjacent =
            Math.abs(selected-i) === 1 ||
            Math.abs(selected-i) === 6;

        if (adjacent) {
            [board[selected],board[i]] = [board[i],board[selected]];

            if (Math.random() > 0.25) {
                score += 10;
                updateScore();
            }

            document.getElementById("msg").innerText =
                "Nice move! Keep matching candies.";
        }

        selected = -1;
        render();
    }

    render();
}

// 4. ARROW ESCAPE

function startArrowEscape() {

    area.innerHTML = `
        <h2>🏹 Arrow Escape</h2>
        <p>Move the player and avoid falling blocks.</p>
        <canvas id="c" width="500" height="400"></canvas>
        <p id="msg">Avoid the blocks!</p>
        ${gameButtons()}
    `;

    const c = document.getElementById("c");
    const ctx = c.getContext("2d");

    let x = 230;
    let blocks = [];
    let frame = 0;
    let dead = false;

    keyHandler = e => {
        if (e.key==="ArrowLeft") x -= 25;
        if (e.key==="ArrowRight") x += 25;
        x = Math.max(0,Math.min(460,x));
    };

    document.addEventListener("keydown",keyHandler);

    function draw() {
        if (!gameStarted || dead) return;

        ctx.fillStyle = "#dceeff";
        ctx.fillRect(0,0,500,400);

        ctx.fillStyle = "#7137a8";
        ctx.fillRect(x,340,40,40);

        frame++;

        if (frame%45===0) {
            blocks.push({x:Math.random()*460,y:-30});
        }

        blocks.forEach(b=>{
            b.y += 4;
            ctx.fillStyle = "#e63946";
            ctx.fillRect(b.x,b.y,35,35);

            if (x < b.x+35 && x+40 > b.x &&
                340 < b.y+35 && 380 > b.y) dead=true;
        });

        blocks = blocks.filter(b=>b.y<420);

        if (frame%10===0) {
            score++;
            updateScore();
        }

        if (dead) {
            document.getElementById("msg").innerText =
                "💥 Game Over! Score: " + score;
            return;
        }

        animationId = requestAnimationFrame(draw);
    }

    draw();
}

// 5. CAR RACING

function startCarRacing() {

    area.innerHTML = `
        <h2>🏎 Car Racing</h2>
        <p>Use LEFT / RIGHT arrow keys.</p>
        <canvas id="c" width="500" height="500"></canvas>
        <div>
            <button class="control-btn" id="leftBtn">⬅ LEFT</button>
            <button class="control-btn" id="rightBtn">RIGHT ➡</button>
        </div>
        <p id="msg">🚦 Race Started!</p>
        ${gameButtons()}
    `;

    const c = document.getElementById("c");
    const ctx = c.getContext("2d");

    const lanes = [100,250,400];
    let lane = 1;
    let cars = [];
    let frame = 0;
    let offset = 0;
    let dead = false;

    function left() { if(lane>0 && !dead) lane--; }
    function right() { if(lane<2 && !dead) lane++; }

    keyHandler = e => {
        if(e.key==="ArrowLeft" || e.key==="a") left();
        if(e.key==="ArrowRight" || e.key==="d") right();
    };

    document.addEventListener("keydown",keyHandler);
    document.getElementById("leftBtn").onclick=left;
    document.getElementById("rightBtn").onclick=right;

    function car(x,y,color) {
        ctx.fillStyle=color;
        ctx.fillRect(x-22,y,44,70);
        ctx.fillStyle="#bde7ff";
        ctx.fillRect(x-14,y+10,28,18);
        ctx.fillStyle="#222";
        ctx.fillRect(x-19,y+48,8,15);
        ctx.fillRect(x+11,y+48,8,15);
    }

    function draw() {
        if(!gameStarted || dead) return;

        ctx.fillStyle="#25834b";
        ctx.fillRect(0,0,500,500);
        ctx.fillStyle="#333";
        ctx.fillRect(35,0,430,500);

        offset=(offset+7)%60;
        ctx.fillStyle="white";

        for(let y=-60+offset;y<500;y+=60) {
            ctx.fillRect(178,y,5,30);
            ctx.fillRect(321,y,5,30);
        }

        car(lanes[lane],400,"#9b5cff");

        frame++;

        if(frame%65===0) {
            let l=Math.floor(Math.random()*3);
            cars.push({lane:l,y:-80});
        }

        cars.forEach(o=>{
            o.y += 5 + Math.min(score/100,5);
            car(lanes[o.lane],o.y,"#e63946");

            if(lane===o.lane && o.y>335 && o.y<460) {
                dead=true;
            }
        });

        cars=cars.filter(o=>o.y<550);

        if(frame%10===0) {
            score++;
            updateScore();
        }

        if(dead) {
            document.getElementById("msg").innerText =
                "💥 Game Over! Score: "+score;
            return;
        }

        animationId=requestAnimationFrame(draw);
    }

    draw();
}

// 6. CARROM BOARD

function startCarrom() {

    area.innerHTML = `
        <h2>🎯 Carrom Board</h2>
        <p>Click a coin to strike it into a pocket.</p>
        <canvas id="c" width="420" height="420"></canvas>
        <p id="msg">Hit the coins!</p>
        ${gameButtons()}
    `;

    const c=document.getElementById("c");
    const ctx=c.getContext("2d");

    let coins=[
        {x:210,y:170},{x:170,y:210},{x:250,y:210},
        {x:210,y:250},{x:210,y:210}
    ];

    function draw() {
        ctx.fillStyle="#d9a65a";
        ctx.fillRect(0,0,420,420);

        ctx.strokeStyle="#693c20";
        ctx.lineWidth=5;
        ctx.strokeRect(15,15,390,390);

        [[25,25],[395,25],[25,395],[395,395]].forEach(p=>{
            ctx.fillStyle="#222";
            ctx.beginPath();
            ctx.arc(p[0],p[1],12,0,Math.PI*2);
            ctx.fill();
        });

        coins.forEach(o=>{
            ctx.fillStyle="#222";
            ctx.beginPath();
            ctx.arc(o.x,o.y,13,0,Math.PI*2);
            ctx.fill();
        });

        ctx.fillStyle="#fff";
        ctx.beginPath();
        ctx.arc(210,350,17,0,Math.PI*2);
        ctx.fill();
    }

    c.onclick=e=>{
        if(!gameStarted || coins.length===0) return;

        const rect=c.getBoundingClientRect();
        const x=(e.clientX-rect.left)*420/rect.width;
        const y=(e.clientY-rect.top)*420/rect.height;

        let index=coins.findIndex(o=>
            Math.hypot(o.x-x,o.y-y)<35
        );

        if(index>=0) {
            coins.splice(index,1);
            score+=20;
            updateScore();
            document.getElementById("msg").innerText="Great Strike!";
            draw();
        }
    };

    draw();
}

// 7. CHESS MASTER

function startChess() {

    area.innerHTML = `
        <h2>♟ Chess Master</h2>
        <p>Select a piece and then select its destination.</p>
        <div id="chess" class="chessboard"></div>
        <p id="msg">White's turn</p>
        ${gameButtons()}
    `;

    const white=["♖","♘","♗","♕","♔","♗","♘","♖"];
    const black=["♜","♞","♝","♛","♚","♝","♞","♜"];

    let board=[
        [...black],
        Array(8).fill("♟"),
        ...Array.from({length:4},()=>Array(8).fill("")),
        Array(8).fill("♙"),
        [...white]
    ];

    let selected=null;
    let turn="white";

    function render() {
        const el=document.getElementById("chess");
        el.innerHTML="";

        board.forEach((row,r)=>{
            row.forEach((piece,col)=>{
                const b=document.createElement("button");
                b.className="chesscell "+((r+col)%2?"dark":"light");
                b.textContent=piece;
                b.onclick=()=>move(r,col);
                el.appendChild(b);
            });
        });
    }

    function move(r,c) {
        if(!gameStarted) return;

        if(selected===null) {
            if(board[r][c]) selected=[r,c];
            return;
        }

        const [sr,sc]=selected;

        if(sr===r && sc===c) {
            selected=null;
            return;
        }

        if(board[sr][sc] && board[r][c]!=="") {
            score+=10;
        } else if(board[sr][sc]) {
            score+=5;
        }

        board[r][c]=board[sr][sc];
        board[sr][sc]="";
        selected=null;

        turn=turn==="white"?"black":"white";

        updateScore();
        document.getElementById("msg").innerText =
            turn.charAt(0).toUpperCase()+turn.slice(1)+"'s turn";

        render();
    }

    render();
}

// 8. LUDO BATTLE

function startLudo() {

    area.innerHTML = `
        <h2>🎲 Ludo Battle</h2>
        <p>Roll dice and move your token. Reach 20 to win!</p>
        <h1 id="dice">🎲</h1>
        <p id="ludoPosition">Position: 0 / 20</p>
        <button id="rollBtn">Roll Dice</button>
        <p id="msg">Your turn!</p>
        ${gameButtons()}
    `;

    let position=0;

    document.getElementById("rollBtn").onclick=()=>{
        if(!gameStarted || position>=20) return;

        const dice=Math.floor(Math.random()*6)+1;
        document.getElementById("dice").innerText="🎲 "+dice;

        position=Math.min(20,position+dice);
        score+=dice*5;

        updateScore();

        document.getElementById("ludoPosition").innerText =
            "Position: "+position+" / 20";

        if(position===20) {
            document.getElementById("msg").innerText="🏆 You Win!";
        } else {
            document.getElementById("msg").innerText="Good Move!";
        }
    };
}

// 9. BUBBLE SHOOTER

function startBubble() {

    area.innerHTML = `
        <h2>🫧 Bubble Shooter</h2>
        <p>Click bubbles of the same colour to pop them.</p>
        <canvas id="c" width="450" height="400"></canvas>
        <p id="msg">Pop the bubbles!</p>
        ${gameButtons()}
    `;

    const c=document.getElementById("c");
    const ctx=c.getContext("2d");

    const colors=["#e63946","#2196f3","#ffca3a","#9b5cff","#2ecc71"];
    let bubbles=[];

    for(let row=0;row<5;row++) {
        for(let col=0;col<8;col++) {
            bubbles.push({
                x:35+col*54,
                y:35+row*54,
                color:colors[Math.floor(Math.random()*colors.length)]
            });
        }
    }

    function draw() {
        ctx.fillStyle="#f5f5f5";
        ctx.fillRect(0,0,450,400);

        bubbles.forEach(b=>{
            ctx.fillStyle=b.color;
            ctx.beginPath();
            ctx.arc(b.x,b.y,22,0,Math.PI*2);
            ctx.fill();
        });
    }

    c.onclick=e=>{
        if(!gameStarted) return;

        const rect=c.getBoundingClientRect();
        const x=(e.clientX-rect.left)*450/rect.width;
        const y=(e.clientY-rect.top)*400/rect.height;

        const index=bubbles.findIndex(b=>
            Math.hypot(b.x-x,b.y-y)<25
        );

        if(index>=0) {
            const color=bubbles[index].color;
            let removed=0;

            bubbles=bubbles.filter(b=>{
                if(b.color===color && Math.abs(b.x-x)<110 &&
                    Math.abs(b.y-y)<110) {
                    removed++;
                    return false;
                }
                return true;
            });

            score+=removed*5;
            updateScore();

            document.getElementById("msg").innerText =
                removed+" bubbles popped!";

            draw();
        }
    };

    draw();
}

// 10. 2048 PUZZLE

function start2048() {

    area.innerHTML = `
        <h2>🔢 2048 Puzzle</h2>
        <p>Use arrow keys to combine matching numbers.</p>
        <div id="board" class="board2048"></div>
        <p id="msg">Reach 2048!</p>
        ${gameButtons()}
    `;

    let board=Array(16).fill(0);

    function addTile() {
        let empty=board.map((v,i)=>v===0?i:-1).filter(i=>i>=0);
        if(empty.length) {
            board[empty[Math.floor(Math.random()*empty.length)]]=2;
        }
    }

    function render() {
        const el=document.getElementById("board");
        el.innerHTML="";

        board.forEach(v=>{
            const tile=document.createElement("div");
            tile.className="tile";
            tile.textContent=v||"";
            el.appendChild(tile);
        });
    }

    function move2048(direction) {

        if(!gameStarted) return;

        let changed=false;

        for(let row=0;row<4;row++) {
            let indexes=[0,1,2,3].map(col=>row*4+col);

            if(direction==="left" || direction==="right") {
                if(direction==="right") indexes.reverse();
            } else {
                indexes=[0,1,2,3].map(col=>col*4+row);
                if(direction==="down") indexes.reverse();
            }

            let values=indexes.map(i=>board[i]).filter(v=>v!==0);
            let result=[];

            for(let i=0;i<values.length;i++) {
                if(values[i]===values[i+1]) {
                    result.push(values[i]*2);
                    score+=values[i]*2;
                    i++;
                } else {
                    result.push(values[i]);
                }
            }

            while(result.length<4) result.push(0);

            indexes.forEach((index,i)=>{
                if(board[index]!==result[i]) changed=true;
                board[index]=result[i];
            });
        }

        if(changed) {
            addTile();
            updateScore();
            render();

            if(board.includes(2048)) {
                document.getElementById("msg").innerText="🏆 You reached 2048!";
            }
        }
    }

    keyHandler=e=>{
        const keys={
            ArrowLeft:"left",
            ArrowRight:"right",
            ArrowUp:"up",
            ArrowDown:"down"
        };

        if(keys[e.key]) {
            e.preventDefault();
            move2048(keys[e.key]);
        }
    };

    document.addEventListener("keydown",keyHandler);

    addTile();
    addTile();
    render();
}

</script>

</body>
</html>
