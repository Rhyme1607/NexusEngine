<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
public function showProfile()
    {
        // Fetch the very first applicant from the database!
        $user = \App\Models\Applicant::first();
        return view('nexusengine-demo', ['name' => $user->name, 'role' => $user->role, 'company' => $user->company]);
    }
public function apiProfile()
    {
        // Fetch all applicants from the database
        // Look for 'applicants_data' in the cache. 
        // If it's not there, run the database query and remember it for 60 seconds!
        $users = Cache::remember('applicants_data', 60, function () {
            return \App\Models\Applicant::all();
        });
        
        // Return it as a JSON API response!
        return response()->json([
            'success' => true,
            'message' => 'Data fetched successfully',
            'data' => $users
        ]);
    }

}
