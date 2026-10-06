<!-- ============================== REPORT MODAL ============================== -->
<div x-show="reportOpen" x-cloak class="fixed inset-0 z-[9999] flex items-end justify-center sm:items-center sm:p-4" role="dialog" aria-modal="true" aria-labelledby="report-title">
    <!-- Backdrop Blur -->
    <div x-show="reportOpen" x-transition.opacity class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm" @click="reportOpen = false"></div>

    <!-- Modal Content -->
    <div x-show="reportOpen"
         x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-8 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
         x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 translate-y-8"
         class="relative flex max-h-[92vh] w-full max-w-lg flex-col overflow-hidden rounded-t-3xl bg-white shadow-2xl sm:rounded-3xl dark:bg-slate-900 border border-slate-200 dark:border-slate-800">

        <!-- Modal Header -->
        <div class="flex items-start justify-between gap-4 border-b border-slate-200 p-6 dark:border-slate-800">
            <div>
                <h3 id="report-title" class="text-lg font-bold text-slate-900 dark:text-white">Form Pengaduan Layanan Parkir</h3>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Harap isi data diri dan detail keluhan Anda secara akurat.</p>
            </div>
            <button type="button" @click="reportOpen = false" class="rounded-full p-2 text-slate-400 hover:bg-slate-100 hover:text-slate-700 dark:hover:bg-slate-800 dark:hover:text-slate-200 cursor-pointer" aria-label="Tutup">
                <svg class="size-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <!-- Validation Errors Notice -->
        @if (isset($errors) && $errors->any())
            <div class="m-6 mb-0 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-xs text-rose-800 dark:border-rose-900/60 dark:bg-rose-950/50 dark:text-rose-300">
                <p class="font-bold">Mohon periksa kesalahan input berikut:</p>
                <ul class="mt-1 list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Element -->
        <form method="POST" action="{{ route('addPengaduan') }}" enctype="multipart/form-data" class="space-y-4 overflow-y-auto p-6">
            @csrf

            <!-- Name & Phone Grid -->
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Nama Lengkap <span class="text-rose-500">*</span></span>
                    <input type="text" name="nama" value="{{ old('nama') }}" class="field" placeholder="Nama Anda" required>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Nomor Telepon/WA <span class="text-rose-500">*</span></span>
                    <input type="tel" name="telepon" value="{{ old('telepon') }}" class="field" placeholder="08xxxxxxxxxx" required>
                </label>
            </div>

            <!-- Titik & Lokasi -->
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Titik Parkir <span class="text-rose-500">*</span></span>
                    <input type="text" name="titik" x-model="reportTitik" value="{{ old('titik') }}" class="field" placeholder="cth. Mataram Mall / Toko X" required>
                </label>
                <label class="block">
                    <span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Lokasi / Jalan <span class="text-rose-500">*</span></span>
                    <input type="text" name="lokasi" x-model="reportLokasi" value="{{ old('lokasi') }}" class="field" placeholder="cth. Jl. Pejanggik" required>
                </label>
            </div>

            <!-- Jenis Pengaduan -->
            <fieldset>
                <legend class="mb-2 text-xs font-semibold text-slate-700 dark:text-slate-300">Jenis Pengaduan <span class="text-rose-500">*</span></legend>
                <div class="flex flex-wrap gap-2">
                    <template x-for="j in jenisPengaduan" :key="j">
                        <label class="cursor-pointer">
                            <input type="radio" name="jenis" :value="j" class="peer sr-only" required {{ old('jenis') ? ':checked="\''.old('jenis').'\' === j"' : '' }}>
                            <span class="inline-block rounded-full border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition peer-checked:border-blue-600 peer-checked:bg-blue-600 peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-blue-500/20 hover:border-slate-300 dark:border-slate-700 dark:text-slate-300 dark:hover:border-slate-600" x-text="j"></span>
                        </label>
                    </template>
                </div>
            </fieldset>

            <!-- Message Detail -->
            <label class="block">
                <span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Isi Detail Pengaduan <span class="text-rose-500">*</span></span>
                <textarea name="pesan" rows="3" class="field resize-none" placeholder="Ceritakan kronologi dan kendala yang Anda alami..." required>{{ old('pesan') }}</textarea>
            </label>

            <!-- Optional File Upload (Foto Bukti) -->
            <label class="block">
                <span class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">Foto Bukti (Opsional, maks. 2MB)</span>
                <input type="file" name="foto" accept="image/jpeg,image/png,image/jpg"
                       class="block w-full text-xs text-slate-500 file:mr-3 file:rounded-xl file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-950/60 dark:file:text-blue-300">
            </label>

            <!-- PDP Consent Checkbox (UU No. 27/2022) -->
            <label class="flex gap-3 rounded-2xl bg-slate-50 p-4 text-xs leading-relaxed text-slate-600 dark:bg-slate-800/60 dark:text-slate-400">
                <input type="checkbox" name="persetujuan_pdp" value="1" required {{ old('persetujuan_pdp') ? 'checked' : '' }}
                       class="mt-0.5 size-4 shrink-0 rounded border-slate-300 accent-blue-600">
                <span>
                    Saya menyetujui pemrosesan data pribadi (Nama &amp; Nomor Telepon/WA) oleh UPTD Pengelolaan Perparkiran Dinas Perhubungan Kota Mataram untuk verifikasi dan tindak lanjut laporan sesuai
                    <a href="{{ route('privacy.policy') }}" target="_blank" class="font-semibold text-blue-600 underline-offset-2 hover:underline dark:text-blue-400">Kebijakan Privasi &amp; Pelindungan Data Pribadi</a>.
                </span>
            </label>

            <!-- Submit Button -->
            <button type="submit" class="w-full rounded-full bg-blue-600 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/25 transition hover:bg-blue-700 cursor-pointer">
                Kirim Pengaduan
            </button>
            <p class="text-center text-[11px] text-slate-400 dark:text-slate-500">
                Petugas Dinas Perhubungan akan menghubungi nomor kontak Anda untuk verifikasi.
            </p>
        </form>
    </div>
</div>
