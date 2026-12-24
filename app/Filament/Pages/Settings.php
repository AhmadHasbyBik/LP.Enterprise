<?php

namespace App\Filament\Pages;

use App\Filament\Support\Translatable;
use App\Support\Settings as SiteSettings;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Pengaturan situs bertab: Umum, Kontak & Cabang, Sosial Media, SEO & Analitik, Tampilan.
 */
class Settings extends Page
{
    use HasPageShield;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::Cog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pengaturan situs';

    protected static ?string $title = 'Pengaturan situs';

    protected static ?string $slug = 'pengaturan';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public function mount(): void
    {
        $values = SiteSettings::all();

        foreach (['tagline', 'description', 'whatsapp_message', 'hours'] as $key) {
            $values[$key] = Translatable::split($values[$key] ?? null);
        }

        $values['branches'] = collect($values['branches'] ?? [])->map(function (array $b): array {
            $b['name'] = Translatable::split($b['name'] ?? null);
            $b['hours'] = Translatable::split($b['hours'] ?? null);

            return $b;
        })->all();

        $this->form->fill($values);
    }

    public function getSubheading(): ?string
    {
        return 'Perubahan langsung berlaku di situs setelah disimpan.';
    }

    public function form(Schema $schema): Schema
    {
        $bilingual = fn (string $key, string $label, bool $textarea = false, ?int $max = 255): Grid => Grid::make(['default' => 1, 'md' => 2])->schema(
            collect(Translatable::locales())->map(fn (string $name, string $locale) => $textarea
                ? Textarea::make("{$key}.{$locale}")->label("{$label} ({$name})")->rows(3)->maxLength($max)
                : TextInput::make("{$key}.{$locale}")->label("{$label} ({$name})")->maxLength($max))->values()->all(),
        );

        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('settings')
                    ->persistTabInQueryString('tab')
                    ->tabs([
                        Tab::make('Umum')->icon(Heroicon::OutlinedBuildingOffice2)->schema([
                            Section::make('Identitas')->schema([
                                Grid::make(['default' => 1, 'md' => 3])->schema([
                                    TextInput::make('company_name')->label('Nama perusahaan (legal)')->required()->maxLength(120),
                                    TextInput::make('brand_name')->label('Nama merek')->required()->maxLength(60),
                                    TextInput::make('founded_year')->label('Tahun berdiri')->numeric()->minValue(1900)->maxValue((int) date('Y')),
                                ]),
                                $bilingual('tagline', 'Tagline', max: 120),
                                $bilingual('description', 'Deskripsi singkat', true, 300),
                            ]),
                        ]),
                        Tab::make('Kontak & Cabang')->icon(Heroicon::OutlinedMapPin)->schema([
                            Section::make('Kontak utama')->schema([
                                Grid::make(['default' => 1, 'md' => 3])->schema([
                                    TextInput::make('email')->label('Email umum')->email(),
                                    TextInput::make('lead_email')->label('Email notifikasi prospek')->email()->helperText('Menerima setiap pengisian formulir kontak.'),
                                    TextInput::make('careers_email')->label('Email karier')->email(),
                                    TextInput::make('phone')->label('Telepon')->tel()->maxLength(32),
                                    TextInput::make('whatsapp')->label('Nomor WhatsApp')->tel()->placeholder('62812xxxx')->helperText('Format internasional tanpa + atau spasi.')->rule('regex:/^\d{8,16}$/'),
                                ]),
                                $bilingual('whatsapp_message', 'Pesan pembuka WhatsApp', true, 300),
                                $bilingual('hours', 'Jam operasional', max: 80),
                            ]),
                            Section::make('Cabang')->description('Ditampilkan di halaman Kontak, footer, dan data terstruktur LocalBusiness.')->schema([
                                Repeater::make('branches')
                                    ->hiddenLabel()
                                    ->reorderableWithDragAndDrop()
                                    ->collapsible()
                                    ->cloneable()
                                    ->addActionLabel('Tambah cabang')
                                    ->itemLabel(fn (array $state): ?string => ($state['name']['id'] ?? null) ?: 'Cabang baru')
                                    ->schema([
                                        $bilingual('name', 'Nama cabang', max: 80),
                                        Toggle::make('is_hq')->label('Kantor pusat'),
                                        Grid::make(['default' => 1, 'md' => 2])->schema([
                                            Textarea::make('address')->label('Alamat')->rows(2)->required()->columnSpanFull(),
                                            TextInput::make('city')->label('Kota')->required(),
                                            TextInput::make('province')->label('Provinsi'),
                                            TextInput::make('postal_code')->label('Kode pos')->maxLength(10),
                                            TextInput::make('phone')->label('Telepon')->tel(),
                                            TextInput::make('email')->label('Email')->email(),
                                            TextInput::make('maps_url')->label('Tautan Google Maps')->url(),
                                            TextInput::make('lat')->label('Lintang (latitude)')->numeric()->helperText('Untuk peta & schema. Contoh: -6.2253'),
                                            TextInput::make('lng')->label('Bujur (longitude)')->numeric(),
                                        ]),
                                        $bilingual('hours', 'Jam buka', max: 80),
                                    ]),
                            ]),
                        ]),
                        Tab::make('Sosial Media')->icon(Heroicon::OutlinedShare)->schema([
                            Section::make()->schema([
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    TextInput::make('socials.linkedin')->label('LinkedIn')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.instagram')->label('Instagram')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.youtube')->label('YouTube')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.x')->label('X (Twitter)')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.facebook')->label('Facebook')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.tiktok')->label('TikTok')->url()->prefixIcon(Heroicon::OutlinedLink),
                                ]),
                            ])->description('Kosongkan yang tidak dipakai. Tautan ditampilkan di footer dan schema Organization (sameAs).'),
                        ]),
                        Tab::make('SEO & Analitik')->icon(Heroicon::OutlinedChartBar)->schema([
                            Section::make('SEO')->schema([
                                TextInput::make('seo_title_suffix')->label('Akhiran judul halaman')->placeholder(' — Rangka')->helperText('Ditambahkan di belakang setiap judul halaman.'),
                                TextInput::make('google_site_verification')->label('Kode verifikasi Google Search Console')->maxLength(120),
                                FileUpload::make('default_og_image')
                                    ->label('Gambar berbagi bawaan (1200×630)')
                                    ->image()->disk('public')->directory('settings')->visibility('public')
                                    ->maxSize(4096)
                                    ->imageCropAspectRatio('1.91:1'),
                            ]),
                            Section::make('Analitik')->description('Skrip hanya dimuat setelah pengunjung menyetujui cookie analitik.')->schema([
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    TextInput::make('ga4_id')->label('ID Pengukuran GA4')->placeholder('G-XXXXXXX')->rule('nullable')->regex('/^G-[A-Z0-9]+$/'),
                                    TextInput::make('meta_pixel_id')->label('ID Meta Pixel')->placeholder('1234567890')->regex('/^\d{6,20}$/'),
                                ]),
                                Toggle::make('cookie_banner')->label('Tampilkan banner persetujuan cookie')->helperText('Wajib aktif bila GA4/Pixel dipakai (UU PDP).'),
                            ]),
                        ]),
                        Tab::make('Tampilan')->icon(Heroicon::OutlinedSparkles)->schema([
                            Section::make('Efek & interaksi')->schema([
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    Toggle::make('appearance.preloader')->label('Preloader saat kunjungan pertama'),
                                    Toggle::make('appearance.smooth_scroll')->label('Gulir halus (Lenis)'),
                                    Toggle::make('appearance.custom_cursor')->label('Kursor kustom (desktop)'),
                                    Toggle::make('appearance.whatsapp_button')->label('Tombol WhatsApp melayang'),
                                ]),
                            ]),
                            Section::make('Media hero beranda')->description('Opsional. Tanpa video, hero menampilkan komposisi generatif merek.')->schema([
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    FileUpload::make('appearance.hero_video')
                                        ->label('Video latar (MP4, maks. 8 MB)')
                                        ->disk('public')->directory('settings')->visibility('public')
                                        ->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(8192),
                                    FileUpload::make('appearance.hero_poster')
                                        ->label('Gambar poster video')
                                        ->image()->disk('public')->directory('settings')->visibility('public')->maxSize(4096),
                                ]),
                            ]),
                        ]),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Simpan pengaturan')->submit('save')->keyBindings(['mod+s'])->icon(Heroicon::OutlinedCheck),
                    ])->sticky()->key('form-actions'),
                ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $data['branches'] = array_values($data['branches'] ?? []);
        $data['appearance'] = array_replace(SiteSettings::defaults()['appearance'], $data['appearance'] ?? []);

        SiteSettings::set($data);

        Notification::make()
            ->title('Pengaturan disimpan')
            ->body('Situs sudah memakai pengaturan terbaru.')
            ->success()
            ->send();
    }
}
