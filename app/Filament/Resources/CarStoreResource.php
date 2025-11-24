<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\CarStore;
use Filament\Forms\Form;
use App\Models\CarService;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\CarStoreResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\CarStoreResource\RelationManagers;
use App\Filament\Resources\CarStoreResource\RelationManagers\PhotosRelationManager;

class CarStoreResource extends Resource
{
    protected static ?string $model = CarStore::class;

    protected static ?string $navigationIcon = 'heroicon-o-home-modern';
    protected static ?string $navigationLabel = 'Toko';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Toko')
                    ->schema([
                        Grid::make(2)->schema([

                            TextInput::make('name')
                                ->label('Toko')
                                ->maxLength(255)
                                ->required()
                                ->live(onBlur: true)
                                ->afterStateUpdated(
                                    fn($state, Forms\Set $set) =>
                                    $set('slug', Str::slug($state))
                                ),

                            TextInput::make('slug')
                                ->required()
                                ->maxLength(255)
                                ->unique(ignoreRecord: true)
                                ->rules(['alpha_dash'])
                                ->helperText('Gunakan huruf kecil dan tanda strip (-)'),

                        ]),

                        Grid::make(2)->schema([

                            TextInput::make('phone_number')
                                ->label('Nomor Telepon')
                                ->maxLength(255)
                                ->required(),

                            Select::make('cs_user_id')
                                ->label('Customer Service')
                                ->relationship('csUser', 'name')
                                ->searchable()
                                ->preload()
                                ->required(),

                        ]),

                        Grid::make(2)->schema([

                            Select::make('is_open')
                                ->label('Status Toko')
                                ->options([
                                    1 => 'Buka',
                                    0 => 'Tutup',
                                ])
                                ->required(),

                            Select::make('is_full')
                                ->label('Status Penuh')
                                ->options([
                                    1 => 'Penuh',
                                    0 => 'Tidak Penuh',
                                ])
                                ->required(),

                        ]),

                        Select::make('city_id')
                            ->label('Kota')
                            ->relationship('City', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Grid::make(2)->schema([
                            Textarea::make('address')
                                ->label('Alamat')
                                ->maxLength(255)
                                ->rows(4)
                                ->required(),
                            Textarea::make('description')
                                ->label('Deskripsi')
                                ->maxLength(255)
                                ->rows(8)
                                ->required(),
                        ]),
                    ]),

                Section::make('Media Toko')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                FileUpload::make('thumbnail')
                                    ->label('Foto Toko')
                                    ->image()
                                    ->directory('car-stores')
                                    ->required(),

                                Repeater::make('storeServices')
                                    ->label('Layanan yang Tersedia')
                                    ->relationship()
                                    ->schema([
                                        Select::make('car_service_id')
                                            ->label('Layanan')
                                            ->relationship('service', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required(),
                                    ])
                                    ->columns(1)
                                    ->addActionLabel('Tambah Layanan'),
                            ]),
                    ])
                    ->collapsible()
                    ->columnSpanFull(),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Toko')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('is_open')
                    ->label('Status Toko')
                    ->formatStateUsing(fn($state) => $state ? 'Buka' : 'Tutup')
                    ->colors([
                        'success' => 1,
                        'danger'  => 0,
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => 1,
                        'heroicon-o-x-circle' => 0,
                    ]),

                Tables\Columns\TextColumn::make('is_full')
                    ->label('Status Penuh')
                    ->formatStateUsing(fn($state) => $state ? 'Penuh' : 'Tidak Penuh')
                    ->colors([
                        'danger'  => 1,
                        'success' => 0,
                    ])
                    ->icons([
                        'heroicon-o-exclamation-triangle' => 1,
                        'heroicon-o-check-badge' => 0,
                    ]),

            ])
            ->filters([
                SelectFilter::make('city_id')
                    ->label('Kota')
                    ->relationship('City', 'name'),

                SelectFilter::make('car_service_id')
                    ->label('Service')
                    ->options(CarService::pluck('name', 'id'))
                    ->query(function (Builder $query, array $data) {
                        if ($data['value']) {
                            $query->whereHas('storeServices', function ($query) use ($data) {
                                $query->where('car_service_id', $data['value']);
                            });
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Ubah')
                    ->icon('heroicon-o-pencil-square'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->successNotificationTitle('Toko Berhasil Dihapus'),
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
            PhotosRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCarStores::route('/'),
            'create' => Pages\CreateCarStore::route('/create'),
            'edit' => Pages\EditCarStore::route('/{record}/edit'),
        ];
    }
}
