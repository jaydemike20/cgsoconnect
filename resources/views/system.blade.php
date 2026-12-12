<x-layout>
    <x-slot:title>
        CGSO Systems
    </x-slot:title>

    @php
        $systems = [
            [
                'code'  => 'mEPROC',
                'name'  => 'Modernized Electronic Procurement System',
                'desc'  => 'Manage procurement activities electronically, from purchase requests to bidding and award, for faster and more transparent transactions.',
                'icon'  => 'fa-cart-shopping',
                'color' => 'primary',
                'url'   => '#', // TODO: link to mEPROC
                'features' => ['Online purchase requests', 'Bidding and award tracking', 'Procurement monitoring'],
            ],
            [
                'code'  => 'EPAMS',
                'name'  => 'Electronic Property and Asset Management System',
                'desc'  => 'Record, track, and monitor city properties and assets, including their assignment, condition, and movement.',
                'icon'  => 'fa-building-columns',
                'color' => 'secondary',
                'url'   => '#', // TODO: link to EPAMS
                'features' => ['Property and asset registry', 'Assignment and transfer tracking', 'Condition monitoring'],
            ],
            [
                'code'  => 'SIMP',
                'name'  => 'Supply Inventory Management System',
                'desc'  => 'Keep accurate records of office supplies and materials, including stock levels, issuances, and replenishment.',
                'icon'  => 'fa-boxes-stacked',
                'color' => 'accent',
                'url'   => '#', // TODO: link to SIMP
                'features' => ['Real-time stock levels', 'Supply issuance records', 'Replenishment alerts'],
            ],
            [
                'code'  => 'AMS',
                'name'  => 'Archive Management System',
                'desc'  => 'Store, organize, and retrieve office records and documents securely in one digital archive.',
                'icon'  => 'fa-folder-open',
                'color' => 'info',
                'url'   => '#', // TODO: link to AMS
                'features' => ['Digital document storage', 'Quick search and retrieval', 'Organized record keeping'],
            ],
        ];
    @endphp

    <div class="min-h-screen bg-base-200">

        <!-- Page Header -->
        <section class="bg-primary text-primary-content">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
                <div class="grid md:grid-cols-2 gap-8 items-center">

                    <div>
                        <div class="breadcrumbs text-sm opacity-80">
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li>Systems</li>
                            </ul>
                        </div>

                        <span class="badge badge-secondary mb-4">
                            CGSO SYSTEMS
                        </span>

                        <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                            Our Information Systems
                        </h1>

                        <p class="mt-4 text-base md:text-lg opacity-90">
                            Access the digital systems of the City General Services
                            Office that power procurement, property, supply, and
                            records management.
                        </p>

                        <div class="flex flex-wrap gap-3 mt-6">
                            <a href="#systems" class="btn btn-secondary">
                                Browse Systems
                            </a>
                        </div>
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

            <!-- Quick Navigation -->
            <section class="mb-12">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold">Quick Access</h2>
                    <p class="text-base-content/60">
                        Choose a system to open.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach ($systems as $system)
                        <a href="{{ $system['url'] }}"
                            class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                            <div class="card-body items-center text-center p-5">
                                <div class="bg-{{ $system['color'] }}/10 text-{{ $system['color'] }} p-4 rounded-full">
                                    <i class="fa-solid {{ $system['icon'] }} text-2xl"></i>
                                </div>
                                <h3 class="font-semibold">{{ $system['code'] }}</h3>
                                <p class="text-xs text-base-content/60">Open system</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>

            <!-- System Details -->
            <section id="systems" class="mb-12">
                <div class="mb-6">
                    <h2 class="text-2xl font-bold">All Systems</h2>
                    <p class="text-base-content/60">
                        Learn what each system does before you sign in.
                    </p>
                </div>

                <div class="grid md:grid-cols-2 gap-6">
                    @foreach ($systems as $system)
                        <article class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                            <div class="card-body p-6 md:p-8">

                                <div class="flex items-start gap-4">
                                    <div class="bg-{{ $system['color'] }}/10 text-{{ $system['color'] }} p-4 rounded-2xl shrink-0">
                                        <i class="fa-solid {{ $system['icon'] }} text-3xl"></i>
                                    </div>

                                    <div class="min-w-0">
                                        <span class="badge badge-{{ $system['color'] }} badge-outline mb-2">
                                            {{ $system['code'] }}
                                        </span>
                                        <h3 class="card-title text-lg leading-snug">
                                            {{ $system['name'] }}
                                        </h3>
                                    </div>
                                </div>

                                <p class="text-sm text-base-content/70 mt-2">
                                    {{ $system['desc'] }}
                                </p>

                                <ul class="mt-3 space-y-2 text-sm">
                                    @foreach ($system['features'] as $feature)
                                        <li class="flex items-center gap-2">
                                            <i class="fa-solid fa-circle-check text-{{ $system['color'] }}"></i>
                                            <span>{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="card-actions justify-end mt-4">
                                    <a href="{{ $system['url'] }}" class="btn btn-primary btn-sm w-full sm:w-auto">
                                        Open {{ $system['code'] }}
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>

                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- Help / Call to Action -->
            <section class="bg-primary text-primary-content rounded-2xl p-8 md:p-12 text-center">

                <h2 class="text-2xl md:text-3xl font-bold">
                    Need Help Accessing a System?
                </h2>

                <p class="mt-3 max-w-2xl mx-auto opacity-90">
                    For account requests, technical concerns, or questions about
                    any of our systems, please contact the City General Services Office.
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