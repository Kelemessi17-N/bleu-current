
<nav x-data="{ open: false }" class="bg-white">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- Left Navigation Links -->
            <div class="flex items-center space-x-8">

                <x-nav-link :href="route('Home')" :active="request()->routeIs('Home')">
                    {{ __('Home') }}
                </x-nav-link>

                <x-nav-link :href="route('Mission')" :active="request()->routeIs('Mission')">
                    {{ __('Mission') }}
                </x-nav-link>

                <x-nav-link :href="route('About-Us')" :active="request()->routeIs('About-Us')">
                    {{ __('About Us') }}
                </x-nav-link>

                <x-nav-link :href="route('Rankings')" :active="request()->routeIs('Rankings')">
                    {{ __('Rankings') }}
                </x-nav-link>

                <x-nav-link :href="route('Donate')" :active="request()->routeIs('Donate')">
                    {{ __('Donate') }}
                </x-nav-link>

            </div>

            <!-- Right Navigation Actions -->
            <div class="hidden sm:flex items-center space-x-4">

                <!-- Help Clean the Ocean -->
                <a href="{{ route('Help-clean-the-ocean') }}"
                   class="inline-flex items-center px-5 py-2 rounded-full bg-[#75c3ff] text-white text-sm font-semibold hover:bg-[#5bb5fa] transition duration-200">
                    {{ __('Help clean the ocean') }}
                </a>

                <!-- Login -->
                <a href="{{ route('login') }}"
                   class="inline-flex items-center px-5 py-2 rounded-full bg-[#75c3ff] text-white text-sm font-semibold hover:bg-[#5bb5fa] transition duration-200">
                    {{ __('Login') }}
                </a>

            </div>

            <!-- Hamburger -->
            <div class="sm:hidden flex items-center">
                <button @click="open = ! open"
                        class="p-2 rounded-md text-gray-500 hover:bg-gray-100 transition">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{'hidden': !open, 'inline-flex': open}"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>

                </button>
            </div>

        </div>
    </div>

    <div class="max-w-7xl mx-auto border-t border-gray-200 mt-8 pt-5">

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': !open}"
         class="hidden sm:hidden bg-white border-t border-gray-200">

        <div class="pt-3 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('Home')" :active="request()->routeIs('Home')">
                {{ __('Home') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('Mission')" :active="request()->routeIs('Mission')">
                {{ __('Mission') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('About-Us')" :active="request()->routeIs('About-Us')">
                {{ __('About Us') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('Rankings')" :active="request()->routeIs('Rankings')">
                {{ __('Rankings') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('Donate')" :active="request()->routeIs('Donate')">
                {{ __('Donate') }}
            </x-responsive-nav-link>

            <!-- Help Clean the Ocean -->
            <div class="px-4 py-2">
                <a href="{{ route('Help-clean-the-ocean') }}"
                   class="inline-flex items-center px-5 py-2 rounded-full bg-[#01cbe1] text-white text-sm font-semibold hover:bg-[#5bb5fa] transition">
                    {{ __('Help clean the ocean') }}
                </a>
            </div>

            <!-- Login -->
            <div class="px-4 py-2">
                <a href="{{ route('login') }}"
                   class="inline-flex items-center px-5 py-2 rounded-full bg-[#01cbe1] text-white text-sm font-semibold hover:bg-[#5bb5fa] transition">
                    {{ __('Login') }}
                </a>
            </div>

        </div>
    </div>

</nav>
