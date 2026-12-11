
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Mitra Studio — INKVIBE</title>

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

        input, textarea, button {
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

        <a
            href="{{ route('login') }}"
            class="rounded-full bg-white px-5 py-3 text-sm sm:text-base font-bold text-[#101211] hover:bg-[#e8f8f2] transition"
        >
            Login
        </a>

    </header>


    <!-- MAIN -->
    <main class="mx-auto grid min-h-[calc(100vh-86px)] max-w-[1120px] grid-cols-1 items-center gap-8 px-5 py-10 lg:grid-cols-[1fr_1px_1fr] lg:gap-8 lg:px-0">


        <!-- GAMBAR STUDIO -->
        <section class="rounded-2xl border border-borderdark bg-panel p-6 sm:p-10">

            <div class="overflow-hidden rounded-2xl border border-[#3a403d]">

                <img
                    src="{{ asset('images/mitra.png') }}"
                    alt="Studio Sablon InkVibe"
                    class="h-[250px] sm:h-[288px] w-full object-cover"
                >

            </div>

            <p class="mx-auto mt-6 max-w-[420px] text-center text-base sm:text-[19px] leading-8 text-[#a4aaa7]">
                “Jadwal produksi workshop jadi rapi dan anti bentrok kuota.”
                <br>
                — ELVORN Studio, Bandung
            </p>

        </section>


        <!-- GARIS PEMISAH -->
        <div class="hidden lg:block h-[520px] w-px bg-borderdark"></div>


        <!-- FORM REGISTRASI -->
        <section class="rounded-2xl border border-borderdark bg-panel px-6 py-9 sm:px-9 sm:py-10">

            <!-- JUDUL -->
            <div class="mb-7 text-center">

                <p class="text-sm font-bold uppercase tracking-wide text-mint">
                    Registrasi Mitra Studio
                </p>

                <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight">
                    Buka Etalase Workshop Anda
                </h2>

            </div>


            <!-- ERROR -->
            @if ($errors->any())

                <div class="mb-5 rounded-xl border border-red-500/30 bg-red-500/10 p-4 text-sm text-red-300">

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif


            <!-- SUCCESS -->
            @if (session('success'))

                <div class="mb-5 rounded-xl border border-green-500/30 bg-green-500/10 p-4 text-sm text-green-300">
                    {{ session('success') }}
                </div>

            @endif


            <!-- FORM -->
            <form
                action="{{ route('partner.register.store') }}"
                method="POST"
                class="space-y-3"
                autocomplete="off"
            >

                @csrf

                <!-- NAMA PEMILIK & WHATSAPP -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    <input
                        type="text"
                        name="owner_name"
                        value="{{ old('owner_name') }}"
                        placeholder="Nama Pemilik"
                        required
                        class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3 text-sm text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                    <input
                        type="tel"
                        name="whatsapp"
                        value="{{ old('whatsapp') }}"
                        placeholder="No. WA Toko (628...)"
                        required
                        class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3 text-sm text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                </div>


                <!-- NAMA STUDIO & KOTA -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    <input
                        type="text"
                        name="studio_name"
                        value="{{ old('studio_name') }}"
                        placeholder="Nama Studio / Toko"
                        required
                        class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3 text-sm text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                    <input
                        type="text"
                        name="city"
                        value="{{ old('city') }}"
                        placeholder="Kota / Daerah"
                        required
                        class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3 text-sm text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                </div>


                <!-- DESKRIPSI -->
                <textarea
                    name="description"
                    rows="3"
                    placeholder="Deskripsi singkat workshop (jenis sablon, minimal order, dll)..."
                    class="w-full resize-none rounded-xl border border-[#3a403d] bg-transparent px-4 py-3 text-sm text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                >{{ old('description') }}</textarea>


                <!-- EMAIL -->
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Email Login Owner"
                    required
                    class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3 text-sm text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                >


                <!-- PASSWORD -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">

                    <input
                        type="password"
                        name="password"
                        placeholder="Password"
                        required
                        minlength="6"
                        class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3 text-sm text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                    <input
                        type="password"
                        name="password_confirmation"
                        placeholder="Ulangi Password"
                        required
                        class="w-full rounded-xl border border-[#3a403d] bg-transparent px-4 py-3 text-sm text-white outline-none placeholder:text-[#777e7a] focus:border-mint focus:ring-2 focus:ring-mint/15"
                    >

                </div>


                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full rounded-xl bg-white py-4 text-base font-bold text-[#101211] hover:bg-[#e8f8f2] active:scale-[.99]"
                >
                    Daftarkan Studio Saya
                </button>

            </form>


            <!-- LOGIN LINK -->
            <p class="mt-6 text-center text-sm text-[#9ba19e]">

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
