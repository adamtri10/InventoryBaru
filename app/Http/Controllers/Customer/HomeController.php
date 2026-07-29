<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('customer.home', [
            'items' => Item::query()->where('status', 'aktif')->latest()->limit(6)->get(),
            'images' => config('assets.images'),
        ]);
    }
}
