<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BAGAN CUP PRO - MAINGAME</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --bg: #030712; --card: #111827; --accent: #38bdf8; --border: rgba(255,255,255,0.1); }
        body { background: var(--bg); color: white; font-family: 'Inter', sans-serif; margin: 0; padding: 40px; overflow-x: auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 50px; border-bottom: 1px solid var(--border); padding-bottom: 20px; }
        .controls { display: flex; gap: 15px; align-items: center; }
        .bracket-wrapper { display: flex; gap: 60px; align-items: flex-start; padding-bottom: 100px; }
        .round { display: flex; flex-direction: column; gap: 40px; }
        .round-title { text-align: center; color: #fbbf24; font-size: 12px; font-weight: 900; text-transform: uppercase; letter-spacing: 3px; margin-bottom: 20px; }
        .match-card { background: var(--card); border-radius: 12px; width: 320px; overflow: hidden; border: 1px solid var(--border); box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        .team-row { display: flex; align-items: center; height: 70px; border-bottom: 1px solid var(--border); }
        .team-name { flex: 1; height: 100%; width: 100%; padding: 0 20px; font-size: 16px; font-weight: 700; background: transparent; border: none; color: #f8fafc; outline: none; }
        .score-ctrl { display: flex; flex-direction: column; width: 100px; height: 100%; background: #38bdf8; border-left: 1px solid rgba(0,0,0,0.1); }
        .btn-s { background: rgba(0,0,0,0.15); border: none; color: black; font-size: 14px; cursor: pointer; height: 22px; display: flex; align-items: center; justify-content: center; font-weight: 900; }
        .team-score { width: 100%; flex: 1; background: transparent; border: none; color: #000; font-weight: 900; text-align: center; font-size: 28px; pointer-events: none; }
        .btn { padding: 12px 24px; border-radius: 10px; border: none; font-weight: 800; cursor: pointer; text-decoration: none; font-size: 13px; display: flex; align-items: center; }
        .btn-nav { background: #fbbf24; color: black; }
        .btn-gen { background: #38bdf8; color: #000; }
        .btn-reset { background: #ef4444; color: #fff; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; font-size: 24px;">MAINGAME <span style="color:#38bdf8">CUP</span></h1>
        <div class="controls">
            <a href="{{ url('/') }}" class="btn btn-nav">📊 KE KLASEMEN</a>
            <input type="number" id="teamQty" style="background:#1e293b; border:1px solid #334155; color:white; padding:10px; border-radius:8px; width:70px; text-align:center;" value="8">
            <button class="btn btn-gen" onclick="initBracket()">GENERATE</button>
            <button class="btn btn-reset" onclick="clearAll()">RESET</button>
        </div>
    </div>
    <div id="bracketArea" class="bracket-wrapper"></div>

    <script>
        let bracketData = null;

        // Fungsi Load Data dari database
        async function loadData() {
            try {
                const res = await fetch('/load-game/cup');
                const result = await res.json();
                // Validasi data: pastikan ada isinya dan bukan string kosong/CLEARED
                if(result && result.content && result.content.length > 20 && result.content !== "CLEARED") {
                    bracketData = JSON.parse(result.content);
                    render(false);
                }
            } catch (e) { 
                console.log("Database kosong atau baru di-reset."); 
            }
        }

        // Fungsi membuat bagan baru
        function initBracket() {
            const qty = parseInt(document.getElementById('teamQty').value);
            if (qty < 2 || (qty & (qty - 1)) !== 0) {
                return Swal.fire({ icon: 'error', title: 'Kelipatan 2!', text: 'Gunakan 2, 4, 8, atau 16.', background: '#111827', color: '#fff' });
            }
            bracketData = { teamCount: qty, rounds: [] };
            let rCount = Math.log2(qty);
            for(let r=0; r <= rCount; r++) {
                let mCount = (r === rCount) ? 1 : Math.pow(2, rCount - r - 1);
                let ms = [];
                for(let m=0; m < mCount; m++) ms.push({ t1: { name: "", score: 0 }, t2: { name: "", score: 0 } });
                bracketData.rounds.push(ms);
            }
            render(true);
        }

        // Fungsi menampilkan bagan ke layar
        function render(shouldSave = true) {
            if(!bracketData) return;
            const area = document.getElementById('bracketArea');
            area.innerHTML = "";
            bracketData.rounds.forEach((round, rIdx) => {
                const rDiv = document.createElement('div');
                rDiv.className = "round";
                const isFinal = (rIdx === bracketData.rounds.length - 1);
                rDiv.innerHTML = `<div class="round-title">${isFinal ? 'Winner' : 'Round ' + (rIdx + 1)}</div>`;
                round.forEach((match, mIdx) => {
                    const card = document.createElement('div');
                    card.className = "match-card";
                    if (isFinal) {
                        card.innerHTML = `<div style="background:#fbbf24; color:black; font-size:12px; font-weight:900; text-align:center; padding:6px;">🏆 CHAMPION</div><div class="team-row"><input type="text" class="team-name" value="${match.t1.name}" readonly style="text-align:center; color:#fbbf24; font-size:20px;"></div>`;
                    } else {
                        card.innerHTML = `
                        <div class="team-row">
                            <input type="text" class="team-name" placeholder="Tim 1" value="${match.t1.name}" oninput="updateName(${rIdx},${mIdx},'t1',this.value)">
                            <div class="score-ctrl"><button class="btn-s" onclick="updateScore(${rIdx},${mIdx},'t1',1)">▲</button><input type="text" class="team-score" value="${match.t1.score}"><button class="btn-s" onclick="updateScore(${rIdx},${mIdx},'t1',-1)">▼</button></div>
                        </div>
                        <div class="team-row">
                            <input type="text" class="team-name" placeholder="Tim 2" value="${match.t2.name}" oninput="updateName(${rIdx},${mIdx},'t2',this.value)">
                            <div class="score-ctrl"><button class="btn-s" onclick="updateScore(${rIdx},${mIdx},'t2',1)">▲</button><input type="text" class="team-score" value="${match.t2.score}"><button class="btn-s" onclick="updateScore(${rIdx},${mIdx},'t2',-1)">▼</button></div>
                        </div>`;
                    }
                    rDiv.appendChild(card);
                });
                area.appendChild(rDiv);
            });
            if(shouldSave) save();
        }

        function updateName(r, m, t, val) {
            bracketData.rounds[r][m][t].name = val;
            save();
        }

        // Fungsi skor dan otomatisasi pemenang ke ronde berikutnya
        function updateScore(r, m, t, d) {
            let match = bracketData.rounds[r][m];
            match[t].score = Math.max(0, match[t].score + d);
            const nextR = r + 1;
            if (nextR < bracketData.rounds.length) {
                const nextM = Math.floor(m / 2);
                const nextTKey = (m % 2 === 0) ? 't1' : 't2';
                let winName = (match.t1.score > match.t2.score) ? match.t1.name : (match.t2.score > match.t1.score ? match.t2.name : "");
                if (nextR === bracketData.rounds.length - 1) bracketData.rounds[nextR][0].t1.name = winName;
                else bracketData.rounds[nextR][nextM][nextTKey].name = winName;
            }
            render(true);
        }

        // Fungsi Simpan ke database
        async function save() {
            if(!bracketData) return;
            await fetch('/save-game', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ key: 'cup', content: JSON.stringify(bracketData) })
            });
        }

        // Fungsi Reset total
        async function clearAll() {
            const res = await Swal.fire({ title: 'Reset Bagan?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', background: '#111827', color: '#fff' });
            if(res.isConfirmed) {
                await fetch('/save-game', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify({ key: 'cup', content: "CLEARED" })
                });
                bracketData = null;
                location.reload();
            }
        }

        loadData();
    </script>
</body>
</html>