<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function __invoke(): View
    {
        return view('contact', [
            'products' => Product::active()->orderBy('code')->get(),
        ]);
    }
}
