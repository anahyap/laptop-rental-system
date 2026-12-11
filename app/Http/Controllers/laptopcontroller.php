<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Laptop;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
=======
use App\Models\laptop;
use Illuminate\Http\Request;
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66

class laptopcontroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
<<<<<<< HEAD
    public function index(): View
    {
        $items = Laptop::all();
=======
    public function index()
    {
        $items = laptop::all();
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66

        return view('laptops.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
<<<<<<< HEAD
    public function create(): View
=======
    public function create()
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
    {
        return view('laptops.create');
    }

    /**
     * Store a newly created resource in storage.
     */
<<<<<<< HEAD
    public function store(Request $request): RedirectResponse
=======
    public function store(Request $request)
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
    {
        $validated = $request->validate([
            'brand' => 'required|string',
            'model' => 'required|string',
            'serial_number' => 'required|string',
<<<<<<< HEAD
            'daily_rate' => 'required|numeric',
            'is_available' => 'required|boolean',
        ]);

        Laptop::create($validated);
=======
            'daily_rate' => 'required|float',
            'is_available' => 'required|boolean',
        ]);

        laptop::create($validated);
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66

        return redirect()->route('laptops.index');
    }

    /**
     * Display the specified resource.
     */
<<<<<<< HEAD
    public function show(Laptop $laptop): View
=======
    public function show(laptop $laptop)
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
    {
        return view('laptops.show', compact('laptop'));
    }

    /**
     * Show the form for editing the specified resource.
     */
<<<<<<< HEAD
    public function edit(Laptop $laptop): View
    {
        /** @var view-string $view */
        $view = 'laptops.edit';

        return view($view, compact('laptop'));
=======
    public function edit(laptop $laptop)
    {
        return view('laptops.edit', compact('laptop'));
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
    }

    /**
     * Update the specified resource in storage.
     */
<<<<<<< HEAD
    public function update(Request $request, Laptop $laptop): RedirectResponse
=======
    public function update(Request $request, laptop $laptop)
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
    {
        $validated = $request->validate([
            'brand' => 'required|string',
            'model' => 'required|string',
            'serial_number' => 'required|string',
            'daily_rate' => 'required|numeric',
            'is_available' => 'required|boolean',
        ]);

        $laptop->update($validated);

        return redirect()->route('laptops.index');
    }

    /**
     * Remove the specified resource from storage.
     */
<<<<<<< HEAD
    public function destroy(Laptop $laptop): RedirectResponse
=======
    public function destroy(laptop $laptop)
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
    {
        $laptop->delete();

        return redirect()->route('laptops.index');
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
