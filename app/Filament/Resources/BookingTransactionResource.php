<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use App\Models\BookingTransaction;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TimePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\BookingTransactionResource\Pages;
use App\Filament\Resources\BookingTransactionResource\RelationManagers;
use App\Filament\Resources\BookingTransactionResource\RelationManagers\NotificationRelationManager;

class BookingTransactionResource extends Resource
{
    protected static ?string $model = BookingTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Transaksi Booking';
    protected static ?string $navigationGroup = 'Layanan';
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Pemesan')
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('trx_id')
                                ->label('ID Transaksi')
                                ->required()
                                ->readOnly()
                                ->default(fn() => 'CC-' . mt_rand(10000, 99999)),

                            TextInput::make('name')
                                ->label('Nama Pemesan')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('phone_number')
                                ->label('Nomor Telepon')
                                ->tel()
                                ->required()
                                ->maxLength(20),
                        ]),
                    ]),

                Section::make('Detail Booking')
                    ->schema([
                        Select::make('car_service_id')
                            ->label('Layanan')
                            ->relationship('service_details', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('car_store_id')
                            ->label('Lokasi Car Wash')
                            ->relationship('store_details', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('total_amount')
                            ->label('Total Pembayaran')
                            ->mask(RawJs::make('$money($input)'))
                            ->stripCharacters(',')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        Toggle::make('is_paid')
                            ->label('Sudah Dibayar?')
                            ->default(false),
                    ])
                    ->columns(2),

                Section::make('Jadwal Booking')
                    ->schema([
                        DateTimePicker::make('started_at')
                            ->label('Tanggal Mulai')
                            ->required(),

                        DateTimePicker::make('time_at')
                            ->label('Jam Booking')
                            ->required(),
                    ])
                    ->columns(2),

                Section::make('Bukti Pembayaran')
                    ->schema([
                        FileUpload::make('proof')
                            ->label('Upload Bukti Transfer')
                            ->directory('booking-proof')
                            ->image()
                            ->maxSize(2048),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('trx_id')
                    ->label('ID Transaksi')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('name')
                    ->label('Nama Pemesan')
                    ->searchable(),

                TextColumn::make('phone_number')
                    ->label('No. Telepon'),

                TextColumn::make('service_details.name')
                    ->label('Layanan')
                    ->color('success')
                    ->sortable()
                    ->badge(),

                // TextColumn::make('store_details.name')
                //     ->label('Car Wash')
                //     ->sortable()
                //     ->wrap(),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR', locale: 'id_ID')
                    ->sortable(),

                IconColumn::make('is_paid')
                    ->label('Status Bayar')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('danger'),

                TextColumn::make('started_at')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),

                TextColumn::make('time_at')
                    ->label('Waktu')
                    ->time()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable()
            ])
            ->filters([
                TernaryFilter::make('is_paid')
                    ->label('Status Bayar'),

                SelectFilter::make('car_service_id')
                    ->label('Layanan')
                    ->relationship('service_details', 'name'),

                SelectFilter::make('car_store_id')
                    ->label('Car Wash')
                    ->relationship('store_details', 'name'),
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
            NotificationRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBookingTransactions::route('/'),
            'create' => Pages\CreateBookingTransaction::route('/create'),
            'edit' => Pages\EditBookingTransaction::route('/{record}/edit'),
        ];
    }
}
