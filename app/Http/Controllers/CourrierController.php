<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCourrierRequest;
use App\Http\Requests\UpdateCourrierRequest;

class CourrierController extends Controller
{
   public function index(Request $request)
    {
        $query = Courrier::query();

        // cari berdasarkan nama
        if ($request->filled('search')) {
            $searchTerms = explode(' ', $request->search);

            $query->where(function ($q) use ($searchTerms) {
                foreach ($searchTerms as $term) {
                    $q->where('name', 'LIKE', "%{$term}%");
                }
            });
        }

        // level
        if ($request->filled('level')) {
            $levels = array_map('trim', explode(',', $request->level));

            $query->whereIn('level', $levels);
        }

        // sorting berdasarkan tanggal
        $sort = $request->get('sort', 'name');

        if ($sort === 'date') {
            $query->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('name', 'asc');
        }

        $courriers = $query->paginate(10);

        return response()->json($courriers);
    }

    public function store(StoreCourrierRequest $request)
    {
        $courrier = Courrier::create($request->validated());

        return response()->json([
            'message' => 'Courrier created successfully',
            'data' => $courrier,
        ], 201);
    }

    public function show(string $id)
    {
        $courrier = Courrier::findOrFail($id);

        return response()->json($courrier);
    }

    public function update(UpdateCourrierRequest $request, string $id)
    {
        $courrier = Courrier::findOrFail($id);

        $courrier->update($request->validated());

        return response()->json([
            'message' => 'Courrier updated successfully',
            'data' => $courrier,
        ]);
    }

    public function destroy(string $id)
    {
        $courrier = Courrier::findOrFail($id);

        $courrier->delete();

        return response()->json([
            'message' => 'Courrier deleted successfully',
        ]);
    }
}
