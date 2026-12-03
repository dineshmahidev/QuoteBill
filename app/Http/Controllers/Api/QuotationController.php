<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quotation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QuotationController extends Controller
{
    private function format(Quotation $q): array
    {
        return [
            'id' => $q->quote_code,
            'customerName' => $q->customer_name,
            'customerEmail' => $q->customer_email ?? '',
            'customerPhone' => $q->customer_phone ?? '',
            'title' => $q->title,
            'date' => $q->date,
            'validUntil' => $q->valid_until ?? '',
            'status' => $q->status,
            'taxRate' => (float) $q->tax_rate,
            'discount' => (float) $q->discount,
            'notes' => $q->notes ?? '',
            'items' => $q->items ?? [],
        ];
    }

    public function index(): JsonResponse
    {
        $rows = Quotation::orderByDesc('id')->get()->map(fn ($q) => $this->format($q));
        return response()->json($rows);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => 'required|string',
            'customerName' => 'required|string',
            'customerEmail' => 'nullable|string',
            'customerPhone' => 'nullable|string',
            'title' => 'required|string',
            'date' => 'required|string',
            'validUntil' => 'nullable|string',
            'status' => 'nullable|string',
            'taxRate' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'notes' => 'nullable|string',
            'items' => 'required|array',
        ]);

        $q = Quotation::create([
            'quote_code' => $data['id'],
            'customer_name' => $data['customerName'],
            'customer_email' => $data['customerEmail'] ?? '',
            'customer_phone' => $data['customerPhone'] ?? '',
            'title' => $data['title'],
            'date' => $data['date'],
            'valid_until' => $data['validUntil'] ?? '',
            'status' => $data['status'] ?? 'Draft',
            'tax_rate' => $data['taxRate'] ?? 18,
            'discount' => $data['discount'] ?? 0,
            'notes' => $data['notes'] ?? '',
            'items' => $data['items'],
        ]);

        return response()->json($this->format($q), 201);
    }

    public function update(Request $request, string $code): JsonResponse
    {
        $q = Quotation::where('quote_code', $code)->firstOrFail();

        $q->update([
            'customer_name' => $request->input('customerName', $q->customer_name),
            'customer_email' => $request->input('customerEmail', $q->customer_email),
            'customer_phone' => $request->input('customerPhone', $q->customer_phone),
            'title' => $request->input('title', $q->title),
            'date' => $request->input('date', $q->date),
            'valid_until' => $request->input('validUntil', $q->valid_until),
            'status' => $request->input('status', $q->status),
            'tax_rate' => $request->input('taxRate', $q->tax_rate),
            'discount' => $request->input('discount', $q->discount),
            'notes' => $request->input('notes', $q->notes),
            'items' => $request->input('items', $q->items),
        ]);

        return response()->json($this->format($q));
    }

    public function destroy(string $code): JsonResponse
    {
        Quotation::where('quote_code', $code)->delete();
        return response()->json(['deleted' => true]);
    }

    public function trashed(): JsonResponse
    {
        $rows = Quotation::onlyTrashed()->orderByDesc('deleted_at')->get()->map(fn ($q) => $this->format($q));
        return response()->json($rows);
    }

    public function restore(string $code): JsonResponse
    {
        $q = Quotation::onlyTrashed()->where('quote_code', $code)->firstOrFail();
        $q->restore();
        return response()->json($this->format($q));
    }

    public function forceDestroy(string $code): JsonResponse
    {
        Quotation::onlyTrashed()->where('quote_code', $code)->forceDelete();
        return response()->json(['deleted' => true]);
    }
}
