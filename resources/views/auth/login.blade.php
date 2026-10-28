<x-guest-layout title="Login">
    <div class="flex items-center justify-center min-h-screen p-4 sm:p-6 lg:p-8 bg-slate-50 dark:bg-slate-950">
        <div class="w-full max-w-md">
            <!-- Header Branding -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-tr from-blue-600 to-sky-500 text-white shadow-lg shadow-blue-500/25 mb-4">
                    <svg class="size-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M6 3h6.5a5.5 5.5 0 0 1 3.889 9.389A5.474 5.474 0 0 1 12.5 14H9v7H6V3zm3 3v5h3.5a2.5 2.5 0 0 0 0-5H9z"/>
                    </svg>
                </div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">SIJUKIR Kota Mataram</h1>
                <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">Sistem Informasi Pengelolaan Retribusi & Juru Parkir</p>
            </div>

            <!-- Login Card -->
            <div class="p-6 sm:p-8 bg-white border border-slate-200/80 rounded-2xl shadow-xl shadow-slate-200/50 dark:bg-slate-900 dark:border-slate-800 dark:shadow-none">
                <div class="mb-6">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">Masuk ke Akun Anda</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Masukkan kredensial yang terdaftar untuk mengakses dashboard</p>
                </div>

                @if ($errors->any())
                    <div class="p-3 mb-5 text-xs text-rose-700 bg-rose-50 border border-rose-200 rounded-xl dark:bg-rose-950/40 dark:border-rose-900/50 dark:text-rose-300">
                        <div class="font-semibold mb-1">Gagal Masuk:</div>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if (session('status'))
                    <div class="p-3 mb-5 text-xs text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-xl dark:bg-emerald-950/40 dark:border-emerald-900/50 dark:text-emerald-300 font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5" for="email">
                            Alamat Email
                        </label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               required
                               autofocus
                               class="form-input text-xs" />
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300" for="password">
                                Kata Sandi
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline" href="{{ route('password.request') }}">
                                    Lupa sandi?
                                </a>
                            @endif
                        </div>
                        <input id="password"
                               type="password"
                               name="password"
                               placeholder="••••••••"
                               required
                               autocomplete="current-password"
                               class="form-input text-xs" />
                    </div>

                    <div class="flex items-center pt-1">
                        <input type="checkbox" id="remember_me" name="remember" class="form-checkbox">
                        <label for="remember_me" class="ml-2 text-xs text-slate-600 dark:text-slate-400 cursor-pointer">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full py-2.5 px-4 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-700 active:bg-indigo-800 rounded-xl shadow-md shadow-indigo-600/20 transition-colors focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-slate-900">
                            Masuk ke Dashboard
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer note -->
            <p class="mt-6 text-center text-xs text-slate-500 dark:text-slate-400">
                &copy; {{ date('Y') }} Dinas Perhubungan Kota Mataram. All rights reserved.
            </p>
        </div>
    </div>

    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</x-guest-layout>