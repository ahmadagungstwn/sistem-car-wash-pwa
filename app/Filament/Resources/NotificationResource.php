<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Notification;
use App\Models\BookingTransaction;
use Filament\Resources\Resource;
use Illuminate\Support\Str;
use App\Filament\Resources\NotificationResource\Pages;

class NotificationResource extends Resource
{
    protected static ?string $model = Notification::class;
    protected static ?string $navigationIcon = 'heroicon-o-bell-alert';
    protected static ?string $navigationGroup = 'Layanan';

    public static function form(Form $form): Form
    {
        // Logika untuk mengisi fields 'customer_name', 'store_name', dan 'testimonial_link'
        $fillBookingDetails = function ($state, callable $set) {
            if (!$state) {
                // Reset fields jika booking dihapus
                $set('customer_name', null);
                $set('store_name', null);
                $set('testimonial_link', null);
                return;
            }

            // Gunakan relasi store_details (Asumsi relasi di BookingTransaction adalah store_details)
            $booking = BookingTransaction::with('store_details')->find($state);

            if ($booking) {
                // Isi otomatis nama customer dan toko
                $set('customer_name', $booking->name);
                $set('store_name', $booking->store_details->name ?? '-');

                // Token random baru setiap kali (Sesuai permintaan)
                $token = Str::random(40);

                // Format link testimonial (menggunakan Path Segment: /review/trx_id/token)
                $testimonialLink = url('/review/' . $booking->trx_id . '/' . $token);

                // Set Link Review
                $set('testimonial_link', $testimonialLink);
            }
        };

        return $form->schema([

            Forms\Components\Section::make('Data Booking')
                ->description('Pilih booking untuk mengisi nama customer dan toko otomatis')
                ->schema([
                    Forms\Components\Select::make('booking_id')
                        ->label('Pilih Booking')
                        ->relationship('booking', 'trx_id')
                        ->searchable()
                        ->preload()
                        ->required()
                        ->reactive()
                        ->afterStateUpdated($fillBookingDetails)
                        ->afterStateHydrated($fillBookingDetails),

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

            Forms\Components\Section::make('Isi Notifikasi')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul Notifikasi')
                        ->default('Layanan Selesai')
                        ->required(),

                    Forms\Components\TextInput::make('testimonial_link')
                        ->label('Link Review')
                        ->helperText('Link ini dikirim ke customer untuk mengisi testimoni. Link akan digenerate otomatis saat Anda memilih Booking.')
                        ->required()
                        ->disabled(),

                    Forms\Components\Textarea::make('message')
                        ->label('Pesan')
                        ->rows(10)
                        ->helperText('Pesan ini dikirim ke customer.')
                        ->placeholder('Contoh: Layanan cuci mobil Anda telah selesai. Silakan ambil kendaraan Anda atau isi ulasan melalui link berikut.')
                        ->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('booking.trx_id')
                ->label('Booking')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('booking.name')
                ->label('Customer'),

            // Pastikan relasi 'store_details' ada di model BookingTransaction
            Tables\Columns\TextColumn::make('booking.store_details.name')
                ->label('Toko'),

            Tables\Columns\TextColumn::make('title')
                ->label('Judul')
                ->searchable(),

            // Tambahkan kolom untuk Link Testimonial agar terlihat di tabel
            Tables\Columns\TextColumn::make('testimonial_link')
                ->label('Link Review')
                ->limit(50)
                ->url(fn($record) => $record->testimonial_link)
                ->openUrlInNewTab()
                ->toggleable(isToggledHiddenByDefault: true),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Tanggal')
                ->dateTime('d M Y - H:i'),

        ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNotifications::route('/'),
            'create' => Pages\CreateNotification::route('/create'),
            'edit' => Pages\EditNotification::route('/{record}/edit'),
        ];
    }
}
