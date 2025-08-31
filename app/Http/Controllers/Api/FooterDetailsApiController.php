<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FooterDetails;


class FooterDetailsApiController extends Controller
{
    public function index()
    {
        return response()->json(FooterDetails::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'platform_logo' => 'nullable|string',
            'company_name' => 'nullable|string',
            'street_name' => 'nullable|string',
            'postcode_city' => 'nullable|string',
            'tel_number' => 'nullable|string',
            'email' => 'nullable|string|email',
            'company_registernr' => 'nullable|string',
            'vat_nr' => 'nullable|string',
            'edition_year' => 'nullable|string',
            'terms_condition' => 'nullable|string',
            'privacy_policy' => 'nullable|string',
            'takeaway_delivery_info' => 'nullable|string',
        ]);

        $company = FooterDetails::create($validated);
        return response()->json($company, 201);
    }

    public function show($id)
    {
        $company = FooterDetails::find($id);

        if (!$company) {
            return response()->json(['error' => 'Not Found'], 404);
        }

        return response()->json($company, 200);
    }

    public function update(Request $request, $id)
    {
        $company = FooterDetails::find($id);

        if (!$company) {
            return response()->json(['error' => 'Not Found'], 404);
        }

        $validated = $request->validate([
            'platform_logo' => 'nullable|string',
            'company_name' => 'nullable|string',
            'street_name' => 'nullable|string',
            'postcode_city' => 'nullable|string',
            'tel_number' => 'nullable|string',
            'email' => 'nullable|string|email',
            'company_registernr' => 'nullable|string',
            'vat_nr' => 'nullable|string',
            'edition_year' => 'nullable|string',
            'terms_condition' => 'nullable|string',
            'privacy_policy' => 'nullable|string',
            'takeaway_delivery_info' => 'nullable|string',
        ]);

        $company->update($validated);
        return response()->json($company, 200);
    }

    public function destroy($id)
    {
        $company = FooterDetails::find($id);

        if (!$company) {
            return response()->json(['error' => 'Not Found'], 404);
        }

        $company->delete();
        return response()->json(['message' => 'Deleted successfully'], 200);
    }
}
