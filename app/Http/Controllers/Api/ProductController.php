<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private function format(Product $p): array
    {
        return [
            'id' => $p->id,
            'name' => $p->name,
            'price' => (float) $p->price,
            'scope' => $p->scope ?? 'Both',
        ];
    }

    public function index(): JsonResponse
    {
        return response()->json(
            Product::orderBy('name')->get()->map(fn ($p) => $this->format($p))
        );
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'price' => 'required|numeric|min:0',
            'scope' => 'nullable|string',
        ]);

        $p = Product::create([
            'name' => $data['name'],
            'price' => $data['price'],
            'scope' => $data['scope'] ?? 'Both',
        ]);

        return response()->json($this->format($p), 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $p = Product::findOrFail($id);
        $p->update([
            'name' => $request->input('name', $p->name),
            'price' => $request->input('price', $p->price),
            'scope' => $request->input('scope', $p->scope),
        ]);

        return response()->json($this->format($p));
    }

    public function destroy(int $id): JsonResponse
    {
        Product::where('id', $id)->delete();
        return response()->json(['deleted' => true]);
    }
}
