<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FeatureController extends Controller
{
    public function feature(Request $request, $itemId)
    {
        DB::table('items')->where('items_id', $itemId)->update(['is_featured' => 1]);
        return back()->with('success', 'Product marked as featured.');
    }

    public function unfeature(Request $request, $itemId)
    {
        DB::table('items')->where('items_id', $itemId)->update(['is_featured' => 0]);
        return back()->with('success', 'Product unmarked as featured.');
    }
}
