<?php

namespace App\Filament\Pages;

use App\Filament\Concerns\TranslatesPageLabels;
use App\Filament\Support\Translatable;
use App\Support\Edition;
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
    use HasPageShield, TranslatesPageLabels;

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
        return __('Perubahan langsung berlaku di situs setelah disimpan.');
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
                        Tab::make(__('Umum'))->icon(Heroicon::OutlinedBuildingOffice2)->schema([
                            Section::make(__('Identitas'))->schema([
                                Grid::make(['default' => 1, 'md' => 3])->schema([
                                    TextInput::make('company_name')->label(__('Nama perusahaan (legal)'))->required()->maxLength(120),
                                    TextInput::make('brand_name')->label(__('Nama merek'))->required()->maxLength(60),
                                    TextInput::make('founded_year')->label(__('Tahun berdiri'))->numeric()->minValue(1900)->maxValue((int) date('Y')),
                                ]),
                                $bilingual('tagline', 'Tagline', max: 120),
                                $bilingual('description', __('Deskripsi singkat'), true, 300),
                            ]),
                        ]),
                        Tab::make(__('Kontak & Cabang'))->icon(Heroicon::OutlinedMapPin)->schema([
                            Section::make(__('Kontak utama'))->schema([
                                Grid::make(['default' => 1, 'md' => 3])->schema([
                                    TextInput::make('email')->label(__('Email umum'))->email(),
                                    TextInput::make('lead_email')->label(__('Email notifikasi prospek'))->email()->helperText(__('Menerima setiap pengisian formulir kontak.')),
                                    TextInput::make('careers_email')->label(__('Email karier'))->email(),
                                    TextInput::make('phone')->label(__('Telepon'))->tel()->maxLength(32),
                                    TextInput::make('whatsapp')->label(__('Nomor WhatsApp'))->tel()->placeholder(Edition::pick('62812xxxx', '14045550126'))->helperText(__('Format internasional tanpa + atau spasi.'))->rule('regex:/^\d{8,16}$/'),
                                ]),
                                $bilingual('whatsapp_message', __('Pesan pembuka WhatsApp'), true, 300),
                                $bilingual('hours', __('Jam operasional'), max: 80),
                            ]),
                            Section::make(__('Cabang'))->description(__('Ditampilkan di halaman Kontak, footer, dan data terstruktur LocalBusiness.'))->schema([
                                Repeater::make('branches')
                                    ->hiddenLabel()
                                    ->reorderableWithDragAndDrop()
                                    ->collapsible()
                                    ->cloneable()
                                    ->addActionLabel(__('Tambah cabang'))
                                    ->itemLabel(fn (array $state): ?string => Translatable::pick($state['name'] ?? null) ?: __('Cabang baru'))
                                    ->schema([
                                        $bilingual('name', __('Nama cabang'), max: 80),
                                        Toggle::make('is_hq')->label(__('Kantor pusat')),
                                        Grid::make(['default' => 1, 'md' => 2])->schema([
                                            Textarea::make('address')->label(__('Alamat'))->rows(2)->required()->columnSpanFull(),
                                            TextInput::make('city')->label(__('Kota'))->required(),
                                            TextInput::make('province')->label(__('Provinsi')),
                                            TextInput::make('postal_code')->label(__('Kode pos'))->maxLength(10),
                                            TextInput::make('phone')->label(__('Telepon'))->tel(),
                                            TextInput::make('email')->label('Email')->email(),
                                            TextInput::make('maps_url')->label(__('Tautan Google Maps'))->url(),
                                            TextInput::make('lat')->label(__('Lintang (latitude)'))->numeric()->helperText(Edition::pick('Untuk peta & schema. Contoh: -6.2253', 'Used for the map and structured data. Example: 33.7362')),
                                            TextInput::make('lng')->label(__('Bujur (longitude)'))->numeric(),
                                        ]),
                                        $bilingual('hours', __('Jam buka'), max: 80),
                                    ]),
                            ]),
                        ]),
                        Tab::make(__('Sosial Media'))->icon(Heroicon::OutlinedShare)->schema([
                            Section::make()->schema([
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    TextInput::make('socials.linkedin')->label('LinkedIn')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.instagram')->label('Instagram')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.youtube')->label('YouTube')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.x')->label('X (Twitter)')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.facebook')->label('Facebook')->url()->prefixIcon(Heroicon::OutlinedLink),
                                    TextInput::make('socials.tiktok')->label('TikTok')->url()->prefixIcon(Heroicon::OutlinedLink),
                                ]),
                            ])->description(__('Kosongkan yang tidak dipakai. Tautan ditampilkan di footer dan schema Organization (sameAs).')),
                        ]),
                        Tab::make(__('SEO & Analitik'))->icon(Heroicon::OutlinedChartBar)->schema([
                            Section::make('SEO')->schema([
                                TextInput::make('seo_title_suffix')->label(__('Akhiran judul halaman'))->placeholder(' — Rangka')->helperText(__('Ditambahkan di belakang setiap judul halaman.')),
                                TextInput::make('google_site_verification')->label(__('Kode verifikasi Google Search Console'))->maxLength(120),
                                FileUpload::make('default_og_image')
                                    ->label(__('Gambar berbagi bawaan (1200×630)'))
                                    ->image()->disk('public')->directory('settings')->visibility('public')
                                    ->maxSize(4096)
                                    ->imageCropAspectRatio('1.91:1'),
                            ]),
                            Section::make(__('Analitik'))->description(__('Skrip hanya dimuat setelah pengunjung menyetujui cookie analitik.'))->schema([
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    TextInput::make('ga4_id')->label(__('ID Pengukuran GA4'))->placeholder('G-XXXXXXX')->rule('nullable')->regex('/^G-[A-Z0-9]+$/'),
                                    TextInput::make('meta_pixel_id')->label(__('ID Meta Pixel'))->placeholder('1234567890')->regex('/^\d{6,20}$/'),
                                ]),
                                Toggle::make('cookie_banner')->label(__('Tampilkan banner persetujuan cookie'))->helperText(__('Wajib aktif bila GA4/Pixel dipakai (UU PDP).')),
                            ]),
                        ]),
                        Tab::make(__('Tampilan'))->icon(Heroicon::OutlinedSparkles)->schema([
                            Section::make(__('Efek & interaksi'))->schema([
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    Toggle::make('appearance.preloader')->label(__('Preloader saat kunjungan pertama')),
                                    Toggle::make('appearance.smooth_scroll')->label(__('Gulir halus (Lenis)')),
                                    Toggle::make('appearance.custom_cursor')->label(__('Kursor kustom (desktop)')),
                                    Toggle::make('appearance.whatsapp_button')->label(__('Tombol WhatsApp melayang')),
                                ]),
                            ]),
                            Section::make(__('Media hero beranda'))->description(__('Opsional. Tanpa video, hero menampilkan komposisi generatif merek.'))->schema([
                                Grid::make(['default' => 1, 'md' => 2])->schema([
                                    FileUpload::make('appearance.hero_video')
                                        ->label(__('Video latar (MP4, maks. 8 MB)'))
                                        ->disk('public')->directory('settings')->visibility('public')
                                        ->acceptedFileTypes(['video/mp4', 'video/webm'])->maxSize(8192),
                                    FileUpload::make('appearance.hero_poster')
                                        ->label(__('Gambar poster video'))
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
                        Action::make('save')->label(__('Simpan pengaturan'))->submit('save')->keyBindings(['mod+s'])->icon(Heroicon::OutlinedCheck),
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
            ->title(__('Pengaturan disimpan'))
            ->body(__('Situs sudah memakai pengaturan terbaru.'))
            ->success()
            ->send();
    }
}
