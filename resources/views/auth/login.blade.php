<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RELOOP — Masuk</title>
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
            width: 52%;
            position: relative;
            overflow: hidden;
            display: none;
        }
        @media (min-width: 1024px) { .left-panel { display: flex; flex-direction: column; } }

        .left-bg {
            position: absolute; inset: 0;
            background: url('https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&q=80&w=1400') center/cover no-repeat;
            filter: grayscale(70%) brightness(0.28);
        }
        .left-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(
                135deg,
                rgba(10,10,9,0.95) 0%,
                rgba(10,10,9,0.7) 40%,
                rgba(10,10,9,0.85) 100%
            );
        }
        /* Gold grid lines */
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
            height: 100%; padding: 48px 56px;
        }

        .left-logo {
            font-family: var(--serif);
            font-size: 28px; font-weight: 700;
            letter-spacing: 0.08em;
            color: var(--text);
        }
        .left-logo span { color: var(--gold); }

        /* Floating product card */
        .product-card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(201,168,76,0.2);
            backdrop-filter: blur(16px);
            padding: 20px;
            border-radius: 2px;
            width: 240px;
            animation: floatCard 7s ease-in-out infinite;
        }
        @keyframes floatCard {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-12px); }
        }
        .product-card-img {
            width: 100%; aspect-ratio: 4/3;
            object-fit: cover; margin-bottom: 14px;
            filter: grayscale(30%);
        }
        .product-card-name {
            font-family: var(--serif);
            font-size: 16px; font-weight: 600;
            color: var(--text); margin-bottom: 2px;
        }
        .product-card-meta {
            font-family: var(--mono);
            font-size: 10px; color: var(--gold);
            letter-spacing: 0.1em;
        }
        .product-card-price {
            font-family: var(--mono);
            font-size: 13px; color: var(--text);
            margin-top: 10px;
        }
        .product-card-badge {
            display: inline-flex; align-items: center; gap: 5px;
            margin-top: 10px;
            background: rgba(201,168,76,0.1);
            border: 1px solid rgba(201,168,76,0.25);
            padding: 4px 10px;
            font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.15em; color: var(--gold);
            text-transform: uppercase;
        }

        .left-headline {
            font-family: var(--serif);
            font-size: 48px; font-weight: 300;
            line-height: 0.95;
            color: var(--text);
            margin-bottom: 14px;
        }
        .left-headline em { font-style: italic; color: var(--gold); }

        .left-sub {
            font-family: var(--mono);
            font-size: 11px; color: var(--text3);
            line-height: 1.9; max-width: 300px;
            margin-bottom: 28px;
        }

        /* Social proof */
        .social-proof {
            display: flex; align-items: center; gap: 14px;
        }
        .avatars {
            display: flex;
        }
        .avatar {
            width: 34px; height: 34px; border-radius: 50%;
            border: 2px solid var(--bg);
            overflow: hidden; margin-right: -8px;
            background: var(--bg3);
        }
        .avatar img { width: 100%; height: 100%; object-fit: cover; }
        .avatar-more {
            width: 34px; height: 34px; border-radius: 50%;
            border: 2px solid var(--bg);
            background: var(--gold-dim);
            border-color: var(--border2);
            display: flex; align-items: center; justify-content: center;
            font-family: var(--mono); font-size: 8px; color: var(--gold);
            font-weight: 500; margin-right: 0;
        }
        .social-text-label {
            font-size: 12px; font-weight: 600; color: var(--text2);
        }
        .social-text-stars {
            display: flex; align-items: center; gap: 3px;
            margin-top: 2px;
        }
        .star { color: var(--gold); font-size: 9px; }
        .star-rating {
            font-family: var(--mono); font-size: 9px; color: var(--text3);
        }

        .left-footer {
            font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.15em; color: var(--text3);
            text-transform: uppercase;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 1;
            display: flex; align-items: center; justify-content: center;
            padding: 48px 40px;
            background: var(--bg);
            overflow-y: auto;
        }
        @media (max-width: 1023px) {
            .right-panel { padding: 40px 24px; }
        }

        .form-wrap {
            width: 100%; max-width: 400px;
        }

        /* Mobile logo */
        .mobile-logo {
            font-family: var(--serif); font-size: 26px; font-weight: 700;
            letter-spacing: 0.08em; color: var(--text);
            margin-bottom: 40px; display: none; text-align: center;
        }
        .mobile-logo span { color: var(--gold); }
        @media (max-width: 1023px) { .mobile-logo { display: block; } }

        /* Stagger animations */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .au { animation: fadeUp 0.5s cubic-bezier(0.2,0,0,1) both; }
        .d1 { animation-delay: 0.05s; }
        .d2 { animation-delay: 0.12s; }
        .d3 { animation-delay: 0.19s; }
        .d4 { animation-delay: 0.26s; }
        .d5 { animation-delay: 0.33s; }
        .d6 { animation-delay: 0.40s; }

        .form-heading {
            margin-bottom: 36px;
        }
        .form-title {
            font-family: var(--serif);
            font-size: 42px; font-weight: 300;
            line-height: 1; color: var(--text);
            margin-bottom: 8px;
        }
        .form-title em { font-style: italic; color: var(--gold); }
        .form-subtitle {
            font-family: var(--mono);
            font-size: 11px; color: var(--text3);
            letter-spacing: 0.08em;
        }

        /* Status flash */
        .status-flash {
            background: var(--gold-dim);
            border: 1px solid rgba(201,168,76,0.25);
            padding: 12px 16px;
            font-family: var(--mono); font-size: 11px; color: var(--gold);
            border-radius: 1px; margin-bottom: 20px;
            display: flex; align-items: center; gap: 8px;
        }

        /* Form group */
        .form-group { margin-bottom: 20px; }
        .form-label {
            display: block;
            font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--text3); margin-bottom: 8px;
        }

        .input-wrap { position: relative; }
        .input-icon {
            position: absolute; left: 14px; top: 50%;
            transform: translateY(-50%);
            color: var(--text3); font-size: 13px;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            background: var(--bg3);
            border: 1px solid var(--border2);
            color: var(--text);
            font-family: var(--sans); font-size: 14px;
            padding: 13px 14px 13px 42px;
            border-radius: 2px; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-input::placeholder { color: var(--text3); font-family: var(--mono); font-size: 11px; }
        .form-input:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(201,168,76,0.1);
        }
        .form-input.error { border-color: var(--red); }

        .pwd-toggle {
            position: absolute; right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none;
            color: var(--text3); cursor: pointer; font-size: 13px;
            transition: color 0.2s; padding: 0;
        }
        .pwd-toggle:hover { color: var(--gold); }

        .form-error {
            font-family: var(--mono); font-size: 10px;
            color: var(--red); margin-top: 6px;
            display: flex; align-items: center; gap: 5px;
        }

        /* Row: remember + forgot */
        .form-row {
            display: flex; align-items: center; justify-content: space-between;
            margin-top: 10px;
        }
        .check-label {
            display: flex; align-items: center; gap: 8px;
            cursor: pointer;
        }
        .check-label input[type="checkbox"] {
            width: 14px; height: 14px;
            accent-color: var(--gold); cursor: pointer;
        }
        .check-label span {
            font-family: var(--mono); font-size: 10px; color: var(--text3);
        }
        .forgot-link {
            font-family: var(--mono); font-size: 10px;
            color: var(--gold); text-decoration: none;
            transition: color 0.2s;
        }
        .forgot-link:hover { color: var(--gold-lt); }

        /* Submit btn */
        .btn-submit {
            width: 100%;
            background: var(--gold); color: #000;
            border: none; border-radius: 2px;
            font-family: var(--mono); font-size: 11px;
            letter-spacing: 0.15em; text-transform: uppercase;
            font-weight: 500; padding: 16px;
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
            margin: 24px 0;
        }
        .divider-line { flex: 1; height: 1px; background: var(--border); }
        .divider-text {
            font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.2em; text-transform: uppercase;
            color: var(--text3);
        }

        /* Google btn */
        .btn-google {
            width: 100%;
            background: var(--bg3); color: var(--text2);
            border: 1px solid var(--border2); border-radius: 2px;
            font-family: var(--mono); font-size: 11px;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 13px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 10px;
            transition: all 0.2s;
        }
        .btn-google:hover {
            border-color: var(--border2);
            background: var(--surface); color: var(--text);
        }
        .btn-google img { width: 16px; height: 16px; }

        /* Footer link */
        .form-footer {
            margin-top: 32px; text-align: center;
            font-family: var(--mono); font-size: 11px; color: var(--text3);
        }
        .form-footer a {
            color: var(--gold); text-decoration: none;
            transition: color 0.2s;
        }
        .form-footer a:hover { color: var(--gold-lt); }

        /* Gold accent line top */
        .gold-line {
            width: 40px; height: 2px;
            background: var(--gold);
            margin-bottom: 20px;
        }

        /* Vertical label on left edge */
        .left-vert-label {
            position: absolute;
            left: 20px; top: 50%; transform: translateY(-50%) rotate(-90deg);
            font-family: var(--mono); font-size: 9px;
            letter-spacing: 0.25em; text-transform: uppercase;
            color: var(--text3); white-space: nowrap;
            z-index: 2;
        }
    </style>
</head>
<body>

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="left-bg"></div>
        <div class="left-overlay"></div>
        <div class="left-grid"></div>
        <div class="left-vert-label">Sustainable Fashion · Est. 2024</div>

        <div class="left-content">
            <!-- Logo -->
            <div class="left-logo">RE<span>LOOP</span>.</div>

            <!-- Mid content -->
            <div>
                <!-- Product card -->
                <div class="product-card" style="margin-bottom: 36px;">
                    <img class="product-card-img" src="https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&q=80&w=600" alt="Levi's">
                    <div class="product-card-name">Levi's 501 Indigo</div>
                    <div class="product-card-meta">Like New · Size 32</div>
                    <div class="product-card-price">Rp 320.000</div>
                    <div class="product-card-badge">
                        <i class="fa-solid fa-shield-halved" style="font-size:8px;"></i>
                        Quality Checked
                    </div>
                </div>

                <!-- Headline -->
                <div class="gold-line"></div>
                <h2 class="left-headline">Thrift lebih<br><em>cerdas.</em></h2>
                <p class="left-sub">
                    Temukan koleksi pre-loved berkualitas tinggi yang sudah melalui quality check ketat oleh tim kurator kami.
                </p>

                <!-- Social proof -->
                <div class="social-proof">
                    <div class="avatars">
                        <div class="avatar"><img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop" alt=""></div>
                        <div class="avatar"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=80&h=80&fit=crop" alt=""></div>
                        <div class="avatar"><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&h=80&fit=crop" alt=""></div>
                        <div class="avatar avatar-more">+12K</div>
                    </div>
                    <div>
                        <div class="social-text-label">12.000+ pembeli aktif</div>
                        <div class="social-text-stars">
                            <i class="fa-solid fa-star star"></i>
                            <i class="fa-solid fa-star star"></i>
                            <i class="fa-solid fa-star star"></i>
                            <i class="fa-solid fa-star star"></i>
                            <i class="fa-solid fa-star star"></i>
                            <span class="star-rating" style="margin-left:4px;">4.9 / 5</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="left-footer">© 2024 Reloop. Sustainable Fashion Platform.</div>
        </div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <div class="form-wrap">

            <div class="mobile-logo">RE<span>LOOP</span>.</div>

            <div class="form-heading au d1">
                <div class="gold-line"></div>
                <h1 class="form-title">Selamat<br>datang <em>kembali.</em></h1>
                <p class="form-subtitle">Masuk dan lanjutkan thrift-mu</p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="status-flash au d1">
                    <i class="fa-solid fa-circle-check"></i>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group au d2">
                    <label class="form-label">Email</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-envelope input-icon"></i>
                        <input
                            name="email" type="email"
                            value="{{ old('email') }}"
                            placeholder="email@kamu.com"
                            required autofocus
                            class="form-input @error('email') error @enderror">
                    </div>
                    @error('email')
                        <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group au d3">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-lock input-icon"></i>
                        <input
                            id="loginPass" name="password" type="password"
                            placeholder="••••••••"
                            required
                            class="form-input @error('password') error @enderror"
                            style="padding-right: 44px;">
                        <button type="button" class="pwd-toggle" onclick="togglePwd('loginPass',this)">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="form-error"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</p>
                    @enderror

                    <div class="form-row">
                        <label class="check-label">
                            <input type="checkbox" name="remember">
                            <span>Ingat saya</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-link">Lupa password?</a>
                        @endif
                    </div>
                </div>

                <!-- Submit -->
                <div class="au d4">
                    <button type="submit" class="btn-submit">
                        Masuk <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>

                <!-- Divider -->
                <div class="divider au d5">
                    <div class="divider-line"></div>
                    <span class="divider-text">atau</span>
                    <div class="divider-line"></div>
                </div>

                <!-- Google -->
                <div class="au d5">
                    <button type="button" class="btn-google">
                        <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                        Masuk dengan Google
                    </button>
                </div>
            </form>

            <p class="form-footer au d6">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar gratis</a>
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
    </script>
</body>
</html>