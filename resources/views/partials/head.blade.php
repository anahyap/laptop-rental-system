<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">

@fonts

<<<<<<< HEAD
@vite(['resources/css/app.css', 'resources/js/app.tsx'])
=======
@vite(['resources/css/app.css', 'resources/js/app.js'])
>>>>>>> d226ccbd0c6dea1d7962d1a3e05d426a382d4a66
@fluxAppearance
