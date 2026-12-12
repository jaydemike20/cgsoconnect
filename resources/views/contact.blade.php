<x-layout>
    <x-slot:title>
        Contact Us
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
                                <li>Contact Us</li>
                            </ul>
                        </div>

                        <span class="badge badge-secondary mb-4">
                            CONTACT US
                        </span>

                        <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                            Get in Touch with CGSO
                        </h1>

                        <p class="mt-4 text-base md:text-lg opacity-90">
                            Have a question, request, or concern? Send us a message
                            or visit the City General Services Office. We're happy
                            to help.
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

            <!-- Contact Cards -->
            <section class="mb-12">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-primary/10 text-primary p-4 rounded-full">
                                <i class="fa-solid fa-location-dot text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Address</h3>
                            <p class="text-xs text-base-content/60">
                                City General Services Office,
                                Cagayan de Oro City
                            </p>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-secondary/10 text-secondary p-4 rounded-full">
                                <i class="fa-solid fa-phone text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Phone</h3>
                            <p class="text-xs text-base-content/60">(088) 000-0000</p>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-accent/10 text-accent p-4 rounded-full">
                                <i class="fa-solid fa-envelope text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Email</h3>
                            <p class="text-xs text-base-content/60 break-all">
                                cgso@example.gov.ph
                            </p>
                        </div>
                    </div>

                    <div class="card bg-base-100 shadow-sm">
                        <div class="card-body items-center text-center p-5">
                            <div class="bg-info/10 text-info p-4 rounded-full">
                                <i class="fa-solid fa-clock text-2xl"></i>
                            </div>
                            <h3 class="font-semibold">Office Hours</h3>
                            <p class="text-xs text-base-content/60">
                                Mon - Fri<br>8:00 AM - 5:00 PM
                            </p>
                        </div>
                    </div>

                </div>
            </section>

            <!-- Form + Map -->
            <section class="mb-12">
                <div class="grid lg:grid-cols-5 gap-6">

                    <!-- Contact Form -->
                    <div class="card bg-base-100 shadow-sm lg:col-span-3">
                        <div class="card-body p-6 md:p-8">

                            <h2 class="text-2xl font-bold">Send Us a Message</h2>
                            <p class="text-base-content/60 text-sm">
                                Fill out the form and we'll get back to you as soon as possible.
                            </p>

                            @if (session('success'))
                                <div role="alert" class="alert alert-success mt-4">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>{{ session('success') }}</span>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div role="alert" class="alert alert-error mt-4">
                                    <i class="fa-solid fa-circle-exclamation"></i>
                                    <span>Please fix the errors below and try again.</span>
                                </div>
                            @endif

                            <form action="{{ url('/contact') }}" method="POST" class="mt-4 space-y-4">
                                @csrf

                                <div class="grid sm:grid-cols-2 gap-4">
                                    <label class="form-control w-full">
                                        <span class="label-text mb-1">Full Name</span>
                                        <input type="text" name="name" value="{{ old('name') }}"
                                            placeholder="Juan Dela Cruz" required
                                            class="input input-bordered w-full @error('name') input-error @enderror">
                                        @error('name')
                                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </label>

                                    <label class="form-control w-full">
                                        <span class="label-text mb-1">Email Address</span>
                                        <input type="email" name="email" value="{{ old('email') }}"
                                            placeholder="you@example.com" required
                                            class="input input-bordered w-full @error('email') input-error @enderror">
                                        @error('email')
                                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </label>
                                </div>

                                <div class="grid sm:grid-cols-2 gap-4">
                                    <label class="form-control w-full">
                                        <span class="label-text mb-1">Phone (optional)</span>
                                        <input type="tel" name="phone" value="{{ old('phone') }}"
                                            placeholder="09XX XXX XXXX"
                                            class="input input-bordered w-full @error('phone') input-error @enderror">
                                        @error('phone')
                                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </label>

                                    <label class="form-control w-full">
                                        <span class="label-text mb-1">Subject</span>
                                        <select name="subject" required
                                            class="select select-bordered w-full @error('subject') select-error @enderror">
                                            <option value="" disabled {{ old('subject') ? '' : 'selected' }}>
                                                Select a subject
                                            </option>
                                            @foreach (['General Inquiry', 'mEPROC', 'EPAMS', 'SIMP', 'AMS', 'Request for Service', 'Feedback', 'Other'] as $option)
                                                <option value="{{ $option }}" {{ old('subject') === $option ? 'selected' : '' }}>
                                                    {{ $option }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('subject')
                                            <span class="text-error text-xs mt-1">{{ $message }}</span>
                                        @enderror
                                    </label>
                                </div>

                                <label class="form-control w-full">
                                    <span class="label-text mb-1">Message</span>
                                    <textarea name="message" rows="5" required
                                        placeholder="How can we help you?"
                                        class="textarea textarea-bordered w-full @error('message') textarea-error @enderror">{{ old('message') }}</textarea>
                                    @error('message')
                                        <span class="text-error text-xs mt-1">{{ $message }}</span>
                                    @enderror
                                </label>

                                <button type="submit" class="btn btn-primary w-full sm:w-auto">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    Send Message
                                </button>
                            </form>

                        </div>
                    </div>

                    <!-- Map + extra info -->
                    <div class="lg:col-span-2 space-y-6">

                        <div class="card bg-base-100 shadow-sm overflow-hidden">
                            <div class="h-64 sm:h-72 lg:h-80 bg-base-300">
                                <iframe
                                    title="CGSO Location Map"
                                    src="https://www.google.com/maps?q=Cagayan+de+Oro+City+Hall&output=embed"
                                    class="w-full h-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen></iframe>
                            </div>
                            <div class="card-body p-5">
                                <h3 class="font-semibold">Find Us</h3>
                                <p class="text-sm text-base-content/70">
                                    Visit the City General Services Office during
                                    office hours. Please bring a valid ID for
                                    transactions.
                                </p>
                            </div>
                        </div>

                        <div class="card bg-base-100 shadow-sm">
                            <div class="card-body p-5">
                                <h3 class="font-semibold">Follow Us</h3>
                                <p class="text-sm text-base-content/70">
                                    Stay updated with our latest announcements.
                                </p>
                                <div class="flex gap-3 mt-2">
                                    <a href="#" aria-label="Facebook"
                                        class="btn btn-circle btn-outline btn-primary btn-sm">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>
                                    <a href="#" aria-label="Email"
                                        class="btn btn-circle btn-outline btn-secondary btn-sm">
                                        <i class="fa-solid fa-envelope"></i>
                                    </a>
                                </div>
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
                    Learn about our systems and services, or go back to the latest
                    updates from the City General Services Office.
                </p>

                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ url('/systems') }}" class="btn btn-secondary">
                        Explore Systems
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