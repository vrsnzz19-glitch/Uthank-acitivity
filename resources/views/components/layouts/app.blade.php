@props(['title'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | UThank</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-neutral-50 font-sans text-neutral-950 antialiased">
        <header class="border-b border-neutral-200 bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-8">
                <a href="{{ route('loans.index') }}" class="text-lg font-bold tracking-tight text-neutral-950">
                    UThank
                </a>

                <nav aria-label="Main navigation" class="flex items-center gap-1">
                    <a href="{{ route('loans.index') }}"
                        @if (request()->routeIs('loans.*')) aria-current="page" @endif
                        class="rounded-lg px-4 py-2.5 text-sm font-medium text-neutral-600 transition hover:bg-neutral-100 hover:text-black aria-[current=page]:bg-neutral-950 aria-[current=page]:text-white">
                        Loans
                    </a>
                    <a href="{{ route('debtors.index') }}"
                        @if (request()->routeIs('debtors.*')) aria-current="page" @endif
                        class="rounded-lg px-4 py-2.5 text-sm font-medium text-neutral-600 transition hover:bg-neutral-100 hover:text-black aria-[current=page]:bg-neutral-950 aria-[current=page]:text-white">
                        Debtors
                    </a>
                    <a href="{{ route('reports.daily-collection') }}"
                        @if (request()->routeIs('reports.daily-collection')) aria-current="page" @endif
                        class="rounded-lg px-4 py-2.5 text-sm font-medium text-neutral-600 transition hover:bg-neutral-100 hover:text-black aria-[current=page]:bg-neutral-950 aria-[current=page]:text-white">
                        Daily Collection
                    </a>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 py-8 sm:px-8 sm:py-10">
            {{ $slot }}
        </main>
    </body>
</html>
