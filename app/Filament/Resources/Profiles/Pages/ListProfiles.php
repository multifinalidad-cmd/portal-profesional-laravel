<?php

namespace App\Filament\Resources\Profiles\Pages;

use App\Filament\Resources\Profiles\ProfileResource;
use App\Models\Profile;
use Filament\Resources\Pages\ListRecords;

class ListProfiles extends ListRecords
{
    protected static string $resource = ProfileResource::class;

    public function mount(): void
    {
        $profile = Profile::query()->firstOrCreate([]);

        $this->redirect(ProfileResource::getUrl('edit', ['record' => $profile]));
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
