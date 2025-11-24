<?php

namespace App\Filament\Resources\CityResource\Pages;

use App\Filament\Resources\CityResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateCity extends CreateRecord
{
    protected static string $resource = CityResource::class;

    protected function getFormActions(): array
    {
        return [
            \Filament\Actions\Action::make('create')
                ->label('Simpan Data')
                ->color('success')
                ->submit('create'),

            \Filament\Actions\Action::make('createAnother')
                ->label('Simpan & Tambah Lagi')
                ->color('info')
                ->submit('createAnother'),

            \Filament\Actions\Action::make('cancel')
                ->label('Batal')
                ->color('danger')
                ->url($this->getResource()::getUrl('index')),
        ];
    }


    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?String
    {
        return 'Kota berhasil ditambahkan';
    }
}
