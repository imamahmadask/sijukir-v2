<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4 bg-slate-900/60 backdrop-blur-xs">

        <!-- Modal Dialog -->
        <div wire:ignore:self x-show="isModalOpen" x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            @peringatan-added.window="closeModal" role="dialog" id="modal" aria-modal="true"
            @keydown.escape.window="closeModal; $wire.$dispatch('closeModal')"
            class="w-full max-w-3xl max-h-[92vh] flex flex-col bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-slate-800 rounded-2xl shadow-xl overflow-hidden">

            <!-- Modal Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-900/50 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-slate-900 dark:text-white leading-tight">
                            Tambah Surat Peringatan
                        </h3>
                        <p class="text-[11px] text-slate-400">Terbitkan SP 1, SP 2, Surat Kurang Setor, Surat Panggilan, atau Surat Pemberhentian</p>
                    </div>
                </div>
                <button type="button" @click="closeModal; $wire.$dispatch('closeModal')"
                    class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 dark:hover:text-slate-200 dark:hover:bg-slate-800 transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Form -->
            <form wire:submit.prevent="addPeringatan" class="flex flex-col flex-1 overflow-hidden">
                <!-- Modal Body Scrollable -->
                <div class="p-6 overflow-y-auto space-y-4 text-xs">
                    <!-- 1. Tipe Surat -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Tipe Surat Peringatan <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                            @foreach (['SP 1', 'SP 2', 'Surat Kurang Setor', 'Surat Panggilan', 'Surat Pemberhentian'] as $t)
                                <button type="button" wire:click="$set('tipe', '{{ $t }}')"
                                    class="px-2.5 py-2 text-xs font-semibold rounded-xl border transition-colors text-center cursor-pointer {{ $tipe === $t ? 'bg-blue-600 text-white border-blue-600 shadow-xs shadow-blue-500/20' : 'bg-slate-50 text-slate-700 border-slate-200 hover:bg-slate-100 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700' }}">
                                    {{ $t }}
                                </button>
                            @endforeach
                        </div>
                        @error('tipe')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror

                        <!-- Keterangan Aturan Tahapan Surat & Batas Waktu 14 Hari -->
                        <div class="mt-2 text-xs text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-800/50 p-3 rounded-xl border border-slate-200 dark:border-slate-700/60 space-y-1">
                            @if ($tipe === 'SP 1')
                                <div>📌 <strong>Aturan SP 1:</strong> Diberikan kepada jukir yang <u>belum pernah</u> mendapatkan SP 1, SP 2, Surat Panggilan, maupun Surat Pemberhentian.</div>
                            @elseif ($tipe === 'SP 2')
                                <div>📌 <strong>Aturan SP 2:</strong> Hanya untuk jukir yang sudah mendapatkan SP 1 dan belum pernah SP 2, dengan <strong>batas waktu minimal 14 hari</strong> setelah tanggal SP 1.</div>
                            @elseif ($tipe === 'Surat Panggilan')
                                <div>📌 <strong>Aturan Surat Panggilan:</strong> Hanya untuk jukir yang sudah mendapatkan SP 2 dan belum pernah Panggilan, dengan <strong>batas waktu minimal 14 hari</strong> setelah tanggal SP 2.</div>
                            @elseif ($tipe === 'Surat Pemberhentian')
                                <div>📌 <strong>Aturan Surat Pemberhentian:</strong> Hanya untuk jukir yang sudah mendapatkan Surat Panggilan dan belum pernah Pemberhentian, dengan <strong>batas waktu minimal 14 hari</strong> setelah Surat Panggilan.</div>
                            @else
                                <div>📌 <strong>Surat Kurang Setor:</strong> Informasi tagihan kekurangan setoran jukir (dapat diterbitkan kapan saja).</div>
                            @endif
                            <div class="text-[11px] text-slate-400 border-t border-slate-200/80 dark:border-slate-700/60 pt-1 mt-1">
                                💡 <em>Alur Sanksi: SP 1 &rarr; (14 hari) &rarr; SP 2 &rarr; (14 hari) &rarr; Surat Panggilan &rarr; (14 hari) &rarr; Surat Pemberhentian.</em>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Pilih Juru Parkir -->
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">
                                Pilih Juru Parkir <span class="text-rose-500">*</span>
                            </label>
                            @if ($tipe !== 'Surat Kurang Setor')
                                <label class="flex items-center text-xs text-blue-600 dark:text-blue-400 cursor-pointer">
                                    <input type="checkbox" wire:model.live="filterEligibleOnly"
                                        class="rounded text-blue-600 focus:ring-blue-500 mr-1.5" />
                                    <span>Filter syarat {{ $tipe }}</span>
                                </label>
                            @endif
                        </div>

                        <div class="mb-2">
                            <input type="text" wire:model.live.debounce.300ms="searchJukir"
                                placeholder="🔍 Cari nama, kode jukir, titik parkir, merchant..."
                                class="form-input text-xs" />
                        </div>

                        <select wire:model.live="selectedJukir" name="selectedJukir" class="form-select text-xs">
                            <option value="">-- Pilih Juru Parkir ({{ count($jukirs) }} jukir ditampilkan) --</option>
                            @foreach ($jukirs as $j)
                                <option value="{{ $j->id }}">
                                    {{ $j->kode_jukir }} - {{ $j->nama_jukir }} ({{ $j->lokasi?->titik_parkir ?? '-' }})
                                </option>
                            @endforeach
                        </select>

                        @error('selectedJukir')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror

                        @if (!empty($searchSuggestions))
                            <div class="p-3 mt-2 text-xs rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-200 space-y-2 shadow-xs">
                                <div class="font-semibold">
                                    💡 Juru parkir yang Anda cari sudah memiliki riwayat peringatan di sistem:
                                </div>
                                @foreach ($searchSuggestions as $sug)
                                    <div class="flex flex-col gap-2 p-2.5 bg-white dark:bg-slate-900 rounded-lg border border-amber-200 dark:border-slate-800">
                                        <div>
                                            <div class="font-bold text-slate-800 dark:text-slate-100">
                                                {{ $sug['kode_jukir'] }} - {{ $sug['nama_jukir'] }} ({{ $sug['titik_parkir'] }})
                                            </div>
                                            <div class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                                {{ $sug['reason'] }}
                                            </div>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2 pt-1 border-t border-slate-100 dark:border-slate-800">
                                            @if (!empty($sug['needs_review']))
                                                <button type="button" wire:click="selectForReview({{ $sug['id'] }}, '{{ $tipe }}')"
                                                    class="px-2.5 py-1.5 text-xs font-semibold text-amber-900 bg-amber-200 hover:bg-amber-300 dark:bg-amber-700 dark:text-white dark:hover:bg-amber-600 rounded-lg shadow-xs transition-colors cursor-pointer">
                                                    🔍 Review Riwayat & Buat {{ $tipe }} (Cek Pergantian Jukir)
                                                </button>
                                            @endif
                                            @if (!empty($sug['recommended_tipe']))
                                                <button type="button" wire:click="presetPeringatan('{{ $sug['recommended_tipe'] }}', {{ $sug['id'] }})"
                                                    class="px-2.5 py-1.5 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg shadow-xs transition-colors cursor-pointer">
                                                    Lanjutkan ke {{ $sug['recommended_tipe'] }} &rarr;
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Panel Review / Status Validasi -->
                        @if (!empty($selectedJukir))
                            @if ($needsReview)
                                <div class="p-3.5 mt-2 text-xs rounded-xl border space-y-3 shadow-xs {{ $konfirmasiJukirBaru ? 'bg-blue-50/80 dark:bg-blue-950/40 border-blue-300 dark:border-blue-800' : 'bg-amber-50/90 dark:bg-amber-950/40 border-amber-300 dark:border-amber-800' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-start gap-2">
                                            <svg class="w-5 h-5 {{ $konfirmasiJukirBaru ? 'text-blue-600 dark:text-blue-400' : 'text-amber-600 dark:text-amber-400' }} shrink-0 mt-0.5"
                                                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                            </svg>
                                            <div>
                                                <div class="font-bold text-sm {{ $konfirmasiJukirBaru ? 'text-blue-900 dark:text-blue-200' : 'text-amber-900 dark:text-amber-200' }}">
                                                    Review Peringatan Sebelumnya (Verifikasi Pergantian Jukir)
                                                </div>
                                                <p class="mt-0.5 {{ $konfirmasiJukirBaru ? 'text-blue-800 dark:text-blue-300' : 'text-amber-800 dark:text-amber-300' }}">
                                                    {{ $eligibilityMessage }}
                                                </p>
                                            </div>
                                        </div>
                                        @if ($selectedJukirDetail)
                                            <a href="{{ url('admin/jukir/' . $selectedJukirDetail->id) }}" target="_blank"
                                                class="inline-flex items-center shrink-0 px-2.5 py-1 text-[11px] font-semibold text-blue-700 bg-white border border-blue-300 rounded-lg hover:bg-blue-50 dark:bg-slate-900 dark:text-blue-300 dark:border-blue-700 shadow-xs">
                                                Buka Profil Jukir &nearr;
                                            </a>
                                        @endif
                                    </div>

                                    @if ($selectedJukirDetail)
                                        <div class="p-2.5 bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 space-y-1">
                                            <div class="font-semibold text-slate-800 dark:text-slate-200 border-b border-slate-100 dark:border-slate-800 pb-1">
                                                👤 Data Profil Jukir Saat Ini:
                                            </div>
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-1 text-[11px] text-slate-600 dark:text-slate-300 pt-1">
                                                <div><strong>Nama:</strong> {{ $selectedJukirDetail->nama_jukir }} ({{ $selectedJukirDetail->kode_jukir }})</div>
                                                <div><strong>NIK:</strong> {{ $selectedJukirDetail->nik_jukir ?? '-' }}</div>
                                                <div><strong>No. Perjanjian:</strong> {{ $selectedJukirDetail->no_perjanjian ?? '-' }}</div>
                                                <div><strong>Tgl Perjanjian:</strong> {{ $selectedJukirDetail->tgl_perjanjian ? \Carbon\Carbon::parse($selectedJukirDetail->tgl_perjanjian)->format('d/m/Y') : '-' }}</div>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($riwayatDetailList && $riwayatDetailList->count() > 0)
                                        <div class="bg-white dark:bg-slate-900 rounded-lg border border-slate-200 dark:border-slate-800 overflow-hidden">
                                            <div class="px-2.5 py-1.5 bg-slate-50 dark:bg-slate-800 font-semibold text-slate-800 dark:text-slate-200 text-[11px] flex items-center justify-between">
                                                <span>📄 Daftar Riwayat SP pada Profil Ini ({{ $riwayatDetailList->count() }} surat)</span>
                                                <span class="text-[10px] font-normal text-slate-400">Cek tanggal surat vs pergantian jukir</span>
                                            </div>
                                            <div class="overflow-x-auto">
                                                <table class="w-full text-left border-collapse text-[11px]">
                                                    <thead>
                                                        <tr class="border-b dark:border-slate-700 bg-slate-50/50 dark:bg-slate-800/50 text-slate-600 dark:text-slate-400">
                                                            <th class="px-2 py-1.5">Tipe</th>
                                                            <th class="px-2 py-1.5">No. Surat</th>
                                                            <th class="px-2 py-1.5">Tgl Surat</th>
                                                            <th class="px-2 py-1.5">Kurang Setor</th>
                                                            <th class="px-2 py-1.5">Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-slate-700 dark:text-slate-300">
                                                        @foreach ($riwayatDetailList as $rwItem)
                                                            <tr class="{{ $rwItem->tipe === $tipe ? 'bg-amber-50/50 dark:bg-amber-950/20 font-medium' : '' }}">
                                                                <td class="px-2 py-1.5 whitespace-nowrap">
                                                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold {{ $rwItem->tipe === $tipe ? 'bg-amber-100 text-amber-800 dark:bg-amber-900/60 dark:text-amber-300' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                                                        {{ $rwItem->tipe }}
                                                                    </span>
                                                                </td>
                                                                <td class="px-2 py-1.5 whitespace-nowrap">{{ $rwItem->no_sp }}</td>
                                                                <td class="px-2 py-1.5 whitespace-nowrap">
                                                                    {{ $rwItem->tanggal_sp ? \Carbon\Carbon::parse($rwItem->tanggal_sp)->format('d/m/Y') : '-' }}
                                                                </td>
                                                                <td class="px-2 py-1.5 whitespace-nowrap font-mono-num">
                                                                    Rp {{ number_format((float) $rwItem->kurang_setor, 0, ',', '.') }}
                                                                </td>
                                                                <td class="px-2 py-1.5 whitespace-nowrap">
                                                                    @if ($rwItem->is_confirmed)
                                                                        <span class="text-emerald-600 dark:text-emerald-400 font-semibold">Sudah Klarifikasi</span>
                                                                    @else
                                                                        <span class="text-rose-500 font-semibold">Belum Klarifikasi</span>
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Checkbox Konfirmasi Override -->
                                    <div class="p-2.5 rounded-lg border {{ $konfirmasiJukirBaru ? 'bg-emerald-50 dark:bg-emerald-950/40 border-emerald-300 dark:border-emerald-800' : 'bg-white dark:bg-slate-900 border-amber-300 dark:border-amber-800' }}">
                                        <label class="flex items-start gap-2.5 cursor-pointer select-none">
                                            <input type="checkbox" wire:model.live="konfirmasiJukirBaru"
                                                class="mt-0.5 w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500" />
                                            <div class="text-xs leading-relaxed">
                                                <span class="font-bold text-slate-800 dark:text-slate-100">
                                                    Konfirmasi Review Pergantian Jukir:
                                                </span>
                                                <span class="text-slate-600 dark:text-slate-300">
                                                    Saya telah memeriksa riwayat di atas dan memastikan bahwa surat peringatan sebelumnya tercatat atas nama <strong>jukir lama (sebelum pergantian jukir)</strong>. Tetap terbitkan <strong>{{ $tipe }}</strong> untuk jukir saat ini (<strong>{{ $selectedJukirDetail->nama_jukir ?? '' }}</strong>).
                                                </span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            @elseif (!$isCurrentJukirEligible)
                                <div class="p-3 mt-2 text-xs rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-800 dark:text-rose-300 flex items-start gap-2 shadow-xs">
                                    <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <div class="space-y-1">
                                        <div class="font-bold text-sm">Tidak Memenuhi Batasan Logika {{ $tipe }}</div>
                                        <div>{{ $eligibilityMessage }}</div>
                                    </div>
                                </div>
                            @else
                                <div class="p-2.5 mt-2 text-xs rounded-xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-800 text-emerald-800 dark:text-emerald-300 flex items-center gap-2 shadow-xs">
                                    <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <div>{{ $eligibilityMessage }}</div>
                                </div>
                            @endif

                            @if ($selectedJukirDetail)
                                <div class="p-3 mt-2 text-xs rounded-xl bg-blue-50/50 dark:bg-blue-950/20 border border-blue-100 dark:border-blue-900/50 space-y-1">
                                    <div class="flex justify-between font-semibold text-blue-900 dark:text-blue-300">
                                        <span>{{ $selectedJukirDetail->nama_jukir }} ({{ $selectedJukirDetail->kode_jukir }})</span>
                                        <span class="text-slate-500 dark:text-slate-400">QR: {{ $selectedJukirDetail->merchant?->merchant_name ?? '-' }}</span>
                                    </div>
                                    <div class="text-slate-600 dark:text-slate-300">
                                        <strong>Titik Parkir:</strong> {{ $selectedJukirDetail->lokasi?->titik_parkir ?? '-' }}
                                        &bull; <strong>Korlap:</strong> {{ $selectedJukirDetail->lokasi?->korlap?->nama ?? '-' }}
                                    </div>
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- 3. Tanggal & Nomor Surat -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Tanggal Surat <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" wire:model.live="tanggal_sp" name="tanggal_sp" class="form-input text-xs" />
                            @error('tanggal_sp')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                                Nomor Surat <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" wire:model="no_sp" name="no_sp"
                                placeholder="Contoh: 001/UPTDP/SP1/X/2026" class="form-input text-xs font-mono" />
                            <span class="text-[10px] text-slate-400 mt-1 block">Nomor surat otomatis sesuai penomoran UPTDP (dapat diedit).</span>
                            @error('no_sp')
                                <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- 4. Periode Kurang Setor -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Periode Kurang Setor <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" wire:model="periode" name="periode"
                            placeholder="Contoh: Jan 2022 - Oktober 2026" class="form-input text-xs" />
                        @error('periode')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 5. Nominal Kurang Setor -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300 mb-1.5">
                            Nominal Kurang Setor (Rp) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" wire:model.live.debounce.300ms="kurang_setor" name="kurang_setor" min="0"
                            placeholder="Masukkan jumlah kurang setor" class="form-input text-xs font-mono-num font-bold text-rose-600 dark:text-rose-400" />
                        <div class="mt-1 flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2 py-0.5 font-semibold text-blue-700 bg-blue-100 dark:bg-blue-950 dark:text-blue-300 rounded-md font-mono-num">
                                Rp {{ number_format((float) $kurang_setor, 0, ',', '.') }}
                            </span>
                            @if ($terbilangPreview)
                                <span class="italic text-slate-500 dark:text-slate-400">
                                    ({{ $terbilangPreview }})
                                </span>
                            @endif
                        </div>
                        @error('kurang_setor')
                            <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- 6. KHUSUS SP 2: Rujukan Surat SP 1 -->
                    @if ($tipe === 'SP 2')
                        <div class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 space-y-3">
                            <div class="flex items-center gap-2 text-amber-800 dark:text-amber-300 font-semibold text-xs">
                                <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Rujukan Surat Peringatan 1 (SP 1)</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                        Nomor Surat SP 1 <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" wire:model="no_sp1" class="form-input text-xs font-mono" placeholder="No. SP 1..." />
                                    @error('no_sp1')
                                        <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                        Tanggal Surat SP 1 <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" wire:model="tanggal_sp1" class="form-input text-xs" />
                                    @error('tanggal_sp1')
                                        <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- 7. KHUSUS Surat Pemberhentian: Rujukan Surat SP 2 -->
                    @if ($tipe === 'Surat Pemberhentian')
                        <div class="p-3.5 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800 space-y-3">
                            <div class="flex items-center gap-2 text-rose-800 dark:text-rose-300 font-semibold text-xs">
                                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Rujukan Surat Peringatan 2 (SP 2)</span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                        Nomor Surat SP 2 <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" wire:model="no_sp2" class="form-input text-xs font-mono" placeholder="No. SP 2..." />
                                    @error('no_sp2')
                                        <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-700 dark:text-slate-300 mb-1">
                                        Tanggal Surat SP 2 <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" wire:model="tanggal_sp2" class="form-input text-xs" />
                                    @error('tanggal_sp2')
                                        <span class="text-xs text-rose-500 mt-1 block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Footer Modal -->
                <div class="flex items-center justify-end gap-2.5 px-6 py-4 bg-slate-50/80 dark:bg-slate-900/80 border-t border-slate-100 dark:border-slate-800 shrink-0">
                    <button @click="closeModal; $wire.$dispatch('closeModal')" type="button"
                        class="px-4 py-2 text-xs font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-all cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" {{ !$isCurrentJukirEligible ? 'disabled' : '' }} wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2 text-xs font-semibold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 disabled:opacity-50 disabled:cursor-not-allowed rounded-xl shadow-xs shadow-blue-500/20 transition-all cursor-pointer">
                        <svg wire:loading wire:target="addPeringatan" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Simpan Surat Peringatan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
