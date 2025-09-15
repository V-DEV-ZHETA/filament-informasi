<?php

namespace App\Filament\Pages;

use App\Models\Profile;
use BezhanSalleh\FilamentShield\FilamentShield;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class Account extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-user';
    
    protected static ?string $navigationLabel = 'Detail Akun';

    protected static string $view = 'filament.pages.profile';

    public ?array $data = [];

    public function mount(): void
    {
        $user = Auth::user();
        $profile = Profile::where('user_id', $user->id)->first();

        $this->data = [
            'name' => $user->name,
            'email' => $user->email,
            'roles' => $user->roles->pluck('id')->toArray(),
            'phone' => $profile?->phone ?? '',
            'address' => $profile?->address ?? '',
            'photo' => $user->photo ?? '',
        ];
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('User Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->disabled(),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->disabled(),
                        FileUpload::make('photo')
                            ->image()
                            ->directory('user-photos')
                            ->nullable(),
                        Select::make('roles')
                            ->label('Roles')
                            ->multiple()
                            ->options(Role::all()->pluck('name', 'id'))
                            ->disabled()
                            ->dehydrated(false),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            \Filament\Actions\Action::make('save')
                ->label('Save Changes')
                ->action('save'),
        ];
    }

    public function save(): void
    {
        $user = Auth::user();
        $profile = Profile::firstOrCreate(['user_id' => $user->id]);

        $user->update([
            'photo' => $this->data['photo'],
        ]);

        $profile->update([
            'phone' => $this->data['phone'],
            'address' => $this->data['address'],
        ]);

        $this->notify('success', 'Profile updated successfully.');
    }
}
