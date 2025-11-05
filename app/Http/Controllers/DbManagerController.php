<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DbManagerController extends Controller
{
    public function index()
    {
        // ✅ Get all existing databases except system ones
        $databases = collect(DB::select('SHOW DATABASES'))
            ->map(fn($db) => current((array)$db))
            ->filter(fn($name) => !in_array($name, [
                'information_schema', 'performance_schema', 'mysql', 'sys'
            ]))
            ->values();

        return view('dbmanager', compact('databases'));
    }

    public function createDatabase(Request $request)
    {
        $request->validate([
            'database_name' => 'required|string|max:50|regex:/^[A-Za-z0-9_]+$/',
        ]);

        $dbName = $request->database_name;

        try {
            $exists = DB::select("SHOW DATABASES LIKE '$dbName'");
            if (!empty($exists)) {
                return back()->with('error', "❌ Database '$dbName' already exists!");
            }

            DB::statement("CREATE DATABASE `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

            return back()->with('success', "✅ Database '$dbName' created successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function deleteDatabase($dbName)
    {
        try {
            // Protect system DBs
            if (in_array($dbName, ['information_schema', 'performance_schema', 'mysql', 'sys'])) {
                return back()->with('error', "❌ You cannot delete system databases.");
            }

            DB::statement("DROP DATABASE `$dbName`");

            return back()->with('success', "🗑️ Database '$dbName' deleted successfully!");
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
