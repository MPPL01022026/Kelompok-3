
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F5F6F1">

    <title>Login | SIKAP PSC Coffee</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #24543D;
            --secondary: #A9BDA9;
            --background: #F5F6F1;
            --white: #FFFFFF;
            --text: #263D30;
            --muted: #78877C;
            --input: #F0F4EF;
            --border: #E5EBE3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background: var(--background);
            overflow-x: hidden;
        }

        button,
        input {
            font: inherit;
        }

        .login-page {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px;
            overflow: hidden;
        }

        /* Background decoration */
        .decoration {
            position: absolute;
            border-radius: 50%;
            background: var(--secondary);
            opacity: 0.13;
            pointer-events: none;
        }

        .decoration-one {
            width: 480px;
            height: 480px;
            top: -250px;
            left: -150px;
        }

        .decoration-two {
            width: 380px;
            height: 380px;
            bottom: -230px;
            right: -100px;
        }

        .decoration-three {
            width: 180px;
            height: 180px;
            top: 12%;
            right: 12%;
            opacity: 0.07;
        }

        /* Main layout */
        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1180px;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            align-items: center;
            gap: 90px;
        }

        /* Branding section */
        .branding-section {
            max-width: 590px;
            animation: fadeUp 0.8s ease both;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 38px;
        }

        .brand-logo {
            width: 88px;
            height: 88px;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--white);
            border-radius: 18px;
            box-shadow: 0 8px 24px rgba(36, 84, 61, 0.09);
            overflow: hidden;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-name {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: var(--primary);
        }

        .brand-caption {
            margin-top: 5px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }

        .brand-content {
            margin-bottom: 32px;
        }

        .brand-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 22px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .brand-eyebrow::before {
            content: "";
            width: 27px;
            height: 2px;
            background: var(--primary);
            border-radius: 5px;
        }

        .brand-title {
            max-width: 570px;
            font-size: clamp(38px, 4.1vw, 54px);
            line-height: 1.16;
            font-weight: 800;
            letter-spacing: -2.5px;
            color: var(--text);
        }

        .brand-title span {
            color: var(--primary);
        }

        .brand-description {
            max-width: 475px;
            margin-top: 24px;
            color: var(--muted);
            font-size: 15px;
            line-height: 1.9;
            font-weight: 400;
        }

        /* Feature labels */
        .feature-list {
            display: flex;
            flex-wrap: wrap;
            gap: 11px;
            margin-top: 34px;
        }

        .feature-item {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            background: rgba(255, 255, 255, 0.75);
            border: 1px solid rgba(169, 189, 169, 0.35);
            border-radius: 50px;
            color: var(--primary);
            font-size: 12px;
            font-weight: 600;
        }

        .feature-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--secondary);
        }

        .brand-footer {
            margin-top: 65px;
            color: #929D94;
            font-size: 11px;
            font-weight: 500;
        }

        /* Login section */
        .login-section {
            width: 100%;
            max-width: 430px;
            justify-self: end;
            animation: fadeUp 0.8s ease 0.12s both;
        }

        .login-card {
            width: 100%;
            padding: 44px 40px 36px;
            background: var(--white);
            border: 1px solid rgba(229, 235, 227, 0.8);
            border-radius: 23px;
            box-shadow:
                0 20px 60px rgba(38, 61, 48, 0.07),
                0 3px 12px rgba(38, 61, 48, 0.025);
        }

        .login-heading {
            margin-bottom: 34px;
        }

        .login-title {
            color: var(--text);
            font-size: 27px;
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .login-subtitle {
            margin-top: 10px;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
        }

        /* Form */
        .form-group {
            margin-bottom: 21px;
        }

        .form-label {
            display: block;
            margin-bottom: 10px;
            color: var(--text);
            font-size: 12px;
            font-weight: 700;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            top: 50%;
            left: 16px;
            width: 18px;
            height: 18px;
            color: #84958A;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            height: 52px;
            padding: 0 16px 0 47px;
            color: var(--text);
            background: var(--input);
            border: 1px solid transparent;
            border-radius: 11px;
            outline: none;
            font-size: 13px;
            transition: all 0.2s ease;
        }

        .form-input::placeholder {
            color: #9AA79D;
        }

        .form-input:focus {
            background: var(--white);
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(169, 189, 169, 0.18);
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 15px;
            padding: 5px;
            border: none;
            background: transparent;
            color: #84958A;
            cursor: pointer;
            transform: translateY(-50%);
            font-size: 11px;
            font-weight: 600;
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .password-input {
            padding-right: 55px;
        }

        /* Error message */
        .error-message {
            display: block;
            margin-top: 8px;
            color: #C04444;
            font-size: 11px;
            line-height: 1.5;
        }

        .login-error {
            margin-bottom: 20px;
            padding: 12px 14px;
            background: #FFF1F0;
            border: 1px solid #F6D7D5;
            border-radius: 9px;
            color: #B43D3D;
            font-size: 12px;
            line-height: 1.5;
        }

        /* Login button */
        .login-button {
            width: 100%;
            height: 52px;
            margin-top: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            border: none;
            border-radius: 11px;
            background: var(--primary);
            color: var(--white);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
        }

        .login-button:hover {
            background: #193F2D;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(36, 84, 61, 0.19);
        }

        .login-button:active {
            transform: translateY(0);
        }

        .button-arrow {
            font-size: 17px;
            line-height: 1;
            transition: transform 0.2s ease;
        }

        .login-button:hover .button-arrow {
            transform: translateX(4px);
        }

        .login-divider {
            height: 1px;
            margin: 29px 0 20px;
            background: var(--border);
        }

        .login-footer {
            text-align: center;
            color: #98A39A;
            font-size: 11px;
            font-weight: 500;
        }

        /* Animation */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Laptop */
        @media (max-width: 1100px) {
            .login-page {
                padding: 35px;
            }

            .login-container {
                gap: 55px;
            }

            .brand-title {
                font-size: 43px;
            }

            .login-card {
                padding: 38px 32px 32px;
            }
        }

        /* Tablet */
        @media (max-width: 850px) {
            .login-container {
                grid-template-columns: 1fr 0.9fr;
                gap: 30px;
            }

            .brand-logo {
                width: 58px;
                height: 58px;
            }

            .brand-name {
                font-size: 17px;
            }

            .brand-title {
                font-size: 36px;
                letter-spacing: -1.7px;
            }

            .brand-description {
                font-size: 13px;
            }

            .login-card {
                padding: 32px 25px;
            }

            .login-title {
                font-size: 24px;
            }

            .feature-list {
                gap: 8px;
            }

            .feature-item {
                padding: 9px 11px;
                font-size: 11px;
            }
        }

        /* Mobile */
        @media (max-width: 650px) {
            .login-page {
                min-height: 100vh;
                padding: 35px 20px;
                align-items: flex-start;
            }

            .login-container {
                max-width: 440px;
                grid-template-columns: 1fr;
                gap: 30px;
                margin: auto;
            }

            .branding-section {
                text-align: center;
            }

            .brand-header {
                justify-content: center;
                margin-bottom: 25px;
            }

            .brand-logo {
                width: 54px;
                height: 54px;
                border-radius: 14px;
            }

            .brand-name {
                font-size: 17px;
            }

            .brand-caption {
                font-size: 9px;
            }

            .brand-content {
                margin-bottom: 0;
            }

            .brand-eyebrow {
                justify-content: center;
                margin-bottom: 14px;
                font-size: 10px;
            }

            .brand-title {
                max-width: 100%;
                font-size: 34px;
                line-height: 1.2;
                letter-spacing: -1.5px;
            }

            .brand-description {
                max-width: 360px;
                margin: 14px auto 0;
                font-size: 12px;
                line-height: 1.7;
            }

            .feature-list {
                justify-content: center;
                margin-top: 19px;
            }

            .feature-item {
                padding: 8px 11px;
                font-size: 10px;
            }

            .brand-footer {
                display: none;
            }

            .login-section {
                max-width: 100%;
                justify-self: center;
            }

            .login-card {
                padding: 32px 25px 27px;
                border-radius: 19px;
            }

            .login-heading {
                margin-bottom: 26px;
            }

            .login-title {
                font-size: 24px;
            }

            .login-subtitle {
                font-size: 12px;
            }

            .decoration-one {
                width: 300px;
                height: 300px;
                top: -160px;
                left: -140px;
            }

            .decoration-two {
                width: 250px;
                height: 250px;
                bottom: -150px;
                right: -120px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

    <main class="login-page">

        <!-- Background decoration -->
        <div class="decoration decoration-one"></div>
        <div class="decoration decoration-two"></div>
        <div class="decoration decoration-three"></div>

        <div class="login-container">

            <!-- LEFT: BRANDING SECTION -->
            <section class="branding-section">

                <div class="brand-header">

                    <div class="brand-logo">
                        <img
                            src="{{ asset('images/logo-psc.png') }}"
                            alt="Logo PSC Coffee"
                        >
                    </div>

                    <div>
                        <div class="brand-name">Pojok Smart Class Coffee</div>
                        <div class="brand-caption">Universitas Samudra</div>
                    </div>

                </div>

                <div class="brand-content">

                    <div class="brand-eyebrow">
                        SISTEM KASIR PSC (SIKAP)
                    </div>

                    <h1 class="brand-title">
                        Kopi Jadi Inspirasi.
                        <span>Teknologi Jadi Solusi.</span>
                    </h1>

                    <p class="brand-description">
                        Dari pesanan hingga pembayaran, semuanya lebih mudah dalam satu sistem. 
                        Kelola transaksi dengan praktis, cepat, dan tertata.
                    </p>

                </div>

                <div class="feature-list">

                    <div class="feature-item">
                        <span class="feature-dot"></span>
                        Simple
                    </div>

                    <div class="feature-item">
                        <span class="feature-dot"></span>
                        Efficient
                    </div>

                    <div class="feature-item">
                        <span class="feature-dot"></span>
                        Integrated
                    </div>

                </div>

                <div class="brand-footer">
                    © {{ date('Y') }} PSC Coffee. All rights reserved.
                </div>

            </section>


            <!-- RIGHT: LOGIN SECTION -->
            <section class="login-section">

                <div class="login-card">

                    <div class="login-heading">

                        <h2 class="login-title">
                            Selamat Datang!
                        </h2>

                        <p class="login-subtitle">
                            Silakan login untuk melanjutkan.
                        </p>

                    </div>


                    <!-- Error Login -->
                    @if ($errors->any())
                        <div class="login-error">
                            {{ $errors->first() }}
                        </div>
                    @endif


                    <!-- Login Form -->
                    <form method="POST" action="{{ url('/login') }}">

                        @csrf

                        <!-- Username -->
                        <div class="form-group">

                            <label for="username" class="form-label">
                                Username
                            </label>

                            <div class="input-wrapper">

                                <svg class="input-icon"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">
                                    <circle cx="12" cy="8" r="4"></circle>
                                    <path d="M5 21a7 7 0 0 1 14 0"></path>
                                </svg>

                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    class="form-input"
                                    placeholder="Masukkan username"
                                    value="{{ old('username') }}"
                                    autocomplete="username"
                                    required
                                    autofocus
                                >

                            </div>

                            @error('username')
                                <span class="error-message">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Password -->
                        <div class="form-group">

                            <label for="password" class="form-label">
                                Password
                            </label>

                            <div class="input-wrapper">

                                <svg class="input-icon"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7"
                                     stroke-linecap="round"
                                     stroke-linejoin="round"
                                     aria-hidden="true">
                                    <rect x="3" y="10" width="18" height="11" rx="2"></rect>
                                    <path d="M7 10V7a5 5 0 0 1 10 0v3"></path>
                                </svg>

                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-input password-input"
                                    placeholder="Masukkan password"
                                    autocomplete="current-password"
                                    required
                                >

                                <button
                                    type="button"
                                    class="password-toggle"
                                    id="togglePassword"
                                    aria-label="Tampilkan password"
                                >
                                    Lihat
                                </button>

                            </div>

                            @error('password')
                                <span class="error-message">
                                    {{ $message }}
                                </span>
                            @enderror

                        </div>


                        <!-- Login Button -->
                        <button type="submit" class="login-button">

                            <span>Login</span>

                            <span class="button-arrow">
                                →
                            </span>

                        </button>

                    </form>


                    <div class="login-divider"></div>

                    <div class="login-footer">
                        Sistem Manajemen PSC Coffee
                    </div>

                </div>

            </section>

        </div>

    </main>


    <!-- JavaScript: Toggle Password -->
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');

        togglePassword.addEventListener('click', function () {

            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            togglePassword.textContent = isPassword ? 'Sembunyi' : 'Lihat';

            togglePassword.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan password' : 'Tampilkan password'
            );

        });
    </script>

</body>
</html>
