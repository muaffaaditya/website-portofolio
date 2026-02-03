<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index() 
    {
        // Menghitung data secara dinamis dari database
        $projectCount = DB::table('projects')->count();
        $unreadMessages = DB::table('contacts')->where('is_read', false)->count();
        $serviceCount = DB::table('services')->count();

        // Mengirimkan data ke view
        return view('admin.dashboard', compact(
            'projectCount', 
            'unreadMessages', 
            'serviceCount'
        ));
    }
}