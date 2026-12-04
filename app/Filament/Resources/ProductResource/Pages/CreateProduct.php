<?php
namespace App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource;
use App\Services\HppCalculationService;
use Filament\Resources\Pages\CreateRecord;
class CreateProduct extends CreateRecord {
    protected static string $resource = ProductResource::class;
    protected function getRedirectUrl(): string { return $this->getResource()::getUrl('index'); }
    protected function afterCreate(): void
    {
        app(HppCalculationService::class)->recalculateProductHpp($this->record);
    }
}
