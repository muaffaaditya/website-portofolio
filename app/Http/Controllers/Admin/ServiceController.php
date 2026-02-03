<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index()
    {
        $heading = DB::table('service_headings')->first();
        $services = DB::table('services')->get();
        return view('admin.services.index', compact('heading', 'services'));
    }

    public function updateHeading(Request $request)
    {
        $request->validate([
            'quote_first' => 'required|string',
            'quote_highlight' => 'required|string',
            'description' => 'required|string',
        ]);

        DB::table('service_headings')->updateOrInsert(['id' => 1], [
            'quote_first' => $request->quote_first,
            'quote_highlight' => $request->quote_highlight,
            'description' => $request->description,
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Heading Layanan berhasil diperbarui!');
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        DB::table('services')->insert([
            'title' => $request->title,
            'description' => $request->description,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Layanan baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $service = DB::table('services')->where('id', $id)->first();
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        DB::table('services')->where('id', $id)->update([
            'title' => $request->title,
            'description' => $request->description,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Data Layanan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('services')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Layanan berhasil dihapus!');
    }
}