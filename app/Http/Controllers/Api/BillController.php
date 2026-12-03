<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BillController extends Controller
{
    private function format(Bill $b): array
    {
        return [
            'id' => $b->bill_code,
            'customerName' => $b->customer_name,
            'customerEmail' => $b->customer_email ?? '',
            'customerPhone' => $b->customer_phone ?? '',
            'quotationId' => $b->quotation_id ?? 'Direct',
            'title' => $b->title,
            'date' => $b->date,
            'dueDate' => $b->due_date ?? '',
            'amount' => (float) $b->amount,
            'taxRate' => (float) ($b->tax_rate ?? 18),
            'discount' => (float) ($b->discount ?? 0),
            'paidAmount' => (float) $b->paid_amount,
            'status' => $b->status,
            'method' => $b->method,
            'notes' => $b->notes ?? '',
            'items' => $b->items ?? [],
        ];
    }

    public function index(): JsonResponse
    {
        $rows = Bill::orderByDesc('id')->get()->map(fn ($b) => $this->format($b));
        return response()->json($rows);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id' => 'required|string',
            'customerName' => 'required|string',
            'customerEmail' => 'nullable|string',
            'customerPhone' => 'nullable|string',
            'quotationId' => 'nullable|string',
            'title' => 'required|string',
            'date' => 'required|string',
            'dueDate' => 'nullable|string',
            'amount' => 'required|numeric',
            'taxRate' => 'nullable|numeric',
            'discount' => 'nullable|numeric',
            'paidAmount' => 'nullable|numeric',
            'status' => 'nullable|string',
            'method' => 'nullable|string',
            'notes' => 'nullable|string',
            'items' => 'nullable|array',
        ]);

        $b = Bill::create([
            'bill_code' => $data['id'],
            'customer_name' => $data['customerName'],
            'customer_email' => $data['customerEmail'] ?? '',
            'customer_phone' => $data['customerPhone'] ?? '',
            'quotation_id' => $data['quotationId'] ?? 'Direct',
            'title' => $data['title'],
            'date' => $data['date'],
            'due_date' => $data['dueDate'] ?? '',
            'amount' => $data['amount'],
            'tax_rate' => $data['taxRate'] ?? 18,
            'discount' => $data['discount'] ?? 0,
            'paid_amount' => $data['paidAmount'] ?? 0,
            'status' => $data['status'] ?? 'Pending',
            'method' => $data['method'] ?? 'Pending',
            'notes' => $data['notes'] ?? '',
            'items' => $data['items'] ?? [],
        ]);

        return response()->json($this->format($b), 201);
    }

    public function update(Request $request, string $code): JsonResponse
    {
        $b = Bill::where('bill_code', $code)->firstOrFail();

        $b->update([
            'customer_name' => $request->input('customerName', $b->customer_name),
            'customer_email' => $request->input('customerEmail', $b->customer_email),
            'customer_phone' => $request->input('customerPhone', $b->customer_phone),
            'quotation_id' => $request->input('quotationId', $b->quotation_id),
            'title' => $request->input('title', $b->title),
            'date' => $request->input('date', $b->date),
            'due_date' => $request->input('dueDate', $b->due_date),
            'amount' => $request->input('amount', $b->amount),
            'tax_rate' => $request->input('taxRate', $b->tax_rate),
            'discount' => $request->input('discount', $b->discount),
            'paid_amount' => $request->input('paidAmount', $b->paid_amount),
            'status' => $request->input('status', $b->status),
            'method' => $request->input('method', $b->method),
            'notes' => $request->input('notes', $b->notes),
            'items' => $request->input('items', $b->items),
        ]);

        return response()->json($this->format($b));
    }

    public function destroy(string $code): JsonResponse
    {
        Bill::where('bill_code', $code)->delete();
        return response()->json(['deleted' => true]);
    }

    public function trashed(): JsonResponse
    {
        $rows = Bill::onlyTrashed()->orderByDesc('deleted_at')->get()->map(fn ($b) => $this->format($b));
        return response()->json($rows);
    }

    public function restore(string $code): JsonResponse
    {
        $b = Bill::onlyTrashed()->where('bill_code', $code)->firstOrFail();
        $b->restore();
        return response()->json($this->format($b));
    }

    public function forceDestroy(string $code): JsonResponse
    {
        Bill::onlyTrashed()->where('bill_code', $code)->forceDelete();
        return response()->json(['deleted' => true]);
    }
}
