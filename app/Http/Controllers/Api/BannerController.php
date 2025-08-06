<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;

class BannerController extends Controller
{
    use ApiResponse; // Use the trait

    public function banner() {
        $banners = Banner::query()
                    ->where('status', 'active')
                    ->latest()
                    ->take(10)
                    ->get();

        if ($banners->isEmpty()) {
            return $this->error([], 'Banners not found', 404);
        }

        return $this->success($banners, 'Banners retrieved successfully');
    }
}
