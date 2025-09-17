<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of all services.
     */
    public function index()
    {
        $services = Service::where('is_active', true)->get();
        return view('services.index', compact('services'));
    }

    /**
     * Display services by category.
     */
    public function byCategory($category)
    {
        $services = Service::where('category', $category)
                          ->where('is_active', true)
                          ->get();
        
        return view('services.index', compact('services', 'category'));
    }

    /**
     * Display the specified service.
     */
    public function show(Service $service)
    {
        if (!$service->is_active) {
            abort(404);
        }

        return view('services.show', compact('service'));
    }
}