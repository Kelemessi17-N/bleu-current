
<footer class="w-full bg-white px-6 py-10">

    <!-- Main Footer -->
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">

        <!-- Logo + Slogan -->
        <div class="flex items-center gap-4">

            <a href="{{ route('Home') }}" class="flex items-center">
                <img src="{{ asset('images/blue-current-logo.png') }}"
                     alt="Blue Current"
                     class="h-12 w-auto">
            </a>

            <p class="text-sm font-medium text-[#b3c3cb]">
                Funding a cleaner ocean, together.
            </p>

        </div>

        <!-- Footer Links -->
        <div class="flex flex-wrap items-center gap-5 text-sm text-gray-700">

            <a href="{{ route('About-Us') }}" class="hover:text-[#01cbe1] transition">
                About Blue Current
            </a>

            <a href="#" class="hover:text-[#01cbe1] transition">
                Contact
            </a>

            <a href="#" class="hover:text-[#01cbe1] transition">
                Privacy
            </a>

            <span class="text-[#b3c3cb]">
                © 2026 Blue Current
            </span>

        </div>

    </div>

    <!-- Divider -->
    <div class="max-w-7xl mx-auto border-t border-gray-200 mt-8 pt-5">

        <!-- Bottom Footer -->
        <div class="flex flex-col md:flex-row justify-between gap-3 text-xs text-[#b3c3cb]">

            <p>
                Company names and figures shown are illustrative.
            </p>

            <p>
                All amounts in US dollars.
            </p>

        </div>

    </div>

</footer>
