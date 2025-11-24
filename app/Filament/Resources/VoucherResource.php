<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Voucher;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Section;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\VoucherResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\VoucherResource\RelationManagers;

class VoucherResource extends Resource
{
    protected static ?string $model = Voucher::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';
    protected static ?string $navigationLabel = 'Vouchers';
    protected static ?string $pluralLabel = 'Vouchers';
    protected static ?string $navigationGroup = 'Promo & Marketing';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make('Informasi Voucher')
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label('Kode Voucher')
                            ->unique(ignoreRecord: true)
                            ->required()
                            ->maxLength(50),

                        Forms\Components\TextInput::make('title')
                            ->label('Judul')
                            ->required(),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(3)
                            ->nullable(),
                    ])
                    ->columns(2),

                Section::make('Pengaturan Diskon')
                    ->schema([
                        Forms\Components\TextInput::make('discount_percent')
                            ->label('Diskon (%)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(100)
                            ->nullable(),

                        Forms\Components\TextInput::make('max_usage')
                            ->label('Maksimal Penggunaan')
                            ->numeric()
                            ->default(1),

                        Forms\Components\TextInput::make('used_count')
                            ->label('Sudah Dipakai')
                            ->numeric()
                            ->default(0)
                            ->disabled(),
                    ])
                    ->columns(3),

                Section::make('Periode Berlaku')
                    ->schema([
                        Forms\Components\DatePicker::make('start_date')
                            ->label('Mulai Berlaku')
                            ->required(),

                        Forms\Components\DatePicker::make('end_date')
                            ->label('Berakhir Pada')
                            ->required(),
                    ])
                    ->columns(2),

                Section::make('Status')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Voucher Aktif?')
                            ->default(true),
                    ])
                    ->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->label('Kode')->searchable(),
                Tables\Columns\TextColumn::make('title')->label('Judul')->searchable(),
                Tables\Columns\TextColumn::make('discount_percent')->label('Diskon (%)'),
                Tables\Columns\TextColumn::make('max_usage')->label('Max'),
                Tables\Columns\TextColumn::make('used_count')->label('Used'),
                Tables\Columns\IconColumn::make('is_active')->boolean()->label('Aktif'),
                Tables\Columns\TextColumn::make('start_date')->date(),
                Tables\Columns\TextColumn::make('end_date')->date(),
            ])
            ->defaultSort('id', 'desc')
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListVouchers::route('/'),
            'create' => Pages\CreateVoucher::route('/create'),
            'edit' => Pages\EditVoucher::route('/{record}/edit'),
        ];
    }
}
