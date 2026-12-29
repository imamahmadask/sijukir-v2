<x-guest-layout title="Login">
    <div class="flex items-center min-h-screen p-6 bg-gray-50 dark:bg-gray-900">
        <div class="flex-1 h-full max-w-4xl mx-auto overflow-hidden bg-white rounded-lg shadow-xl dark:bg-gray-800">
            <div class="flex flex-col overflow-y-auto md:flex-row">
                <div class="h-48 md:h-auto md:w-1/2">
                    <img aria-hidden="true" class="object-cover object-center w-full h-full dark:hidden" src="{{ asset('img/login-parking.webp') }}" alt="Ilustrasi Parkir SIJUKIR" />
                    <img aria-hidden="true" class="hidden object-cover object-center w-full h-full dark:block" src="{{ asset('img/login-parking-dark.webp') }}" alt="Ilustrasi Parkir SIJUKIR" />
                </div>
                <div class="flex items-center justify-center p-6 sm:p-12 md:w-1/2">
                    <div class="w-full">
                        <h1 class="mb-4 text-xl font-semibold text-gray-700 dark:text-gray-200">
                            Login
                        </h1>

                        @if ($errors->any())
                            <div class="mb-4">
                                <div class="font-medium text-red-600">Whoops! Something went wrong.</div>
                                <ul class="mt-3 text-sm text-red-600 list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('status'))
                            <div class="mb-4 text-sm font-medium text-green-600">
                                {{ session('status') }}
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <label class="block text-sm">
                                <span class="text-gray-700 dark:text-gray-400">Email</span>
                                <input
                                    class="block w-full mt-1 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:ring-2 focus:ring-purple-200 dark:text-gray-300 dark:focus:ring-gray-600 form-input"
                                    type="email"
                                    placeholder="user@example.com"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocapitalize="none"
                                    autocorrect="off"
                                    spellcheck="false"
                                    autocomplete="email" />
                            </label>

                            <div class="block mt-4 text-sm">
                                <label for="password" class="block text-gray-700 dark:text-gray-400">Password</label>
                                <div class="relative mt-1">
                                    <input
                                        id="password"
                                        class="block w-full pr-10 text-sm dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:ring-2 focus:ring-purple-200 dark:text-gray-300 dark:focus:ring-gray-600 form-input"
                                        placeholder="***************"
                                        type="password"
                                        name="password"
                                        required
                                        autocomplete="current-password" />
                                    <button
                                        type="button"
                                        id="toggle-password"
                                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-500 transition-colors duration-150 rounded-r-lg dark:text-gray-400 hover:text-purple-600 dark:hover:text-purple-400 focus:outline-none focus:ring-2 focus:ring-purple-200 cursor-pointer"
                                        aria-label="Tampilkan password"
                                        aria-pressed="false"
                                        aria-controls="password"
                                        title="Tampilkan password">
                                        <svg id="icon-eye" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg id="icon-eye-off" class="hidden w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <label class="inline-flex items-center mt-4 text-sm cursor-pointer">
                                <input type="checkbox" class="form-checkbox" name="remember">
                                <span class="ml-2 text-gray-700 dark:text-gray-400">{{ __('Remember me') }}</span>
                            </label>

                            <button
                                class="block w-full px-4 py-2 mt-4 text-sm font-medium leading-5 text-center text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-300 cursor-pointer"
                                type="submit">
                                {{ __('Login') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        #password::-ms-reveal,
        #password::-ms-clear {
            display: none;
        }
    </style>

    <script>
        (function () {
            var passwordInput = document.getElementById('password');
            var toggleButton = document.getElementById('toggle-password');
            var iconEye = document.getElementById('icon-eye');
            var iconEyeOff = document.getElementById('icon-eye-off');

            if (passwordInput && toggleButton && iconEye && iconEyeOff) {
                toggleButton.addEventListener('click', function () {
                    var isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    iconEye.classList.toggle('hidden', isHidden);
                    iconEyeOff.classList.toggle('hidden', !isHidden);
                    var label = isHidden ? 'Sembunyikan password' : 'Tampilkan password';
                    toggleButton.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                    toggleButton.setAttribute('aria-label', label);
                    toggleButton.setAttribute('title', label);
                });
            }
        })();

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</x-guest-layout>
