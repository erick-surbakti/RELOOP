<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RELOOP — Daftar</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;0,700;1,300;1,400&family=DM+Mono:wght@300;400;500&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg:       #0a0a09;
            --bg2:      #111110;
            --bg3:      #1a1a18;
            --surface:  #1e1e1b;
            --border:   #2a2a27;
            --border2:  #3a3a36;
            --gold:     #c9a84c;
            --gold-lt:  #e8c96a;
            --gold-dim: rgba(201,168,76,0.12);
            --text:     #f0ede8;
            --text2:    #a09a90;
            --text3:    #6a6460;
            --red:      #e05555;
            --green:    #5ab88a;
            --serif:    'Cormorant Garamond', Georgia, serif;
            --mono:     'DM Mono', monospace;
            --sans:     'Syne', sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
        }

        ::selection { background: var(--gold); color: #000; }

        /* GRAIN */
        body::before {
            content: '';
            position: fixed; inset: 0; z-index: 9999;
            pointer-events: none; opacity: 0.025;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            width: 44%;
            position: relative;
            overflow: hidden;
            display: none;
            flex-direction: column;
        }
        @media (min-width: 1024px) { .left-panel { display: flex; } }

        .left-bg {
            position: absolute; inset: 0;
            background: url('https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&q=80&w=1400') center/cover no-repeat;
            filter: grayscale(70%) brightness(0.25);
        }
        .left-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(
                160deg,
                rgba(10,10,9,0.97) 0%,
                rgba(10,10,9,0.65) 50%,
                rgba(10,10,9,0.9) 100%
            );
        }
        .left-grid {
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(201,168,76,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201,168,76,0.04) 1px, transparent 1px);
            background-size: 56px 56px;
        }

        .left-content {
            position: relative; z-index: 2;
            display: flex; flex-direction: column;
            justify-content: space-between;
            height: 100%; padding: 48px 52px;
        }

        .left-logo {
            font-family: var(--serif);
            font-size: 28px; font-weight: 700;
            letter-spacing: 0.08em; color: var(--text);
        }
        .left-logo span { color: var(--gold); }

        .left-headline {
            font-family: var(--serif);
            font-size: 44px; font-weight: 300;
            line-height: 0.95; color: var(--text);
            margin-bottom: 16px;
        }
        .left-headline em { font-style: italic; color: var(--gold); }
        .left-sub {
            font-family: var(--mono);
            font-size: 11px; color: var(--text3);
            line-height: 1.9; max-width: 280px;
            margin-bottom: 36px;
        }

        .gold-line {
            width: 40px; height: 2px;
            background: var(--gold);
            margin-bottom: 20px;
        }

        /* Feature pills */
        .features { display: flex; flex-direction: column; gap: 10px; }
        .feature {
            display: flex; align-items: flex-start; gap: 14px;
            background: rgba(201,168,76,0.04);
            border: 1px solid rgba(201,168,76,0.12);
            backdrop-filter: blur(8px);
            padding: 16px 18px;
        }
        .feature-icon {
            width: 36px; height: 36px; flex-shrink: 0;
            background: rgba(201,168,76,0.1);
            border: 1px solid rgba(201,168,76,0.2);
            display: flex; align-items: center; justify-content: center;
            color: var(--gold); font-size: 14px;
        }
        .feature-title {
            font-size: 13px; font-weight: 600;
            color: var(--text); margin-bottom: 2px;
        }
        .feature-desc {
            font-family: var(--mono);
            font-size: 10px; color: var(--text3); line-height: 1.7;
        }

        /* Stat counters */
        .stats-row {
            display: flex; gap: 0;
            border: 1px solid var(--border);
            margin-top: 28px;
        }
        .stat-box {
            flex: 1; padding: 16px 18px;
            border-right: 1px solid var(--border);
        }
        .stat-box:last-child { border-right: none; }
        .stat-num {
            font-family: var(--serif);
            font-size: 26px; font-weight: 600;
            color: var(--gold); line-height: 1;
        }
        .stat-label {
            font-family: var(--mono);
            font-size: 9px; letter-spacing: 0.15em;
            text-transform: uppercase; color: var(--text3); margin-top: 4px;
        }

        .left-footer {
            font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.15em; color: var(--text3); text-transform: uppercase;
        }

        /* Vertical label */
        .left-vert-label {
            position: absolute;
            right: 20px; top: 50%;
            transform: translateY(-50%) rotate(90deg);
            font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.25em; text-transform: uppercase;
            color: var(--text3); white-space: nowrap; z-index: 2;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 1;
            display: flex; align-items: flex-start; justify-content: center;
            padding: 48px 40px;
            background: var(--bg);
            overflow-y: auto;
        }
        @media (max-width: 1023px) { .right-panel { padding: 36px 24px; } }

        .form-wrap {
            width: 100%; max-width: 420px;
            padding-top: 8px; padding-bottom: 40px;
        }

        .mobile-logo {
            font-family: var(--serif); font-size: 26px; font-weight: 700;
            letter-spacing: 0.08em; color: var(--text);
            margin-bottom: 36px; display: none; text-align: center;
        }
        .mobile-logo span { color: var(--gold); }
        @media (max-width: 1023px) { .mobile-logo { display: block; } }

        /* Stagger */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .au { animation: fadeUp 0.5s cubic-bezier(0.2,0,0,1) both; }
        .d1 { animation-delay: 0.04s; }
        .d2 { animation-delay: 0.10s; }
        .d3 { animation-delay: 0.16s; }
        .d4 { animation-delay: 0.22s; }
        .d5 { animation-delay: 0.28s; }
        .d6 { animation-delay: 0.34s; }
        .d7 { animation-delay: 0.40s; }
        .d8 { animation-delay: 0.46s; }

        .form-title {
            font-family: var(--serif);
            font-size: 40px; font-weight: 300;
            line-height: 1; color: var(--text); margin-bottom: 8px;
        }
        .form-title em { font-style: italic; color: var(--gold); }
        .form-subtitle {
            font-family: var(--mono); font-size: 11px;
            color: var(--text3); letter-spacing: 0.08em; margin-bottom: 32px;
        }

        /* Form elements */
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--text3); margin-bottom: 7px;
        }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: var(--text3); font-size: 13px; pointer-events: none;
        }

        .form-input {
            width: 100%;
            background: var(--bg3);
            border: 1px solid var(--border2);
            color: var(--text);
            font-family: var(--sans); font-size: 14px;
            padding: 12px 14px 12px 42px;
            border-radius: 2px; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input::placeholder { color: var(--text3); font-family: var(--mono); font-size: 11px; }
        .form-input:focus { border-color: var(--gold); box-shadow: 0 0 0 3px rgba(201,168,76,0.1); }
        .form-input.error { border-color: var(--red); }
        .form-input.success { border-color: var(--green); }

        .pwd-toggle {
            position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
            background: none; border: none; color: var(--text3);
            cursor: pointer; font-size: 13px; transition: color 0.2s; padding: 0;
        }
        .pwd-toggle:hover { color: var(--gold); }

        .form-error {
            font-family: var(--mono); font-size: 10px;
            color: var(--red); margin-top: 5px;
            display: flex; align-items: center; gap: 5px;
        }
        .form-success-msg {
            font-family: var(--mono); font-size: 10px;
            color: var(--green); margin-top: 5px;
            display: flex; align-items: center; gap: 5px;
        }

        /* 2-col grid */
        .form-grid {
            display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
        }

        /* Password strength */
        .strength-wrap { margin-top: 8px; display: none; }
        .strength-wrap.visible { display: block; }
        .strength-track {
            height: 3px; background: var(--border2);
            border-radius: 1px; overflow: hidden; margin-bottom: 5px;
        }
        .strength-bar {
            height: 100%; border-radius: 1px;
            transition: width 0.4s ease, background-color 0.4s ease;
            width: 0%;
        }
        .strength-label {
            font-family: var(--mono); font-size: 10px;
        }

        /* Terms */
        .terms-label {
            display: flex; align-items: flex-start; gap: 10px;
            cursor: pointer;
        }
        .terms-label input[type="checkbox"] {
            width: 14px; height: 14px; flex-shrink: 0; margin-top: 1px;
            accent-color: var(--gold); cursor: pointer;
        }
        .terms-label span {
            font-family: var(--mono); font-size: 10px;
            color: var(--text3); line-height: 1.7;
        }
        .terms-label a {
            color: var(--gold); text-decoration: none;
            transition: color 0.2s;
        }
        .terms-label a:hover { color: var(--gold-lt); }

        /* Submit */
        .btn-submit {
            width: 100%;
            background: var(--gold); color: #000;
            border: none; border-radius: 2px;
            font-family: var(--mono); font-size: 11px;
            letter-spacing: 0.15em; text-transform: uppercase;
            font-weight: 500; padding: 15px;
            cursor: pointer; display: flex;
            align-items: center; justify-content: center; gap: 10px;
            transition: all 0.25s;
            box-shadow: 0 4px 20px rgba(201,168,76,0.25);
        }
        .btn-submit:hover {
            background: var(--gold-lt);
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(201,168,76,0.35);
        }

        /* Divider */
        .divider {
            display: flex; align-items: center; gap: 16px;
            margin: 22px 0;
        }
        .divider-line { flex: 1; height: 1px; background: var(--border); }
        .divider-text {
            font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.2em; text-transform: uppercase; color: var(--text3);
        }

        /* Google */
        .btn-google {
            width: 100%;
            background: var(--bg3); color: var(--text2);
            border: 1px solid var(--border2); border-radius: 2px;
            font-family: var(--mono); font-size: 11px;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 12px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            transition: all 0.2s;
        }
        .btn-google:hover { background: var(--surface); color: var(--text); }
        .btn-google img { width: 16px; height: 16px; }

        /* Footer */
        .form-footer {
            margin-top: 28px; text-align: center;
            font-family: var(--mono); font-size: 11px; color: var(--text3);
        }
        .form-footer a { color: var(--gold); text-decoration: none; transition: color 0.2s; }
        .form-footer a:hover { color: var(--gold-lt); }
    </style>
</head>
<body>

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="left-bg"></div>
        <div class="left-overlay"></div>
        <div class="left-grid"></div>
        <div class="left-vert-label">Join the Loop · 2024</div>

        <div class="left-content">
            <div class="left-logo">RE<span>LOOP</span>.</div>

            <div>
                <div class="gold-line"></div>
                <h2 class="left-headline">Bergabung dalam<br>gerakan sadar<br><em>fashion.</em></h2>
                <p class="left-sub">
                    Beli dan jual pakaian pre-loved berkualitas. Hemat lebih banyak, berdampak positif untuk bumi.
                </p>

                <div class="features">
                    <div class="feature">
                        <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <div>
                            <div class="feature-title">Quality Verified</div>
                            <div class="feature-desc">Setiap item dicek tim kurator berpengalaman</div>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon"><i class="fa-solid fa-coins"></i></div>
                        <div>
                            <div class="feature-title">Reward Points</div>
                            <div class="feature-desc">Dapat poin dari setiap transaksi & tukar hadiah</div>
                        </div>
                    </div>
                    <div class="feature">
                        <div class="feature-icon"><i class="fa-solid fa-leaf"></i></div>
                        <div>
                            <div class="feature-title">Eco Impact</div>
                            <div class="feature-desc">Setiap pembelian mengurangi limbah tekstil</div>
                        </div>
                    </div>
                </div>

                <div class="stats-row">
                    <div class="stat-box">
                        <div class="stat-num">12K+</div>
                        <div class="stat-label">Members</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-num">2.4K</div>
                        <div class="stat-label">Items</div>
                    </div>
                    <div class="stat-box">
                        <div class="stat-num">4.9★</div>
                        <div class="stat-label">Rating</div>
                    </div>
                </div>
            </div>

            <div class="left-footer">© 2024 Reloop. Sustainable Fashion Platform.</div>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <div class="form-wrap">

            <div class="mobile-logo">RE<span>LOOP</span>.</div>

            <div class="au d1">
                <div class="gold-line"></div>
                <h1 class="form-title">Buat Akun<br><em>Gratis.</em></h1>
                <p class="form-subtitle">Mulai perjalanan thrift-mu hari ini</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="form-group au d2">
                    <label class="form-label">Nama Lengkap *</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input
                            name="name" type="text"
                            value="{{ old('name') }}"
                            placeholder="Nama lengkapmu"
                            required autofocus
                            class="form-input @error('name') error @enderror">
                    </div>
                    @error('name')
                        <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                    @enderror
                </div>

                <!-- Email -->
                <div class="form-group au d3">
                    <label class="form-label">Email *</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input
                            name="email" type="email"
                            value="{{ old('email') }}"
                            placeholder="email@kamu.com"
                            required
                            class="form-input @error('email') error @enderror">
                    </div>
                    @error('email')
                        <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                    @enderror
                </div>

                <!-- Password + Confirm side by side on larger screens -->
                <div class="au d4">
                    <!-- Password -->
                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input
                                id="regPass" name="password" type="password"
                                placeholder="Min. 8 karakter"
                                required
                                oninput="checkStrength(this.value)"
                                class="form-input @error('password') error @enderror"
                                style="padding-right: 44px;">
                            <button type="button" class="pwd-toggle" onclick="togglePwd('regPass',this)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <!-- Strength indicator -->
                        <div class="strength-wrap" id="strengthWrap">
                            <div class="strength-track">
                                <div class="strength-bar" id="strengthBar"></div>
                            </div>
                            <span class="strength-label" id="strengthLabel"></span>
                        </div>
                        @error('password')
                            <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password *</label>
                        <div class="input-wrap">
                            <i class="fa-solid fa-lock input-icon"></i>
                            <input
                                id="regConfirm" name="password_confirmation" type="password"
                                placeholder="Ulangi password"
                                required
                                oninput="checkMatch()"
                                class="form-input"
                                style="padding-right: 44px;">
                            <button type="button" class="pwd-toggle" onclick="togglePwd('regConfirm',this)">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </div>
                        <p id="matchMsg" class="form-success-msg" style="display:none;"></p>
                    </div>
                </div>

                <!-- Terms -->
                <div class="form-group au d5">
                    <label class="terms-label">
                        <input type="checkbox" id="agreeTerms">
                        <span>
                            Saya setuju dengan
                            <a href="#">Syarat & Ketentuan</a>
                            dan
                            <a href="#">Kebijakan Privasi</a>
                            Reloop.
                        </span>
                    </label>
                </div>

                <!-- Submit -->
                <div class="au d6">
                    <button type="submit" class="btn-submit">
                        <i class="fa-solid fa-user-plus"></i>
                        Buat Akun Gratis
                    </button>
                </div>

                <!-- Divider -->
                <div class="divider au d7">
                    <div class="divider-line"></div>
                    <span class="divider-text">atau</span>
                    <div class="divider-line"></div>
                </div>

                <!-- Google -->
                <div class="au d7">
                    <button type="button" class="btn-google">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                        Daftar dengan Google
                    </button>
                </div>
            </form>

            <p class="form-footer au d8">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk di sini</a>
            </p>
        </div>
    </div>

    <script>
        function togglePwd(id, btn) {
            const f = document.getElementById(id);
            const i = btn.querySelector('i');
            f.type = f.type === 'password' ? 'text' : 'password';
            i.classList.toggle('fa-eye');
            i.classList.toggle('fa-eye-slash');
        }

        function checkStrength(val) {
            const wrap = document.getElementById('strengthWrap');
            const bar  = document.getElementById('strengthBar');
            const lbl  = document.getElementById('strengthLabel');
            if (!val) { wrap.classList.remove('visible'); return; }
            wrap.classList.add('visible');
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;
            const cfg = [
                { w:'18%', c:'#e05555', t:'Sangat lemah', tc:'#e05555' },
                { w:'36%', c:'#e07755', t:'Lemah',        tc:'#e07755' },
                { w:'58%', c:'#c9a84c', t:'Lumayan',      tc:'#c9a84c' },
                { w:'80%', c:'#7bc67b', t:'Kuat',         tc:'#7bc67b' },
                { w:'100%',c:'#5ab88a', t:'Sangat kuat ✓',tc:'#5ab88a' },
            ][Math.min(score, 4)];
            bar.style.width = cfg.w;
            bar.style.backgroundColor = cfg.c;
            lbl.textContent = cfg.t;
            lbl.style.color = cfg.tc;
        }

        function checkMatch() {
            const pass    = document.getElementById('regPass').value;
            const confirm = document.getElementById('regConfirm').value;
            const inp     = document.getElementById('regConfirm');
            const msg     = document.getElementById('matchMsg');
            if (!confirm) { msg.style.display = 'none'; return; }
            if (pass === confirm) {
                msg.innerHTML = '<i class="fa-solid fa-check"></i> Password cocok';
                msg.className = 'form-success-msg';
                msg.style.display = 'flex';
                inp.classList.remove('error'); inp.classList.add('success');
            } else {
                msg.innerHTML = '<i class="fa-solid fa-xmark"></i> Password tidak cocok';
                msg.className = 'form-error';
                msg.style.display = 'flex';
                inp.classList.add('error'); inp.classList.remove('success');
            }
        }
    </script>
</body>
</html>