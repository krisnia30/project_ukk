<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UsersResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;


class ListUsers extends ListRecords
{
    protected static string $resource = UsersResource::class;

    public function getHeading(): string|Htmlable
    {
        return 'Data Pengguna';
    }

    public function getSubheading(): string|Htmlable|null
    {
        return 'ini adalah data pengguna';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label(label: 'Tambah Pengguna')->icon(icon: Heroicon::Plus),
        ];
    }

}
