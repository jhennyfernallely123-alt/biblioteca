<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\ShopCombo;
use App\Models\ShopProductImage;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ShopImageController extends Controller
{
    public function product(ShopProductImage $image): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($image->path), 404);

        return Storage::disk('public')->response($image->path);
    }

    public function combo(ShopCombo $combo): StreamedResponse
    {
        abort_unless($combo->image_path && Storage::disk('public')->exists($combo->image_path), 404);

        return Storage::disk('public')->response($combo->image_path);
    }
}
