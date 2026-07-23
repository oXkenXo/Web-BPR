<?php

namespace App\Filament\Resources;

use App\Enums\Agama;
use App\Enums\EFormStatus;
use App\Enums\JenisIdentitas;
use App\Enums\JenisKelamin;
use App\Enums\Kewarganegaraan;
use App\Enums\PekerjaanSekarang;
use App\Enums\PendidikanTerakhir;
use App\Enums\PenghasilanRange;
use App\Enums\ProductType;
use App\Enums\StatusPerkawinan;
use App\Enums\StatusTempatTinggal;
use App\Filament\Resources\EFormResource\Pages;
use App\Filament\Resources\EFormResource\RelationManagers;
use App\Models\EForm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class EFormResource extends Resource
{
    protected static ?string $model = EForm::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    private static function enumOptions(string $enumClass): array
    {
        return collect($enumClass::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->toArray();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Produk & Cabang')
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->options(collect(ProductType::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()]))
                            ->required(),
                        Forms\Components\Select::make('product_id')
                            ->relationship('product', 'name'),
                        Forms\Components\Select::make('branch_id')
                            ->label('Kantor Cabang Terdekat')
                            ->relationship('branch', 'name'),
                    ])->columns(3),

                Forms\Components\Section::make('Data Pribadi')
                    ->schema([
                        Forms\Components\Select::make('kewarganegaraan')
                            ->options(self::enumOptions(Kewarganegaraan::class))
                            ->default('wni')
                            ->required(),
                        Forms\Components\Select::make('jenis_identitas')
                            ->options(self::enumOptions(JenisIdentitas::class))
                            ->default('ktp')
                            ->required(),
                        Forms\Components\TextInput::make('nik')
                            ->label('No Identitas')
                            ->required()
                            ->maxLength(16),
                        Forms\Components\DatePicker::make('tanggal_lahir'),
                        Forms\Components\TextInput::make('full_name')
                            ->label('Nama Nasabah')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tempat_lahir')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('nama_ibu_kandung')
                            ->maxLength(255),
                        Forms\Components\Select::make('jenis_kelamin')
                            ->options(self::enumOptions(JenisKelamin::class)),
                        Forms\Components\Select::make('pendidikan_terakhir')
                            ->options(self::enumOptions(PendidikanTerakhir::class)),
                        Forms\Components\Select::make('agama')
                            ->options(self::enumOptions(Agama::class)),
                        Forms\Components\Select::make('status_perkawinan')
                            ->options(self::enumOptions(StatusPerkawinan::class)),
                    ])->columns(3),

                Forms\Components\Section::make('Informasi Kontak')
                    ->schema([
                        Forms\Components\TextInput::make('phone')
                            ->label('Telepon Seluler')
                            ->tel()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('address')
                            ->label('Alamat Sesuai Identitas')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('provinsi')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kota')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kecamatan')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kelurahan')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kode_pos')
                            ->maxLength(255),
                        Forms\Components\Select::make('status_tempat_tinggal')
                            ->options(self::enumOptions(StatusTempatTinggal::class)),
                    ])->columns(3),

                Forms\Components\Section::make('Data Pekerjaan')
                    ->schema([
                        Forms\Components\Select::make('occupation')
                            ->label('Pekerjaan Sekarang')
                            ->options(self::enumOptions(PekerjaanSekarang::class)),
                        Forms\Components\TextInput::make('bidang_pekerjaan')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('jabatan')
                            ->maxLength(255),
                        Forms\Components\Select::make('penghasilan_per_bulan')
                            ->options(self::enumOptions(PenghasilanRange::class)),
                        Forms\Components\TextInput::make('sumber_penghasilan')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('tahun_mulai_kerja')
                            ->numeric(),
                        Forms\Components\TextInput::make('nama_perusahaan')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('alamat_perusahaan')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('provinsi_perusahaan')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kota_perusahaan')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kecamatan_perusahaan')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kelurahan_perusahaan')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('kode_pos_perusahaan')
                            ->maxLength(255),
                    ])->columns(3),

                Forms\Components\Section::make('Status Pengajuan')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options(self::enumOptions(EFormStatus::class))
                            ->default('pending')
                            ->required(),
                        Forms\Components\Toggle::make('terms_accepted')
                            ->label('Syarat & Ketentuan Disetujui'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('product.name')
                    ->sortable(),
                Tables\Columns\TextColumn::make('branch.name')
                    ->label('Kantor Cabang')
                    ->sortable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nik')
                    ->label('No Identitas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('occupation')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            RelationManagers\MediaRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEForms::route('/'),
            'create' => Pages\CreateEForm::route('/create'),
            'edit' => Pages\EditEForm::route('/{record}/edit'),
        ];
    }
}
