<?php require_once "auth.php"; require_login(); ?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Tic Tac Toe</title><link rel="stylesheet" href="style.css"></head><body><div class="nav"><b>🎮 GameZone</b><a href="dashboard.php">← Dashboard</a></div><div class="wrap gamebox panel"><h1>Tic Tac Toe</h1><p>You are X. Computer is O.</p><div class="board" id="board"></div><div class="result" id="result">Your turn</div><button class="btn" onclick="reset()">Restart</button></div>
<script>
let b=Array(9).fill(""),over=false;const board=document.getElementById('board'),result=document.getElementById('result');
function draw(){board.innerHTML='';b.forEach((v,i)=>{let x=document.createElement('button');x.className='cell';x.textContent=v;x.onclick=()=>move(i);board.appendChild(x)})}
function winner(a){for(let l of [[0,1,2],[3,4,5],[6,7,8],[0,3,6],[1,4,7],[2,5,8],[0,4,8],[2,4,6]])if(a[l[0]]&&a[l[0]]===a[l[1]]&&a[l[1]]===a[l[2]])return a[l[0]];return a.every(Boolean)?'draw':null}
function finish(w){over=true;result.textContent=w==='X'?'You win!':w==='O'?'Computer wins!':'Draw!';let s=w==='X'?10:w==='draw'?5:0;fetch('save_score.php',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'game=Tic%20Tac%20Toe&score='+s})}
function move(i){if(over||b[i])return;b[i]='X';let w=winner(b);if(w){draw();finish(w);return}let free=b.map((v,i)=>v?null:i).filter(v=>v!==null);if(free.length){let j=free[Math.floor(Math.random()*free.length)];b[j]='O'}w=winner(b);draw();if(w)finish(w)}
function reset(){b=Array(9).fill('');over=false;result.textContent='Your turn';draw()}draw();
</script></body></html>