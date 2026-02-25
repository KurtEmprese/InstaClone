<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="favicon.png" type="image/x-icon">
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <title>{{ isset($title) ? $title . ' - Instaclone' : 'Instaclone' }}</title>
</head>
<body class="min-h-screen flex flex-col bg-gray-100 font-sans">
  <nav x-data="{ open: false }" class="sticky top-0 z-10 px-3 py-2 bg-white flex justify-between items-center border shadow relative">
    <a href="/" class="btn btn-secondary w-30">
      <img src="/instaclone.png" class="w-30 h-6" alt="">
    </a>

    <div class="flex items-center gap-4">
      @auth
        <div class="hidden sm:flex sm:items-center sm:ms-6">
          <x-dropdown align="right" width="48">
            <x-slot name="trigger">
              <button class="dropdown">
                <div>{{ Auth::user()->name }}</div>
                <div class="ms-1">
                  <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                  </svg>
                </div>
              </button>
            </x-slot>

            <x-slot name="content">
              <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                  onclick="event.preventDefault(); this.closest('form').submit();">
                  {{ __('Log Out') }}
                </x-dropdown-link>
              </form>
            </x-slot>
          </x-dropdown>
        </div>

        <div class="-me-2 flex items-center sm:hidden">
          <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
              <path :class="{'hidden': open, 'inline-flex': ! open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
              <path :class="{'hidden': ! open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>

        <div x-show="open"
             @click.away="open = false"
             x-transition
             class="absolute top-full right-0 mt-1 w-48 bg-white rounded-md shadow-lg border z-20 sm:hidden"
             style="display: none;">

          <div class="py-1">
            <a href="{{ route('profile.edit') }}"
               class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
              Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit"
                      class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                Log Out
              </button>
            </form>
          </div>
        </div>

      @else
        <a href="{{ route('login') }}" class="btn btn-secondary">Log in</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Sign up</a>
      @endauth
    </div>
  </nav>

  @if (session('success'))
    <div x-data="{ show: false }"
         x-init="setTimeout(() => show = true, 10); setTimeout(() => show = false, 3000)"
         x-show="show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform translate-x-full"
         x-transition:enter-end="opacity-100 transform translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-x-0"
         x-transition:leave-end="opacity-0 transform translate-x-full"
         class="toast z-10"
         style="display: none;">
      ✓ {{ session('success') }}
    </div>
  @endif

  <main class="py-8">
    {{ $slot }}
  </main>
</body>
</html>