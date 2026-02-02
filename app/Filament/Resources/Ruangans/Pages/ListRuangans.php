<?php

namespace App\Filament\Resources\Ruangans\Pages;

use App\Filament\Resources\Ruangans\RuanganResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;

class ListRuangans extends ListRecords
{
    protected static string $resource = RuanganResource::class;


    public function getHeading(): string|Htmlable
    {
        return 'Data Ruangan';
    }

    //menambahkan deskripsi
    public function getSubheading(): string|Htmlable|null
    {
        return 'ini adalah data ruangan';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label(label: 'Tambah Ruangan')->icon(icon: Heroicon::Plus),
        ];
    }
}
