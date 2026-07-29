import re

with open("app/Filament/Resources/EFormResource.php", "r") as f:
    content = f.read()

# Add Infolist use imports
imports = """use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\ViewEntry;
use App\Enums\EFormStatus;"""

if "use Filament\Infolists\Infolist;" not in content:
    content = content.replace("use Filament\Tables;", imports + "\nuse Filament\Tables;")

# Replace form with infolist
infolist_method = """    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Informasi Produk & Status')
                    ->schema([
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn (EFormStatus $state): string => match ($state) {
                                EFormStatus::PENDING => 'warning',
                                EFormStatus::APPROVED => 'success',
                                EFormStatus::REJECTED => 'danger',
                            })
                            ->formatStateUsing(fn ($state) => $state?->label()),
                        TextEntry::make('type')->label('Jenis Pengajuan')->formatStateUsing(fn ($state) => $state?->label()),
                        TextEntry::make('product.name')->label('Produk'),
                        TextEntry::make('branch.name')->label('Kantor Cabang Pilihan'),
                    ])->columns(2),

                Section::make('Identitas Pribadi')
                    ->schema([
                        TextEntry::make('nik')->label('NIK / No Identitas'),
                        TextEntry::make('full_name')->label('Nama Lengkap'),
                        TextEntry::make('tempat_lahir')->label('Tempat Lahir'),
                        TextEntry::make('tanggal_lahir')->label('Tanggal Lahir')->date('d F Y'),
                        TextEntry::make('jenis_kelamin')->label('Jenis Kelamin')->formatStateUsing(fn ($state) => $state?->label()),
                        TextEntry::make('agama')->label('Agama')->formatStateUsing(fn ($state) => $state?->label()),
                        TextEntry::make('status_perkawinan')->label('Status Perkawinan')->formatStateUsing(fn ($state) => $state?->label()),
                        TextEntry::make('nama_ibu_kandung')->label('Nama Ibu Kandung'),
                        TextEntry::make('kewarganegaraan')->label('Kewarganegaraan')->formatStateUsing(fn ($state) => $state?->label()),
                        TextEntry::make('jenis_identitas')->label('Jenis Identitas')->formatStateUsing(fn ($state) => $state?->label()),
                        TextEntry::make('pendidikan_terakhir')->label('Pendidikan Terakhir')->formatStateUsing(fn ($state) => $state?->label()),
                    ])->columns(3),

                Section::make('Kontak & Alamat Domisili')
                    ->schema([
                        TextEntry::make('phone')->label('Telepon / HP'),
                        TextEntry::make('email')->label('Email'),
                        TextEntry::make('address')->label('Alamat Lengkap')->columnSpanFull(),
                        TextEntry::make('provinsi')->label('Provinsi'),
                        TextEntry::make('kota')->label('Kota/Kabupaten'),
                        TextEntry::make('kecamatan')->label('Kecamatan'),
                        TextEntry::make('kelurahan')->label('Kelurahan/Desa'),
                        TextEntry::make('kode_pos')->label('Kode Pos'),
                        TextEntry::make('status_tempat_tinggal')->label('Status Tempat Tinggal')->formatStateUsing(fn ($state) => $state?->label()),
                    ])->columns(3),

                Section::make('Data Pekerjaan')
                    ->schema([
                        TextEntry::make('occupation')->label('Pekerjaan')->formatStateUsing(fn ($state) => $state?->label()),
                        TextEntry::make('bidang_pekerjaan')->label('Bidang Pekerjaan'),
                        TextEntry::make('jabatan')->label('Jabatan'),
                        TextEntry::make('penghasilan_per_bulan')->label('Penghasilan / Bulan')->formatStateUsing(fn ($state) => $state?->label()),
                        TextEntry::make('sumber_penghasilan')->label('Sumber Penghasilan'),
                        TextEntry::make('tahun_mulai_kerja')->label('Tahun Mulai Kerja'),
                    ])->columns(3),

                Section::make('Alamat Perusahaan / Tempat Usaha')
                    ->schema([
                        TextEntry::make('nama_perusahaan')->label('Nama Perusahaan/Usaha'),
                        TextEntry::make('alamat_perusahaan')->label('Alamat')->columnSpanFull(),
                        TextEntry::make('provinsi_perusahaan')->label('Provinsi'),
                        TextEntry::make('kota_perusahaan')->label('Kota/Kabupaten'),
                        TextEntry::make('kecamatan_perusahaan')->label('Kecamatan'),
                        TextEntry::make('kelurahan_perusahaan')->label('Kelurahan/Desa'),
                        TextEntry::make('kode_pos_perusahaan')->label('Kode Pos'),
                    ])->columns(3),

                Section::make('Dokumen / Lampiran')
                    ->schema([
                        ImageEntry::make('media_ktp')
                            ->label('Foto KTP')
                            ->state(function (\\App\\Models\\EForm $record) {
                                return $record->media()->where('type', 'ktp')->first()?->file_path;
                            }),
                        ImageEntry::make('media_selfie')
                            ->label('Foto Selfie')
                            ->state(function (\\App\\Models\\EForm $record) {
                                return $record->media()->where('type', 'selfie')->first()?->file_path;
                            }),
                        ImageEntry::make('media_supporting')
                            ->label('Dokumen Pendukung')
                            ->state(function (\\App\\Models\\EForm $record) {
                                return $record->media()->where('type', 'supporting_document')->first()?->file_path;
                            }),
                    ])->columns(3),
            ]);
    }"""

content = re.sub(r'public static function form\(Form \$form\): Form\s*\{.*?(?=public static function table)', infolist_method + "\n\n    ", content, flags=re.DOTALL)

# Replace table actions
table_actions = """->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('approve')
                    ->label('Terima')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->modalHeading('Terima Pengajuan')
                    ->modalDescription('Apakah Anda yakin ingin menerima pengajuan ini? Status akan diubah menjadi Disetujui.')
                    ->action(fn (\\App\\Models\\EForm $record) => $record->update(['status' => EFormStatus::APPROVED]))
                    ->visible(fn (\\App\\Models\\EForm $record) => $record->status === EFormStatus::PENDING),
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Pengajuan')
                    ->modalDescription('Apakah Anda yakin ingin menolak pengajuan ini? Status akan diubah menjadi Ditolak.')
                    ->action(fn (\\App\\Models\\EForm $record) => $record->update(['status' => EFormStatus::REJECTED]))
                    ->visible(fn (\\App\\Models\\EForm $record) => $record->status === EFormStatus::PENDING),
            ])"""

content = re.sub(r'->actions\(\[\s*Tables\\Actions\\EditAction::make\(\),\s*\]\)', table_actions, content)

# Change getPages
pages_method = """public static function getPages(): array
    {
        return [
            'index' => Pages\ListEForms::route('/'),
            'view' => Pages\ViewEForm::route('/{record}'),
        ];
    }"""

content = re.sub(r'public static function getPages\(\): array\s*\{.*?(?=\}\s*\})', pages_method + "\n    ", content, flags=re.DOTALL)

with open("app/Filament/Resources/EFormResource.php", "w") as f:
    f.write(content)
