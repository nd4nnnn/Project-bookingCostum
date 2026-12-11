
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>InkVibe - Daftar</title>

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

        input, button, a {
            transition: 0.2s ease;
        }
    </style>
</head>

<body class="min-h-screen bg-dark text-white antialiased">

    <!-- HEADER -->
    <header class="h-[86px] border-b border-borderdark px-6 sm:px-10 flex items-center justify-between">

        <!-- LOGO -->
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

        <!-- TOMBOL REGISTER MITRA -->
        <a
            href="{{ route('partner.register') }}"
            class="rounded-full bg-[#10251f] px-4 sm:px-5 py-3 text-sm sm:text-base font-medium text-[#38bd98] hover:bg-[#17382e] hover:text-[#55e0b2] transition duration-200 cursor-pointer"
        >
            Mitra Studio • Gratis Daftar
        </a>

    </header>


    <!-- MAIN -->
    <main class="mx-auto grid min-h-[calc(100vh-86px)] max-w-[1120px] grid-cols-1 items-center gap-8 px-5 py-10 lg:grid-cols-[1fr_1px_1fr] lg:gap-8 lg:px-0">

        <!-- BAGIAN KIRI: FOTO STUDIO -->
        <section class="rounded-2xl border border-borderdark bg-panel p-6 sm:p-10">

            <div class="overflow-hidden rounded-2xl border border-[#3a403d]">

                <img
                    src="{{ asset('images/register.png') }}"
                    alt="Studio Sablon InkVibe"
                    class="h-[250px] sm:h-[288px] w-full object-cover"
                >

            </div>

            <p class="mx-auto mt-6 max-w-[420px] text-center text-base sm:text-[19px] leading-8 text-[#a4aaa7]">
                “Proses pesannya cepat, bahannya juara, &amp; hasilnya sangat memuaskan.”
                — Rizky, Bandung
            </p>

        </section>


        <!-- GARIS PEMISAH -->
        <div class="hidden lg:block h-[520px] w-px bg-borderdark"></div>


        <!-- BAGIAN KANAN: FORM REGISTER -->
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

                <a
                    href="{{ route('login') }}"
                    class="relative pb-4 text-xl font-medium text-[#858b88] hover:text-white transition"
                >
                    Masuk
                </a>

                <div class="relative pb-4 text-xl font-semibold text-white">

                    Daftar

                    <span class="absolute -bottom-[3px] left-0 h-[3px] w-full bg-mint"></span>

                </div>

            </div>


            <!-- FORM REGISTER CUSTOMER -->
            <form
                method="POST"
                action="{{ route('customer.register.store') }}"
                class="space-y-4"
                autocomplete="off"
            >

                @csrf

                <!-- NAMA LENGKAP -->
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    placeholder="Nama Lengkap"
                    class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3.5 text-base text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                >


                <!-- WHATSAPP -->
                <input
                    type="text"
                    id="whatsapp"
                    name="whatsapp"
                    inputmode="numeric"
                    value="{{ old('whatsapp') }}"
                    required
                    placeholder="Nomor WhatsApp (Contoh: 628123456789)"
                    class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3.5 text-base text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                >


                <!-- EMAIL -->
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder="Alamat Email"
                    class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3.5 text-base text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                >


                <!-- PASSWORD DAN ULANGI PASSWORD -->
                <div class="grid grid-cols-2 gap-3">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="6"
                        placeholder="Password"
                        class="w-full min-w-0 rounded-xl border border-[#3a403d] bg-transparent px-3 py-3.5 text-base text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        placeholder="Ulangi Password"
                        class="w-full min-w-0 rounded-xl border border-[#3a403d] bg-transparent px-3 py-3.5 text-base text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                </div>


                <!-- TOMBOL DAFTAR -->
                <button
                    type="submit"
                    class="w-full rounded-xl bg-white py-4 text-lg font-bold text-[#101211] hover:bg-[#e8f8f2] active:scale-[.99]"
                >
                    Daftar &amp; Mulai Pesan
                </button>

            </form>


            <!-- LINK LOGIN -->
            <p class="mt-6 text-center text-base text-[#9ba19e]">

                Sudah punya akun?

                <a
                    href="{{ route('login') }}"
                    class="text-white underline underline-offset-4 hover:text-mint"
                >
                    Masuk di sini
                </a>

            </p>

        </section>

    </main>

</body>
</html>
