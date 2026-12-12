<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - CGSO' : 'Chirper' }}</title>
    <link ref="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/theme.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-base-200 font-sans">

    <nav class="navbar bg-base-100 shadow-md px-4">

        <!-- Navbar Start: Logo -->
        <div class="navbar-start">
            <a href="/" class="btn btn-ghost normal-case text-lg sm:text-xl flex items-center gap-2 px-2">
                <img src="{{ asset('storage/image/cgsologo.png') }}"
                    alt="CGSO Connect Logo"
                    class="h-8 sm:h-10 w-auto object-contain">
                <span>CGSO Connect</span>
            </a>
        </div>

        <!-- Navbar Center: Desktop Menu -->
        <div class="navbar-center hidden lg:flex">
            <ul class="menu menu-horizontal px-1 gap-1">
                <li><a href="/">Home</a></li>
                <li><a href="/about">About</a></li>
                <li><a href="/system">System</a></li>
                <li><a href="/accomplishment">Accomplishment</a></li>
                <li><a href="/contactus">Contact Us</a></li>
            </ul>
        </div>

        <!-- Navbar End: Desktop Buttons + Mobile Dropdown -->
        <div class="navbar-end gap-2">

            <!-- Desktop Authentication -->
            <div class="hidden lg:flex items-center gap-2">
                <a href="#" class="btn btn-ghost btn-sm">Sign In</a>
                <a href="#" class="btn btn-primary btn-sm">Sign Up</a>
            </div>

            <!-- Mobile Dropdown -->
            <div class="dropdown dropdown-end lg:hidden">
                <label tabindex="0" role="button" 
                    class="btn btn-ghost btn-square"
                    aria-label="Open navigation menu">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-6 w-6"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </label>

                <ul tabindex="0"
                    class="menu menu-sm dropdown-content bg-base-100 rounded-box z-50 mt-3 w-56 p-3 shadow-lg gap-1">

                    <li><a href="#">Home</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Accomplishment</a></li>
                    <li><a href="#">Contact Us</a></li>

                    <li class="lg:hidden">
                        <div class="divider my-1"></div>
                    </li>

                    <li><a href="#">Sign In</a></li>
                    <li>
                        <a href="#" class="bg-primary text-primary-content">
                            Sign Up
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>

    <main class="flex-1 container mx-auto px-4 py-8">
        {{ $slot }}
    </main>

    <footer class="footer footer-center bg-base-300 text-base-content p-6">
        <aside>
            <img
                src="{{ asset('storage/image/cgsologo.png') }}"
                alt="CGSO Logo"
                class="h-12 w-auto object-contain">

            <p class="font-bold">
                CGSO Connect
            </p>

            <p class="text-sm">
                City General Services Office
                <br>
                Cagayan de Oro City
            </p>

            <p class="text-xs opacity-60">
                © {{ date('Y') }} CGSO Connect. All rights reserved.
            </p>
        </aside>
    </footer>

    
</body>
</html>