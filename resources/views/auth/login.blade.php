<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#f5f6f8">
    <title>DSSC EnergyGuard — Sign in</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light; font-family: 'DM Sans', Arial, sans-serif; color: #17213d; background: #f4f6f8; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 32px; background: radial-gradient(ellipse at 16% 8%, #fff7e9 0, transparent 33%), #f4f6f8; }
        .layout { width: min(100%, 1030px); min-height: 610px; display: grid; grid-template-columns: 1.08fr .92fr; overflow: hidden; border: 1px solid #e8ebef; border-radius: 22px; background: white; box-shadow: 0 24px 70px rgb(28 39 61 / 9%); }
        .intro { position: relative; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; padding: 38px; color: white; background-image: linear-gradient(145deg, rgb(23 33 61 / 88%), rgb(32 46 78 / 72%) 74%, rgb(38 56 86 / 68%)), url('{{ asset('images/DSSC-Build.webp') }}'); background-position: center; background-size: cover; }
        .intro::before, .intro::after { position: absolute; content: ''; pointer-events: none; }
        .intro::before { width: 470px; height: 470px; right: -195px; top: 118px; border: 1px solid rgb(255 255 255 / 9%); border-radius: 50%; box-shadow: 0 0 0 38px rgb(255 255 255 / 3%), 0 0 0 78px rgb(255 255 255 / 2%); }
        .intro::after { width: 260px; height: 260px; right: -100px; top: 220px; border: 1px solid rgb(245 154 35 / 25%); border-radius: 50%; }
        .brand, .intro-copy, .telemetry, .intro-footer { position: relative; z-index: 1; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand-mark { display: grid; width: 45px; height: 45px; flex: 0 0 auto; place-items: center; overflow: hidden; border: 1px solid rgb(255 255 255 / 24%); border-radius: 50%; background: #0848b7; }
        .brand-mark img { display: block; width: 100%; height: 100%; object-fit: cover; }
        .brand-name { font-size: 15px; font-weight: 800; letter-spacing: .11em; }
        .brand-sub { margin-top: 2px; color: #aab5c8; font-size: 10px; letter-spacing: .04em; }
        .intro-copy { max-width: 420px; margin-top: 62px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; padding: 7px 10px; border: 1px solid rgb(255 255 255 / 14%); border-radius: 99px; color: #d8e1ee; background: rgb(255 255 255 / 6%); font-size: 10px; font-weight: 600; letter-spacing: .045em; }
        .live-dot { width: 7px; height: 7px; border-radius: 50%; background: #32c28b; box-shadow: 0 0 0 4px rgb(50 194 139 / 16%); }
        h1 { margin: 19px 0 12px; font-size: clamp(31px, 4vw, 43px); line-height: 1.12; letter-spacing: -.045em; }
        .intro-copy p { max-width: 355px; margin: 0; color: #bac5d6; font-size: 13px; line-height: 1.75; }
        .telemetry { margin-top: 38px; padding: 17px; border: 1px solid rgb(255 255 255 / 12%); border-radius: 14px; background: rgb(255 255 255 / 6%); backdrop-filter: blur(9px); }
        .telemetry-head { display: flex; justify-content: space-between; gap: 10px; color: #d4ddec; font-size: 10px; font-weight: 600; }
        .telemetry-head span:last-child { color: #77d9b2; font-size: 9px; }
        .chart { height: 75px; margin: 10px 0 6px; }
        .chart svg { width: 100%; height: 100%; overflow: visible; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; padding-top: 12px; border-top: 1px solid rgb(255 255 255 / 10%); }
        .stat strong { display: block; color: white; font-size: 14px; }
        .stat span { color: #aeb9ca; font-size: 9px; }
        .intro-footer { display: flex; justify-content: space-between; gap: 12px; margin-top: 30px; color: #8997ad; font-size: 9px; }
        .login-side { display: grid; place-items: center; padding: 45px; }
        .login-card { width: min(100%, 360px); }
        .mobile-brand { display: none; }
        .login-card h2 { margin: 0 0 6px; font-size: 25px; font-weight: 800; letter-spacing: -.035em; }
        .subtitle { margin: 0 0 26px; color: #7a8492; font-size: 12px; }
        .field { margin-top: 16px; }
        label { display: block; margin-bottom: 7px; color: #38445a; font-size: 11px; font-weight: 700; }
        input { width: 100%; height: 44px; padding: 0 12px; border: 1px solid #e2e7ed; border-radius: 9px; outline: 0; color: #17213d; background: #fff; font: 12px 'DM Sans', Arial, sans-serif; transition: border-color .15s, box-shadow .15s; }
        input::placeholder { color: #a5adba; }
        input:focus { border-color: #f2b34e; box-shadow: 0 0 0 3px rgb(245 154 35 / 13%); }
        .field-error { margin-top: 5px; color: #c4494e; font-size: 10px; }
        .alert { margin-bottom: 14px; padding: 10px 12px; border: 1px solid #f4d6d6; border-radius: 9px; color: #b34348; background: #fff6f5; font-size: 11px; }
        .submit { width: 100%; height: 44px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; margin-top: 22px; border: 0; border-radius: 9px; color: #fff; background: linear-gradient(110deg, #f6a432, #f38a20); box-shadow: 0 5px 12px rgb(245 154 35 / 22%); font: 700 12px 'DM Sans', Arial, sans-serif; cursor: pointer; transition: transform .15s, box-shadow .15s; }
        .submit:hover { transform: translateY(-1px); box-shadow: 0 8px 16px rgb(245 154 35 / 28%); }
        .submit svg { width: 15px; height: 15px; }
        .form-foot { margin-top: 21px; padding-top: 14px; border-top: 1px solid #edf0f3; color: #98a2b3; font-size: 9px; line-height: 1.65; }
        @media (max-width: 760px) {
            body { padding: 16px; }
            .layout { width: min(100%, 460px); min-height: auto; grid-template-columns: 1fr; border-radius: 18px; }
            .intro { display: none; }
            .login-side { padding: 32px 25px; }
            .mobile-brand { display: flex; align-items: center; gap: 10px; margin-bottom: 28px; }
            .mobile-brand .brand-mark { color: #e48a18; border-color: #f4dfbd; background: #fff7e9; }
            .mobile-brand .brand-name { color: #17213d; }
            .mobile-brand .brand-sub { color: #98a2b3; }
        }
        @media (max-width: 380px) { body { padding: 10px; } .login-side { padding: 25px 19px; } }
    </style>
</head>
<body>
    <main class="layout">
        <section class="intro" aria-label="EnergyGuard system overview">
            <div class="brand">
                <div class="brand-mark"><img src="{{ asset('images/dssc.jpg') }}" alt="Davao del Sur State College seal"></div>
                <div><div class="brand-name">DSSC ENERGYGUARD</div><div class="brand-sub">Campus energy &amp; security platform</div></div>
            </div>

            <div>
                <div class="intro-copy">
                    <span class="eyebrow"><span class="live-dot"></span> MAIN CAMPUS · LIVE MONITORING</span>
                    <h1>Powering a safer, smarter campus.</h1>
                    <p>Monitor verified electricity use, connected building gateways, and security events across Davao del Sur State College.</p>
                </div>
                <div class="telemetry" aria-label="Example campus telemetry">
                    <div class="telemetry-head"><span>Campus energy activity</span><span>● SYSTEM ACTIVE</span></div>
                    <div class="chart"><svg viewBox="0 0 420 75" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="energy-fill" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#f5a337" stop-opacity=".3"/><stop offset="1" stop-color="#f5a337" stop-opacity="0"/></linearGradient></defs><path d="M0 60 C20 58 25 50 42 54 S67 68 84 48 S109 18 126 31 S152 50 171 43 S203 45 220 39 S248 47 267 34 S295 50 311 32 S336 28 352 36 S377 15 393 28 S409 35 420 19 V75 H0Z" fill="url(#energy-fill)"/><path d="M0 60 C20 58 25 50 42 54 S67 68 84 48 S109 18 126 31 S152 50 171 43 S203 45 220 39 S248 47 267 34 S295 50 311 32 S336 28 352 36 S377 15 393 28 S409 35 420 19" fill="none" stroke="#f5a337" stroke-width="2.3" stroke-linecap="round"/></svg></div>
                    <div class="stats"><div class="stat"><strong>4 / 4</strong><span>gateways online</span></div><div class="stat"><strong>1,826 kWh</strong><span>verified energy</span></div><div class="stat"><strong>99.2%</strong><span>ML accuracy</span></div></div>
                </div>
            </div>
            <div class="intro-footer"><span>Davao del Sur State College</span><span>Secure telemetry · Verified data</span></div>
        </section>

        <section class="login-side" aria-labelledby="login-title">
            <div class="login-card">
                <div class="mobile-brand">
                    <div class="brand-mark"><img src="{{ asset('images/dssc.jpg') }}" alt="Davao del Sur State College seal"></div>
                    <div><div class="brand-name">DSSC ENERGYGUARD</div><div class="brand-sub">Campus monitoring platform</div></div>
                </div>

                <h2 id="login-title">Welcome back</h2>
                <p class="subtitle">Sign in to access the campus monitoring dashboard.</p>

                @if (session('error'))
                    <div class="alert" role="alert">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert" role="alert">Please check your email and password, then try again.</div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf
                    <div class="field">
                        <label for="email">Work email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="name@dssc.edu.ph" autocomplete="username" required autofocus aria-describedby="email-error">
                        @error('email') <div class="field-error" id="email-error">{{ $message }}</div> @enderror
                    </div>
                    <div class="field">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" placeholder="Enter your password" autocomplete="current-password" required aria-describedby="password-error">
                        @error('password') <div class="field-error" id="password-error">{{ $message }}</div> @enderror
                    </div>
                    <button class="submit" type="submit">Sign in to EnergyGuard <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg></button>
                </form>

                <div class="form-foot">Authorized campus engineers and system administrators only. Your session is protected by DSSC EnergyGuard.</div>
            </div>
        </section>
    </main>
</body>
</html>
