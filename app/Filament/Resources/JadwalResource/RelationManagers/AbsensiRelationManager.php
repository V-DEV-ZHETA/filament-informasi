<?php

namespace App\Filament\Resources\JadwalResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AbsensiRelationManager extends RelationManager
{
    protected static string $relationship = 'absensis';

    protected static ?string $title = 'Absensi Siswa';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Absensi')
                    ->description('Lengkapi informasi absensi siswa')
                    ->schema([
                        Forms\Components\Select::make('siswa_id')
                            ->label('Siswa')
                            ->relationship('siswa', 'nama')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Forms\Components\DatePicker::make('tanggal')
                            ->required()
                            ->default(now()),

                        Forms\Components\Select::make('status')
                            ->options([
                                'hadir' => 'Hadir',
                                'sakit' => 'Sakit',
                                'izin' => 'Izin',
                                'alpha' => 'Alpha',
                            ])
                            ->required()
                            ->default('hadir'),

                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('tanggal')
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Nama Siswa')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('siswa.nis')
                    ->label('NIS')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'hadir',
                        'warning' => 'izin',
                        'danger' => 'alpha',
                        'gray' => 'sakit',
                    ])
                    ->searchable(),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->keterangan)
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'hadir' => 'Hadir',
                        'sakit' => 'Sakit',
                        'izin' => 'Izin',
                        'alpha' => 'Alpha',
                    ]),

                Tables\Filters\Filter::make('tanggal')
                    ->form([
                        Forms\Components\DatePicker::make('tanggal_dari'),
                        Forms\Components\DatePicker::make('tanggal_sampai'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['tanggal_dari'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '>=', $date),
                            )
                            ->when(
                                $data['tanggal_sampai'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('tanggal', '<=', $date),
                            );
                    }),
            ])
            ->headerActions([
                Tables\Actions\Action::make('manualAttendance')
                    ->label('Absensi Manual')
                    ->icon('heroicon-o-document-plus')
                    ->color('warning')
                    ->form([
                        Forms\Components\Select::make('siswa_id')
                            ->label('Pilih Siswa')
                            ->options(function () {
                                $jadwal = $this->getOwnerRecord();
                                if ($jadwal) {
                                    return $jadwal->kelas->siswas->pluck('nama', 'id');
                                }
                                return [];
                            })
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\DatePicker::make('tanggal')
                            ->label('Tanggal Absensi')
                            ->required()
                            ->default(now()),
                        Forms\Components\Select::make('status')
                            ->label('Status Kehadiran')
                            ->options([
                                'hadir' => 'Hadir',
                                'sakit' => 'Sakit',
                                'izin' => 'Izin',
                                'alpha' => 'Alpha',
                            ])
                            ->required()
                            ->default('hadir'),
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3)
                            ->placeholder('Tambahkan catatan jika diperlukan'),
                    ])
                    ->action(function (array $data) {
                        $jadwal = $this->getOwnerRecord();
                        if (!$jadwal) {
                            \Filament\Notifications\Notification::make()
                                ->title('Error')
                                ->body('Jadwal tidak ditemukan')
                                ->danger()
                                ->send();
                            return;
                        }

                        // Check if attendance already exists
                        $exists = \App\Models\Absensi::where('siswa_id', $data['siswa_id'])
                            ->where('jadwal_id', $jadwal->id)
                            ->where('tanggal', $data['tanggal'])
                            ->exists();

                        if ($exists) {
                            \Filament\Notifications\Notification::make()
                                ->title('Absensi Sudah Ada')
                                ->body('Absensi untuk siswa ini pada tanggal tersebut sudah tercatat')
                                ->warning()
                                ->send();
                            return;
                        }

                        \App\Models\Absensi::create([
                            'siswa_id' => $data['siswa_id'],
                            'jadwal_id' => $jadwal->id,
                            'tanggal' => $data['tanggal'],
                            'status' => $data['status'],
                            'keterangan' => $data['keterangan'] ?? null,
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->title('Absensi Manual Berhasil')
                            ->body('Absensi siswa telah berhasil dicatat')
                            ->success()
                            ->send();
                    })
                    ->modalHeading('Input Absensi Manual')
                    ->modalDescription('Catat absensi siswa secara manual untuk jadwal pelajaran ini')
                    ->modalSubmitActionLabel('Simpan Absensi'),

                Tables\Actions\Action::make('createBulkAttendance')
                    ->label('Buat Absensi Massal')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->form([
                        Forms\Components\DatePicker::make('tanggal')
                            ->label('Tanggal')
                            ->required()
                            ->default(now()),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'hadir' => 'Hadir',
                                'sakit' => 'Sakit',
                                'izin' => 'Izin',
                                'alpha' => 'Alpha',
                            ])
                            ->default('hadir')
                            ->required(),
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan')
                            ->rows(3),
                    ])
                    ->action(function (array $data) {
                        $jadwal = $this->getOwnerRecord();
                        if (!$jadwal) {
                            \Filament\Notifications\Notification::make()
                                ->title('Error')
                                ->body('Jadwal tidak ditemukan')
                                ->danger()
                                ->send();
                            return;
                        }

                        $created = 0;
                        $skipped = 0;

                        foreach ($jadwal->kelas->siswas as $siswa) {
                            // Check if attendance already exists for this student on this date for this schedule
                            $exists = \App\Models\Absensi::where('siswa_id', $siswa->id)
                                ->where('jadwal_id', $jadwal->id)
                                ->where('tanggal', $data['tanggal'])
                                ->exists();

                            if (!$exists) {
                                \App\Models\Absensi::create([
                                    'siswa_id' => $siswa->id,
                                    'jadwal_id' => $jadwal->id,
                                    'tanggal' => $data['tanggal'],
                                    'status' => $data['status'],
                                    'keterangan' => $data['keterangan'] ?? null,
                                ]);
                                $created++;
                            } else {
                                $skipped++;
                            }
                        }

                        \Filament\Notifications\Notification::make()
                            ->title('Absensi Massal Dibuat')
                            ->body("{$created} absensi berhasil dibuat, {$skipped} absensi dilewati (sudah ada)")
                            ->success()
                            ->send();
                    })
                    ->modalHeading('Buat Absensi Massal untuk Semua Siswa')
                    ->modalDescription('Buat absensi untuk semua siswa di kelas ini sekaligus')
                    ->modalSubmitActionLabel('Buat Absensi'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Edit Absensi')
                    ->icon('heroicon-o-pencil-square')
                    ->color('primary')
                    ->modalHeading('Edit Absensi Siswa')
                    ->modalDescription('Ubah informasi absensi siswa')
                    ->modalSubmitActionLabel('Simpan Perubahan'),

                Tables\Actions\DeleteAction::make()
                    ->label('Hapus Absensi')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->modalHeading('Hapus Absensi Siswa')
                    ->modalDescription('Apakah Anda yakin ingin menghapus absensi siswa ini? Tindakan ini tidak dapat dibatalkan.')
                    ->modalSubmitActionLabel('Ya, Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
                Tables\Actions\BulkAction::make('markPresent')
                    ->label('Tandai Hadir')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->action(function (Collection $records) {
                        $records->each(function ($record) {
                            $record->update(['status' => 'hadir']);
                        });
                    })
                    ->deselectRecordsAfterCompletion(),
                Tables\Actions\BulkAction::make('markAbsent')
                    ->label('Tandai Alpha')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->action(function (Collection $records) {
                        $records->each(function ($record) {
                            $record->update(['status' => 'alpha']);
                        });
                    })
                    ->deselectRecordsAfterCompletion(),
            ])
            ->defaultSort('tanggal', 'desc');
    }
}
