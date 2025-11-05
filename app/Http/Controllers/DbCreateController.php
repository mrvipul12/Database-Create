<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class DbCreateController extends Controller
{
    public function index()
    {
        return view('dbcreate');
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_name' => 'required|string|max:50',
            'fields' => 'required|string',
        ]);

        $tableName = $request->table_name;
        $fields = array_map('trim', explode(',', $request->fields));

        if (Schema::hasTable($tableName)) {
            return back()->with('error', '❌ Table already exists!');
        }

        try {
            Schema::create($tableName, function (Blueprint $table) use ($fields) {
                $table->id();
                foreach ($fields as $field) {
                    $table->string($field)->nullable();
                }
                $table->timestamps();
            });

            return back()->with('success', "✅ Table '$tableName' created successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
