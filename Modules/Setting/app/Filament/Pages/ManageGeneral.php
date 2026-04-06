<?php

namespace Modules\Setting\Filament\Pages;

use App\Forms\Components\SelectFontAwesomeIcon;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Modules\Setting\Settings\GeneralSettings;

class ManageGeneral extends SettingsPage
{
    use HasPageShield;

    protected static ?int $navigationSort = 1;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string $settings = GeneralSettings::class;

    protected static ?string $navigationLabel = 'General Settings';

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('SettingsTabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make(__('resources.sections.general'))
                            ->schema([
                                FileUpload::make('light_site_logo')
                                    ->label(__('resources.labels.light_site_logo'))
                                    ->image()
                                    ->disk('public')
                                    ->preserveFilenames(),

                                FileUpload::make('dark_site_logo')
                                    ->label(__('resources.labels.dark_site_logo'))
                                    ->image()
                                    ->disk('public')
                                    ->preserveFilenames(),

                                FileUpload::make('favicon')
                                    ->label(__('resources.labels.favicon'))
                                    ->image()
                                    ->disk('public')
                                    ->preserveFilenames(),

                                TextInput::make('email')
                                    ->label(__('resources.labels.email'))
                                    ->email()
                                    ->required(),

                                TextInput::make('phone')
                                    ->label(__('resources.labels.phone'))
                                    ->tel()
                                    ->required(),

                                TextInput::make('header_content')
                                    ->label(__('resources.labels.header_content'))
                                    ->required(),
                                TextInput::make('copyright')
                                    ->label(__('resources.labels.copyright'))
                                    ->required(),
                                Textarea::make('address')
                                    ->label(__('resources.labels.address'))
                                    ->columnSpan(2)
                                    ->required(),

                                Section::make()
                                    ->heading(__('resources.labels.app_pages'))
                                    ->schema([
                                        // Select::make('app_pages.about_us')
                                        //     ->label(__('resource.labels.about_us'))
                                        //     ->options(Page::pluck('title', 'id')->toArray())
                                        //     ->required(),

                                        // Select::make('app_pages.terms_and_conditions')
                                        //     ->label(__('resource.labels.terms_and_conditions'))
                                        //     ->options(Page::pluck('title', 'id')->toArray())
                                        //     ->required(),

                                        // Select::make('app_pages.privacy_policy')
                                        //     ->label(__('resource.labels.privacy_policy'))
                                        //     ->options(Page::pluck('title', 'id')->toArray())
                                        //     ->required(),

                                        // Select::make('app_pages.our_advantages')
                                        //     ->label(__('resource.labels.our_advantages'))
                                        //     ->options(Page::pluck('title', 'id')->toArray())
                                        //     ->required(),
                                    ])
                                    ->columns(2)
                                    ->collapsible(),

                                Section::make()
                                    ->heading(__('resources.labels.social_links'))
                                    ->schema([
                                        Repeater::make('social_links')
                                        ->label(__('resources.labels.social_links'))
                                            ->schema([
                                                SelectFontAwesomeIcon::make('icon')
                                                    ->label(__('resources.labels.icon'))
                                                    ->searchable()
                                                    ->allowHtml(),

                                                TextInput::make('link')
                                                    ->label(__('resources.labels.link'))
                                                    ->url(),
                                            ]),

                                    ])
                                    ->collapsible(),
                            ])
                            ->columns(3),

                    ]),
            ]);
    }

    public static function getNavigationLabel(): string
    {
        return __('menu.general');
    }

    public function getHeading(): string|Htmlable
    {
        return __('menu.general');
    }

    public static function getNavigationGroup(): ?string
    {
        return __('menu.settings');
    }

    public function getTitle(): string|Htmlable
    {
        return __('menu.general');
    }
}
