<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class HomeProductTypeController extends Controller
{
    public function index(Request $request)
    {
        $input = $request->validate([
            'type' => ['required', Rule::in(['electronic_book', 'video', 'sound', 'physical_book'])],
            'page' => ['sometimes', 'integer', 'min:1'],
        ]);
        $query = Product::query()->status()->with('images:id,path');
        $query->catalogType($input['type']);
        // The products schema has no publication/release timestamp.
        return success('product show successfully', $query
            ->orderByDesc('created_at')->orderByDesc('id')->paginate(15));
    }
}
