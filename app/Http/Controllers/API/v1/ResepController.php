<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Models\Pemeriksaan;
use Illuminate\Http\Request;
use App\Models\Resep;

class ResepController extends Controller
{
    public function index(Request $request)
    {
        $query = Resep::query();
        $query->with('pemeriksaan', 'apoteker');

        // Filtering
        if ($request->filled('q')) {
            $search = strtolower($request->q);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(pemeriksaan.nama) LIKE ?', ["%{$search}%"]);
                $q->whereRaw('LOWER(apoteker.nama) LIKE ?', ["%{$search}%"]);
            });
        }

        // Sorting
        $sortable = [
            'waktu_pemeriksaan',
            'nama',
            'alamat',
            'status',
            'apoteker.nama',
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
            'apoteker_id' => 'required|numeric',
            'pemeriksaan_id' => 'required|numeric',
            'status' => 'required|in:pending,proses,served',
        ]);

        $result = Resep::create($data);
        $id = $result->id;

        return response()->json(['id' => $id, 'body' => $data], 201);
    }

    public function show(string $id)
    {
        $result = Resep::find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }
        $pemeriksaan = Pemeriksaan::find($result->pemeriksaan_id);
        $result->pemeriksaan = $pemeriksaan;

        return response()->json([
            'result' => $result
        ]);
    }

    public function update(Request $request, string $id)
    {
        $result = Resep::find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $data = $request->validate([
            'apoteker_id' => 'required|numeric',
            'pemeriksaan_id' => 'required|numeric',
            'status' => 'required|in:pending,proses,served',
        ]);

        $result->update($data);

        return response()->json([
            'message' => 'Data updated',
            'result' => $result
        ]);
    }

    public function destroy(string $id)
    {
        $result = Resep::find($id);
        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $result->delete();
        return response()->json(['message' => 'Data deleted']);
    }

    public function list()
    {
        $result = Resep::with('apoteker', 'pemeriksaan')->all();

        return response()->json($result);
    }
}
