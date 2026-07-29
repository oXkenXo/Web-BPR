<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EFormResource\Pages;
use App\Filament\Resources\EFormResource\RelationManagers;
use App\Models\EForm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EFormResource extends Resource
{
    protected static ?string $model = EForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $modelLabel = 'Pengajuan Akun';
    protected static ?string $pluralModelLabel = 'Pengajuan Akun';
    protected static ?string $navigationGroup = 'Pesan & Pengajuan';


    public static function infolist(\Filament\Infolists\Infolist $infolist): \Filament\Infolists\Infolist
    {
        return $infolist
            ->schema([
                \Filament\Infolists\Components\Section::make('Informasi Produk & Status')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('status')
                            ->badge()
                            ->color(fn (\App\Enums\EFormStatus $state): string => match ($state) {
                                \App\Enums\EFormStatus::PENDING => 'warning',
                                \App\Enums\EFormStatus::APPROVED => 'success',
                                \App\Enums\EFormStatus::REJECTED => 'danger',
                            })
                            ->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('type')->label('Jenis Pengajuan')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('product.name')->label('Produk'),
                        \Filament\Infolists\Components\TextEntry::make('branch.name')->label('Kantor Cabang Pilihan'),
                    ])->columns(2),

                \Filament\Infolists\Components\Section::make('Identitas Pribadi')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('nik')->label('NIK / No Identitas'),
                        \Filament\Infolists\Components\TextEntry::make('full_name')->label('Nama Lengkap'),
                        \Filament\Infolists\Components\TextEntry::make('tempat_lahir')->label('Tempat Lahir'),
                        \Filament\Infolists\Components\TextEntry::make('tanggal_lahir')->label('Tanggal Lahir')->date('d F Y'),
                        \Filament\Infolists\Components\TextEntry::make('jenis_kelamin')->label('Jenis Kelamin')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('agama')->label('Agama')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('status_perkawinan')->label('Status Perkawinan')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('nama_ibu_kandung')->label('Nama Ibu Kandung'),
                        \Filament\Infolists\Components\TextEntry::make('kewarganegaraan')->label('Kewarganegaraan')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('jenis_identitas')->label('Jenis Identitas')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('pendidikan_terakhir')->label('Pendidikan Terakhir')->formatStateUsing(fn ($state) => $state?->label()),
                    ])->columns(3),

                \Filament\Infolists\Components\Section::make('Kontak & Alamat Domisili')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('phone')->label('Telepon / HP'),
                        \Filament\Infolists\Components\TextEntry::make('email')->label('Email'),
                        \Filament\Infolists\Components\TextEntry::make('address')->label('Alamat Lengkap')->columnSpanFull(),
                        \Filament\Infolists\Components\TextEntry::make('provinsi')->label('Provinsi'),
                        \Filament\Infolists\Components\TextEntry::make('kota')->label('Kota/Kabupaten'),
                        \Filament\Infolists\Components\TextEntry::make('kecamatan')->label('Kecamatan'),
                        \Filament\Infolists\Components\TextEntry::make('kelurahan')->label('Kelurahan/Desa'),
                        \Filament\Infolists\Components\TextEntry::make('kode_pos')->label('Kode Pos'),
                        \Filament\Infolists\Components\TextEntry::make('status_tempat_tinggal')->label('Status Tempat Tinggal')->formatStateUsing(fn ($state) => $state?->label()),
                    ])->columns(3),

                \Filament\Infolists\Components\Section::make('Data Pekerjaan')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('occupation')->label('Pekerjaan')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('bidang_pekerjaan')->label('Bidang Pekerjaan'),
                        \Filament\Infolists\Components\TextEntry::make('jabatan')->label('Jabatan'),
                        \Filament\Infolists\Components\TextEntry::make('penghasilan_per_bulan')->label('Penghasilan / Bulan')->formatStateUsing(fn ($state) => $state?->label()),
                        \Filament\Infolists\Components\TextEntry::make('sumber_penghasilan')->label('Sumber Penghasilan'),
                        \Filament\Infolists\Components\TextEntry::make('tahun_mulai_kerja')->label('Tahun Mulai Kerja'),
                    ])->columns(3),

                \Filament\Infolists\Components\Section::make('Alamat Perusahaan / Tempat Usaha')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('nama_perusahaan')->label('Nama Perusahaan/Usaha'),
                        \Filament\Infolists\Components\TextEntry::make('alamat_perusahaan')->label('Alamat')->columnSpanFull(),
                        \Filament\Infolists\Components\TextEntry::make('provinsi_perusahaan')->label('Provinsi'),
                        \Filament\Infolists\Components\TextEntry::make('kota_perusahaan')->label('Kota/Kabupaten'),
                        \Filament\Infolists\Components\TextEntry::make('kecamatan_perusahaan')->label('Kecamatan'),
                        \Filament\Infolists\Components\TextEntry::make('kelurahan_perusahaan')->label('Kelurahan/Desa'),
                        \Filament\Infolists\Components\TextEntry::make('kode_pos_perusahaan')->label('Kode Pos'),
                    ])->columns(3),

                \Filament\Infolists\Components\Section::make('Dokumen / Lampiran')
                    ->schema([
                        \Filament\Infolists\Components\TextEntry::make('media_ktp')
                            ->label('Foto KTP')
                            ->html()
                            ->state(function (\App\Models\EForm $record) {
                                $media = $record->media()->where('type', 'ktp')->first();
                                if (!$media) return '-';
                                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path);
                                return new \Illuminate\Support\HtmlString('
                                    <div x-data="{ open: false }">
                                        <img src="'.$url.'" x-on:click="open = true" class="h-32 object-cover rounded cursor-pointer hover:opacity-80 transition"/>
                                        <template x-teleport="body">
                                            <div x-show="open" style="display: none" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm" x-on:click="open = false" x-transition>
                                                <img src="'.$url.'" class="max-h-screen max-w-screen rounded shadow-2xl" x-on:click.stop />
                                            </div>
                                        </template>
                                    </div>
                                ');
                            }),
                        \Filament\Infolists\Components\TextEntry::make('media_selfie')
                            ->label('Foto Selfie')
                            ->html()
                            ->state(function (\App\Models\EForm $record) {
                                $media = $record->media()->where('type', 'selfie')->first();
                                if (!$media) return '-';
                                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path);
                                return new \Illuminate\Support\HtmlString('
                                    <div x-data="{ open: false }">
                                        <img src="'.$url.'" x-on:click="open = true" class="h-32 object-cover rounded cursor-pointer hover:opacity-80 transition"/>
                                        <template x-teleport="body">
                                            <div x-show="open" style="display: none" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm" x-on:click="open = false" x-transition>
                                                <img src="'.$url.'" class="max-h-screen max-w-screen rounded shadow-2xl" x-on:click.stop />
                                            </div>
                                        </template>
                                    </div>
                                ');
                            }),
                        \Filament\Infolists\Components\TextEntry::make('media_supporting')
                            ->label('Dokumen Pendukung')
                            ->html()
                            ->state(function (\App\Models\EForm $record) {
                                $media = $record->media()->where('type', 'supporting_document')->first();
                                if (!$media) return '-';
                                $url = \Illuminate\Support\Facades\Storage::disk('public')->url($media->file_path);
                                return new \Illuminate\Support\HtmlString('
                                    <div x-data="{ open: false }">
                                        <img src="'.$url.'" x-on:click="open = true" class="h-32 object-cover rounded cursor-pointer hover:opacity-80 transition"/>
                                        <template x-teleport="body">
                                            <div x-show="open" style="display: none" class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/80 p-4 backdrop-blur-sm" x-on:click="open = false" x-transition>
                                                <img src="'.$url.'" class="max-h-screen max-w-screen rounded shadow-2xl" x-on:click.stop />
                                            </div>
                                        </template>
                                    </div>
                                ');
                            }),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (\App\Enums\EFormStatus $state): string => match ($state) {
                        \App\Enums\EFormStatus::PENDING => 'warning',
                        \App\Enums\EFormStatus::APPROVED => 'success',
                        \App\Enums\EFormStatus::REJECTED => 'danger',
                    })
                    ->formatStateUsing(fn ($state) => $state?->label())
                    ->searchable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Lengkap')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),
                Tables\Columns\TextColumn::make('product.name')
                    ->label('Produk')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('No. HP')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal Pengajuan')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Cabang')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->extraModalFooterActions([
                        Tables\Actions\Action::make('approve_modal')
                            ->label('Terima')
                            ->color('success')
                            ->icon('heroicon-o-check-circle')
                            ->requiresConfirmation()
                            ->modalHeading('Terima Pengajuan')
                            ->modalDescription('Apakah Anda yakin ingin menerima pengajuan ini? Status akan diubah menjadi Disetujui.')
                            ->action(fn (\App\Models\EForm $record) => $record->update(['status' => \App\Enums\EFormStatus::APPROVED]))
                            ->visible(fn (\App\Models\EForm $record) => $record->status === \App\Enums\EFormStatus::PENDING),
                        Tables\Actions\Action::make('reject_modal')
                            ->label('Tolak')
                            ->color('danger')
                            ->icon('heroicon-o-x-circle')
                            ->requiresConfirmation()
                            ->modalHeading('Tolak Pengajuan')
                            ->modalDescription('Apakah Anda yakin ingin menolak pengajuan ini? Status akan diubah menjadi Ditolak.')
                            ->action(fn (\App\Models\EForm $record) => $record->update(['status' => \App\Enums\EFormStatus::REJECTED]))
                            ->visible(fn (\App\Models\EForm $record) => $record->status === \App\Enums\EFormStatus::PENDING),
                    ]),
                Tables\Actions\Action::make('approve')
                    ->label('Terima')
                    ->color('success')
                    ->icon('heroicon-o-check-circle')
                    ->requiresConfirmation()
                    ->modalHeading('Terima Pengajuan')
                    ->modalDescription('Apakah Anda yakin ingin menerima pengajuan ini? Status akan diubah menjadi Disetujui.')
                    ->action(fn (\App\Models\EForm $record) => $record->update(['status' => \App\Enums\EFormStatus::APPROVED]))
                    ->visible(fn (\App\Models\EForm $record) => $record->status === \App\Enums\EFormStatus::PENDING),
                Tables\Actions\Action::make('reject')
                    ->label('Tolak')
                    ->color('danger')
                    ->icon('heroicon-o-x-circle')
                    ->requiresConfirmation()
                    ->modalHeading('Tolak Pengajuan')
                    ->modalDescription('Apakah Anda yakin ingin menolak pengajuan ini? Status akan diubah menjadi Ditolak.')
                    ->action(fn (\App\Models\EForm $record) => $record->update(['status' => \App\Enums\EFormStatus::REJECTED]))
                    ->visible(fn (\App\Models\EForm $record) => $record->status === \App\Enums\EFormStatus::PENDING),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEForms::route('/'),
        ];
    }
}
