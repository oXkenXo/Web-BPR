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


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('type')
                    ->required(),
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name'),
                Forms\Components\TextInput::make('full_name')
                    ->required(),
                Forms\Components\TextInput::make('nik')
                    ->required(),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->required(),
                Forms\Components\TextInput::make('email')
                    ->email(),
                Forms\Components\Textarea::make('address')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('occupation'),
                Forms\Components\TextInput::make('status')
                    ->required(),
                Forms\Components\Select::make('branch_id')
                    ->relationship('branch', 'name'),
                Forms\Components\TextInput::make('kewarganegaraan')
                    ->required(),
                Forms\Components\TextInput::make('jenis_identitas')
                    ->required(),
                Forms\Components\DatePicker::make('tanggal_lahir'),
                Forms\Components\TextInput::make('tempat_lahir'),
                Forms\Components\TextInput::make('nama_ibu_kandung'),
                Forms\Components\TextInput::make('jenis_kelamin'),
                Forms\Components\TextInput::make('pendidikan_terakhir'),
                Forms\Components\TextInput::make('agama'),
                Forms\Components\TextInput::make('status_perkawinan'),
                Forms\Components\TextInput::make('provinsi'),
                Forms\Components\TextInput::make('kota'),
                Forms\Components\TextInput::make('kecamatan'),
                Forms\Components\TextInput::make('kelurahan'),
                Forms\Components\TextInput::make('kode_pos'),
                Forms\Components\TextInput::make('status_tempat_tinggal'),
                Forms\Components\TextInput::make('bidang_pekerjaan'),
                Forms\Components\TextInput::make('jabatan'),
                Forms\Components\TextInput::make('penghasilan_per_bulan'),
                Forms\Components\TextInput::make('sumber_penghasilan'),
                Forms\Components\TextInput::make('tahun_mulai_kerja')
                    ->numeric(),
                Forms\Components\TextInput::make('nama_perusahaan'),
                Forms\Components\Textarea::make('alamat_perusahaan')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('provinsi_perusahaan'),
                Forms\Components\TextInput::make('kota_perusahaan'),
                Forms\Components\TextInput::make('kecamatan_perusahaan'),
                Forms\Components\TextInput::make('kelurahan_perusahaan'),
                Forms\Components\TextInput::make('kode_pos_perusahaan'),
                Forms\Components\Toggle::make('terms_accepted')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('product.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('full_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nik')
                    ->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('occupation')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('branch.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('kewarganegaraan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jenis_identitas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tanggal_lahir')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tempat_lahir')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama_ibu_kandung')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jenis_kelamin')
                    ->searchable(),
                Tables\Columns\TextColumn::make('pendidikan_terakhir')
                    ->searchable(),
                Tables\Columns\TextColumn::make('agama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status_perkawinan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('provinsi')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kota')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kecamatan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kelurahan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kode_pos')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status_tempat_tinggal')
                    ->searchable(),
                Tables\Columns\TextColumn::make('bidang_pekerjaan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jabatan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('penghasilan_per_bulan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sumber_penghasilan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tahun_mulai_kerja')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama_perusahaan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('provinsi_perusahaan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kota_perusahaan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kecamatan_perusahaan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kelurahan_perusahaan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kode_pos_perusahaan')
                    ->searchable(),
                Tables\Columns\IconColumn::make('terms_accepted')
                    ->boolean(),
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
            //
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
