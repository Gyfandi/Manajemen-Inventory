<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SupplierController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('search', ''));
        $perPage = min(max((int) $request->query('per_page', 15), 1), 100);

        $suppliers = Supplier::query()
            ->withCount('materials')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('nama_supplier', 'like', "%{$search}%")
                    ->orWhere('telepon', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('kontak_person', 'like', "%{$search}%");
            }))
            ->latest('id')
            ->paginate($perPage);

        return response()->json($suppliers);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'kontak_person' => ['nullable', 'string', 'max:255'],
        ]);

        $supplier = Supplier::create($data);

        return response()->json([
            'message' => 'Supplier berhasil ditambahkan.',
            'data' => $supplier->loadCount('materials'),
        ], 201);
    }

    public function show(Supplier $supplier): JsonResponse
    {
        return response()->json(['data' => $supplier->loadCount('materials')]);
    }

    public function update(Request $request, Supplier $supplier): JsonResponse
    {
        $data = $request->validate([
            'nama_supplier' => ['sometimes', 'required', 'string', 'max:255'],
            'telepon' => ['sometimes', 'nullable', 'string', 'max:20'],
            'email' => ['sometimes', 'nullable', 'email', 'max:255'],
            'alamat' => ['sometimes', 'nullable', 'string'],
            'kontak_person' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $supplier->update($data);

        return response()->json([
            'message' => 'Supplier berhasil diperbarui.',
            'data' => $supplier->fresh()->loadCount('materials'),
        ]);
    }

    public function destroy(Supplier $supplier): JsonResponse
    {
        if ($supplier->materials()->exists()) {
            return response()->json([
                'message' => 'Supplier tidak dapat dihapus karena masih digunakan oleh material.',
            ], 422);
        }

        $supplier->delete();

        return response()->json(['message' => 'Supplier berhasil dihapus.']);
    }
}
