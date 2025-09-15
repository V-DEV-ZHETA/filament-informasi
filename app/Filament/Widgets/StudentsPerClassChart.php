<?php

namespace App\Filament\Widgets;

use App\Models\Kelas;
use Filament\Widgets\ChartWidget;

class StudentsPerClassChart extends ChartWidget
{
    protected static ?string $heading = 'Jumlah Siswa Per Kelas';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $kelas = Kelas::withCount('siswas')->get();

        return [
            'labels' => $kelas->pluck('nama_kelas')->toArray(),
            'datasets' => [
                [
                    'label' => 'Jumlah Siswa',
                    'data' => $kelas->pluck('siswas_count')->toArray(),
                    'backgroundColor' => 'rgba(54, 162, 235, 0.2)',
                    'borderColor' => 'rgba(54, 162, 235, 1)',
                    'borderWidth' => 1,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
