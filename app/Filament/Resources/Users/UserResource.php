<?php

namespace App\Filament\Resources\Users;

use App\Filament\Concerns\TranslatesLabels;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;
use UnitEnum;

class UserResource extends Resource
{
    use TranslatesLabels;

    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Users;

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?string $navigationLabel = 'Pengguna';

    protected static ?string $modelLabel = 'pengguna';

    protected static ?string $pluralModelLabel = 'pengguna';

    protected static ?string $slug = 'pengguna';

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'name';

    public const ROLE_LABELS = [
        User::ROLE_SUPER_ADMIN => 'Super admin',
        User::ROLE_EDITOR => 'Editor',
        User::ROLE_SALES => 'Sales',
    ];

    public static function roleLabel(string $name): string
    {
        return isset(self::ROLE_LABELS[$name]) ? __(self::ROLE_LABELS[$name]) : str($name)->headline()->toString();
    }

    public static function roleColor(string $name): string
    {
        return match ($name) {
            User::ROLE_SUPER_ADMIN => 'danger',
            User::ROLE_EDITOR => 'primary',
            User::ROLE_SALES => 'warning',
            default => 'gray',
        };
    }

    /** Avatar inisial sebagai data URI (tanpa layanan pihak ketiga). */
    public static function initialsAvatar(string $name): string
    {
        $initials = e(collect(explode(' ', $name))->filter()->take(2)->map(fn (string $p): string => mb_strtoupper(mb_substr($p, 0, 1)))->implode(''));
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><rect width="64" height="64" fill="#121c38"/><text x="50%" y="54%" text-anchor="middle" dominant-baseline="middle" font-family="Arial Narrow,Arial,sans-serif" font-weight="700" font-size="26" fill="#f3f4f6">'.$initials.'</text></svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    public static function isSelf(?Model $record): bool
    {
        return $record !== null && $record->getKey() === auth()->id();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(['default' => 1, 'lg' => 3])
            ->components([
                Group::make([
                    Section::make(__('Profil'))
                        ->icon(Heroicon::OutlinedIdentification)
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextInput::make('name')->label(__('Nama lengkap'))->required()->maxLength(120),
                            TextInput::make('email')->label('Email')->email()->required()->maxLength(190)->unique(ignoreRecord: true),
                            TextInput::make('phone')->label(__('Telepon / WhatsApp'))->tel()->maxLength(32),
                        ]),
                    Section::make(__('Kata sandi'))
                        ->icon(Heroicon::OutlinedKey)
                        ->description(fn (string $operation): string => $operation === 'create'
                            ? __('Minimal 8 karakter. Minta pengguna menggantinya setelah login pertama.')
                            : __('Kosongkan bila tidak ingin mengganti kata sandi.'))
                        ->columns(['default' => 1, 'md' => 2])
                        ->schema([
                            TextInput::make('password')
                                ->label(__('Kata sandi'))
                                ->password()
                                ->revealable()
                                ->minLength(8)
                                ->maxLength(190)
                                ->required(fn (string $operation): bool => $operation === 'create')
                                ->dehydrated(fn (?string $state): bool => filled($state))
                                ->live(onBlur: true),
                            TextInput::make('password_confirmation')
                                ->label(__('Ulangi kata sandi'))
                                ->password()
                                ->revealable()
                                ->same('password')
                                ->required(fn (Get $get): bool => filled($get('password')))
                                ->dehydrated(false),
                        ]),
                ])->columnSpan(['lg' => 2]),
                Group::make([
                    Section::make(__('Akses'))
                        ->icon(Heroicon::OutlinedShieldCheck)
                        ->schema([
                            FileUpload::make('avatar_path')
                                ->label(__('Foto profil'))
                                ->avatar()
                                ->image()
                                ->imageEditor()
                                ->disk('public')
                                ->directory('avatars')
                                ->visibility('public')
                                ->maxSize(2048),
                            Select::make('roles')
                                ->label(__('Peran'))
                                ->relationship('roles', 'name')
                                ->getOptionLabelFromRecordUsing(fn (Role $record): string => self::roleLabel($record->name))
                                ->multiple()
                                ->preload()
                                ->required()
                                ->helperText(__('Super admin: semua akses. Editor: konten. Sales: hanya lead & CRM.')),
                            Toggle::make('is_active')
                                ->label(__('Akun aktif'))
                                ->helperText(__('Akun nonaktif tidak bisa masuk ke panel.'))
                                ->default(true)
                                ->disabled(fn (?Model $record): bool => self::isSelf($record)),
                        ]),
                ])->columnSpan(['lg' => 1]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->checkIfRecordIsSelectableUsing(fn (User $record): bool => ! self::isSelf($record))
            ->columns([
                ImageColumn::make('avatar')
                    ->label('')
                    ->state(fn (User $record): string => $record->getFilamentAvatarUrl() ?? self::initialsAvatar($record->name))
                    ->circular()
                    ->imageSize(36),
                TextColumn::make('name')
                    ->label(__('Nama'))
                    ->description(fn (User $record): string => $record->email)
                    ->weight('medium')
                    ->searchable(['name', 'email'])
                    ->sortable(),
                TextColumn::make('roles.name')
                    ->label(__('Peran'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => self::roleLabel($state))
                    ->color(fn (string $state): string => self::roleColor($state)),
                ToggleColumn::make('is_active')
                    ->label(__('Aktif'))
                    ->disabled(fn (User $record): bool => self::isSelf($record)),
                IconColumn::make('mfa')
                    ->label('MFA')
                    ->state(fn (User $record): bool => filled($record->app_authentication_secret))
                    ->boolean()
                    ->trueIcon(Heroicon::OutlinedShieldCheck)
                    ->falseIcon(Heroicon::OutlinedShieldExclamation)
                    ->falseColor('gray')
                    ->tooltip(fn (User $record): string => filled($record->app_authentication_secret) ? __('Autentikasi dua langkah aktif') : __('Belum mengaktifkan autentikasi dua langkah'))
                    ->alignCenter(),
                TextColumn::make('last_login_at')
                    ->label(__('Login terakhir'))
                    ->since()
                    ->placeholder(__('Belum pernah'))
                    ->sortable(),
                TextColumn::make('created_at')->label(__('Dibuat'))->date(__('d M Y'))->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('roles')
                    ->label(__('Peran'))
                    ->relationship('roles', 'name')
                    ->getOptionLabelFromRecordUsing(fn (Role $record): string => self::roleLabel($record->name)),
                TernaryFilter::make('is_active')->label(__('Status akun'))->trueLabel(__('Aktif'))->falseLabel(__('Nonaktif')),
            ])
            ->recordActions([
                self::resetMfaAction(),
                EditAction::make()->label(__('Ubah')),
                DeleteAction::make()
                    ->label(__('Hapus'))
                    ->hidden(fn (User $record): bool => self::isSelf($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading(__('Belum ada pengguna'));
    }

    public static function resetMfaAction(): Action
    {
        return Action::make('resetMfa')
            ->label(__('Reset MFA'))
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('warning')
            ->requiresConfirmation()
            ->modalHeading(__('Reset autentikasi dua langkah?'))
            ->modalDescription(__('Pengguna dapat login hanya dengan kata sandi dan perlu mengaktifkan ulang MFA dari halaman profil.'))
            ->modalSubmitActionLabel(__('Ya, reset'))
            ->visible(fn (User $record): bool => filled($record->app_authentication_secret)
                && ! self::isSelf($record)
                && (auth()->user()?->isSuperAdmin() ?? false))
            ->action(function (User $record): void {
                $record->forceFill([
                    'app_authentication_secret' => null,
                    'app_authentication_recovery_codes' => null,
                ])->save();

                Notification::make()->title(__('MFA direset'))->body(__(':nama perlu mengaktifkan ulang MFA.', ['nama' => $record->name]))->success()->send();
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'email'];
    }
}
