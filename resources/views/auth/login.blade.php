
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>InkVibe - Login & Register</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: '#0b0e0d',
                        panel: '#0c100f',
                        borderdark: '#303735',
                        mint: '#19b88d'
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        input, button {
            transition: 0.2s ease;
        }
    </style>
</head>

<body class="min-h-screen bg-dark text-white antialiased">

    <!-- HEADER -->
    <header class="h-[86px] border-b border-borderdark px-6 sm:px-10 flex items-center justify-between">

        <a href="{{ url('/') }}" class="flex items-center gap-5">

            <div class="w-12 h-12 rounded-2xl bg-[#102c25] flex items-center justify-center text-mint">
                <svg viewBox="0 0 24 24" class="w-7 h-7 fill-current">
                    <path d="M3 10.8 12 3l9 7.8v9a1.2 1.2 0 0 1-1.2 1.2h-5.1v-6.2H9.3V21H4.2A1.2 1.2 0 0 1 3 19.8z"/>
                </svg>
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-[.17em]">
                INKVIBE
            </h1>

        </a>

        <!-- TOMBOL REGISTRASI MITRA -->
        <a
            href="{{ route('partner.register') }}"
            class="rounded-full bg-[#10251f] px-4 sm:px-5 py-3 text-sm sm:text-base font-medium text-[#38bd98] hover:bg-[#17352b] transition"
        >
            Mitra Studio • Gratis Daftar
        </a>

    </header>


    <!-- MAIN -->
    <main class="mx-auto grid min-h-[calc(100vh-86px)] max-w-[1120px] grid-cols-1 items-center gap-8 px-5 py-10 lg:grid-cols-[1fr_1px_1fr] lg:gap-8 lg:px-0">

        <!-- GAMBAR STUDIO -->
        <section class="rounded-2xl border border-borderdark bg-panel p-6 sm:p-10">

            <div class="overflow-hidden rounded-2xl border border-[#3a403d]">

                <img
                    src="{{ asset('images/inkvibe-studio.webp') }}"
                    alt="Studio Sablon InkVibe"
                    class="h-[250px] sm:h-[288px] w-full object-cover"
                >

            </div>

            <p class="mx-auto mt-6 max-w-[420px] text-center text-base sm:text-[19px] leading-8 text-[#a4aaa7]">
                “Proses pesannya cepat, bahannya juara, & hasilnya sangat memuaskan.”
                — Rizky, Bandung
            </p>

        </section>


        <!-- GARIS PEMISAH -->
        <div class="hidden lg:block h-[520px] w-px bg-borderdark"></div>


        <!-- FORM LOGIN -->
        <section class="rounded-2xl border border-borderdark bg-panel px-6 py-9 sm:px-9 sm:py-10">

            <!-- LOGO -->
            <div class="mb-9 flex items-center justify-center gap-3">

                <div class="grid h-12 w-12 place-items-center rounded-2xl bg-[#101d19] text-mint">

                    <svg viewBox="0 0 24 24" class="h-7 w-7 fill-current">
                        <path d="M3 10.8 12 3l9 7.8v9a1.2 1.2 0 0 1-1.2 1.2h-5.1v-6.2H9.3V21H4.2A1.2 1.2 0 0 1 3 19.8z"/>
                    </svg>

                </div>

                <h2 class="text-3xl font-bold tracking-tight">
                    InkVibe
                </h2>

            </div>


            <!-- PESAN ERROR -->
            @if ($errors->any())

                <div class="mb-6 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">

                    <ul class="list-disc pl-5 space-y-1">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>

            @endif


            <!-- PESAN SUKSES -->
            @if (session('success'))

                <div class="mb-6 rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-300">
                    {{ session('success') }}
                </div>

            @endif


            <!-- TAB LOGIN REGISTER -->
            <div class="mb-8 grid grid-cols-2 border-b-[3px] border-[#292f2c] text-center">

                <div class="relative pb-4 text-xl font-semibold text-white">
                    Masuk

                    <span class="absolute -bottom-[3px] left-0 h-[3px] w-full bg-mint"></span>
                </div>

                <a
                    href="{{ url('/register') }}"
                    class="relative pb-4 text-xl font-medium text-[#858b88] hover:text-white transition"
                >
                    Daftar
                </a>

            </div>


            <!-- FORM LOGIN -->
            <form
                id="authForm"
                method="POST"
                action="{{ route('login.post') }}"
                class="space-y-5"
                autocomplete="off"
            >

                @csrf


                <!-- EMAIL -->
                <div>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="Alamat Email"
                        value=""
                        autocomplete="off"
                        readonly
                        onfocus="this.removeAttribute('readonly')"
                        class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-4 text-base text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                </div>


                <!-- PASSWORD -->
                <div class="relative">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="6"
                        placeholder="Password"
                        value=""
                        autocomplete="new-password"
                        readonly
                        onfocus="this.removeAttribute('readonly')"
                        class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-4 pr-12 text-base text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                    <!-- TOMBOL MATA -->
                    <button
                        type="button"
                        onclick="togglePassword()"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-[#858b88] hover:text-white"
                        aria-label="Tampilkan password"
                    >

                        <svg
                            id="eyeIcon"
                            xmlns="http://www.w3.org/2000/svg"
                            width="21"
                            height="21"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                    </button>

                </div>


                <!-- TOMBOL SUBMIT -->
                <button
                    id="submitButton"
                    type="submit"
                    class="w-full rounded-xl bg-white py-4 text-lg font-bold text-[#101211] hover:bg-[#e8f8f2] active:scale-[.99]"
                >
                    Masuk ke akun
                </button>

            </form>


            <!-- PINDAH KE REGISTER -->
            <p class="mt-6 text-center text-base text-[#9ba19e]">

                Belum punya akun?

                <a
                    href="{{ url('/register') }}"
                    class="text-white underline underline-offset-4 hover:text-mint"
                >
                    Daftar di sini
                </a>

            </p>

        </section>

    </main>


    <!-- JAVASCRIPT -->
    <script>

        // TAMPILKAN / SEMBUNYIKAN PASSWORD
        function togglePassword() {

            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (passwordInput.type === 'password') {

                passwordInput.type = 'text';

                eyeIcon.innerHTML = `
                    <path d="M3 3l18 18"/>
                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                    <path d="M9.9 5.2A11 11 0 0 1 12 5c6.4 0 10 7 10 7s-3.6 7-10 7-10-7-10-7Z"/>
                `;

            } else {

                passwordInput.type = 'password';

                eyeIcon.innerHTML = `
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                    <circle cx="12" cy="12" r="3"/>
                `;

            }

        }

    </script>

</body>
</html>
