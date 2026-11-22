<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin | OutdoorRent</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Tailwind Configuration -->
    <script>
        tailwind = {
            config: {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Plus Jakarta Sans', 'sans-serif'],
                            display: ['DM Sans', 'sans-serif'],
                        },
                        colors: {
                            pine: {
                                50: '#f0f7f3',
                                100: '#dceee3',
                                200: '#bcdecb',
                                300: '#92c7ad',
                                400: '#64a98a',
                                500: '#438d6f',
                                600: '#327158',
                                700: '#295b48',
                                800: '#23493b',
                                850: '#1c3d31',
                                900: '#152d1f',
                                950: '#0e1e15',
                            }
                        }
                    }
                }
            }
        };
    </script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0e1e15;
            background-image:
                radial-gradient(circle at 18% 22%,
                    rgba(26, 68, 47, 0.55) 0%,
                    transparent 48%),
                radial-gradient(circle at 82% 78%,
                    rgba(20, 52, 37, 0.65) 0%,
                    transparent 52%),
                radial-gradient(circle at 50% 50%,
                    rgba(14, 30, 21, 0.95) 0%,
                    #0a160f 100%);
        }

        .glass-pill {
            background: rgba(14, 30, 21, 0.55);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .glass-card-ambient {
            box-shadow:
                0 0 0 1px rgba(16, 185, 129, 0.12),
                0 24px 60px -12px rgba(0, 0, 0, 0.75),
                0 40px 100px -20px rgba(7, 18, 12, 0.85);
        }

        .input-field-wrapper {
            transition: all 0.2s ease;
        }

        .input-field-wrapper:focus-within {
            background-color: #ffffff;
            border-color: #10b981;
            box-shadow:
                0 0 0 3px rgba(16, 185, 129, 0.16),
                0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .hero-image {
            background:
                linear-gradient(to top,
                    rgba(14, 30, 21, 0.98),
                    rgba(14, 30, 21, 0.48),
                    rgba(14, 30, 21, 0.30)),
                url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1400&q=85');

            background-size: cover;
            background-position: center;
        }

        .login-button {
            background: linear-gradient(110deg,
                    #152d1f,
                    #23493b);
            transition: all 0.25s ease;
        }

        .login-button:hover {
            background: linear-gradient(110deg,
                    #23493b,
                    #327158);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(21, 45, 31, 0.22);
        }

        .login-button:active {
            transform: scale(0.99);
        }

        @media (max-width: 1023px) {
            .hero-image {
                min-height: 280px;
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 14px;
            }

            .hero-image {
                min-height: 220px;
            }
        }
    </style>
</head>

<body
    class="min-h-screen text-slate-800 antialiased flex flex-col justify-center items-center p-4 sm:p-6 md:p-8 relative">

    <!-- Background Decoration -->
    <div class="fixed top-10 left-1/4 w-96 h-96 bg-emerald-600/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="fixed bottom-10 right-1/4 w-96 h-96 bg-emerald-600/10 rounded-full blur-3xl pointer-events-none"></div>


    <!-- MAIN LOGIN CARD -->
    <main
        class="relative z-10 w-full max-w-5xl bg-white rounded-3xl overflow-hidden flex flex-col lg:flex-row border border-emerald-500/20 glass-card-ambient">


        <!-- LEFT SIDE: BRANDING -->
        <section
            class="hero-image relative lg:w-[46%] min-h-[320px] lg:min-h-[650px] p-7 sm:p-10 flex flex-col justify-between overflow-hidden">

            <!-- Brand -->
            <div class="relative z-10">

                <div class="flex items-center gap-3">

                    <div
                        class="w-11 h-11 rounded-xl bg-emerald-500/20 backdrop-blur-md border border-emerald-400/40 flex items-center justify-center text-emerald-400">

                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">

                            <path d="M3 19L11.2 5.3a1 1 0 0 1 1.6 0L21 19M7 19l4.5-7.5M16.5 19l-3-5"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                    </div>

                    <span class="text-2xl font-extrabold tracking-tight text-white">

                        OutdoorRent<span class="text-emerald-400">.</span>

                    </span>

                </div>


                <!-- Admin Badge -->
                <div
                    class="inline-flex items-center gap-2 mt-7 px-4 py-2 rounded-full glass-pill text-emerald-300 text-xs font-bold tracking-widest uppercase">

                    <span class="relative flex h-2.5 w-2.5">

                        <span
                            class="absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75 animate-ping"></span>

                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-400"></span>

                    </span>

                    Portal Admin

                </div>

            </div>





            <!-- Hero Footer -->
            <div class="relative z-10 mt-10 text-xs text-white/60">

                © {{ date('Y') }} OutdoorRent. All rights reserved.

            </div>

        </section>



        <!-- RIGHT SIDE: LOGIN FORM -->
        <section class="lg:w-[54%] bg-white px-6 py-9 sm:px-10 sm:py-12 lg:px-12 flex flex-col justify-between">

            <div>


                <!-- Eyebrow -->
                <div
                    class="inline-flex items-center gap-2 px-3 py-2 rounded-full bg-emerald-50 border border-emerald-200 text-pine-800 text-[11px] font-bold tracking-wider uppercase mb-5">

                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>

                    <span>Portal Autentikasi Staf</span>

                </div>


                <!-- Heading -->
                <div class="mb-7">

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight mb-3">

                        Selamat Datang Kembali

                    </h2>

                    <p class="text-sm text-slate-500 leading-relaxed">

                        Silakan masuk menggunakan akun administrator
                        untuk mengakses inventaris, pesanan sewa,
                        dan pengelolaan OutdoorRent.

                    </p>

                </div>



                <!-- SUCCESS MESSAGE -->
                @if(session('success'))

                    <div id="successAlert"
                        class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-start justify-between gap-3 text-emerald-900 mb-5"
                        role="alert">

                        <div class="flex items-start gap-3">

                            <div
                                class="w-8 h-8 rounded-lg bg-emerald-200 text-emerald-800 flex items-center justify-center flex-shrink-0">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" />

                                </svg>

                            </div>

                            <div>

                                <p class="text-xs font-bold mb-1">

                                    Berhasil Logout

                                </p>

                                <p class="text-xs leading-relaxed">

                                    {{ session('success') }}

                                </p>

                            </div>

                        </div>

                        <button type="button" onclick="document.getElementById('successAlert').remove()"
                            class="text-emerald-700 hover:text-emerald-900">

                            ✕

                        </button>

                    </div>

                @endif



                <!-- ERROR MESSAGE -->
                @if($errors->any())

                    <div id="errorAlert"
                        class="bg-red-50 border border-red-200 rounded-xl p-4 flex items-start justify-between gap-3 text-red-800 mb-5"
                        role="alert">

                        <div class="flex items-start gap-3">

                            <div class="w-8 h-8 rounded-lg bg-red-100 flex items-center justify-center flex-shrink-0">

                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path
                                        d="M12 9v4m0 4h.01M10.3 3.9l-8 14A2 2 0 004 21h16a2 2 0 001.7-3.1l-8-14a2 2 0 00-3.4 0z"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />

                                </svg>

                            </div>

                            <div>

                                <p class="text-xs font-bold mb-1">

                                    Login Gagal

                                </p>

                                <p class="text-xs leading-relaxed">

                                    {{ $errors->first() }}

                                </p>

                            </div>

                        </div>

                        <button type="button" onclick="document.getElementById('errorAlert').remove()"
                            class="text-red-700 hover:text-red-900">

                            ✕

                        </button>

                    </div>

                @endif



                <!-- LOGIN FORM -->
                <form action="{{ route('admin.login.process') }}" method="POST" class="space-y-5">

                    @csrf


                    <!-- EMAIL -->
                    <div>

                        <label for="admin-email"
                            class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">

                            Email Administrator

                        </label>


                        <div
                            class="input-field-wrapper rounded-xl border border-slate-200 bg-slate-50 flex items-center overflow-hidden">

                            <div class="pl-4 pr-1 text-slate-400">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path
                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" />

                                </svg>

                            </div>


                            <input type="email" id="admin-email" name="email" value="{{ old('email') }}"
                                placeholder="Masukkan email administrator" autocomplete="username" required autofocus
                                class="w-full py-3.5 px-3 text-sm text-slate-800 bg-transparent border-none focus:ring-0 focus:outline-none placeholder:text-slate-400 font-medium">

                        </div>

                    </div>



                    <!-- PASSWORD -->
                    <div>

                        <label for="admin-password"
                            class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">

                            Password

                        </label>


                        <div
                            class="input-field-wrapper rounded-xl border border-slate-200 bg-slate-50 flex items-center overflow-hidden">

                            <div class="pl-4 pr-1 text-slate-400">

                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                                    <path
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                        stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" />

                                </svg>

                            </div>


                            <input type="password" id="admin-password" name="password" placeholder="Masukkan password"
                                autocomplete="current-password" required
                                class="w-full py-3.5 px-3 text-sm text-slate-800 bg-transparent border-none focus:ring-0 focus:outline-none tracking-wider font-medium">


                            <button type="button" id="togglePasswordBtn"
                                class="px-3 py-2 mr-2 text-xs font-semibold text-slate-600 hover:text-pine-900 bg-slate-200 hover:bg-slate-300 rounded-lg transition-colors flex-shrink-0">

                                Lihat

                            </button>

                        </div>

                    </div>



                    <!-- LOGIN BUTTON -->
                    <button type="submit"
                        class="login-button w-full py-4 px-6 rounded-xl text-white font-bold text-sm tracking-wide shadow-lg flex items-center justify-center gap-3 group">

                        <span>Masuk ke Dashboard</span>

                        <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">

                            <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" />

                        </svg>

                    </button>

                </form>

            </div>



            <!-- FOOTER -->
            <div class="mt-9 pt-6 border-t border-slate-100">

                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">

                    <a href="{{ route('alat.index') }}"
                        class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 hover:text-pine-800 transition-colors">

                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">

                            <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" />

                        </svg>

                        Kembali ke Katalog Publik

                    </a>


                    <div
                        class="inline-flex items-center gap-2 text-xs text-slate-500 font-medium bg-slate-50 px-3 py-2 rounded-lg border border-slate-200">

                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">

                            <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M10 1.5l7 2.8v5.2c0 4.3-2.9 7.6-7 9-4.1-1.4-7-4.7-7-9V4.3l7-2.8zm3.3 6.2a1 1 0 00-1.4-1.4L9 9.2 7.8 8a1 1 0 00-1.4 1.4l2 2a1 1 0 001.4 0l3.5-3.7z" />

                        </svg>

                        Secure Admin Access

                    </div>

                </div>


                <div class="text-center sm:text-left text-[11px] text-slate-400 mt-5">

                    OutdoorRent · Administrator Panel · © {{ date('Y') }}

                </div>

            </div>

        </section>

    </main>



    <!-- PASSWORD TOGGLE -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const toggleButton = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('admin-password');

            if (toggleButton && passwordInput) {

                toggleButton.addEventListener('click', function () {

                    const isPassword = passwordInput.type === 'password';

                    passwordInput.type = isPassword ? 'text' : 'password';

                    toggleButton.textContent = isPassword
                        ? 'Sembunyikan'
                        : 'Lihat';

                });

            }

        });
    </script>

</body>

</html>