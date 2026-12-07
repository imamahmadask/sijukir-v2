<div>
    <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-30 flex items-end bg-black/50 sm:items-center sm:justify-center">

        <!-- Modal -->
        <div x-show="isModalOpen" x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 transform translate-y-1/2" x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 transform translate-y-1/2" @potensi-edited.window="closeModal"
            role="dialog" id="modal" aria-modal="true" @keydown.escape.window="closeModal"
            class="w-full h-full px-6 pt-4 overflow-hidden overflow-x-hidden overflow-y-auto bg-white rounded-t-lg dark:bg-gray-800 sm:rounded-lg sm:m-4 sm:max-w-3xl">
            <!-- Remove header if you don't want a close icon. Use modal body to place modal tile. -->
            <header class="flex justify-end">
                <button
                    class="inline-flex items-center justify-center w-6 h-6 text-gray-400 transition-colors duration-150 rounded dark:hover:text-gray-200 hover: hover:text-gray-700"
                    aria-label="close" @click="closeModal">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" role="img" aria-hidden="true">
                        <path
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd" fill-rule="evenodd"></path>
                    </svg>
                </button>
            </header>
            <!-- Modal body -->
            <form wire:submit.prevent="editPotensi">
                <input type="hidden" name="" wire:model="potensi_id">
                <div class="mt-4 mb-2">
                    <!-- Modal title -->
                    <h3 class="mb-4 text-xl font-bold text-gray-700 dark:text-gray-300">
                        Edit Potensi Titik
                        <span class="italic">
                            ({{ $titik }})
                        </span>
                    </h3>

                    <!-- Modal description -->
                    <div class="px-4 py-2 mb-4 bg-white rounded-lg shadow-md dark:bg-gray-800">
                        <label class="block mt-4 text-sm basis 1/2">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">Tanggal</span>
                            <input wire:model="tgl_terdata" type="date" name="tgl_terdata"
                                class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-200 dark:focus:shadow-outline-gray form-input" />
                        </label>
                        @error('tgl_terdata')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">Titik Parkir</span>
                            <input wire:model="titik" type="text" name="titik" placeholder="Contoh: Alfamart Cakra"
                                class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-200 dark:focus:shadow-outline-gray form-input" />
                        </label>
                        @error('titik')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">Lokasi Parkir</span>
                            <input wire:model="lokasi" type="text" name="lokasi"
                                placeholder="Contoh: Jl. Panca Usaha No. 9"
                                class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-200 dark:focus:shadow-outline-gray form-input" />
                        </label>
                        @error('lokasi')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">
                                Korlap
                            </span>
                            <select name="korlap" wire:model="korlap"
                                class="block w-full mt-1 text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                                <option>--Pilih Korlap--</option>
                                @foreach ($korlaps as $korlap)
                                    <option value="{{ $korlap->id }}">{{ $korlap->nama }}</option>
                                @endforeach
                            </select>
                        </label>
                        @error('korlap')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">
                                Kecamatan
                            </span>
                            <select name="kecamatan" wire:model.live="kecamatan"
                                class="block w-full mt-1 text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                                <option>--Pilih Kecamatan--</option>
                                @foreach ($areas as $area)
                                    <option value="{{ $area->id }}">{{ $area->Kecamatan }}</option>
                                @endforeach
                            </select>
                        </label>
                        @error('kecamatan')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        @if (!is_null($kel))
                            <div wire:key="edit-potensi-kelurahan-wrapper">
                                <label class="block mt-4 text-sm">
                                    <span class="font-semibold text-gray-700 dark:text-gray-200">
                                        Kelurahan
                                    </span>
                                    <select name="kelurahan" wire:model="kelurahan"
                                        class="block w-full mt-1 text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                                        <option>--Pilih Kelurahan--</option>
                                        @foreach ($kel as $data)
                                            <option value="{{ $data->id }}">{{ $data->kelurahan }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                @error('kelurahan')
                                    <span class="text-xs italic text-red-500"> {{ $message }} </span>
                                @enderror
                            </div>
                        @endif

                        <div class="mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-400">
                                Jenis Lokasi Parkir
                            </span>
                            <div class="mt-2">
                                <label class="inline-flex items-center text-gray-600 dark:text-gray-400">
                                    <input type="radio" wire:model="jenis_lokasi"
                                        class="text-purple-600 form-radio focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                                        name="jenis" value="TJU" />
                                    <span class="ml-2">Tepi Jalan Umum</span>
                                </label>
                                <label class="inline-flex items-center ml-6 text-gray-600 dark:text-gray-400">
                                    <input type="radio" wire:model="jenis_lokasi"
                                        class="text-purple-600 form-radio focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray"
                                        name="jenis" value="TKP" />
                                    <span class="ml-2">Tempat Khusus Parkir</span>
                                </label>
                            </div>
                            @error('jenis_lokasi')
                                <span class="text-xs italic text-red-500"> {{ $message }} </span>
                            @enderror
                        </div>

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">
                                Kategori Lokasi
                            </span>
                            <select wire:model="kategori" name="kategori"
                                class="block w-full mt-1 text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                                <option value="Apotek">Apotek</option>
                                <option value="Bank">Bank</option>
                                <option value="Cafe">Cafe</option>
                                <option value="Minimarket">Minimarket</option>
                                <option value="Pasar-TJU">Pasar-TJU</option>
                                <option value="Pasar-TKP">Pasar-TKP</option>
                                <option value="Pertokoan">Pertokoan Umum</option>
                                <option value="Rumah Makan">Rumah Makan/Warung</option>
                                <option value="Taman-TJU">Taman-TJU</option>
                                <option value="Taman-TKP">Taman-TKP</option>
                                <option value="Pelataran PKL">Pelataran PKL</option>
                            </select>
                        </label>
                        @error('kategori')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">Link Google Maps</span>
                            <input type="text" wire:model="google_maps" name="google_maps"
                                placeholder="Masukkan Link Google Maps"
                                class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-200 dark:focus:shadow-outline-gray form-input" />
                        </label>
                        @error('google_maps')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">Latitude & Longitude</span>
                            <input type="text" wire:model="kordinat" name="kordinat"
                                placeholder="Masukkan Latitude & longitude"
                                class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-200 dark:focus:shadow-outline-gray form-input" />
                        </label>
                        @error('kordinat')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">Info Dari</span>
                            <input type="text" wire:model="info_by" name="info_by"
                                placeholder="Info didapat dari...."
                                class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-200 dark:focus:shadow-outline-gray form-input" />
                        </label>
                        @error('info_by')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">
                                Status
                            </span>
                            <select wire:model.live="status" name="status"
                                class="block w-full mt-1 text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                                <option value="">--Pilih Status--</option>
                                <option value="Belum Ada Jukir">Belum Ada Jukir</option>
                                <option value="Uji Coba">Uji Coba</option>
                                <option value="Layak">Layak</option>
                                <option value="Tidak Layak">Tidak Layak</option>
                            </select>
                        </label>
                        @error('status')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror

                        @if ($status == 'Uji Coba')
                            <div wire:key="potensi-ujicoba-wrapper">
                                <label class="block mt-4 text-sm basis 1/2">
                                    <span class="font-semibold text-gray-700 dark:text-gray-200">Tgl Ujicoba</span>
                                    <input wire:model="tgl_ujicoba" type="date" name="tgl_ujicoba"
                                        class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-200 dark:focus:shadow-outline-gray form-input" />
                                </label>
                                @error('tgl_ujicoba')
                                    <span class="text-xs italic text-red-500"> {{ $message }} </span>
                                @enderror
                            </div>
                        @endif

                        @if ($status == 'Layak')
                            <div wire:key="potensi-layak-wrapper">
                                <label class="block mt-4 text-sm">
                                    <span class="font-semibold text-gray-700 dark:text-gray-200">Is Register?</span>
                                    <select name="is_register" wire:model.live="is_register"
                                        class="block w-full mt-1 text-sm form-control dark:text-gray-200 dark:border-gray-600 dark:bg-gray-700 form-select focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:focus:shadow-outline-gray">
                                        <option value="1">Sudah</option>
                                        <option value="0">Belum</option>
                                    </select>
                                </label>
                                @error('is_register')
                                    <span class="text-xs italic text-red-500"> {{ $message }} </span>
                                @enderror
                            </div>
                        @endif

                        @if ($is_register == 1)
                            <div wire:key="potensi-terdaftar-wrapper">
                                <label class="block mt-4 text-sm basis 1/2">
                                    <span class="font-semibold text-gray-700 dark:text-gray-200">Tgl Terdaftar</span>
                                    <input wire:model="tgl_terdaftar" type="date" name="tgl_terdaftar"
                                        class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-200 dark:focus:shadow-outline-gray form-input" />
                                </label>
                                @error('tgl_terdaftar')
                                    <span class="text-xs italic text-red-500"> {{ $message }} </span>
                                @enderror
                            </div>
                        @endif

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-400">Foto Lokasi Parkir</span>
                            <input type="file" wire:model="gambar" name="gambar" placeholder=""
                                class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-300 dark:focus:shadow-outline-gray form-input" />
                        </label>
                        <div wire:loading wire:target="gambar">Uploading...</div>
                        @error('gambar')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror
                        @if ($gambar)
                            @if ($gambar->extension() != 'pdf')
                                <span class="mb-2 text-xs italic text-gray-400">
                                    Gambar Preview
                                </span>
                                <img src="{{ $gambar->temporaryUrl() }}" class="h-28">
                            @endif
                        @else
                            <img src="/storage/{{ $gambar_asli }}" class="mt-2 h-28" alt="">
                        @endif

                        <label class="block mt-4 text-sm">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">Keterangan</span>
                            <input type="text" wire:model="keterangan" name="keterangan"
                                placeholder="Keterangan Lokasi Jika Ada"
                                class="block w-full mt-1 text-sm form-control dark:border-gray-600 dark:bg-gray-700 focus:border-purple-400 focus:outline-none focus:shadow-outline-purple dark:text-gray-200 dark:focus:shadow-outline-gray form-input" />
                        </label>
                        @error('keterangan')
                            <span class="text-xs italic text-red-500"> {{ $message }} </span>
                        @enderror
                    </div>
                </div>

                <footer
                    class="flex flex-col items-center justify-end px-6 py-2 -mx-6 -mb-4 space-y-4 sm:space-y-0 sm:space-x-6 sm:flex-row bg-gray-50 dark:bg-gray-800">
                    <button @click="closeModal" aria-label="close" type="button"
                        class="w-full px-5 py-3 text-sm font-medium leading-5 text-gray-700 transition-colors duration-150 border border-gray-300 rounded-lg dark:text-gray-400 sm:px-4 sm:py-2 sm:w-auto active:bg-transparent hover:border-gray-500 focus:border-gray-500 active:text-gray-500 focus:outline-none focus:shadow-outline-gray">
                        Cancel
                    </button>
                    <button type="submit"
                        class="w-full px-5 py-3 text-sm font-medium leading-5 text-white transition-colors duration-150 bg-purple-600 border border-transparent rounded-lg sm:w-auto sm:px-4 sm:py-2 active:bg-purple-600 hover:bg-purple-700 focus:outline-none focus:shadow-outline-purple">
                        Edit
                    </button>
                </footer>
            </form>
        </div>
    </div>
</div>
