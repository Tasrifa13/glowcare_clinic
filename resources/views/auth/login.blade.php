<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login GlowCare</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-r from-pink-900 to-pink-700">

<div class="w-[900px] h-[500px] bg-white rounded-3xl overflow-hidden shadow-2xl flex">

    <!-- LEFT -->
<div class="w-1/2 bg-gradient-to-br from-[#c21875] via-[#e64997] to-[#f7a8cf] relative overflow-hidden flex items-center justify-center">

    <!-- BACKGROUND SHAPE -->
    <div class="absolute inset-0">

        <div class="absolute w-[500px] h-[500px] bg-white/10 rotate-45 -left-52 top-0 rounded-[80px]"></div>

        <div class="absolute w-[350px] h-[350px] bg-white/10 rotate-45 left-10 bottom-[-100px] rounded-[60px]"></div>

        <div class="absolute top-10 right-10 w-32 h-32 bg-pink-200/20 rounded-full blur-2xl"></div>

        <div class="absolute bottom-20 left-20 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>

    </div>

    <!-- CONTENT -->
    <div class="relative z-10 text-center px-10 text-white">


        <!-- TITLE -->
        <h1 class="text-6xl font-extrabold tracking-wide drop-shadow-lg mb-4">
            GlowCare
        </h1>

        <!-- TAGLINE -->
        <p class="text-xl font-light tracking-wide text-pink-50">
            Beauty Clinic Management System
        </p>

        <!-- SUB TEXT -->
        <p class="mt-4 text-sm text-pink-100 opacity-90">
            Elegant • Modern • Professional
        </p>

        <!-- GLASS EFFECT CARD -->
        <div class="mt-10 bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl px-8 py-5 shadow-2xl">

            <p class="text-lg font-semibold tracking-wide">
                Glow Naturally,
            </p>

            <p class="text-pink-100">
                Shine Beautifully ✨
            </p>

        </div>

    </div>
</div>
    <!-- RIGHT -->
    <div class="w-1/2 flex items-center justify-center p-12">

        <div class="w-full max-w-sm">

<div class="text-center mb-4 -mt-20">

    <div class="flex justify-center mb-0">

        <img src="{{ asset('logo.png') }}"
            alt="GlowCare Logo"
            class="w-40 h-40 object-contain opacity-95 drop-shadow-xl">

    </div>

    <h2 class="text-3xl font-bold text-pink-600 tracking-wide -mt-2">
        LOGIN
    </h2>

</div>

            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="mb-5">

                    <label class="block text-gray-600 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        class="w-full border-b-2 border-gray-300 focus:border-pink-500 focus:outline-none py-3"
                        placeholder="Masukkan email">

                    <x-input-error :messages="$errors->get('email')" class="mt-2" />

                </div>

                <!-- PASSWORD -->
                <div class="mb-5">

                    <label class="block text-gray-600 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full border-b-2 border-gray-300 focus:border-pink-500 focus:outline-none py-3"
                        placeholder="Masukkan password">

                    <x-input-error :messages="$errors->get('password')" class="mt-2" />

                </div>

                <!-- REMEMBER -->
                <div class="flex items-center justify-between mb-6">

                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="mr-2">
                        <span class="text-sm text-gray-600">
                            Remember me
                        </span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-sm text-pink-500 hover:underline">
                            Forgot Password?
                        </a>
                    @endif

                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full bg-pink-500 hover:bg-pink-600 text-white py-3 rounded-full font-bold shadow-lg transition duration-300">

                    LOGIN

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>