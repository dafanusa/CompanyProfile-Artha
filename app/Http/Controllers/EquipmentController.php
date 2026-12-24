<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    /**
     * Display Heavy Equipment & Workshop Catalog with category filtering.
     */
    public function index(Request $request): View
    {
        $activeCategory = $request->query('kategori');

        $categories = Equipment::active()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $equipments = Equipment::active()
            ->with('images')
            ->when($activeCategory, fn ($q) => $q->where('category', $activeCategory))
            ->ordered()
            ->get();

        return view('frontend.pages.equipments', compact('equipments', 'categories', 'activeCategory'));
    }
}
