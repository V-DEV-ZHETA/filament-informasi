<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Kelas;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $pollingInterval = '10s';

    protected function getStats(): array
    {
        return [
            Stat::make('Total Pengguna', User::count())
                ->icon('heroicon-m-users')
                ->color('primary')
                ->chart([0, User::count()]),
            Stat::make('Total Guru', Guru::count())
                ->icon('heroicon-m-academic-cap')
                ->color('success')
                ->chart([0, Guru::count()]),
            Stat::make('Total Siswa', Siswa::count())
                ->icon('heroicon-m-user-group')
                ->color('warning')
                ->chart([0, Siswa::count()]),
            Stat::make('Total Kelas', Kelas::count())
                ->icon('heroicon-m-building-office')
                ->color('info')
                ->chart([0, Kelas::count()]),
        ];
    }
}
