<?php

namespace App\Http\Controllers\Web;

use App\Enums\Agama;
use App\Enums\JenisIdentitas;
use App\Enums\JenisKelamin;
use App\Enums\Kewarganegaraan;
use App\Enums\PekerjaanSekarang;
use App\Enums\PendidikanTerakhir;
use App\Enums\PenghasilanRange;
use App\Enums\ProductType;
use App\Enums\StatusPerkawinan;
use App\Enums\StatusTempatTinggal;
use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Product;
use App\Services\EFormService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rules\Enum;

class EFormController extends Controller
{
    public function __construct(private readonly EFormService $eFormService) {}

    public function create(Request $request)
    {
        $products = Cache::remember('eform.products', 3600, function () {
            return Product::active()->get();
        });

        $branches = Cache::remember('eform.branches', 3600, function () {
            return Branch::orderBy('name')->get();
        });

        $selectedProduct = $products->firstWhere('id', (int) $request->query('product_id'))
            ?? $products->first();

        return view('web.eform.create', compact('products', 'branches', 'selectedProduct'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            // Produk & cabang
            'type' => ['required', new Enum(ProductType::class)],
            'product_id' => ['required', 'exists:products,id'],
            'branch_id' => ['required', 'exists:branches,id'],

            // Data pribadi
            'kewarganegaraan' => ['required', new Enum(Kewarganegaraan::class)],
            'jenis_identitas' => ['required', new Enum(JenisIdentitas::class)],
            'nik' => ['required', 'string', 'max:16'],
            'tanggal_lahir' => ['required', 'date'],
            'full_name' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.,\'-]+$/u'],
            'tempat_lahir' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.,\'-]+$/u'],
            'nama_ibu_kandung' => ['required', 'string', 'max:255', 'regex:/^[\pL\s.,\'-]+$/u'],
            'jenis_kelamin' => ['required', new Enum(JenisKelamin::class)],
            'pendidikan_terakhir' => ['required', new Enum(PendidikanTerakhir::class)],
            'agama' => ['required', new Enum(Agama::class)],
            'status_perkawinan' => ['required', new Enum(StatusPerkawinan::class)],

            // Informasi kontak
            'address' => ['required', 'string'],
            'provinsi' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'kelurahan' => ['required', 'string', 'max:255'],
            'kode_pos' => ['required', 'string', 'max:10'],
            'status_tempat_tinggal' => ['required', new Enum(StatusTempatTinggal::class)],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:255'],

            // Data pekerjaan
            'occupation' => ['required', new Enum(PekerjaanSekarang::class)],
            'bidang_pekerjaan' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'penghasilan_per_bulan' => ['required', new Enum(PenghasilanRange::class)],
            'tahun_mulai_kerja' => ['required', 'integer', 'digits:4'],
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'alamat_perusahaan' => ['required', 'string', 'max:255'],
            'provinsi_perusahaan' => ['required', 'string', 'max:255'],
            'kota_perusahaan' => ['required', 'string', 'max:255'],
            'kecamatan_perusahaan' => ['required', 'string', 'max:255'],
            'kelurahan_perusahaan' => ['required', 'string', 'max:255'],
            'kode_pos_perusahaan' => ['required', 'string', 'max:10'],

            // Persetujuan & lampiran
            'terms_accepted' => ['accepted'],
            'ktp_file' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'selfie_file' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
            'supporting_file' => ['nullable', 'file', 'max:8192'],
        ], [
            'full_name.regex' => 'Nama Lengkap tidak boleh mengandung angka.',
            'tempat_lahir.regex' => 'Tempat Lahir tidak boleh mengandung angka.',
            'nama_ibu_kandung.regex' => 'Nama Ibu Kandung tidak boleh mengandung angka.',
        ]);

        $validated['terms_accepted'] = true;

        $attachments = [
            'ktp' => $request->file('ktp_file'),
            'selfie' => $request->file('selfie_file'),
            'supporting_document' => $request->file('supporting_file'),
        ];

        unset($validated['ktp_file'], $validated['selfie_file'], $validated['supporting_file']);

        $this->eFormService->submitForm($validated, $attachments);

        return back()->with('success', 'Formulir berhasil dikirim. Petugas kami akan segera menghubungi Anda.');
    }
}
