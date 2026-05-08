<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MAINGAME LEAGUE</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root { --bg: #030712; --card: #111827; --accent: #38bdf8; --border: rgba(255,255,255,0.1); }
        body { background: var(--bg); color: white; font-family: 'Inter', sans-serif; margin: 0; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 1px solid var(--border); padding-bottom: 20px; }
        .table-container { background: var(--card); border-radius: 12px; overflow-x: auto; border: 1px solid var(--border); box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        table { width: 100%; border-collapse: collapse; min-width: 700px; }
        th { padding: 15px 20px; color: #38bdf8; font-size: 11px; text-transform: uppercase; letter-spacing: 2px; text-align: left; background: rgba(255,255,255,0.02); }
        td { padding: 15px 20px; border-bottom: 1px solid var(--border); }
        .input-inline { background: #1e293b; border: 1px solid #334155; color: white; padding: 6px; border-radius: 4px; width: 45px; text-align: center; font-weight: bold; outline: none; }
        .btn { padding: 10px 20px; border-radius: 8px; border: none; font-weight: 800; cursor: pointer; text-decoration: none; font-size: 12px; display: inline-flex; align-items: center; gap: 8px; }
        .btn-cup { background: #fbbf24; color: black; }
        .btn-add { background: #38bdf8; color: black; }
        .btn-del { color: #ef4444; background: none; border: 1px solid #ef4444; cursor: pointer; padding: 5px 10px; border-radius: 6px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h1 style="margin:0; font-size: 22px;">MAINGAME <span style="color:#38bdf8">LEAGUE</span></h1>
        <div style="display:flex; gap:10px;">
            <a href="{{ url('/bagan') }}" class="btn btn-cup">🏆 KE BAGAN</a>
            <button class="btn btn-add" onclick="addTeam()">+ TIM</button>
            <button class="btn" style="background:#ef4444; color:white;" onclick="resetLiga()">RESET LIGA</button>
        </div>
    </div>
    <div class="table-container">
        <table>
            <thead>
                <tr><th>Pos</th><th>Nama Tim</th><th>P</th><th>W</th><th>D</th><th>L</th><th>Pts</th><th>Aksi</th></tr>
            </thead>
            <tbody id="leagueTable"></tbody>
        </table>
    </div>

    <script>
        let leagueData = [];

        // AMBIL DATA DARI DATABASE SAAT HALAMAN DIBUKA
        async function loadFromDB() {
            try {
                const res = await fetch('/load-game/liga');
                const data = await res.json();
                if(data && data.content) {
                    leagueData = JSON.parse(data.content);
                    render();
                }
            } catch (e) { console.error("Gagal load database:", e); }
        }

        function addTeam() {
            Swal.fire({ title: 'Nama Tim Baru', input: 'text', showCancelButton: true, confirmButtonColor: '#38bdf8', background: '#111827', color: '#fff' }).then(res => {
                if(res.value) {
                    leagueData.push({ name: res.value, p:0, w:0, d:0, l:0, pts:0 });
                    saveAndRender();
                }
            });
        }

        function update(i, f, v) {
            leagueData[i][f] = parseInt(v) || 0;
            leagueData[i].pts = (leagueData[i].w * 3) + (leagueData[i].d * 1);
            saveAndRender();
        }

        async function saveAndRender() {
            leagueData.sort((a,b) => b.pts - a.pts);
            render();
            
            // SIMPAN KE DATABASE MYSQL VIA LARAVEL
            try {
                await fetch('/save-game', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                    },
                    body: JSON.stringify({ key: 'liga', content: JSON.stringify(leagueData) })
                });
            } catch (e) { console.error("Gagal simpan ke database:", e); }
        }

        function render() {
            const t = document.getElementById('leagueTable'); t.innerHTML = "";
            leagueData.forEach((team, i) => {
                t.innerHTML += `<tr>
                    <td>${i+1}</td>
                    <td><input style="background:none; border:none; color:white; font-weight:bold; outline:none;" value="${team.name}" onchange="leagueData[${i}].name=this.value; saveAndRender()"></td>
                    <td><input class="input-inline" type="number" value="${team.p}" onchange="update(${i},'p',this.value)"></td>
                    <td><input class="input-inline" type="number" value="${team.w}" onchange="update(${i},'w',this.value)"></td>
                    <td><input class="input-inline" type="number" value="${team.d}" onchange="update(${i},'d',this.value)"></td>
                    <td><input class="input-inline" type="number" value="${team.l}" onchange="update(${i},'l',this.value)"></td>
                    <td style="font-weight:900; color:#fbbf24">${team.pts}</td>
                    <td><button class="btn-del" onclick="hapusTim(${i})">Hapus</button></td>
                </tr>`;
            });
        }

        function hapusTim(i) {
            Swal.fire({ title: 'Hapus Tim?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', background: '#111827', color: '#fff' }).then(res => {
                if(res.isConfirmed) { leagueData.splice(i,1); saveAndRender(); }
            });
        }

        function resetLiga() {
            Swal.fire({ title: 'Reset Semua?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444', background: '#111827', color: '#fff' }).then(res => {
                if(res.isConfirmed) { leagueData = []; saveAndRender(); }
            });
        }
        
        loadFromDB(); // Jalankan saat startup
    </script>
</body>
</html>