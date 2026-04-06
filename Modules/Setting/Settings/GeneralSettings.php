<?php

namespace Modules\Setting\Settings;

use Spatie\LaravelSettings\Settings;

class GeneralSettings extends Settings
{
    public string|null $address;

    public string|null $phone;

    public string|null $copyright;

    public ?string $light_site_logo;

    public ?string $dark_site_logo;

    public string|null $email;

    public string|null $header_content;
    public array|null $applications_links = [];

    public array|null $app_pages = [];

    public ?string $favicon;

    public array|null $social_links = [];

    public static function group(): string
    {
        return 'general';
    }
}
