<?php

namespace App\Livewire\Actions;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
<<<<<<< HEAD
=======
use Livewire\Features\SupportRedirects\Redirector;
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66

class Logout
{
    /**
     * Log the current user out of the application.
     */
<<<<<<< HEAD
    public function __invoke(): RedirectResponse
=======
    public function __invoke(): Redirector|RedirectResponse
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
    {
        Auth::guard('web')->logout();

        Session::invalidate();
        Session::regenerateToken();

        return redirect('/');
    }
}
