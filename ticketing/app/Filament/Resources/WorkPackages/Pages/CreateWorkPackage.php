<?php

namespace App\Filament\Resources\WorkPackages\Pages;

use App\Filament\Resources\WorkPackages\WorkPackageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateWorkPackage extends CreateRecord
{
    protected static string $resource = WorkPackageResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Informasi Paket Pekerjaan Berhasil Ditambahkan';
    }
}
