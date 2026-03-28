<?php

namespace App\Http\Controllers;

use App\Models\Master;
use Illuminate\Http\Request;

class MasterController extends Controller
{
    public function index(Request $request)
    {
        $types = [
            'source',
            'event',
            'lead_stage',
            'lead_status',
            'meeting_type',
            'requirement_type',
            'sales_person',
            'client_type',
            'lost_reason',
        ];

        $selectedType = $request->input('type', 'source');

        $masters = Master::where('type', $selectedType)
            ->orderBy('sort_order')
            ->orderBy('value')
            ->get();

        return view('admin.masters.index', compact('types', 'selectedType', 'masters'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|string|max:255',
            'value' => 'required|string|max:255',
            'sort_order' => 'nullable|integer',
        ]);

        Master::create([
            'type' => $data['type'],
            'value' => $data['value'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return redirect()->route('admin.masters.index', ['type' => $data['type']])
            ->with('success', 'Master value added successfully.');
    }

    public function destroy(Master $master)
    {
        $type = $master->type;
        $master->delete();

        return redirect()->route('admin.masters.index', ['type' => $type])
            ->with('success', 'Master value deleted successfully.');
    }
}