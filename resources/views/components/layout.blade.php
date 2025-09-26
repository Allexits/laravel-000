<!DOCTYPE html>
<html lang='en' data-theme='lofi'>
    <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>{{isset($title)? $title : ''}}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5.1.14/daisyui.min.css" rel="stylesheet" type="text/css">
        <link href="https://cdn.jsdelivr.net/npm/daisyui@5.1.14/themes/css" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])

    </head>
    <body class='min-h-screen flex flex-col bg-basee-200 font-sans'>
        <nav class='navbar bg-base-100'>
            <div class="navbar-start">
                <a href="/" class="btn btn-ghost text-xl">Chirper</a>
            </div>
            <div class="navbar-end gap-2">
                <a href="/" class="btn btn-ghost btn-sm">Sign In</a>
                <a href="/" class="btn btn-primary btn-sm">Sign Up</a>
            </div>
        </nav>
        <main class="flex-1 container mx-auto px-4 py-8">
            {{ $slot }}
        </main>
        <footer class="footerf footer-center p-5 bg-base-300 text-base-content text-xs">
            <div>
                <p>Foter</p>
            </div>
        </footer>
        
    </body>
    <script src="https://cdn.jsdelivr.net/npm/daisyui@5.1.14/index.min.js"></script>
</html>
