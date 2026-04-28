<?php

namespace App\Filament\Pages;

use App\Enums\SocialMedia;
use App\Models\Settings;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Infolists\Concerns\InteractsWithInfolists;
use Filament\Infolists\Contracts\HasInfolists;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\HtmlString;
use JetBrains\PhpStorm\NoReturn;

class CustomSettings extends Page implements HasForms, HasInfolists
{
    use InteractsWithForms, InteractsWithInfolists;

    protected string $view = 'filament.pages.custom-settings';

    protected static string|null|\BackedEnum $navigationIcon = Heroicon::Cog6Tooth;

    protected static string|null|\UnitEnum $navigationGroup = 'Settings';

    protected static ?string $title = 'Site Settings';

    public ?Model $record = null;
    public ?array $data = [];

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::SixExtraLarge;
    }

    public function mount(): void
    {
        $this->data = Settings::all()->pluck('value', 'key')->toArray();
        $this->schema->fill($this->data);
    }

    #[NoReturn]
    public function save(): void
    {
        $state = $this->schema->getState();

        foreach ($state as $key => $value) {
            Settings::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
        Cache::forget('siteSettings');
        Notification::make()
            ->title('Settings saved')
            ->body('All site settings have been updated successfully.')
            ->success()
            ->send();
    }

    public function getActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->action('save')
                ->color('success')
                ->icon(Heroicon::CheckCircle)
                ->keyBindings(['mod+s']),
        ];
    }

    public static function schema(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make()
                    ->tabs([

                        // ── Tab 1: Site Information ───────────────────────────────
                        Tab::make('site_information')
                            ->label('Site Information')
                            ->icon(Heroicon::BuildingOffice2)
                            ->schema([

                                Section::make('Branding')
                                    ->description('Upload your logo and favicon. These appear across the entire site.')
                                    ->icon(Heroicon::Photo)
                                    ->aside()
                                    ->schema([
                                        FileUpload::make('logo')
                                            ->label('Site Logo')
                                            ->image()
                                            ->imageEditor()
                                            ->disk('public')
                                            ->directory('site-assets')
                                            ->helperText('Recommended: SVG or PNG with transparent background.')
                                            ->required(),

                                        FileUpload::make('favicon')
                                            ->label('Favicon')
                                            ->image()
                                            ->disk('public')
                                            ->directory('site-assets')
                                            ->helperText('ICO or 32×32 PNG. Shown in browser tabs.')
                                            ->required(),
                                    ]),

                                Section::make('Identity')
                                    ->description('The core title and tagline shown across your site and SEO metadata.')
                                    ->icon(Heroicon::Identification)
                                    ->aside()
                                    ->schema([
                                        TextInput::make('site_title')
                                            ->label('Site Title')
                                            ->placeholder('e.g. JPAE Legal Group')
                                            ->required()
                                            ->maxLength(80)
                                            ->helperText('Appears in browser tabs and search results.'),

                                        TextInput::make('site_Slogan')
                                            ->label('Tagline / Slogan')
                                            ->placeholder('e.g. Trusted Legal Experts in the UAE')
                                            ->required()
                                            ->maxLength(160)
                                            ->helperText('Short phrase that captures your brand.'),
                                    ]),

                                Section::make('Hero Section')
                                    ->description('Content displayed in the full-width hero banner on your homepage.')
                                    ->icon(Heroicon::Megaphone)
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('hero_title')
                                            ->label('Headline')
                                            ->placeholder('e.g. Expert Legal Advice You Can Trust')
                                            ->required()
                                            ->columnSpanFull(),

                                        TextInput::make('hero_subtitle')
                                            ->label('Subtitle')
                                            ->placeholder('e.g. Serving clients across the UAE since 2005')
                                            ->required()
                                            ->columnSpanFull(),

                                        TextInput::make('hero_description')
                                            ->label('Description')
                                            ->placeholder('A brief supporting paragraph…')
                                            ->required()
                                            ->columnSpanFull(),

                                        TextInput::make('hero_button_text')
                                            ->label('Primary Button Label')
                                            ->placeholder('e.g. Book a Consultation')
                                            ->required(),

                                        TextInput::make('hero_button_url')
                                            ->label('Primary Button URL')
                                            ->placeholder('https://…')
                                            ->required()
                                            ->url()
                                            ->prefixIcon(Heroicon::Link),

                                        TextInput::make('hero_secondary_button_text')
                                            ->label('Secondary Button Label')
                                            ->placeholder('e.g. Learn More')
                                            ->required(),

                                        TextInput::make('hero_secondary_button_url')
                                            ->label('Secondary Button URL')
                                            ->placeholder('https://…')
                                            ->required()
                                            ->url()
                                            ->prefixIcon(Heroicon::Link),
                                    ]),

                                Section::make('Footer')
                                    ->description('Text shown at the bottom of every page.')
                                    ->icon(Heroicon::Bars3BottomLeft)
                                    ->aside()
                                    ->schema([
                                        TextInput::make('footer_text')
                                            ->label('Footer Message')
                                            ->placeholder('e.g. Your trusted legal partner.')
                                            ->required(),

                                        TextInput::make('footer_copyright')
                                            ->label('Copyright Line')
                                            ->placeholder('e.g. © 2025 JPAE Emirates. All rights reserved.')
                                            ->required()
                                            ->prefixIcon(Heroicon::ShieldCheck),
                                    ]),
                            ]),

                        // ── Tab 2: Social Media ───────────────────────────────────
                        Tab::make('Social Media')
                            ->icon(Heroicon::Share ?? Heroicon::Link)
                            ->schema([
                                Section::make('Social Profiles')
                                    ->description('Add links to your social media accounts. These appear in your site header and footer.')
                                    ->icon(Heroicon::GlobeAlt)
                                    ->schema([
                                        Repeater::make('social_links')
                                            ->table([
                                                Repeater\TableColumn::make('platform'),
                                                Repeater\TableColumn::make('url'),
                                            ])
                                            ->compact()
                                            ->addActionLabel('Add Social Account')
                                            ->schema([
                                                Select::make('name')
                                                    ->label('Platform')
                                                    ->required()
                                                    ->options(SocialMedia::class)
                                                    ->columnSpan(2)
                                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),

                                                TextInput::make('url')
                                                    ->label('Profile URL')
                                                    ->required()
                                                    ->url()
                                                    ->placeholder('https://…')
                                                    ->prefixIcon(Heroicon::Link)
                                                    ->columnSpan(4),
                                            ])
                                            ->columns(6)
                                            ->reorderable()
                                            ->reorderableWithDragAndDrop(),
                                    ]),
                            ]),

                        // ── Tab 3: Contact Information ────────────────────────────
                        Tab::make('Contact')
                            ->icon(Heroicon::Phone)
                            ->schema([
                                Section::make('Contact Details')
                                    ->description('Your office contact information displayed on the Contact page and site footer.')
                                    ->icon(Heroicon::MapPin)
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('phone_number')
                                            ->label('Phone Number')
                                            ->tel()
                                            ->required()
                                            ->placeholder('+971 4 000 0000')
                                            ->prefixIcon(Heroicon::Phone),

                                        TextInput::make('email')
                                            ->label('Email Address')
                                            ->email()
                                            ->required()
                                            ->placeholder('info@jpaemirates.com')
                                            ->prefixIcon(Heroicon::Envelope),

                                        TextInput::make('address')
                                            ->label('Office Address')
                                            ->required()
                                            ->placeholder('Office 101, Dubai, UAE')
                                            ->prefixIcon(Heroicon::BuildingOffice)
                                            ->columnSpanFull(),

                                        TextInput::make('working_time')
                                            ->label('Working Hours')
                                            ->required()
                                            ->placeholder('Sun – Thu, 9:00 AM – 6:00 PM')
                                            ->prefixIcon(Heroicon::Clock)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        // ── Tab 4: Trips Section ──────────────────────────────────
                        Tab::make('Trips')
                            ->icon(Heroicon::MapPin)
                            ->schema([
                                Section::make('Trips Section')
                                    ->description('Configure the trips showcase displayed on your homepage.')
                                    ->icon(Heroicon::Map)
                                    ->aside()
                                    ->schema([
                                        TextInput::make('trip_section_title')
                                            ->label('Section Title')
                                            ->placeholder('e.g. Our Latest Trips')
                                            ->required(),

                                        TextInput::make('trip_section_subtitle')
                                            ->label('Section Subtitle')
                                            ->placeholder('e.g. Explore our curated legal packages')
                                            ->required(),

                                        TextInput::make('trips_count')
                                            ->label('Number of Trips to Display')
                                            ->integer()
                                            ->required()
                                            ->minValue(1)
                                            ->maxValue(20)
                                            ->default(6)
                                            ->helperText('Maximum trips shown in this section.')
                                            ->prefixIcon(Heroicon::Hashtag),
                                    ]),
                            ]),

                        // ── Tab 5: Services ───────────────────────────────────────
                        Tab::make('Services')
                            ->icon(Heroicon::Briefcase)
                            ->schema([
                                Section::make('Services Section')
                                    ->description('Configure the services showcase displayed on your homepage.')
                                    ->icon(Heroicon::Map)
                                    ->aside()
                                    ->schema([
                                        TextInput::make('services_section_title')
                                            ->label('Section Title')
                                            ->placeholder('e.g. Our Services')
                                            ->required(),

                                        TextInput::make('services_section_subtitle')
                                            ->label('Section Subtitle')
                                            ->placeholder('e.g. We offer a wide range of services')
                                            ->required(),
                                        TextInput::make('services_section_description')
                                            ->label('Section Description')
                                            ->placeholder('e.g. Our expertise spans across various areas, including')
                                            ->required(),

                                    ]),
                                Section::make('Service Cards')
                                    ->description('Each entry becomes a service card on your homepage. Order them using drag & drop.')
                                    ->icon(Heroicon::RectangleGroup)
                                    ->schema([
                                        Repeater::make('services')
                                            ->label('')
                                            ->addActionLabel('Add Service')
                                            ->columns(2)
                                            ->reorderable()
                                            ->reorderableWithDragAndDrop()
                                            ->collapsible()
                                            ->collapseAllAction(
                                                fn($action) => $action->label('Collapse all')
                                            )
                                            ->schema([
                                                TextInput::make('title')
                                                    ->label('Service Title')
                                                    ->required()
                                                    ->placeholder('e.g. Corporate Law'),

                                                TextInput::make('icon')
                                                    ->label('Icon Name')
                                                    ->required()
                                                    ->autocomplete(true)
                                                    ->placeholder('heroicon-o-briefcase')
                                                    ->helperText('Use an accepted icon identifier.')
                                                    ->prefixIcon(fn($state) => $state ?? Heroicon::Swatch)
                                                    ->live(onBlur: true),

                                                TextInput::make('description')
                                                    ->label('Description')
                                                    ->required()
                                                    ->placeholder('Brief description of the service…')
                                                    ->columnSpanFull(),

                                                TextInput::make('button_text')
                                                    ->label('Button Label')
                                                    ->required()
                                                    ->placeholder('e.g. Learn More'),

                                                TextInput::make('url')
                                                    ->label('Button URL')
                                                    ->required()
                                                    ->url()
                                                    ->placeholder('https://…')
                                                    ->prefixIcon(Heroicon::Link),
                                            ]),
                                    ]),
                            ]),

                        // ── Tab 6: Stories ────────────────────────────────────────
                        Tab::make('Stories')
                            ->icon(Heroicon::ChatBubbleLeftEllipsis)
                            ->schema([
                                Section::make('Stories / Testimonials Section')
                                    ->description('Configure the client stories or testimonials section on your homepage.')
                                    ->icon(Heroicon::Star)
                                    ->aside()
                                    ->schema([
                                        TextInput::make('stories_section_title')
                                            ->label('Section Title')
                                            ->placeholder('e.g. What Our Clients Say')
                                            ->required(),

                                        TextInput::make('stories_section_subtitle')
                                            ->label('Section Subtitle')
                                            ->placeholder('e.g. Real experiences from real clients')
                                            ->required(),

                                        TextInput::make('stories_count')
                                            ->label('Number of Stories to Display')
                                            ->integer()
                                            ->required()
                                            ->minValue(1)
                                            ->maxValue(20)
                                            ->default(3)
                                            ->helperText('Maximum testimonials shown in this section.')
                                            ->prefixIcon(Heroicon::Hashtag),
                                    ]),
                            ]),
                    ])
                ->persistTabInQueryString(),
            ])
            ->statePath('data');
    }
}
