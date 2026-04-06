<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $this->migrator->add('general.light_site_logo', null);
        $this->migrator->add('general.dark_site_logo', null);
        $this->migrator->add('general.favicon', null);
        $this->migrator->add('general.email', 'info@info.com');
        $this->migrator->add('general.address', null);
        $this->migrator->add('general.phone', null);
        $this->migrator->add('general.copyright', '© '.date('Y').' My Company');
        $this->migrator->add('general.applications_links', []);
        $this->migrator->add('general.app_pages', []);
        $this->migrator->add('general.social_links', []);
        $this->migrator->add('general.header_content', null);

    }
};
