<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Filtering
        if ($request->filled('q')) {
            $search = strtolower($request->q);
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"]);
            });
        }

        // Sorting
        $sortable = [
            'name',
            'email',
            'role',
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
            'name' => 'required|string',
            'role' => 'required|in:apoteker,dokter, administrator',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $data['password'] = Hash::make($data['password']);

        $result = User::create($data);
        $id = $result->id;

        return response()->json(['id' => $id, 'body' => $data], 201);
    }

    public function show(string $id)
    {
        $result = User::find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        return response()->json([
            'result' => $result
        ]);
    }

    public function update(Request $request, string $id)
    {
        $result = User::find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        // dd($request);
        $data = $request->validate([
            'name' => 'required|string',
            'role' => 'required|in:apoteker,dokter, administrator',
            'email' => 'required|email',
        ]);
        if(!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $result->update($data);

        return response()->json([
            'message' => 'Data updated',
            'result' => $result
        ]);
    }

    public function destroy(string $id)
    {
        $result = User::find($id);
        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        $result->delete();
        return response()->json(['message' => 'Data deleted']);
    }

    public function list()
    {
        $result = User::all();

        return response()->json($result);
    }

    public function apotekerList()
    {
        $result = User::where('role', 'apoteker')->get();
        
        return response()->json($result);
    }

    public function dokterList()
    {
        $result = User::where('role', 'dokter')->get();

        return response()->json($result);
    }
}
