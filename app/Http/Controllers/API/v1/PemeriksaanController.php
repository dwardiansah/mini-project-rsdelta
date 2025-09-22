<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pemeriksaan;
use App\Models\Resep;
use Illuminate\Support\Facades\Storage;

class PemeriksaanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemeriksaan::query();

        // Filtering
        if ($request->filled('q')) {
            $search = strtolower($request->q);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nama) LIKE ?', ["%{$search}%"]);
            });
        }

        if ($request->filled('dokter_id')) {
            if(is_numeric($request->dokter_id) && $request->dokter_id > 1) {
                $query->where('dokter_id', $request->dokter_id);
            }
        }

        // Sorting
        $sortable = [
            'waktu_pemeriksaan',
            'nama',
            'alamat',
            'umur',
            'tinggi_badan',
            'berat_badan',
            'systole',
            'diastole',
            'heart_rate',
            'respiration_rate',
            'suhu_tubuh',
            'hasil_pemeriksaan',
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

        // dd($result);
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
            'dokter_id' => 'required|numeric',
            'waktu_pemeriksaan' => 'required|date',
            'nama' => 'required|string',
            'alamat' => 'nullable|string',
            'umur' => 'nullable|numeric',
            'tinggi_badan' => 'nullable|numeric',
            'berat_badan' => 'nullable|numeric',
            'systole' => 'nullable|numeric',
            'diastole' => 'nullable|numeric',
            'heart_rate' => 'nullable|numeric',
            'respiration_rate' => 'nullable|numeric',
            'suhu_tubuh' => 'nullable|numeric',
            'hasil_pemeriksaan' => 'nullable|string',
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('pemeriksaan-files', 'public');
            $data['berkas_pemeriksaan'] = $path;
        }

        $result = Pemeriksaan::create($data);
        $id = $result->id;

        $data_resep = [
            'pemeriksaan_id' => $id,
            'status' => 'pending',
        ];
        $resep = Resep::create($data_resep);

        return response()->json(['id' => $id, 'body' => $data], 201);
    }

    public function show(string $id)
    {
        $result = Pemeriksaan::find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        if ($result->berkas_pemeriksaan) {
            $result->file_url = Storage::url($result->berkas_pemeriksaan);
        } else {
            $result->file_url = null;
        }

        return response()->json([
            'result' => $result
        ]);
    }

    public function update(Request $request, string $id)
    {
        $result = Pemeriksaan::find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        // dd($request);
        $data = $request->validate([
            'dokter_id' => 'required|numeric',
            'waktu_pemeriksaan' => 'required|date',
            'nama' => 'required|string',
            'alamat' => 'nullable|string',
            'umur' => 'nullable|numeric',
            'tinggi_badan' => 'nullable|numeric',
            'berat_badan' => 'nullable|numeric',
            'systole' => 'nullable|numeric',
            'diastole' => 'nullable|numeric',
            'heart_rate' => 'nullable|numeric',
            'respiration_rate' => 'nullable|numeric',
            'suhu_tubuh' => 'nullable|numeric',
            'hasil_pemeriksaan' => 'nullable|string',
        ]);
        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($result->berkas_pemeriksaan && Storage::disk('public')->exists($result->berkas_pemeriksaan)) {
                Storage::disk('public')->delete($result->berkas_pemeriksaan);
            }

            $path = $request->file('file')->store('pemeriksaan-files', 'public');
            $data['berkas_pemeriksaan'] = $path;
        }

        $result->update($data);

        return response()->json([
            'message' => 'Data updated',
            'result' => $result
        ]);
    }

    public function destroy(string $id)
    {
        $result = Pemeriksaan::find($id);
        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $result->delete();
        return response()->json(['message' => 'Data deleted']);
    }

    public function list()
    {
        $result = Pemeriksaan::all();
        
        return response()->json($result);
    }
}
