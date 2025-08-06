<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\DynamicPage;
use App\Models\Faq;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function faq() {
        $faq = Faq::where('status', 'active')->get();
        return view('frontend.layouts.pages.faq', compact('faq'));
    }

    public function privacyAndPolicy() {
        $dynamicPage = DynamicPage::query()
                        ->where('status','active')
                        ->where('id', 1)
                        ->firstOrFail();
        return view('frontend.layouts.pages.singleDynamicPage', compact('dynamicPage'));
    }

    public function termsCndCondation() {
        $dynamicPage = DynamicPage::query()
                        ->where('status','active')
                        ->where('id', 2)
                        ->firstOrFail();
        return view('frontend.layouts.pages.singleDynamicPage', compact('dynamicPage'));
    }
}
