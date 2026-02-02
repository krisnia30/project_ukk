<?php

namespace App\Filament\Resources\RiwayatPeminjamen;

use App\Filament\Resources\RiwayatPeminjamen\Pages\CreateRiwayatPeminjaman;
use App\Filament\Resources\RiwayatPeminjamen\Pages\EditRiwayatPeminjaman;
use App\Filament\Resources\RiwayatPeminjamen\Pages\ListRiwayatPeminjamen;
use App\Filament\Resources\RiwayatPeminjamen\Schemas\RiwayatPeminjamanForm;
use App\Filament\Resources\RiwayatPeminjamen\Tables\RiwayatPeminjamenTable;
use App\Models\PeminjamanBarang;
use App\Models\RiwayatPeminjaman;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;
use App\Enums\StatusPeminjaman;
use App\Enums\HakAkses;
use Illuminate\Support\Facades\Auth;



class RiwayatPeminjamanResource extends Resource
{
    protected static ?string $model = PeminjamanBarang::class;
    public static function canViewAny(): bool
    {
        return Auth::user()?->role == HakAkses::PENGGUNA;
    }
    public static function shouldRegisterNavigation(): bool
    {
        return Auth::user()?->role == HakAkses::PENGGUNA;
    }

     protected static string|UnitEnum|null $navigationGroup = "Riwayat";

    protected static string|BackedEnum|null $activeNavigationIcon = Heroicon::ClipboardDocumentCheck;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCheck;

    protected static ?string $recordTitleAttribute = 'name';
    
    protected static ?string $navigationLabel = 'Riwayat Peminjaman';
    protected static ?string $breadcrumb = 'Riwayat Peminjaman';

    public static function form(Schema $schema): Schema
    {
        return RiwayatPeminjamanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RiwayatPeminjamenTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRiwayatPeminjamen::route('/'),
            'create' => CreateRiwayatPeminjaman::route('/create'),
            'edit' => EditRiwayatPeminjaman::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereIn('status', StatusPeminjaman::inactive());
    }
}