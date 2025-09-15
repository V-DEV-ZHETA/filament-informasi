<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AbsensiGuruResource\Pages;
use App\Models\AbsensiGuru;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Actions;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AbsensiGuruResource extends Resource
{
    protected static ?string $model = AbsensiGuru::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Manajemen Akademik Airlangga';

    protected static ?string $navigationLabel = 'Absensi Guru';

    protected static ?string $pluralModelLabel = 'ABSENSI GURU';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()->guru) {
            $query->where('guru_id', auth()->user()->guru->id);
        }

        return $query;
    }

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function canCreate(): bool
    {
        return true;
    }

    public static function canEdit($record): bool
    {
        return true;
    }

    public static function canDelete($record): bool
    {
        return true;
    }

    public static function canDeleteAny(): bool
    {
        return true;
    }

    protected static function mutateFormDataBeforeSave(array $data): array
    {
        if (auth()->user()->guru && !isset($data['guru_id'])) {
            $data['guru_id'] = auth()->user()->guru->id;
        }

        return $data;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Absensi Guru')
                    ->description('Lengkapi informasi absensi guru')
                    ->schema([
                        Forms\Components\Select::make('guru_id')
                            ->label('Guru')
                            ->relationship('guru', 'nama')
                            ->searchable()
                            ->preload()
                            ->default(auth()->user()->guru ? auth()->user()->guru->id : null)
                            ->disabled(auth()->user()->guru ? true : false)
                            ->dehydrated(true)
                            ->required(),

                        Forms\Components\DatePicker::make('tanggal')
                            ->required()
                            ->default(now()),

                        Forms\Components\TextInput::make('jam_masuk')
                            ->label('Jam Masuk')
                            ->default(now()->format('H:i'))
                            ->required()
                            ->mask('99:99')
                            ->placeholder('HH:MM')
                            ->extraAttributes([
                                'x-data' => '{
                                    time: "' . now()->format('H:i') . '",
                                    updateTime() {
                                        const now = new Date();
                                        this.time = String(now.getHours()).padStart(2, "0") + ":" + String(now.getMinutes()).padStart(2, "0");
                                        $el.value = this.time;
                                        $wire.set("data.jam_masuk", this.time);
                                    },
                                    init() {
                                        this.updateTime();
                                        setInterval(() => this.updateTime(), 1000);
                                    }
                                }',
                                'x-model' => 'time',
                                'readonly' => true,
                                'style' => 'background-color: #f8f9fa; cursor: not-allowed;',
                            ])
                            ->helperText(''),

                        Forms\Components\TextInput::make('jam_keluar')
                            ->label('Jam Keluar')
                            ->mask('99:99')
                            ->placeholder('HH:MM')
                            ->readonly()
                            ->extraAttributes([
                                'x-data' => '{
                                    currentTime: "",
                                    init() {
                                        this.updateTime();
                                        setInterval(() => this.updateTime(), 1000);
                                    },
                                    updateTime() {
                                        const now = new Date();
                                        this.currentTime = String(now.getHours()).padStart(2, "0") + ":" + String(now.getMinutes()).padStart(2, "0") + ":" + String(now.getSeconds()).padStart(2, "0");
                                        if (!$el.value) {
                                            $el.placeholder = this.currentTime;
                                        }
                                    }
                                }',
                                'x-model' => 'currentTime',
                            ])
                            ->suffixAction(
                                Actions\Action::make('setJamKeluarSekarang')
                                    ->label('Set Sekarang')
                                    ->icon('heroicon-o-clock')
                                    ->action('$set("data.jam_keluar", new Date().toTimeString().slice(0,5))')
                            )
                            ->helperText('Klik tombol untuk mengisi jam keluar dengan waktu sekarang.'),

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

    public static function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('tanggal')
            ->columns([
                Tables\Columns\TextColumn::make('guru.nama')
                    ->label('Nama Guru')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('guru.nip')
                    ->label('NIP')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal')
                    ->date('d/m/Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jam_masuk')
                    ->label('Jam Masuk')
                    ->formatStateUsing(fn ($state) => $state ? \Carbon\Carbon::parse($state)->format('H:i') : '-')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jam_keluar')
                    ->label('Jam Keluar')
                    ->formatStateUsing(fn ($state) => $state ? \Carbon\Carbon::parse($state)->format('H:i') : '-')
                    ->sortable()
                    ->placeholder('-'),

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
            ->actions([
                Tables\Actions\Action::make('checkout')
                    ->label('Checkout')
                    ->icon('heroicon-o-arrow-right-on-rectangle')
                    ->color('success')
                    ->action(function ($record) {
                        $record->update(['jam_keluar' => now()->format('H:i')]);
                    })
                    ->visible(fn ($record) => is_null($record->jam_keluar))
                    ->successNotificationTitle('Checkout berhasil! Jam keluar telah diatur otomatis')
                    ->modalHeading('Checkout Absensi')
                    ->modalContent(function ($record) {
                        return view('filament.pages.checkout-confirmation', [
                            'record' => $record,
                            'currentTime' => now()->format('H:i:s')
                        ]);
                    })
                    ->modalActions([
                        Tables\Actions\Action::make('confirmCheckout')
                            ->label('Konfirmasi Checkout')
                            ->color('success')
                            ->action(function ($record) {
                                $record->update(['jam_keluar' => now()->format('H:i')]);
                            }),
                        Tables\Actions\Action::make('cancel')
                            ->label('Batal')
                            ->color('secondary')
                    ]),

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
                Tables\Actions\BulkAction::make('checkoutBulk')
                    ->label('Checkout Massal')
                    ->icon('heroicon-o-arrow-right-on-rectangle')
                    ->color('success')
                    ->action(function (Collection $records) {
                        $records->each(function ($record) {
                            if (is_null($record->jam_keluar)) {
                                $record->update(['jam_keluar' => now()->format('H:i')]);
                            }
                        });
                    })
                    ->deselectRecordsAfterCompletion()
            ])
            ->defaultSort('tanggal', 'desc');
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
            'index' => Pages\ListAbsensiGurus::route('/'),
            'create' => Pages\CreateAbsensiGuru::route('/create'),
            'edit' => Pages\EditAbsensiGuru::route('/{record}/edit'),
        ];
    }
}
