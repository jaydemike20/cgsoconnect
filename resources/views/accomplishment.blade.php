<x-layout>
    <x-slot:title>
        Accomplishments
    </x-slot:title>

    @php
        // Edit this array to add, remove, or change accomplishments.
        // 'year' and 'category' are used by the filter buttons.
        $accomplishments = [
            [
                'title'    => 'Improving City Facilities',
                'desc'     => 'Repair, maintenance, and improvement of city buildings, offices, and public facilities to keep them safe and functional.',
                'category' => 'Facilities',
                'year'     => '2026',
                'date'     => 'November 2026',
                'image'    => 'accomplishment1.jpg',
                'url'      => '#',
            ],
            [
                'title'    => 'Better Public Service',
                'desc'     => 'Initiatives that support efficient and responsive government services for the people of Cagayan de Oro.',
                'category' => 'Services',
                'year'     => '2026',
                'date'     => 'September 2026',
                'image'    => 'accomplishment2.jpg',
                'url'      => '#',
            ],
            [
                'title'    => 'Digital Systems Rollout',
                'desc'     => 'Implementation of mEPROC, EPAMS, SIMP, and AMS to modernize procurement, property, supply, and records management.',
                'category' => 'Digitalization',
                'year'     => '2026',
                'date'     => 'July 2026',
                'image'    => 'accomplishment3.jpg',
                'url'      => '#',
            ],
            [
                'title'    => 'Property and Asset Inventory',
                'desc'     => 'Completed inventory and tagging of city properties and assets for better monitoring and accountability.',
                'category' => 'Property',
                'year'     => '2025',
                'date'     => 'October 2025',
                'image'    => 'accomplishment4.jpg',
                'url'      => '#',
            ],
            [
                'title'    => 'Supply Management Improvements',
                'desc'     => 'Streamlined supply requests and issuance to ensure city offices receive what they need on time.',
                'category' => 'Services',
                'year'     => '2025',
                'date'     => 'May 2025',
                'image'    => 'accomplishment5.jpg',
                'url'      => '#',
            ],
            [
                'title'    => 'Records Digitization Program',
                'desc'     => 'Scanning and organizing office records into a secure digital archive for quick retrieval.',
                'category' => 'Digitalization',
                'year'     => '2025',
                'date'     => 'February 2025',
                'image'    => 'accomplishment6.jpg',
                'url'      => '#',
            ],
        ];

        $years = collect($accomplishments)->pluck('year')->unique()->sortDesc()->values();
        $categories = collect($accomplishments)->pluck('category')->unique()->sort()->values();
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
                                <li>Accomplishments</li>
                            </ul>
                        </div>

                        <span class="badge badge-secondary mb-4">
                            ACCOMPLISHMENTS
                        </span>

                        <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                            Our Accomplishments
                        </h1>

                        <p class="mt-4 text-base md:text-lg opacity-90">
                            A look at the projects, programs, and milestones of the
                            City General Services Office in serving Cagayan de Oro.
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

            <!-- Highlights -->
            <section class="mb-12">
                <div class="stats stats-vertical md:stats-horizontal shadow-sm bg-base-100 w-full">
                    <div class="stat place-items-center">
                        <div class="stat-title">Total Accomplishments</div>
                        <div class="stat-value text-primary">{{ count($accomplishments) }}</div>
                        <div class="stat-desc">Featured on this page</div>
                    </div>
                    <div class="stat place-items-center">
                        <div class="stat-title">Categories</div>
                        <div class="stat-value text-secondary">{{ $categories->count() }}</div>
                        <div class="stat-desc">Areas of service</div>
                    </div>
                    <div class="stat place-items-center">
                        <div class="stat-title">Latest Year</div>
                        <div class="stat-value text-accent">{{ $years->first() }}</div>
                        <div class="stat-desc">Most recent work</div>
                    </div>
                </div>
            </section>

            <!-- Filters + Grid -->
            <section class="mb-12" x-data="{ year: 'all' }">

                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-6">
                    <div>
                        <h2 class="text-2xl font-bold">All Accomplishments</h2>
                        <p class="text-base-content/60">
                            Filter by year to see what we achieved.
                        </p>
                    </div>

                    <!-- Filter buttons: scroll sideways on small screens -->
                    <div class="flex gap-2 overflow-x-auto pb-1">
                        <button type="button"
                            @click="year = 'all'"
                            :class="year === 'all' ? 'btn-primary' : 'btn-ghost'"
                            class="btn btn-sm">
                            All
                        </button>
                        @foreach ($years as $y)
                            <button type="button"
                                @click="year = '{{ $y }}'"
                                :class="year === '{{ $y }}' ? 'btn-primary' : 'btn-ghost'"
                                class="btn btn-sm">
                                {{ $y }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($accomplishments as $item)
                        <article
                            x-show="year === 'all' || year === '{{ $item['year'] }}'"
                            x-transition
                            class="card bg-base-100 shadow-sm hover:shadow-lg transition overflow-hidden">

                            <figure class="h-48 bg-base-300">
                                <img
                                    src="{{ asset('storage/image/' . $item['image']) }}"
                                    alt="{{ $item['title'] }}"
                                    class="w-full h-full object-cover">
                            </figure>

                            <div class="card-body">
                                <div class="flex justify-between items-center gap-2">
                                    <span class="badge badge-success badge-outline">
                                        {{ $item['category'] }}
                                    </span>
                                    <span class="text-xs text-base-content/50">
                                        {{ $item['date'] }}
                                    </span>
                                </div>

                                <h3 class="card-title text-lg">
                                    {{ $item['title'] }}
                                </h3>

                                <p class="text-sm text-base-content/70">
                                    {{ $item['desc'] }}
                                </p>

                                <div class="card-actions justify-end mt-3">
                                    <a href="{{ $item['url'] }}" class="btn btn-primary btn-sm">
                                        Learn More
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            <!-- Call to Action -->
            <section class="bg-primary text-primary-content rounded-2xl p-8 md:p-12 text-center">

                <h2 class="text-2xl md:text-3xl font-bold">
                    Together, Serving Cagayan de Oro!
                </h2>

                <p class="mt-3 max-w-2xl mx-auto opacity-90">
                    Follow our updates and learn more about our commitment to
                    providing quality public service.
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