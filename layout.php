<?php
function renderLogin(): void
{
    ?>
    <!doctype html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Masuk | Kedai Sore Syahla</title>
        <style><?php css(); ?></style>
    </head>
    <body class="login-page">
      <div class="login-layout">
        <section class="login-art">
            <svg class="login-illustration" viewBox="0 0 720 520" role="img" aria-labelledby="coffee-title coffee-desc" xmlns="http://www.w3.org/2000/svg">
                <title id="coffee-title">Kopi hangat di Kedai Sore Syahla</title>
                <desc id="coffee-desc">Ilustrasi secangkir kopi, biji kopi, dan daun dengan latar senja.</desc>
                <defs>
                    <linearGradient id="illustration-bg" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#e3eadf"/><stop offset="1" stop-color="#f5e5ce"/></linearGradient>
                    <linearGradient id="illustration-cup" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#fffdf5"/><stop offset="1" stop-color="#d9c8ad"/></linearGradient>
                    <linearGradient id="illustration-coffee" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#9f6b3e"/><stop offset="1" stop-color="#503723"/></linearGradient>
                    <filter id="illustration-shadow" x="-30%" y="-30%" width="160%" height="180%"><feGaussianBlur stdDeviation="13"/></filter>
                </defs>
                <circle cx="355" cy="230" r="190" fill="url(#illustration-bg)"/>
                <circle cx="505" cy="115" r="37" fill="#d7a96b" opacity=".7"/>
                <path d="M92 386c105-17 409-18 527 0" fill="none" stroke="#87967f" stroke-width="5" stroke-linecap="round" opacity=".48"/>
                <ellipse cx="354" cy="397" rx="157" ry="24" fill="#594633" opacity=".18" filter="url(#illustration-shadow)"/>
                <path d="M220 250h270l-29 126c-5 22-24 37-47 37H298c-23 0-42-15-47-37z" fill="url(#illustration-cup)" stroke="#b6a58d" stroke-width="5"/>
                <path d="M489 271h38c33 0 52 22 48 53-4 30-26 48-58 48h-39" fill="none" stroke="#b6a58d" stroke-width="17" stroke-linecap="round"/>
                <ellipse cx="355" cy="253" rx="135" ry="27" fill="#c8b398"/><ellipse cx="355" cy="249" rx="121" ry="19" fill="url(#illustration-coffee)"/>
                <path d="M318 169c-24-22 19-32 2-57m59 56c-22-25 23-35 3-59m51 61c-20-20 18-30 3-49" fill="none" stroke="#fffaf0" stroke-width="9" stroke-linecap="round" opacity=".8"/>
                <path d="M339 246c-8-20 14-28 27-7 14-22 38-9 26 12-11 20-34 29-34 29s-11-15-19-34z" fill="#eee1c7" opacity=".86"/>
                <path d="M153 321c-39-22-54-66-42-111 46 18 66 51 42 111zm4 7c42-8 78 13 92 49-43 12-76-1-92-49zm-10-14c-28-34-23-75 1-109 34 36 37 73-1 109z" fill="#809779"/>
                <path d="M555 323c15-42 49-63 91-55-17 42-47 62-91 55zm-4 10c28 35 25 75 0 109-33-37-35-74 0-109z" fill="#72896f"/>
                <path d="M169 341c-3-43-17-79-43-111m62 147c20-20 39-29 60-32m313-12c24-25 50-43 78-55m-83 65c18 24 26 49 25 76" fill="none" stroke="#536b53" stroke-width="4" stroke-linecap="round" opacity=".8"/>
                <g fill="#67462f"><ellipse cx="251" cy="411" rx="18" ry="11" transform="rotate(-25 251 411)"/><path d="M242 415q11-13 20-8" fill="none" stroke="#d9b18a" stroke-width="2"/><ellipse cx="466" cy="420" rx="18" ry="11" transform="rotate(22 466 420)"/><path d="M457 416q11-7 20 8" fill="none" stroke="#d9b18a" stroke-width="2"/></g>
            </svg>
            <p class="art-kicker">KEDAI SORE SYAHLA</p>
            <h2>Secangkir hangat,<br>suasana bersahabat.</h2>
            <p class="art-copy">Semoga harimu terasa lebih ringan bersama kopi pilihan kami.</p>
        </section>
        <main class="login">
            <div class="brand">☕</div>
            <p class="eyebrow">SELAMAT DATANG</p>
            <h1>Kedai Sore Syahla</h1>
            <p class="muted">Masuk untuk mulai melayani pelanggan.</p>
            <?php showFlash(); ?>
            <form method="post">
                <input type="hidden" name="csrf" value="<?=e(csrf())?>">
                <input type="hidden" name="action" value="login">
                <label>Nama pengguna<input name="username" autocomplete="username" required autofocus></label>
                <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
                <button class="primary full">Masuk ke kasir <span aria-hidden="true">→</span></button>
            </form>
            <aside class="demo-credentials">
                <div class="demo-title"><span>ℹ</span> Akun Demo untuk Dosen</div>
                <div class="demo-row"><span>Owner</span><code>owner</code><code>password</code></div>
                <div class="demo-row"><span>Admin</span><code>admin1</code><code>admin1234</code></div>
                <div class="demo-row"><span>Kasir</span><code>kasir1</code><code>kasir12345</code></div>
                <small>Kolom kedua adalah username, kolom ketiga kata sandi.</small>
            </aside>
            <div class="login-note">☕ &nbsp; Dibuat untuk momen yang lebih hangat</div>
        </main>
      </div>
    </body>
    </html>
    <?php
}

function css(): void
{
    ?>
    :root{--ink:#26352d;--muted:#758078;--cream:#f5f3ec;--paper:#fffefa;--green:#315744;--green-dark:#244534;--sage:#e7eee6;--gold:#c39154;--line:#e8e6dc;--red:#a6483b;--shadow:0 12px 34px rgba(39,55,44,.07)}
    *{box-sizing:border-box}
    body{margin:0;background:var(--cream);color:var(--ink);font:15px/1.55 Inter,"Segoe UI",system-ui,sans-serif;min-height:100vh}
    body:before{content:"";position:fixed;inset:0 0 auto;height:250px;background:radial-gradient(ellipse at 85% 0%,rgba(195,145,84,.15),transparent 40%),linear-gradient(120deg,#e9eee5,#f5f3ec 62%);z-index:-1}
    a{color:var(--green);text-decoration:none}
    h1{font-family:Georgia,"Times New Roman",serif;font-size:clamp(27px,4vw,36px);font-weight:600;letter-spacing:-.5px;margin:30px 0 6px;color:#263c30}
    h2{font-family:Georgia,"Times New Roman",serif;font-size:21px;font-weight:600;margin:2px 0 15px;color:#344b3b}
    p{margin-top:6px}
    button,.btn{border:1px solid transparent;border-radius:10px;padding:10px 15px;cursor:pointer;font:inherit;font-size:14px;font-weight:600;line-height:1.3;display:inline-flex;align-items:center;justify-content:center;gap:8px;transition:transform .16s,background .16s,box-shadow .16s}
    button:hover,.btn:hover{transform:translateY(-1px);box-shadow:0 5px 12px rgba(36,69,52,.13)}
    .primary{background:var(--green);color:white}.primary:hover{background:var(--green-dark)}
    .soft{background:var(--sage);color:var(--green);border-color:#dbe5d9}.soft:hover{background:#dce8dc}
    .danger{background:#f9e9e5;color:var(--red);border-color:#f0d6cf}.danger:hover{background:#f5dcd5}
    .full{width:100%;margin-top:12px;padding:13px}
    .wrap{max-width:1240px;margin:auto;padding:30px 34px}
    .top{display:flex;justify-content:space-between;align-items:center;gap:20px;margin-bottom:17px;padding:5px 0 18px;border-bottom:1px solid rgba(83,105,86,.13)}
    .brandline{font-family:Georgia,"Times New Roman",serif;font-size:24px;font-weight:700;letter-spacing:-.4px;color:#294635}
    .brandline span{display:block;margin-left:35px;margin-top:-4px;font:11px/1.4 system-ui,sans-serif;text-transform:uppercase;letter-spacing:2px;color:#869184}
    .top .actions{background:rgba(255,254,250,.8);border:1px solid var(--line);padding:7px 9px 7px 14px;border-radius:13px;color:#57645b;font-size:13px}
    .nav{display:flex;gap:7px;flex-wrap:wrap;margin:18px 0 24px;padding:6px;background:rgba(255,254,250,.75);border:1px solid var(--line);border-radius:14px;width:fit-content;max-width:100%;box-shadow:0 4px 18px rgba(39,55,44,.035)}
    .nav a{padding:9px 14px;border-radius:9px;color:#68756c;font-size:13px;font-weight:600;transition:.16s}
    .nav a:hover{background:#f0f3ed;color:var(--green)}.nav a.active{background:var(--green);color:white;box-shadow:0 4px 10px rgba(49,87,68,.17)}
    .card{background:var(--paper);border:1px solid rgba(225,225,214,.9);border-radius:17px;padding:23px;margin:16px 0;box-shadow:var(--shadow)}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:15px}
    .grid>.card{margin:0}
    .metric{font-family:Georgia,"Times New Roman",serif;font-size:30px;font-weight:700;letter-spacing:-.5px;margin-top:8px;color:var(--green)}
    .muted{color:var(--muted)}
    .row{display:flex;align-items:end;gap:12px;flex-wrap:wrap}.row>*{flex:1;min-width:150px}
    .actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.actions form{display:inline-flex;margin:0}
    label{display:block;font-size:13px;font-weight:650;margin:12px 0;color:#4d5e52}
    input,select{display:block;width:100%;padding:11px 12px;margin-top:6px;border:1px solid #dcded4;border-radius:10px;background:#fffefa;color:var(--ink);font:inherit;outline:none;transition:border .15s,box-shadow .15s}
    input:focus,select:focus{border-color:#78977e;box-shadow:0 0 0 3px rgba(90,132,98,.13)}
    table{width:100%;border-collapse:collapse}
    th,td{text-align:left;padding:13px 11px;border-bottom:1px solid #eeede6;vertical-align:middle}
    th{font-size:10px;letter-spacing:1px;color:#899188;text-transform:uppercase;font-weight:700;background:#f8f8f3}
    tbody tr:hover{background:#fbfbf7}tbody tr:last-child td{border-bottom:0}
    td b{color:#405a47}.right{text-align:right}
    .alert{padding:13px 16px;border:1px solid #d8e8d6;border-radius:11px;background:#edf5ea;color:#35593b;margin:14px 0}
    .alert.err{background:#fff0ec;border-color:#f1d6ce;color:#943f34}
    .login-page{display:grid;place-items:center;padding:28px;background:linear-gradient(135deg,#e7ede4,#f7f4ec 55%,#e8e1d4)}
    .login-page:before{height:100vh;background:radial-gradient(ellipse at 15% 15%,rgba(49,87,68,.14),transparent 35%),radial-gradient(ellipse at 90% 90%,rgba(195,145,84,.18),transparent 40%)}
    .login-layout{width:min(100%,960px);display:grid;grid-template-columns:1fr 1fr;background:var(--paper);border:1px solid rgba(255,255,255,.9);border-radius:26px;overflow:hidden;box-shadow:0 24px 70px rgba(38,53,45,.16)}
    .login-art{position:relative;min-height:560px;padding:30px 38px 38px;background:linear-gradient(155deg,#e8eee4,#f4eadb);display:flex;flex-direction:column;align-items:flex-start;justify-content:flex-end;overflow:hidden}
    .login-art .login-illustration{position:absolute;width:100%;height:76%;top:1%;left:0;overflow:visible}
    .art-kicker{position:relative;margin:0 0 8px;color:#9b774e;font-size:10px;font-weight:800;letter-spacing:2px}
    .login-art h2{position:relative;margin:0;font-size:31px;line-height:1.18;color:#294635}
    .art-copy{position:relative;max-width:300px;margin:12px 0 0;color:#728075;font-size:13px}
    .login{width:100%;background:var(--paper);padding:42px;border:0;border-radius:0;box-shadow:none;align-self:center}
    .login h1{text-align:center;font-size:30px;margin:0}.login .muted{text-align:center;margin:8px 0 25px;font-size:14px}
    .brand{text-align:center;font-size:41px;width:76px;height:76px;border-radius:24px;background:var(--sage);display:grid;place-items:center;margin:0 auto 14px}
    .eyebrow{text-align:center;font-size:10px;font-weight:750;letter-spacing:2px;color:#a67c4c;margin:0 0 7px}
    .login-note{text-align:center;font-size:11px;color:#92988f;margin-top:22px}
    .demo-credentials{margin-top:19px;padding:13px 14px;border:1px solid #dce6da;border-radius:12px;background:#f5f8f2}
    .demo-title{margin-bottom:8px;font-size:12px;font-weight:750;color:#365b42}
    .demo-title span{display:inline-grid;place-items:center;width:17px;height:17px;margin-right:4px;border-radius:50%;background:#dce9d9;color:#315744}
    .demo-row{display:grid;grid-template-columns:1fr 1fr 1fr;gap:8px;padding:5px 0;border-bottom:1px solid #e7ece3;font-size:12px;color:#59675b}
    .demo-row:last-of-type{border-bottom:0}
    .demo-row code{font:600 11px ui-monospace,Consolas,monospace;color:#344e3c;background:#eaf0e6;padding:3px 6px;border-radius:5px;width:fit-content}
    .demo-credentials small{display:block;margin-top:8px;font-size:10px;color:#818b7f}
    .total{font-size:23px;font-weight:700;color:var(--green)}
    .itemrow{display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:12px;align-items:end;padding:11px 0;border-bottom:1px solid #efeee8}
    .receipt{max-width:680px;margin:26px auto}.receipt h2,.receipt .center{text-align:center}.receipt .center h2{font-size:27px}.receipt hr{border:0;border-top:1px dashed #d9d7ce;margin:20px 0}
    .print-only{display:none}.footer{color:#98a096;text-align:center;font-size:11px;margin:34px 0 8px;letter-spacing:.4px}
    .overflow{overflow-x:auto;border-radius:10px}
    @media(max-width:700px){.wrap{padding:19px 15px}.top{align-items:flex-start;flex-direction:column}.top .actions{width:100%;justify-content:space-between}.brandline{font-size:22px}.nav{width:100%;gap:3px}.nav a{padding:9px 10px;font-size:12px}.card{padding:17px;border-radius:14px}h1{margin-top:23px}.itemrow{grid-template-columns:1fr 1fr}.itemrow .menu-select{grid-column:1/-1}table{font-size:13px;min-width:600px}th,td{padding:10px 8px}.login-layout{grid-template-columns:1fr;max-width:440px}.login-art{min-height:260px;padding:20px 26px 24px}.login-art .login-illustration{height:100%;width:75%;left:12%;top:-18%;opacity:.88}.login-art h2{font-size:24px}.art-copy{max-width:230px;font-size:12px}.login{padding:28px 25px}.login-note{margin-top:15px}}
    @media print{body,body:before{background:white}.wrap{padding:0;max-width:none}.top,.nav,.no-print,.footer{display:none!important}.card{border:0;box-shadow:none;padding:0}.print-only{display:block}.receipt{max-width:none;margin:0}.alert{display:none}h1{display:none}}
    <?php
}

function showFlash(): void
{
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert '.($f['type'] === 'err' ? 'err' : '').'">'.e($f['msg']).'</div>';
    }
}

function headerPage(string $title): void
{
    $u = $_SESSION['user'];
    $p = (string) ($_GET['page'] ?? 'home');
    ?>
    <!doctype html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?=e($title)?> | Kedai Sore Syahla</title>
        <style><?php css(); ?></style>
    </head>
    <body>
    <div class="wrap">
        <header class="top">
            <div class="brandline">☕ Kedai Sore Syahla <span>SISTEM KASIR</span></div>
            <div class="actions">
                <span><?=e($u['nama'])?> <b>·</b> <?=e($u['role'])?></span>
                <form method="post">
                    <input type="hidden" name="csrf" value="<?=e(csrf())?>">
                    <input type="hidden" name="action" value="logout">
                    <button class="soft">Keluar</button>
                </form>
            </div>
        </header>
        <nav class="nav">
            <a class="<?=$p === 'home' ? 'active' : ''?>" href="?">Ringkasan</a>
            <?php if (in_array($u['role'], ['Owner', 'Admin'], true)): ?>
                <a class="<?=$p === 'menus' ? 'active' : ''?>" href="?page=menus">Menu & Stok</a>
            <?php endif; ?>
            <a class="<?=$p === 'new' ? 'active' : ''?>" href="?page=new">Transaksi Baru</a>
            <a class="<?=$p === 'history' || $p === 'detail' ? 'active' : ''?>" href="?page=history">Riwayat Nota</a>
            <?php if (in_array($u['role'], ['Owner', 'Admin'], true)): ?>
                <a class="<?=$p === 'report' ? 'active' : ''?>" href="?page=report">Laporan</a>
                <a class="<?=$p === 'users' ? 'active' : ''?>" href="?page=users">Pengguna</a>
            <?php endif; ?>
        </nav>
        <?php showFlash(); ?>
    <?php
}

function footerPage(): void
{
    ?>
        <footer class="footer">Kedai Sore Syahla <span>·</span> Sistem Kasir</footer>
    </div>
    </body>
    </html>
    <?php
}

function tableTransactions(array $rows): void
{
    ?>
    <div class="overflow">
        <table>
            <thead><tr><th>Kode transaksi</th><th>Pelanggan</th><th>Total bayar</th><th>Tanggal</th><th>Kasir</th><th></th></tr></thead>
            <tbody>
            <?php if (!$rows): ?><tr><td colspan="6" class="muted">Belum ada transaksi pada rentang ini.</td></tr><?php endif; ?>
            <?php foreach ($rows as $t): ?>
                <tr>
                    <td><b><?=e($t['kode_transaksi'])?></b></td>
                    <td><?=e($t['nama_pelanggan'])?></td>
                    <td><?=rupiah($t['total_bayar'])?></td>
                    <td><?=e(date('d/m/Y H:i', strtotime($t['tanggal_transaksi'])))?></td>
                    <td><?=e($t['kasir'])?></td>
                    <td><a class="btn soft" href="?page=detail&id=<?=$t['id']?>">Lihat Detail</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

