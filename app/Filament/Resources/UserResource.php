<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Siswa;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Spatie\Permission\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Data Pengguna';

    protected static ?string $navigationGroup = 'Manajemen Pengguna Airlangga';

    protected static ?string $pluralModelLabel = 'DATA PENGGUNA';

    protected static ?string $navigationBadgeTooltip = 'Total Pengguna';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->required(fn ($livewire) => $livewire instanceof Pages\CreateUser)
                    ->maxLength(255)
                    ->dehydrateStateUsing(fn ($state) => $state ? bcrypt($state) : null)
                    ->dehydrated(fn ($state) => filled($state)),
                Forms\Components\Select::make('roles')
                    ->multiple()
                    ->options([
                        'guru' => 'Guru',
                        'siswa' => 'Siswa',
                    ])
                    ->required()
                    ->reactive()
                    ->afterStateUpdated(fn ($state, $set) => $set('role_names', $state ?? [])),
                Forms\Components\Hidden::make('role_names'),
                Forms\Components\Section::make('Guru Information')
                    ->visible(fn ($get) => in_array('guru', $get('role_names') ?? []))
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->statePath('guru.nama')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('nip')
                            ->statePath('guru.nip')
                            ->label('NIP')
                            ->required()
                            ->unique(table: 'gurus', column: 'nip', ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\Select::make('jenis_kelamin')
                            ->statePath('guru.jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('tempat_lahir')
                            ->statePath('guru.tempat_lahir')
                            ->label('Tempat Lahir')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('tanggal_lahir')
                            ->statePath('guru.tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->required(),
                        Forms\Components\TextInput::make('agama')
                            ->statePath('guru.agama')
                            ->label('Agama')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('no_telepon')
                            ->statePath('guru.no_telepon')
                            ->label('No Telepon')
                            ->required()
                            ->maxLength(20),
                        Forms\Components\TextInput::make('email')
                            ->statePath('guru.email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(table: 'gurus', column: 'email', ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\Textarea::make('alamat')
                            ->statePath('guru.alamat')
                            ->label('Alamat')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->statePath('guru.status')
                            ->label('Status')
                            ->options([
                                'aktif' => 'Aktif',
                                'tidak_aktif' => 'Tidak Aktif',
                            ])
                            ->required(),
                        Forms\Components\FileUpload::make('foto')
                            ->statePath('guru.foto')
                            ->label('Foto')
                            ->image()
                            ->directory('guru-fotos')
                            ->nullable(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Siswa Information')
                    ->visible(fn ($get) => in_array('siswa', $get('role_names') ?? []))
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->statePath('siswa.nama')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('nisn')
                            ->statePath('siswa.nisn')
                            ->label('NISN')
                            ->required()
                            ->unique(table: 'siswas', column: 'nisn', ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\Select::make('jenis_kelamin')
                            ->statePath('siswa.jenis_kelamin')
                            ->label('Jenis Kelamin')
                            ->options([
                                'L' => 'Laki-laki',
                                'P' => 'Perempuan',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('tempat_lahir')
                            ->statePath('siswa.tempat_lahir')
                            ->label('Tempat Lahir')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('tanggal_lahir')
                            ->statePath('siswa.tanggal_lahir')
                            ->label('Tanggal Lahir')
                            ->required(),
                        Forms\Components\TextInput::make('agama')
                            ->statePath('siswa.agama')
                            ->label('Agama')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('no_telepon')
                            ->statePath('siswa.no_telepon')
                            ->label('No Telepon')
                            ->required()
                            ->maxLength(20),
                        Forms\Components\TextInput::make('email')
                            ->statePath('siswa.email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->unique(table: 'siswas', column: 'email', ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\Select::make('kelas_id')
                            ->statePath('siswa.kelas_id')
                            ->label('Kelas')
                            ->options(Kelas::all()->pluck('nama_kelas', 'id'))
                            ->required(),
                        Forms\Components\Textarea::make('alamat')
                            ->statePath('siswa.alamat')
                            ->label('Alamat')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->statePath('siswa.status')
                            ->label('Status')
                            ->options([
                                'aktif' => 'Aktif',
                                'tidak_aktif' => 'Tidak Aktif',
                            ])
                            ->required(),
                        Forms\Components\FileUpload::make('foto')
                            ->statePath('siswa.foto')
                            ->label('Foto')
                            ->image()
                            ->directory('siswa-fotos')
                            ->nullable(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('email')->sortable()->searchable(),
                Tables\Columns\ImageColumn::make('photo'),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
