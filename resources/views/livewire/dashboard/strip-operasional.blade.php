<div>
    @php
        $d = $dashboard ?? $this->dashboard;
    @endphp

    <h3 class="text-lg font-semibold mb-2 text-gray-700 dark:text-white">Lainnya</h3>

    <div class="grid gap-6 mb-6 md:grid-cols-2 xl:grid-cols-4">
        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-teal-500 bg-teal-100 rounded-full dark:text-teal-100 dark:bg-teal-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Juru Parkir <i>(Aktif)</i>
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    {{ $d['countJukir'] }}
                </p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-teal-500 bg-teal-100 rounded-full dark:text-teal-100 dark:bg-teal-500">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Titik Parkir <i>(Aktif)</i>
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    {{ $d['countLokasi'] }}
                </p>
            </div>
        </div>

        <div class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
            <div class="p-3 mr-4 text-teal-500 bg-teal-100 rounded-full dark:text-teal-100 dark:bg-teal-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div>
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Jumlah Korlap
                </p>
                <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                    {{ $d['countKorlap'] }}
                </p>
            </div>
        </div>

        <a href="{{ route('pengaduan') }}"
            class="flex items-center p-4 bg-white rounded-lg shadow-md dark:bg-gray-800 hover:ring-1 hover:ring-blue-400/50 transition-all">
            <div class="relative p-3 mr-4 text-teal-500 bg-teal-100 rounded-full dark:text-teal-100 dark:bg-teal-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                </svg>
                @if (($unreadPengaduan ?? 0) > 0)
                    <span class="absolute -top-0.5 -right-0.5 w-3 h-3 bg-rose-600 rounded-full ring-2 ring-white dark:ring-gray-800"></span>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <p class="mb-2 text-sm font-medium text-gray-600 dark:text-gray-200">
                    Jumlah Pengaduan
                </p>
                <div class="flex flex-wrap items-center gap-2">
                    <p class="font-semibold text-gray-700 text-base dark:text-gray-200">
                        {{ $d['countPengaduan'] }}
                    </p>
                    @if (($unreadPengaduan ?? 0) > 0)
                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-bold text-white bg-rose-600 rounded-full">
                            {{ $unreadPengaduan > 99 ? '99+' : $unreadPengaduan }} belum dibaca
                        </span>
                    @endif
                </div>
            </div>
        </a>
    </div>
</div>
