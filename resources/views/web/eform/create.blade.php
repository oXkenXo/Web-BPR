<x-layout.app>
    <x-page-header title="Pembukaan Rekening" subtitle="Isi formulir berikut, petugas kami akan segera menghubungi Anda." />

    <section class="py-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-700 text-sm rounded-xl px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if ($products->isEmpty())
                <p class="text-center text-gray-500 py-10">Belum ada produk yang tersedia untuk diajukan saat ini.</p>
            @else
                <form method="POST" action="{{ route('eform.store') }}" enctype="multipart/form-data" class="space-y-10">
                    @csrf

                    {{-- Produk & Cabang --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Jenis Produk</label>
                            <select name="type" id="type" required
                                    class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                <option value="loan" @selected(old('type') === 'loan')>Pinjaman</option>
                                <option value="saving" @selected(old('type') === 'saving')>Simpanan</option>
                            </select>
                            @error('type') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="product_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Produk</label>
                            <select name="product_id" id="product_id" required
                                    class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" @selected((string) old('product_id') === (string) $product->id)>{{ $product->name }}</option>
                                @endforeach
                            </select>
                            @error('product_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="branch_id" class="block text-sm font-medium text-gray-700 mb-1">Kantor Cabang Terdekat</label>
                            <select name="branch_id" id="branch_id" required
                                    class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @foreach ($branches as $branch)
                                    <option value="{{ $branch->id }}" @selected((string) old('branch_id') === (string) $branch->id)>{{ $branch->name }}</option>
                                @endforeach
                            </select>
                            @error('branch_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Data Pribadi --}}
                    <fieldset class="space-y-4 border-t border-gray-200 pt-8">
                        <legend class="text-lg font-bold text-primary-900 mb-2">Data Pribadi</legend>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Foto Selfie <span class="text-red-500">*</span></label>
                                <input type="file" name="selfie_file" accept="image/*" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('selfie_file') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Foto KTP <span class="text-red-500">*</span></label>
                                <input type="file" name="ktp_file" accept="image/*" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('ktp_file') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="kewarganegaraan" class="block text-sm font-medium text-gray-700 mb-1">Kewarganegaraan</label>
                                <select name="kewarganegaraan" id="kewarganegaraan" required
                                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                    @foreach (\App\Enums\Kewarganegaraan::cases() as $case)
                                        <option value="{{ $case->value }}" @selected(old('kewarganegaraan', 'wni') === $case->value)>{{ $case->label() }}</option>
                                    @endforeach
                                </select>
                                @error('kewarganegaraan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="jenis_identitas" class="block text-sm font-medium text-gray-700 mb-1">Jenis Identitas</label>
                                <select name="jenis_identitas" id="jenis_identitas" required
                                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                    @foreach (\App\Enums\JenisIdentitas::cases() as $case)
                                        <option value="{{ $case->value }}" @selected(old('jenis_identitas', 'ktp') === $case->value)>{{ $case->label() }}</option>
                                    @endforeach
                                </select>
                                @error('jenis_identitas') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="nik" class="block text-sm font-medium text-gray-700 mb-1">No Identitas</label>
                            <input type="text" name="nik" id="nik" value="{{ old('nik') }}" maxlength="16" required
                                   class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            @error('nik') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                                   class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            @error('tanggal_lahir') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700 mb-1">Nama Nasabah</label>
                            <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                                   class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            @error('full_name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}" required
                                   class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            @error('tempat_lahir') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="nama_ibu_kandung" class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu Kandung</label>
                            <input type="text" name="nama_ibu_kandung" id="nama_ibu_kandung" value="{{ old('nama_ibu_kandung') }}" required
                                   class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            @error('nama_ibu_kandung') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" required
                                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                    @foreach (\App\Enums\JenisKelamin::cases() as $case)
                                        <option value="{{ $case->value }}" @selected(old('jenis_kelamin') === $case->value)>{{ $case->label() }}</option>
                                    @endforeach
                                </select>
                                @error('jenis_kelamin') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="pendidikan_terakhir" class="block text-sm font-medium text-gray-700 mb-1">Pendidikan Terakhir</label>
                                <select name="pendidikan_terakhir" id="pendidikan_terakhir" required
                                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                    @foreach (\App\Enums\PendidikanTerakhir::cases() as $case)
                                        <option value="{{ $case->value }}" @selected(old('pendidikan_terakhir') === $case->value)>{{ $case->label() }}</option>
                                    @endforeach
                                </select>
                                @error('pendidikan_terakhir') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="agama" class="block text-sm font-medium text-gray-700 mb-1">Agama</label>
                                <select name="agama" id="agama" required
                                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                    @foreach (\App\Enums\Agama::cases() as $case)
                                        <option value="{{ $case->value }}" @selected(old('agama') === $case->value)>{{ $case->label() }}</option>
                                    @endforeach
                                </select>
                                @error('agama') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="status_perkawinan" class="block text-sm font-medium text-gray-700 mb-1">Status Perkawinan</label>
                                <select name="status_perkawinan" id="status_perkawinan" required
                                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                    @foreach (\App\Enums\StatusPerkawinan::cases() as $case)
                                        <option value="{{ $case->value }}" @selected(old('status_perkawinan') === $case->value)>{{ $case->label() }}</option>
                                    @endforeach
                                </select>
                                @error('status_perkawinan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </fieldset>

                    {{-- Informasi Kontak --}}
                    <fieldset class="space-y-4 border-t border-gray-200 pt-8">
                        <legend class="text-lg font-bold text-primary-900 mb-2">Informasi Kontak</legend>

                        <div>
                            <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Sesuai Identitas</label>
                            <textarea name="address" id="address" rows="3" required
                                      class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">{{ old('address') }}</textarea>
                            @error('address') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="provinsi" class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                                <input type="text" name="provinsi" id="provinsi" value="{{ old('provinsi') }}" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('provinsi') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="kota" class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten</label>
                                <input type="text" name="kota" id="kota" value="{{ old('kota') }}" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('kota') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="kecamatan" class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                                <input type="text" name="kecamatan" id="kecamatan" value="{{ old('kecamatan') }}" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('kecamatan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="kelurahan" class="block text-sm font-medium text-gray-700 mb-1">Kelurahan</label>
                                <input type="text" name="kelurahan" id="kelurahan" value="{{ old('kelurahan') }}" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('kelurahan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="kode_pos" class="block text-sm font-medium text-gray-700 mb-1">Kode Pos</label>
                                <input type="text" name="kode_pos" id="kode_pos" value="{{ old('kode_pos') }}" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('kode_pos') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="status_tempat_tinggal" class="block text-sm font-medium text-gray-700 mb-1">Status Tempat Tinggal</label>
                                <select name="status_tempat_tinggal" id="status_tempat_tinggal" required
                                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                    @foreach (\App\Enums\StatusTempatTinggal::cases() as $case)
                                        <option value="{{ $case->value }}" @selected(old('status_tempat_tinggal') === $case->value)>{{ $case->label() }}</option>
                                    @endforeach
                                </select>
                                @error('status_tempat_tinggal') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Telepon Seluler</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('phone') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </fieldset>

                    {{-- Data Pekerjaan --}}
                    <fieldset class="space-y-4 border-t border-gray-200 pt-8">
                        <legend class="text-lg font-bold text-primary-900 mb-2">Data Pekerjaan</legend>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="occupation" class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan Sekarang</label>
                                <input type="text" name="occupation" id="occupation" value="{{ old('occupation') }}" required
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('occupation') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="bidang_pekerjaan" class="block text-sm font-medium text-gray-700 mb-1">Bidang Pekerjaan</label>
                                <input type="text" name="bidang_pekerjaan" id="bidang_pekerjaan" value="{{ old('bidang_pekerjaan') }}"
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('bidang_pekerjaan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="jabatan" class="block text-sm font-medium text-gray-700 mb-1">Jabatan</label>
                                <input type="text" name="jabatan" id="jabatan" value="{{ old('jabatan') }}"
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('jabatan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="penghasilan_per_bulan" class="block text-sm font-medium text-gray-700 mb-1">Penghasilan per Bulan</label>
                                <select name="penghasilan_per_bulan" id="penghasilan_per_bulan" required
                                        class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                    @foreach (\App\Enums\PenghasilanRange::cases() as $case)
                                        <option value="{{ $case->value }}" @selected(old('penghasilan_per_bulan') === $case->value)>{{ $case->label() }}</option>
                                    @endforeach
                                </select>
                                @error('penghasilan_per_bulan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="tahun_mulai_kerja" class="block text-sm font-medium text-gray-700 mb-1">Tahun Mulai Bekerja</label>
                                <input type="number" name="tahun_mulai_kerja" id="tahun_mulai_kerja" value="{{ old('tahun_mulai_kerja') }}"
                                       min="1950" max="{{ now()->year }}"
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('tahun_mulai_kerja') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="nama_perusahaan" class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan/Instansi</label>
                                <input type="text" name="nama_perusahaan" id="nama_perusahaan" value="{{ old('nama_perusahaan') }}"
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('nama_perusahaan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="alamat_perusahaan" class="block text-sm font-medium text-gray-700 mb-1">Alamat Perusahaan/Instansi/Lokasi Usaha</label>
                            <textarea name="alamat_perusahaan" id="alamat_perusahaan" rows="2"
                                      class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">{{ old('alamat_perusahaan') }}</textarea>
                            @error('alamat_perusahaan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="provinsi_perusahaan" class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                                <input type="text" name="provinsi_perusahaan" id="provinsi_perusahaan" value="{{ old('provinsi_perusahaan') }}"
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('provinsi_perusahaan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="kota_perusahaan" class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten</label>
                                <input type="text" name="kota_perusahaan" id="kota_perusahaan" value="{{ old('kota_perusahaan') }}"
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('kota_perusahaan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="kecamatan_perusahaan" class="block text-sm font-medium text-gray-700 mb-1">Kecamatan</label>
                                <input type="text" name="kecamatan_perusahaan" id="kecamatan_perusahaan" value="{{ old('kecamatan_perusahaan') }}"
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('kecamatan_perusahaan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="kelurahan_perusahaan" class="block text-sm font-medium text-gray-700 mb-1">Kelurahan</label>
                                <input type="text" name="kelurahan_perusahaan" id="kelurahan_perusahaan" value="{{ old('kelurahan_perusahaan') }}"
                                       class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                                @error('kelurahan_perusahaan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="sm:w-1/2">
                            <label for="kode_pos_perusahaan" class="block text-sm font-medium text-gray-700 mb-1">Kode Pos</label>
                            <input type="text" name="kode_pos_perusahaan" id="kode_pos_perusahaan" value="{{ old('kode_pos_perusahaan') }}"
                                   class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            @error('kode_pos_perusahaan') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Dokumen Pendukung (opsional)</label>
                            <input type="file" name="supporting_file"
                                   class="w-full rounded-lg border-gray-300 focus:ring-primary-500 focus:border-primary-500">
                            @error('supporting_file') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-start gap-3 pt-2">
                            <input type="checkbox" name="terms_accepted" id="terms_accepted" value="1" required
                                   class="mt-1 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            <label for="terms_accepted" class="text-sm text-gray-600">
                                Saya menyatakan menyetujui dan bersedia memenuhi seluruh syarat dan ketentuan pembukaan rekening yang berlaku.
                            </label>
                        </div>
                        @error('terms_accepted') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </fieldset>

                    <button type="submit" class="w-full bg-secondary-500 hover:bg-secondary-400 text-primary-900 font-bold px-8 py-3 rounded-full transition">
                        Kirim Pengajuan
                    </button>
                </form>
            @endif
        </div>
    </section>
</x-layout.app>
