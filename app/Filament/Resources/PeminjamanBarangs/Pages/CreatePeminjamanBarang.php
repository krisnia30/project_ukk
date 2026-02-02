<?php

namespace App\Filament\Resources\PeminjamanBarangs\Pages;

use App\Filament\Resources\PeminjamanBarangs\PeminjamanBarangResource;
use Filament\Resources\Pages\CreateRecord;
use Symfony\Component\Console\Color;
use Illuminate\Support\Facades\Auth;

class CreatePeminjamanBarang extends CreateRecord
{

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['peminjaman_id'] = Auth::user()->id;

        return $data;
    }

    protected static string $resource = PeminjamanBarangResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    protected function getFormActions(): array
    {
        return [
            $this->getCreateFormAction()
            ->label('Simpan'),
            $this->getCancelFormAction()
            ->label('Batal')
            ->color('danger')

        ];
    }
}