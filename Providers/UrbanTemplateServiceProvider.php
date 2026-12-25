<?php

namespace Templates\Urban\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class UrbanTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Urban';

    protected string $moduleNameLower = 'urban';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
