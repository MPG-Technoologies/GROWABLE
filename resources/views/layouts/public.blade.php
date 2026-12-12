@props([
    'title' => null,
    'navActive' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    @include('partials.head', ['title' => $title, 'siteName' => 'Growable'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500;1,9..144,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --growable-serif: "Fraunces", Georgia, serif; }
        body { font-family: "Plus Jakarta Sans", sans-serif; }
        .font-editorial { font-family: var(--growable-serif); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { scrollbar-width: none; }
    </style>
</head>
<body class="min-h-screen bg-white text-zinc-900 antialiased dark:bg-brand-dark dark:text-zinc-100">
    @include('layouts.public.header', ['navActive' => $navActive])

    <main>
        {{ $slot }}
    </main>

    @include('layouts.public.footer')

    @fluxScripts
</body>
</html>
