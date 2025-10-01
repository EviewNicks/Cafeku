<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    /**
     * Display a listing of the tables.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Fetch all tables from the database
        $tables = Table::all();
        
        // Return the view with the list of tables
        return view('tables.index', compact('tables'));
    }

    /**
     * Show the form for creating a new table.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Return the create table form view
        return view('tables.create');
    }

    /**
     * Store a newly created table in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'table_number' => 'required|string|max:255|unique:tables,table_number',
            'seating_capacity' => 'required|integer|min:1',
            'available' => 'required|boolean',
        ]);

        // Create a new table
        Table::create([
            'table_number' => $request->table_number,
            'seating_capacity' => $request->seating_capacity,
            'available' => $request->available,
        ]);

        // Redirect to the tables index with success message
        return redirect()->route('tables.index')->with('success', 'Table created successfully.');
    }

    /**
     * Show the form for editing the specified table.
     *
     * @param \App\Models\Table $table
     * @return \Illuminate\View\View
     */
    public function edit(Table $table)
    {
        // Return the edit form view with the table data
        return view('tables.edit', compact('table'));
    }

    /**
     * Update the specified table in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Table $table
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Table $table)
    {
        // Validate input
        $request->validate([
            'table_number' => 'required|string|max:255|unique:tables,table_number,' . $table->id,
            'seating_capacity' => 'required|integer|min:1',
            'available' => 'required|boolean',
        ]);

        // Update the table data
        $table->update([
            'table_number' => $request->table_number,
            'seating_capacity' => $request->seating_capacity,
            'available' => $request->available,
        ]);

        // Redirect to the tables index with success message
        return redirect()->route('tables.index')->with('success', 'Table updated successfully.');
    }

    /**
     * Remove the specified table from storage.
     *
     * @param \App\Models\Table $table
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Table $table)
    {
        // Delete the table
        $table->delete();

        // Redirect to the tables index with success message
        return redirect()->route('tables.index')->with('success', 'Table deleted successfully.');
    }
}
