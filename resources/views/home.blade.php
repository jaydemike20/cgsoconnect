
<x-layout>
    <x-slot:title>
        Home Feed
    </x-slot:title>
    <div class="min-h-screen bg-base-200">

        <!-- Hero / Welcome Section -->
        <section class="bg-primary text-primary-content">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-16">
                <div class="grid md:grid-cols-2 gap-8 items-center">

                    <div>
                        <span class="badge badge-secondary mb-4">
                            CGSO CONNECT
                        </span>

                        <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                            Welcome to CGSO Connect!
                        </h1>

                        <p class="mt-4 text-base md:text-lg opacity-90">
                            Your connection to the City General Services Office
                            of Cagayan de Oro City. Stay informed with our latest
                            announcements, programs, services, and accomplishments.
                        </p>

                        <div class="flex flex-wrap gap-3 mt-6">
                            <a href="#announcements" class="btn btn-secondary">
                                Latest Updates
                            </a>

                            <a href="#services"
                                class="btn btn-outline border-white text-white hover:bg-white hover:text-primary">
                                Explore Services
                            </a>
                        </div>
                    </div>

                    <div class="hidden md:flex justify-center">
                        <div class="bg-white/10 rounded-3xl p-8 backdrop-blur-sm">
                            <img
                                src="{{ asset('storage/image/cgsologo.png') }}"
                                alt="CGSO Logo"
                                class="w-64 h-64 object-contain">
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

            <!-- Quick Access -->
            <section id="services" class="mb-12">

                <div class="mb-6">
                    <h2 class="text-2xl font-bold">Quick Access</h2>
                    <p class="text-base-content/60">
                        Explore our office services and information.
                    </p>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                    <a href="#" class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-primary/10 text-primary p-4 rounded-full">
                                <i class="fa-solid fa-bullhorn text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Announcements</h3>
                            <p class="text-xs text-base-content/60">
                                Latest office updates
                            </p>
                        </div>
                    </a>

                    <a href="#" class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-secondary/10 text-secondary p-4 rounded-full">
                                <i class="fa-solid fa-briefcase text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Services</h3>
                            <p class="text-xs text-base-content/60">
                                Office services
                            </p>
                        </div>
                    </a>

                    <a href="#" class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-accent/10 text-accent p-4 rounded-full">
                                <i class="fa-solid fa-chart-line text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Accomplishments</h3>
                            <p class="text-xs text-base-content/60">
                                Our achievements
                            </p>
                        </div>
                    </a>

                    <a href="#" class="card bg-base-100 shadow-sm hover:shadow-lg transition">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-info/10 text-info p-4 rounded-full">
                                <i class="fa-solid fa-envelope text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Contact Us</h3>
                            <p class="text-xs text-base-content/60">
                                Get in touch
                            </p>
                        </div>
                    </a>

                </div>
            </section>

            <!-- Announcements -->
            <section id="announcements" class="mb-12">

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold">Latest Announcements</h2>
                        <p class="text-base-content/60">
                            Stay updated with important office announcements.
                        </p>
                    </div>

                    <a href="#" class="btn btn-ghost btn-sm text-primary">
                        View All
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- Announcement 1 -->
                    <article class="card bg-base-100 shadow-sm overflow-hidden">
                        <figure class="h-48 bg-base-300">
                            <img
                                src="{{ asset('storage/image/announcement1.jpg') }}"
                                alt="Office Announcement"
                                class="w-full h-full object-cover">
                        </figure>

                        <div class="card-body">
                            <div class="flex justify-between items-center">
                                <span class="badge badge-primary badge-outline">
                                    Announcement
                                </span>
                                <span class="text-xs text-base-content/50">
                                    December 10, 2026
                                </span>
                            </div>

                            <h3 class="card-title text-lg">
                                Important Office Advisory
                            </h3>

                            <p class="text-sm text-base-content/70">
                                Please stay informed about the latest office
                                activities, schedules, and important updates.
                            </p>

                            <div class="card-actions justify-end mt-3">
                                <a href="#" class="btn btn-primary btn-sm">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </article>

                    <!-- Announcement 2 -->
                    <article class="card bg-base-100 shadow-sm overflow-hidden">
                        <figure class="h-48 bg-base-300">
                            <img
                                src="{{ asset('storage/image/announcement2.jpg') }}"
                                alt="Community Activity"
                                class="w-full h-full object-cover">
                        </figure>

                        <div class="card-body">
                            <div class="flex justify-between items-center">
                                <span class="badge badge-secondary badge-outline">
                                    Activity
                                </span>
                                <span class="text-xs text-base-content/50">
                                    December 8, 2026
                                </span>
                            </div>

                            <h3 class="card-title text-lg">
                                CGSO Office Activities
                            </h3>

                            <p class="text-sm text-base-content/70">
                                Discover the recent activities and initiatives
                                conducted by the City General Services Office.
                            </p>

                            <div class="card-actions justify-end mt-3">
                                <a href="#" class="btn btn-primary btn-sm">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </article>

                    <!-- Announcement 3 -->
                    <article class="card bg-base-100 shadow-sm overflow-hidden">
                        <figure class="h-48 bg-base-300">
                            <img
                                src="{{ asset('storage/image/announcement3.jpg') }}"
                                alt="Public Service"
                                class="w-full h-full object-cover">
                        </figure>

                        <div class="card-body">
                            <div class="flex justify-between items-center">
                                <span class="badge badge-accent badge-outline">
                                    Information
                                </span>
                                <span class="text-xs text-base-content/50">
                                    December 5, 2026
                                </span>
                            </div>

                            <h3 class="card-title text-lg">
                                Public Service Information
                            </h3>

                            <p class="text-sm text-base-content/70">
                                Learn more about the programs and services
                                available to the people of Cagayan de Oro.
                            </p>

                            <div class="card-actions justify-end mt-3">
                                <a href="#" class="btn btn-primary btn-sm">
                                    Read More
                                </a>
                            </div>
                        </div>
                    </article>

                </div>
            </section>

            <!-- Featured Accomplishments -->
            <section class="mb-12">

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold">
                            Featured Accomplishments
                        </h2>
                        <p class="text-base-content/60">
                            Highlighting our commitment to public service.
                        </p>
                    </div>

                    <a href="#" class="btn btn-ghost btn-sm text-primary">
                        View All
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="grid md:grid-cols-2 gap-6">

                    <div class="card bg-base-100 shadow-sm overflow-hidden">
                        <div class="md:flex">
                            <figure class="md:w-2/5 h-52 md:h-auto">
                                <img
                                    src="{{ asset('storage/image/accomplishment1.jpg') }}"
                                    alt="CGSO Accomplishment"
                                    class="w-full h-full object-cover">
                            </figure>

                            <div class="card-body md:w-3/5">
                                <span class="badge badge-success badge-outline">
                                    Accomplishment
                                </span>

                                <h3 class="card-title">
                                    Improving City Facilities
                                </h3>

                                <p class="text-sm text-base-content/70">
                                    Showcasing efforts to maintain and improve
                                    city facilities and public infrastructure.
                                </p>

                                <a href="#" class="link link-primary text-sm">
                                    Learn More
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm overflow-hidden">
                        <div class="md:flex">
                            <figure class="md:w-2/5 h-52 md:h-auto">
                                <img
                                    src="{{ asset('storage/image/accomplishment2.jpg') }}"
                                    alt="Public Service Accomplishment"
                                    class="w-full h-full object-cover">
                            </figure>

                            <div class="card-body md:w-3/5">
                                <span class="badge badge-success badge-outline">
                                    Accomplishment
                                </span>

                                <h3 class="card-title">
                                    Better Public Service
                                </h3>

                                <p class="text-sm text-base-content/70">
                                    Highlighting initiatives that support
                                    efficient and responsive government services.
                                </p>

                                <a href="#" class="link link-primary text-sm">
                                    Learn More
                                </a>
                            </div>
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
                    Stay connected with the City General Services Office.
                    Follow our updates and learn more about our commitment
                    to providing quality public service.
                </p>

                <div class="mt-6">
                    <a href="#" class="btn btn-secondary">
                        Contact CGSO
                    </a>
                </div>

            </section>

        </main>

    </div>
</x-layout>
