<?php

namespace App\Filament\Pages;

use App\Models\WebsiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;

class ManageWebsiteSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\UnitEnum|null $navigationGroup = 'Tampilan Website';

    protected static ?string $navigationLabel = 'Pengaturan Website';

    protected static ?string $title = 'Pengaturan Global Website';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?int $navigationSort = 10;

    protected string $view = 'filament.pages.manage-website-settings';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return Gate::allows('viewAny', WebsiteSetting::class);
    }

    public function mount(): void
    {
        $settings = WebsiteSetting::all()->pluck('value', 'key')->toArray();
        $this->form->fill($settings);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('Pengaturan')
                    ->tabs([
                        Tab::make('Identitas & Brand')
                            ->icon(Heroicon::OutlinedBuildingLibrary)
                            ->schema([
                                TextInput::make('org_name')
                                    ->label('Nama Organisasi / Yayasan')
                                    ->required(),
                                TextInput::make('org_tagline')
                                    ->label('Tagline / Semboyan'),
                                Textarea::make('org_vision')
                                    ->label('Visi')
                                    ->rows(3),
                                Textarea::make('org_mission')
                                    ->label('Misi')
                                    ->rows(4),
                                TextInput::make('brand_color_primary')
                                    ->label('Warna Primer Brand (Hex)')
                                    ->default('#0e8ce4'),
                                TextInput::make('brand_color_accent')
                                    ->label('Warna Aksen Brand (Hex)')
                                    ->default('#d97706'),
                            ]),

                        Tab::make('Kontak & Operasional')
                            ->icon(Heroicon::OutlinedPhone)
                            ->schema([
                                Textarea::make('contact_address')
                                    ->label('Alamat Kantor Pusat / Yayasan')
                                    ->rows(2),
                                TextInput::make('contact_phone')
                                    ->label('Telepon Resmi'),
                                TextInput::make('contact_whatsapp')
                                    ->label('WhatsApp Call Center'),
                                TextInput::make('contact_email')
                                    ->label('Email Resmi')
                                    ->email(),
                                TextInput::make('contact_operational_hours')
                                    ->label('Jam Operasional Layanan'),
                            ]),

                        Tab::make('Media Sosial')
                            ->icon(Heroicon::OutlinedGlobeAlt)
                            ->schema([
                                TextInput::make('social_facebook')
                                    ->label('Facebook URL')
                                    ->url(),
                                TextInput::make('social_instagram')
                                    ->label('Instagram URL')
                                    ->url(),
                                TextInput::make('social_youtube')
                                    ->label('YouTube URL')
                                    ->url(),
                                TextInput::make('social_tiktok')
                                    ->label('TikTok URL')
                                    ->url(),
                            ]),

                        Tab::make('SEO & Metadata')
                            ->icon(Heroicon::OutlinedMagnifyingGlass)
                            ->schema([
                                TextInput::make('default_meta_title')
                                    ->label('Default Meta Title'),
                                Textarea::make('default_meta_description')
                                    ->label('Default Meta Description')
                                    ->rows(3),
                                TextInput::make('default_robots')
                                    ->label('Robots Policy')
                                    ->default('index, follow'),
                            ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();

        foreach ($state as $key => $value) {
            WebsiteSetting::set($key, (string) $value);
        }

        Notification::make()
            ->title('Pengaturan website berhasil diperbarui')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->submit('save'),
        ];
    }
}
