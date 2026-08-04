<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BoardMemberResource\Pages;
use App\Filament\Resources\BoardMemberResource\RelationManagers;
use App\Models\BoardMember;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BoardMemberResource extends Resource
{
    public static function canViewAny(): bool
    {
        return auth()->user()->hasRole('admin') || auth()->user()->hasPermissionTo('access_BoardMember');
    }

    protected static ?string $model = BoardMember::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $modelLabel = 'Pengurus';
    protected static ?string $pluralModelLabel = 'Pengurus';
    protected static ?string $navigationGroup = 'Tentang Kami';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required(),
                Forms\Components\TextInput::make('position')
                    ->label('Jabatan')
                    ->required()
                    ->live(onBlur: true)
                    ->datalist(static::positionOrder())
                    ->helperText('Ketik atau pilih dari saran — "Komisaris ..." otomatis masuk Dewan Komisaris, "Direktur ..." otomatis masuk Dewan Direksi. Urutan tampil di halaman depan mengikuti urutan jabatan di atas secara otomatis.')
                    ->afterStateUpdated(function (?string $state, Forms\Set $set) {
                        if (filled($state)) {
                            $set('type', static::deriveType($state));
                            $set('sort_order', static::deriveSortOrder($state));
                        }
                    }),
                Forms\Components\Hidden::make('type')
                    ->required(),
                Forms\Components\FileUpload::make('image_path')
                    ->image(),
                Forms\Components\Hidden::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
                Forms\Components\Toggle::make('is_active')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->label('Kelompok')
                    ->formatStateUsing(fn (string $state): string => \App\Enums\BoardMemberType::tryFrom($state)?->label() ?? $state)
                    ->badge()
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('position')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('image_path')
                    ->checkFileExistence(false),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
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

    public static function deriveType(?string $position): string
    {
        return str_contains(mb_strtolower((string) $position), 'komisaris')
            ? \App\Enums\BoardMemberType::KOMISARIS->value
            : \App\Enums\BoardMemberType::DIREKSI->value;
    }

    /**
     * Single source of truth for both the "Jabatan" datalist suggestions and
     * the display order derived from them — earlier in this list sorts first.
     */
    public static function positionOrder(): array
    {
        return [
            'Komisaris Utama',
            'Komisaris Independen',
            'Direktur Utama',
            'Direktur Kepatuhan',
            'Direktur Operasional',
        ];
    }

    public static function deriveSortOrder(?string $position): int
    {
        $index = array_search($position, static::positionOrder(), true);

        return $index === false ? count(static::positionOrder()) : $index;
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
            'index' => Pages\ListBoardMembers::route('/'),
            'create' => Pages\CreateBoardMember::route('/create'),
            'edit' => Pages\EditBoardMember::route('/{record}/edit'),
        ];
    }
}
