<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::all();
        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|unique:tables',
            'capacity' => 'required|integer|min:1',
            'location' => 'nullable|string',
        ]);

        Table::create($request->all());
        return redirect()->route('tables.index')->with('success', 'Table created successfully!');
    }

    public function show(Table $table)
    {
        return view('admin.tables.show', compact('table'));
    }

    public function edit(Table $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, Table $table)
    {
        $request->validate([
            'table_number' => 'required|string|unique:tables,table_number,' . $table->id,
            'capacity' => 'required|integer|min:1',
            'status' => 'required|in:available,occupied,reserved,maintenance',
            'location' => 'nullable|string',
        ]);

        $table->update($request->all());
        return redirect()->route('tables.index')->with('success', 'Table updated successfully!');
    }

    public function destroy(Table $table)
    {
        if ($table->orders()->whereIn('status', ['pending', 'confirmed', 'preparing'])->count() > 0) {
            return redirect()->route('tables.index')->with('error', 'Cannot delete table with active orders!');
        }
        
        $table->delete();
        return redirect()->route('tables.index')->with('success', 'Table deleted successfully!');
    }
}