<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | MyLi Tech</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            darkMode: 'class'
            , theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                        , mono: ['JetBrains Mono', 'monospace']
                    , }
                    , colors: {
                        myli: {
                            black: '#050505'
                            , dark: '#0a0a0a'
                            , border: '#27272a'
                            , accent: '#ffffff'
                        , }
                    }
                }
            }
        }

    </script>

    <style>
        /* Custom Grid Background */
        .bg-grid-tech {
            background-color: #050505;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Efek Glow halus pada input saat fokus */
        .input-tech:focus {
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
        }

        /* Animasi Scanner (Garis bergerak) */
        @keyframes scan {
            0% {
                top: -10%;
                opacity: 0;
            }

            10% {
                opacity: 1;
            }

            90% {
                opacity: 1;
            }

            100% {
                top: 110%;
                opacity: 0;
            }
        }

        .animate-scan {
            position: absolute;
            left: 0;
            width: 100%;
            height: 20%;
            /* Tinggi gradasi scanner */
            background: linear-gradient(to bottom, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: scan 6s linear infinite;
            pointer-events: none;
            z-index: 1;
        }

        /* Animasi Putar Lambat */
        @keyframes spin-slow {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin-slow {
            animation: spin-slow 20s linear infinite;
        }

        /* Efek Typewriter Dinamis */
        .typewriter-box {
            display: inline-block;
            overflow: hidden;
            white-space: nowrap;
            border-right: 3px solid white;
            /* Kursor */
            background-color: white;
            color: black;
            padding: 0 8px;
            border-radius: 2px;
            vertical-align: bottom;
            /* Agar sejajar dengan teks lain */
            width: 0;
            /* Mulai dari kosong */
            animation:
                typing-dynamic 4s steps(20, end) infinite,
                blink-caret .75s step-end infinite;
        }

        @keyframes typing-dynamic {
            0% {
                width: 0;
                padding:0px;
            }

            40%,
            70% {
                width: 11ch;
                padding:0px 8px;
            }

            /* Angka 7.2ch disesuaikan dengan jumlah karakter 'Technology' */
            90%,
            100% {
                width: 0;
                padding:0px;

            }
        }

        @keyframes blink-caret {

            from,
            to {
                border-color: transparent
            }

            50% {
                border-color: black;
            }

            /* Kursor hitam agar kontras di bg putih */
        }

    </style>
</head>
<body class="bg-myli-black text-white font-sans antialiased h-screen overflow-hidden">

    <div class="flex h-full w-full">

        <div class="hidden lg:flex lg:w-3/5 relative bg-grid-tech flex-col justify-between p-12 border-r border-myli-border overflow-hidden">

            <div class="animate-scan"></div>

            <div class="z-10 relative">
                <h1 class="font-mono text-3xl font-bold tracking-tighter uppercase">MyLi<span class="text-zinc-500">.ID</span></h1>
                <div class="h-1 w-12 bg-white mt-2 rounded-full"></div>
            </div>

            <div class="absolute inset-0 flex items-center justify-center opacity-20 pointer-events-none">
                <div class="w-[500px] h-[500px] border border-zinc-800 rounded-full flex items-center justify-center relative">
                    <div class="absolute top-0 w-2 h-2 bg-zinc-500 rounded-full"></div>
                    <div class="absolute bottom-0 w-2 h-2 bg-zinc-500 rounded-full"></div>

                    <div class="w-[350px] h-[350px] border border-zinc-700 rounded-full border-dashed animate-spin-slow"></div>
                </div>
            </div>

            <div class="z-10 relative">
                <p class="font-mono text-zinc-500 text-sm mb-2 flex items-center gap-2">
                    <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                    // SYSTEM STATUS: ONLINE
                </p>
                <h2 class="text-4xl font-bold leading-tight mt-4">
                    Powering the Future <br> of
                    <span class="typewriter-box font-mono">Technology</span>
                    Commerce.
                </h2>
            </div>
        </div>

        <div class="w-full lg:w-2/5 flex flex-col justify-center px-8 sm:px-12 lg:px-16 bg-myli-black relative z-20">

            <div class="w-full max-w-sm mx-auto">

                <div class="lg:hidden mb-10 text-center">
                    <h1 class="font-mono text-3xl font-bold uppercase">MyLi<span class="text-zinc-500">.ID</span></h1>
                </div>

                <div class="mb-8">
                    <h3 class="text-2xl font-bold tracking-tight">Admin Access</h3>
                    <p class="text-zinc-400 text-sm mt-2 font-mono">Masukkan kredensial terenkripsi Anda.</p>
                </div>

                @if ($errors->any())
                <div class="mb-6 bg-red-900/20 border border-red-800 text-red-400 px-4 py-3 rounded-lg text-sm font-mono flex items-center">
                    <span class="mr-2">⚠</span> {{ $errors->first() }}
                </div>
                @endif

                <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="space-y-2">
                        <label for="email" class="block text-xs font-mono text-zinc-500 uppercase tracking-wider">Email Address</label>
                        <input type="email" name="email" id="email" required class="input-tech w-full bg-myli-dark border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white focus:ring-0 transition-all duration-300 placeholder-zinc-700" placeholder="admin@myli.id">
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <label for="password" class="block text-xs font-mono text-zinc-500 uppercase tracking-wider">Password</label>
                            <a href="#" class="text-xs text-zinc-400 hover:text-white transition-colors">Forgot?</a>
                        </div>
                        <input type="password" name="password" id="password" required class="input-tech w-full bg-myli-dark border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white focus:ring-0 transition-all duration-300 placeholder-zinc-700" placeholder="••••••••">
                    </div>

                    <button type="submit" class="w-full bg-white text-black font-bold py-3.5 rounded-lg hover:bg-zinc-200 transition-all duration-300 transform active:scale-[0.98] border border-transparent font-mono uppercase tracking-wide shadow-[0_0_15px_rgba(255,255,255,0.3)] hover:shadow-[0_0_25px_rgba(255,255,255,0.5)]">
                        Initialize Session_
                    </button>

                </form>

                <div class="mt-10 pt-6 border-t border-myli-border text-center">
                    <p class="text-xs text-zinc-600 font-mono">
                        © 2024 MYLI TECH INFRASTRUCTURE v1.0
                    </p>
                </div>

            </div>
        </div>
    </div>

</body>
</html>
