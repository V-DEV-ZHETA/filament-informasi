<?php

namespace App\Filament\Resources\JadwalResource\AbsensiResource\Pages;

use App\Filament\Resources\JadwalResource\AbsensiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAbsensis extends ListRecords
{
    protected static string $resource = AbsensiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
