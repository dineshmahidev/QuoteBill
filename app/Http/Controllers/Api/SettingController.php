<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CompanySetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private function format(CompanySetting $s): array
    {
        return [
            'companyName' => $s->company_name,
            'companyLogo' => $s->company_logo ?? '',
            'gstNumber' => $s->gst_number ?? '',
            'gstPercentage' => (float) $s->gst_percentage,
            'address' => $s->address ?? '',
            'phone' => $s->phone ?? '',
            'email' => $s->email ?? '',
            'website' => $s->website ?? '',
            'footerNote' => $s->footer_note ?? '',
            'quotationTemplate' => $s->quotation_template,
            'billingTemplate' => $s->billing_template,
        ];
    }

    private function current(): CompanySetting
    {
        return CompanySetting::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'QuoteBill Studio Pvt. Ltd.',
                'company_logo' => '',
                'gst_number' => '33AABCU9603R1ZM',
                'gst_percentage' => 18,
                'address' => '42, Anna Salai, Teynampet, Chennai - 600018, Tamil Nadu',
                'phone' => '+91 98400 12345',
                'email' => 'accounts@quotebill.in',
                'website' => 'www.quotebill.in',
                'footer_note' => 'Thank you for your business! Subject to local jurisdiction.',
                'quotation_template' => 'qt-indigo',
                'billing_template' => 'inv-periwinkle',
            ]
        );
    }

    public function show(): JsonResponse
    {
        return response()->json($this->format($this->current()));
    }

    public function update(Request $request): JsonResponse
    {
        $s = $this->current();
        $s->update([
            'company_name' => $request->input('companyName', $s->company_name),
            'company_logo' => $request->input('companyLogo', $s->company_logo),
            'gst_number' => $request->input('gstNumber', $s->gst_number),
            'gst_percentage' => $request->input('gstPercentage', $s->gst_percentage),
            'address' => $request->input('address', $s->address),
            'phone' => $request->input('phone', $s->phone),
            'email' => $request->input('email', $s->email),
            'website' => $request->input('website', $s->website),
            'footer_note' => $request->input('footerNote', $s->footer_note),
            'quotation_template' => $request->input('quotationTemplate', $s->quotation_template),
            'billing_template' => $request->input('billingTemplate', $s->billing_template),
        ]);

        return response()->json($this->format($s));
    }
}
