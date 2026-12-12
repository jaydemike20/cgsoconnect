<x-layout>
    <x-slot:title>
        About Us
    </x-slot:title>

    <div class="min-h-screen bg-base-200">

        <!-- Page Header -->
        <section class="bg-primary text-primary-content">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
                <div class="grid md:grid-cols-2 gap-8 items-center">

                    <div>
                        <div class="breadcrumbs text-sm opacity-80">
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li>About Us</li>
                            </ul>
                        </div>

                        <span class="badge badge-secondary mb-4">
                            ABOUT CGSO
                        </span>

                        <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                            About the City General Services Office
                        </h1>

                        <p class="mt-4 text-base md:text-lg opacity-90">
                            Learn who we are, what we stand for, and how we serve
                            the people and the local government of Cagayan de Oro City.
                        </p>
                    </div>

                    <div class="hidden md:flex justify-center">
                        <div class="bg-white/10 rounded-3xl p-8 backdrop-blur-sm">
                            <img
                                src="{{ asset('storage/image/cgsologo.png') }}"
                                alt="CGSO Logo"
                                class="w-56 h-56 object-contain">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Who We Are -->
            <section class="mb-12">
                <div class="card bg-base-100 shadow-sm overflow-hidden">
                    <div class="lg:flex">
                        <figure class="lg:w-2/5 h-56 sm:h-72 lg:h-auto bg-base-300">
                            <img
                                src="{{ asset('storage/image/about-office.jpg') }}"
                                alt="CGSO Office"
                                class="w-full h-full object-cover">
                        </figure>

                        <div class="card-body lg:w-3/5 p-6 md:p-10">
                            <span class="badge badge-primary badge-outline">Who We Are</span>
                            <h2 class="text-2xl md:text-3xl font-bold">
                                Serving the City, Every Day
                            </h2>
                            <p class="text-base-content/70">
                                The City General Services Office (CGSO) of Cagayan de Oro
                                supports the day-to-day operations of the city government.
                                We manage city properties, supplies, facilities, and
                                logistical support so that every department can deliver
                                quality public service.
                            </p>
                            <p class="text-base-content/70">
                                Our team is committed to transparency, efficiency, and
                                responsive service for the people of Cagayan de Oro.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Mission & Vision -->
            <section class="mb-12">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold">Mission &amp; Vision</h2>
                    <p class="text-base-content/60">
                        The goals that guide our work.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">

                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body">
                            <div class="bg-primary/10 text-primary p-4 rounded-full w-fit">
                                <i class="fa-solid fa-bullseye text-2xl"></i>
                            </div>
                            <h3 class="card-title">Our Mission</h3>
                            <p class="text-sm text-base-content/70">
                                To provide efficient, reliable, and timely general
                                services and logistical support to all city offices,
                                ensuring the smooth delivery of public service to the
                                people of Cagayan de Oro.
                            </p>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body">
                            <div class="bg-secondary/10 text-secondary p-4 rounded-full w-fit">
                                <i class="fa-solid fa-eye text-2xl"></i>
                            </div>
                            <h3 class="card-title">Our Vision</h3>
                            <p class="text-sm text-base-content/70">
                                A model general services office that is professional,
                                transparent, and innovative, contributing to a
                                progressive and well-managed Cagayan de Oro City.
                            </p>
                        </div>
                    </div>

                </div>
            </section>

            <!-- Core Values -->
            <section class="mb-12">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold">Our Core Values</h2>
                    <p class="text-base-content/60">
                        The principles behind everything we do.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                    <div class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-primary/10 text-primary p-4 rounded-full">
                                <i class="fa-solid fa-handshake text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Integrity</h3>
                            <p class="text-xs text-base-content/60">Honest and accountable</p>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-secondary/10 text-secondary p-4 rounded-full">
                                <i class="fa-solid fa-heart text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Service</h3>
                            <p class="text-xs text-base-content/60">People come first</p>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-accent/10 text-accent p-4 rounded-full">
                                <i class="fa-solid fa-gauge-high text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Efficiency</h3>
                            <p class="text-xs text-base-content/60">Fast and dependable</p>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-info/10 text-info p-4 rounded-full">
                                <i class="fa-solid fa-eye-low-vision text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Transparency</h3>
                            <p class="text-xs text-base-content/60">Open and clear</p>
                        </div>
                    </div>

                </div>
            </section>

            <!-- Stats -->
            <section class="mb-12">
                <div class="stats stats-vertical md:stats-horizontal shadow-sm bg-base-100 w-full">
                    <div class="stat place-items-center">
                        <div class="stat-title">Divisions</div>
                        <div class="stat-value text-primary">5</div>
                        <div class="stat-desc">Working as one team</div>
                    </div>
                    <div class="stat place-items-center">
                        <div class="stat-title">Services</div>
                        <div class="stat-value text-secondary">20+</div>
                        <div class="stat-desc">For city offices and the public</div>
                    </div>
                    <div class="stat place-items-center">
                        <div class="stat-title">Dedicated Staff</div>
                        <div class="stat-value text-accent">100+</div>
                        <div class="stat-desc">Serving Cagayan de Oro</div>
                    </div>
                </div>
            </section>

            <!-- What We Do -->
            <section class="mb-12">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold">What We Do</h2>
                    <p class="text-base-content/60">
                        Our main functions and responsibilities.
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body">
                            <i class="fa-solid fa-building text-primary text-2xl"></i>
                            <h3 class="card-title text-lg">Facilities Management</h3>
                            <p class="text-sm text-base-content/70">
                                Maintenance and upkeep of city buildings, offices,
                                and public facilities.
                            </p>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body">
                            <i class="fa-solid fa-boxes-stacked text-secondary text-2xl"></i>
                            <h3 class="card-title text-lg">Property &amp; Supply</h3>
                            <p class="text-sm text-base-content/70">
                                Handling of supplies, equipment, and city property
                                inventory.
                            </p>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body">
                            <i class="fa-solid fa-truck text-accent text-2xl"></i>
                            <h3 class="card-title text-lg">Transport &amp; Logistics</h3>
                            <p class="text-sm text-base-content/70">
                                Vehicle management and logistical support for city
                                programs and activities.
                            </p>
                        </div>
                    </div>

                </div>
            </section>

            <!-- Our Team -->
            <section class="mb-12">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold">Meet Our Team</h2>
                    <p class="text-base-content/60">
                        The people behind CGSO.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">

                    @foreach ([
                        ['name' => 'Full Name', 'role' => 'City General Services Officer', 'image' => 'team1.jpg'],
                        ['name' => 'Full Name', 'role' => 'Assistant Department Head', 'image' => 'team2.jpg'],
                        ['name' => 'Full Name', 'role' => 'Division Chief', 'image' => 'team3.jpg'],
                        ['name' => 'Full Name', 'role' => 'Division Chief', 'image' => 'team4.jpg'],
                    ] as $member)
                        <div class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                            <figure class="h-40 sm:h-52 bg-base-300">
                                <img
                                    src="{{ asset('storage/image/' . $member['image']) }}"
                                    alt="{{ $member['name'] }}"
                                    class="w-full h-full object-cover">
                            </figure>
                            <div class="card-body items-center text-center p-4">
                                <h3 class="font-semibold">{{ $member['name'] }}</h3>
                                <p class="text-xs text-base-content/60">{{ $member['role'] }}</p>
                            </div>
                        </div>
                    @endforeach

                </div>
            </section>

            <!-- Contact Info -->
            <section class="mb-12">
                <div class="card bg-base-100 shadow-sm">
                    <div class="card-body p-6 md:p-10">
                        <h2 class="text-2xl font-bold mb-4">Visit or Contact Us</h2>

                        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

                            <div class="flex items-start gap-4">
                                <div class="bg-primary/10 text-primary p-3 rounded-full shrink-0">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold">Address</h3>
                                    <p class="text-sm text-base-content/70">
                                        City General Services Office,
                                        Cagayan de Oro City
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="bg-secondary/10 text-secondary p-3 rounded-full shrink-0">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold">Phone</h3>
                                    <p class="text-sm text-base-content/70">(088) 000-0000</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-4">
                                <div class="bg-accent/10 text-accent p-3 rounded-full shrink-0">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold">Email</h3>
                                    <p class="text-sm text-base-content/70 break-all">
                                        cgso@example.gov.ph
                                    </p>
                                </div>
                            </div>

                        </div>

                        <div class="mt-4 text-sm text-base-content/70">
                            <i class="fa-solid fa-clock text-primary mr-2"></i>
                            Monday to Friday, 8:00 AM - 5:00 PM
                        </div>
                    </div>
                </div>
            </section>

            <!-- Call to Action -->
            <section class="bg-primary text-primary-content rounded-2xl p-8 md:p-12 text-center">

                <h2 class="text-2xl md:text-3xl font-bold">
                    Together, Serving Cagayan de Oro!
                </h2>

                <p class="mt-3 max-w-2xl mx-auto opacity-90">
                    Have questions or concerns? Reach out to the City General
                    Services Office. We're here to help.
                </p>

                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="#" class="btn btn-secondary">
                        Contact CGSO
                    </a>
                    <a href="{{ url('/') }}"
                        class="btn btn-outline border-white text-white hover:bg-white hover:text-primary">
                        Back to Home
                    </a>
                </div>

            </section>

        </main>

    </div>
</x-layout>