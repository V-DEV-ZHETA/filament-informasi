<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NilaiResource\Pages;
use App\Filament\Resources\NilaiResource\RelationManagers;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Mapel;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\BadgeColumn;

class NilaiResource extends Resource
{
    protected static ?string $model = Nilai::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?string $navigationLabel = 'Raport Nilai Siswa';

    protected static ?string $navigationGroup = 'Manajemen Akademik Airlangga';
    
    public static ?string $label = 'LAPORAN NILAI SISWA ';

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()->guru) {
            $query->whereHas('mapel', function ($q) {
                $q->where('guru_id', auth()->user()->guru->id);
            });
        }

        if (auth()->user()->siswa) {
            $query->where('siswa_id', auth()->user()->siswa->id);
        }

        return $query;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('siswa_id')
                    ->label('Siswa')
                    ->options(Siswa::all()->pluck('nama', 'id'))
                    ->default(auth()->user()->siswa ? auth()->user()->siswa->id : null)
                    ->disabled(auth()->user()->siswa ? true : false)
                    ->dehydrated(auth()->user()->siswa ? false : true)
                    ->required(),
                Forms\Components\Select::make('mapel_id')
                    ->label('Mapel')
                    ->options(function () {
                        if (auth()->user()->guru) {
                            return Mapel::where('guru_id', auth()->user()->guru->id)->pluck('nama_mapel', 'id');
                        }
                        return Mapel::all()->pluck('nama_mapel', 'id');
                    })
                    ->required(),
                Forms\Components\TextInput::make('nilai')
                    ->label('Nilai')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->required(),
                Forms\Components\TextInput::make('nilai_harian')
                    ->label('Nilai Harian')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),
                Forms\Components\TextInput::make('nilai_uts')
                    ->label('Nilai UTS')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),
                Forms\Components\TextInput::make('nilai_uas')
                    ->label('Nilai UAS')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100),
                Forms\Components\TextInput::make('nilai_akhir')
                    ->label('Nilai Akhir')
                    ->numeric()
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Dihitung otomatis'),
                Forms\Components\Select::make('grade')
                    ->label('Grade')
                    ->options([
                        'A' => 'A',
                        'B' => 'B',
                        'C' => 'C',
                        'D' => 'D',
                        'E' => 'E',
                    ])
                    ->disabled()
                    ->dehydrated(false)
                    ->placeholder('Dihitung otomatis'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Siswa'),
                Tables\Columns\TextColumn::make('mapel.nama_mapel')
                    ->label('Mapel'),
                Tables\Columns\TextColumn::make('nilai_harian')
                    ->label('Nilai Harian'),
                Tables\Columns\TextColumn::make('nilai_uts')
                    ->label('Nilai UTS'),
                Tables\Columns\TextColumn::make('nilai_uas')
                    ->label('Nilai UAS'),
                Tables\Columns\TextColumn::make('nilai_akhir')
                    ->label('Nilai Akhir'),
                BadgeColumn::make('grade')
                    ->label('Grade')
                    ->colors([
                        'success' => 'A',
                        'warning' => 'B',
                        'secondary' => 'C',
                        'danger' => fn ($state): bool => in_array($state, ['D', 'E']),
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListNilais::route('/'),
        ];
    }
}
