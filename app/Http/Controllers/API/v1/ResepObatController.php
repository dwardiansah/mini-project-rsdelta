<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ResepObat;

class ResepObatController extends Controller
{
    public function index(Request $request)
    {
        $query = ResepObat::query();

        // Filtering
        if ($request->filled('q')) {
            $search = strtolower($request->q);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nama) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($request->filled('resep_id')) {
            $query->where('resep_id', $request->resep_id);
        }

        // Sorting
        $sortable = [
            'nama_obat',
            'harga_satuan',
            'jumlah',
        ];
        $sortBy = $request->input('sortBy', '');
        $orderBy = $request->input('orderBy', 'asc');

        if (in_array($sortBy, $sortable)) {
            $query->orderBy($sortBy, $orderBy);
        }

        // Pagination
        $perPage = is_numeric($request->itemsPerPage) ? (int)$request->itemsPerPage : 10;
        $page = is_numeric($request->page) ? (int)$request->page : 1;

        $totalData = $query->count();
        $totalPages = ceil($totalData / $perPage);
        $result = $query->skip(($page - 1) * $perPage)->take($perPage)->get();

        return response()->json([
            'result' => $result,
            'totalData' => $totalData ?? 0,
            'totalPages' => $totalPages ?? 1,
            'page' => $page > $totalPages ? 1 : $page,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'resep_id' => 'required|numeric',
            'medicine_id' => 'required|string',
            'nama_obat' => 'required|string',
            'harga_satuan' => 'required|numeric',
            'jumlah' => 'nullable|numeric',
        ]);

        $result = ResepObat::create($data);
        $id = $result->id;

        return response()->json(['id' => $id, 'body' => $data], 201);
    }

    public function show(string $id)
    {
        $result = ResepObat::find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        return response()->json([
            'result' => $result
        ]);
    }

    public function update(Request $request, string $id)
    {
        $result = ResepObat::find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $data = $request->validate([
            'resep_id' => 'required|numeric',
            'medicine_id' => 'required|string',
            'nama_obat' => 'required|string',
            'harga_satuan' => 'required|numeric',
            'jumlah' => 'nullable|numeric',
        ]);

        $result->update($data);

        return response()->json([
            'message' => 'Data updated',
            'result' => $result
        ]);
    }

    public function destroy(string $id)
    {
        $result = ResepObat::find($id);
        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $result->delete();
        return response()->json(['message' => 'Data deleted']);
    }

    public function list()
    {
        $result = ResepObat::all();
        
        return response()->json($result);
    }
}
