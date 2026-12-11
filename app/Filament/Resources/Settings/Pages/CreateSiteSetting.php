<?php

namespace App\Filament\Resources\Settings\Pages;

use App\Filament\Resources\Settings\SiteSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSiteSetting extends CreateRecord
{
    protected static string $resource = SiteSettingResource::class;
}
