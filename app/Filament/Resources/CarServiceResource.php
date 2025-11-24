<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Laravel\Pail\File;
use Filament\Forms\Form;
use App\Models\CarService;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Illuminate\Support\Str;
use Filament\Resources\Resource;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use App\Filament\Resources\CarServiceResource\Pages;

class CarServiceResource extends Resource
{
    protected static ?string $model = CarService::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';
    protected static ?string $navigationLabel = 'Layanan';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Layanan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Layanan')
                                    ->maxLength(255)
                                    ->helperText('Gunakan nama layanan yang sesuai dengan bisnis Anda')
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

                        Grid::make(2)
                            ->schema([
                                TextInput::make('price')
                                    ->label('Harga')
                                    ->mask(RawJs::make('$money($input)'))
                                    ->stripCharacters(',')
                                    ->numeric()
                                    ->prefix('Rp ')
                                    ->required(),

                                TextInput::make('duration_in_hour')
                                    ->label('Durasi (jam)')
                                    ->numeric()
                                    ->required()
                                    ->maxLength(255),
                            ]),

                        Textarea::make('about')
                            ->label('Tentang Layanan')
                            ->required()
                            ->rows(5),
                    ]),

                Section::make('Media Layanan')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                FileUpload::make('icon')
                                    ->label('Icon')
                                    ->image()
                                    ->directory('car-service-icon')
                                    ->required(),

                                FileUpload::make('photo')
                                    ->label('Foto')
                                    ->image()
                                    ->directory('car-service-photo')
                                    ->required(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Layanan')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR', locale: 'id_ID'),
                Tables\Columns\ImageColumn::make('icon'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->successNotificationTitle('Layanan Berhasil Dihapus'),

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
            'index' => Pages\ListCarServices::route('/'),
            'create' => Pages\CreateCarService::route('/create'),
            'edit' => Pages\EditCarService::route('/{record}/edit'),
        ];
    }
}
