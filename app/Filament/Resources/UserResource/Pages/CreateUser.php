<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\Guru;
use App\Models\Siswa;
use Filament\Actions;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;



    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Extract siswa and guru data
        $this->siswaData = $data['siswa'] ?? [];
        $this->guruData = $data['guru'] ?? [];
        $this->roleNames = $data['roles'] ?? [];

        // Remove from user data
        unset($data['siswa'], $data['guru'], $data['roles']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $user = $this->record;

        // Assign roles
        if (!empty($this->roleNames)) {
            $user->assignRole($this->roleNames);
        }

        if (in_array('siswa', $this->roleNames) && !empty(array_filter($this->siswaData))) {
            $user->siswa()->create($this->siswaData);
        }

        if (in_array('guru', $this->roleNames) && !empty(array_filter($this->guruData))) {
            $user->guru()->create($this->guruData);
        }
    }
}
