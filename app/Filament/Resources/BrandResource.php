<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrandResource\Pages;
use App\Models\Brand;

// Same form and table as the slider, separate data.
class BrandResource extends SlideResource
{
    protected static ?string $model = Brand::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static string $imageTip = 'Recommended: 320 × 160 px (aspect ratio 2:1), PNG or WebP with a transparent background. The whole logo is shown, nothing is cropped.';

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageBrands::route('/'),
        ];
    }
}
