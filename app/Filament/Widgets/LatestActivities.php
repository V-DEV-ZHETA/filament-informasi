<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;

class LatestActivities extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->columns([
                Tables\Columns\TextColumn::make('model')
                    ->label('Model'),
                Tables\Columns\TextColumn::make('name')
                    ->label('Name'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    protected function getTableQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $userQuery = User::selectRaw("'User' as model, id, name as name, created_at");
        $guruQuery = Guru::selectRaw("'Guru' as model, id, nama as name, created_at");
        $siswaQuery = Siswa::selectRaw("'Siswa' as model, id, nama as name, created_at");
        $kelasQuery = Kelas::selectRaw("'Kelas' as model, id, nama_kelas as name, created_at");

        $unionQuery = $userQuery->unionAll($guruQuery)
            ->unionAll($siswaQuery)
            ->unionAll($kelasQuery);

        return User::query()->fromSub($unionQuery, 'activities')
            ->orderBy('created_at', 'desc')
            ->limit(10);
    }

    public function getTableRecordKey($record): string
    {
        return $record->model . '-' . $record->id;
    }
}
