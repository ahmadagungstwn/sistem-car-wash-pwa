<?php

namespace App\Filament\Resources\BookingTransactionResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NotificationRelationManager extends RelationManager
{
    protected static string $relationship = 'notification';

    protected static ?string $title = 'Notification Detail';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(), // Mengambil lebar penuh
                Forms\Components\Textarea::make('message')
                    ->maxLength(65535)
                    ->required()
                    ->columnSpanFull(), // Mengambil lebar penuh
                Forms\Components\TextInput::make('review_link')
                    ->url()
                    ->maxLength(255)
                    ->label('Review Link')
                    ->helperText('Otomatis terisi jika tombol "Generate Review Link" digunakan.')
                    ->columnSpanFull(), // Mengambil lebar penuh
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('title')
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('message')
                    ->limit(50)
                    ->tooltip(fn($state) => $state)
                    ->toggleable(),
                Tables\Columns\TextColumn::make('review_link')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->url(fn($record) => $record->review_link)
                    ->openUrlInNewTab()
                    ->label('Review Link'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateDescription('Belum ada notifikasi yang dibuat untuk transaksi ini.')
            ->defaultSort('created_at', 'desc');
    }
}
