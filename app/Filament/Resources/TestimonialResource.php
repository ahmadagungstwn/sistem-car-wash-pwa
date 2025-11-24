<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Testimonial;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use App\Models\BookingTransaction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TestimonialResource\Pages;
use App\Filament\Resources\TestimonialResource\RelationManagers;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';
    protected static ?string $navigationGroup = 'Manajemen Konten';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Section::make('Informasi Booking')
                    ->schema([
                        Select::make('booking_transaction_id')
                            ->label('Pilih Booking')
                            ->relationship('booking', 'trx_id')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                if (!$state) return;

                                $booking = BookingTransaction::with('store_details')->find($state);

                                if ($booking) {
                                    // Isi otomatis saat memilih booking
                                    $set('customer_name', $booking->name);
                                    $set('store_name', $booking->store_details->name ?? '-');

                                    // Generate link review otomatis
                                    $token = Str::random(40);
                                    $reviewLink = url('/review/' . $booking->trx_id . '?token=' . $token);
                                    $set('review_link', $reviewLink);
                                }
                            })
                            ->afterStateHydrated(function ($state, callable $set) {
                                if (!$state) return;

                                // Isi otomatis saat data dimuat (misal edit)
                                $booking = BookingTransaction::with('store_details')->find($state);

                                if ($booking) {
                                    $set('customer_name', $booking->name);
                                    $set('store_name', $booking->store_details->name ?? '-');
                                }
                            }),

                        Forms\Components\TextInput::make('customer_name')
                            ->label('Nama Customer')
                            ->disabled()
                            ->dehydrated(false),

                        Forms\Components\TextInput::make('store_name')
                            ->label('Nama Toko')
                            ->disabled()
                            ->dehydrated(false),
                    ])
                    ->columns(3),


                Section::make('Rating & Komentar')
                    ->schema([
                        Select::make('rating')
                            ->label('Rating')
                            ->options([
                                1 => '⭐ 1',
                                2 => '⭐⭐ 2',
                                3 => '⭐⭐⭐ 3',
                                4 => '⭐⭐⭐⭐ 4',
                                5 => '⭐⭐⭐⭐⭐ 5',
                            ])
                            ->required()
                            ->columnSpan(1),

                        Textarea::make('comment')
                            ->label('Komentar')
                            ->rows(4)
                            ->nullable()
                            ->maxLength(255)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('booking.trx_id')
                    ->label('ID Booking')
                    ->searchable(),

                TextColumn::make('booking.store_details.name')
                    ->label('Nama Toko'),

                TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn($state) => str_repeat('⭐', $state))
                    ->sortable(),

                TextColumn::make('comment')
                    ->label('Komentar')
                    ->limit(40),

                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y'),
            ])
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
