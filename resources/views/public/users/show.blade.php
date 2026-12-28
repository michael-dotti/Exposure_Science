<x-layout-public>
    <x-slot:title>
        {{ $user->name }} {{ $user->surname }}
    </x-slot:title>

    <x-slot:heading>
        <div class="mx-auto w-full max-w-6xl px-4 py-6 text-center sm:px-6 lg:px-8">

            <h1 class="wrap-break-word text-3xl font-bold leading-tight text-amber-300">
                {{ $user->name }} {{ $user->surname }}
            </h1>

            <p class="mt-2 text-base text-gray-300">
                @if ($user->hasRole('admin'))
                    Team Leader
                @elseif ($user->hasRole('teacher'))
                    Docente
                @else
                    Membro del Team
                @endif
            </p>

        </div>
    </x-slot:heading>

    <main class="mx-auto w-full max-w-6xl px-4 py-8 sm:px-6 lg:px-8">

        {{-- Pulsante fuori dalla scheda --}}
        <div class="mb-8">
            <x-public-button-back
                title="Torna al team"
                :href="route('public.users.index')"
            />
        </div>

        <article class="overflow-hidden rounded-2xl border border-white/10 bg-gray-800 shadow-2xl">

            {{-- Profilo --}}
            <section class="grid grid-cols-1 items-center gap-8 p-7 sm:p-9 lg:grid-cols-[minmax(0,1fr)_220px] lg:p-12">

                <div class="min-w-0 lg:pr-6">

                    <div>
                        <p class="mb-3 text-xs font-bold uppercase tracking-[0.22em] text-gray-400">
                            Descrizione
                        </p>

                        <p class="max-w-3xl wrap-break-word text-base font-medium leading-7 text-gray-100">
                            {{ $user->bio ?: 'Nessuna descrizione disponibile.' }}
                        </p>
                    </div>

                </div>

                {{-- Foto --}}
                <div class="flex justify-center lg:justify-end">
                    <div class="shrink-0">
                        <img
                            src="{{ $user->profilePhotoUrl }}"
                            alt="Foto di {{ $user->name }} {{ $user->surname }}"
                            class="h-48 w-48 rounded-full object-cover border-2 
                            border-slate-600 bg-slate-900 shadow-md"
                        >
                    </div>
                </div>

            </section>

            {{-- Corsi insegnati --}}
            @if($user->can('teaching'))   
                <section class="border-t border-white/10 bg-gray-900/40 px-6 py-5 sm:px-8">

                    {{-- Intestazione compatta --}}
                    <div class="mb-4 flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-sm text-cyan-400">
                            <i
                                class="fa-solid fa-graduation-cap"
                                aria-hidden="true"
                            ></i>
                        </span>

                        <h2 class="text-base font-bold text-white">
                            Corsi insegnati
                        </h2>
                    </div>

                    {{-- Elenco dei corsi --}}
                    @if ($user->courses->isNotEmpty())
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                            @foreach ($user->courses as $course)
                                <a
                                    href="{{ route('public.courses.show', $course) }}"
                                    title="Visualizza il corso {{ $course->title }}"
                                    class="group flex min-w-0 items-center gap-3
                                        rounded-xl border border-white/10
                                        bg-gray-800 px-4 py-3
                                        transition
                                        hover:-translate-y-0.5
                                        hover:border-cyan-400/30
                                        hover:bg-gray-700"
                                >
                                    {{-- Icona --}}
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-cyan-500/10 text-sm text-cyan-400 transition group-hover:bg-cyan-500 group-hover:text-white">
                                        <i
                                            class="fa-solid fa-book-open"
                                            aria-hidden="true"
                                        ></i>
                                    </span>

                                    {{-- Titolo e codice --}}
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-white">
                                            {{ $course->title }}
                                        </span>

                                        <span class="mt-0.5 block truncate text-[11px] text-gray-400">
                                            {{ $course->code }}
                                        </span>
                                    </span>

                                    {{-- Freccia --}}
                                    <i
                                        class="fa-solid fa-chevron-right shrink-0
                                            text-2xs text-gray-500 transition
                                            group-hover:translate-x-0.5
                                            group-hover:text-cyan-400"
                                        aria-hidden="true"
                                    ></i>
                                </a>
                            @endforeach

                        </div>
                    @else
                        <div class="rounded-xl border border-dashed border-white/10 bg-gray-800/50 px-4 py-4 text-center">
                            <p class="text-sm italic text-gray-400">
                                Nessun corso associato.
                            </p>
                        </div>
                    @endif

                </section>
            @endif

            {{-- Contatti e curriculum --}}
            <section class="border-t border-white/10 bg-gray-900/60 p-5 lg:p-6">

                <div
                    @class([
                        'grid grid-cols-1 items-stretch gap-5',
                        'xl:grid-cols-2' => $user->curriculum,
                    ])
                >
                    {{-- Contatti --}}
                    <section class="flex h-full flex-col rounded-xl border border-white/5 bg-gray-800 p-6 shadow-lg">

                        <h2 class="mb-5 text-lg font-bold uppercase tracking-wide text-white">
                            Contatti
                        </h2>

                        <div class="flex flex-1 flex-col gap-3">
                            <div class="grid w-full grid-cols-1 items-center gap-5 sm:grid-cols-[52px_minmax(0,1fr)_auto] bg-gray-900/50 p-4 transition rounded-xl">
                                
                                <span class="mx-auto flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-cyan-500/15 text-3xl text-cyan-400 transition group-hover:bg-cyan-500 group-hover:text-white sm:mx-0 sm:h-11 sm:w-11 sm:text-base"> 
                                    <i
                                        class="fa-regular fa-envelope"
                                        aria-hidden="true"
                                    ></i>
                                </span>

                                <span class="min-w-0 text-center sm:text-left">
                                    <span class="block text-xs font-bold uppercase tracking-wider text-gray-400">
                                        E-mail
                                    </span>

                                    <span class="mt-1 block break-all font-semibold text-gray-100 group-hover:text-cyan-400 truncate">
                                        {{ $user->email }}
                                    </span>
                                </span>

                                <x-primary-link-button
                                    href="mailto:{{ $user->email }}" 
                                    rel="noopener noreferrer" 
                                    icon="fa-solid fa-arrow-up-right-from-square"
                                    class="mx-auto sm:mx-0"
                                >
                                    Apri posta
                                </x-primary-link-button>
                                
                            </div>
                            @if ($user->website)
                                
                                <div class="grid w-full grid-cols-1 items-center gap-5 sm:grid-cols-[52px_minmax(0,1fr)_auto] bg-gray-900/50 p-4 transition rounded-xl">
                                    <span class="mx-auto flex h-16 w-16 shrink-0 items-center justify-center rounded-xl bg-cyan-500/15 text-3xl text-cyan-400 transition group-hover:bg-cyan-500 group-hover:text-white sm:mx-0 sm:h-11 sm:w-11 sm:text-base">  <i
                                            class="fa-solid fa-globe"
                                            aria-hidden="true"
                                        ></i>
                                    </span>

                                    <span class="min-w-0 text-center sm:text-left">
                                        <span class="block text-xs font-bold uppercase tracking-wider text-gray-400">
                                            Sito web
                                        </span>

                                        <span class="mt-1 block break-all font-semibold text-gray-100 group-hover:text-cyan-400 truncate"
                                        title="{{ $user->website }}">
                                            {{ $user->website }}
                                        </span>
                                    </span>

                                    <x-primary-link-button
                                        :href="$user->website" 
                                        rel="noopener noreferrer"
                                        :title="$user->website"
                                        target="_blank"
                                        icon="fa-solid fa-arrow-up-right-from-square"
                                        class="mx-auto sm:mx-0"
                                    >
                                        Apri posta
                                    </x-primary-link-button>
                                </div>
                                
                            @endif

                        </div>
                    </section>

                    {{-- Curriculum --}}
                    @if ($user->curriculum)
                        <section class="flex h-full flex-col rounded-xl border border-white/5 bg-gray-800 p-6 shadow-lg">

                            <h2 class="mb-5 text-lg font-bold uppercase tracking-wide text-white">
                                Curriculum Vitae
                            </h2>

                            <div class="items-start rounded-xl bg-gray-900/50 p-4">

                                <div class="grid w-full grid-cols-1 items-center gap-5 sm:grid-cols-[52px_minmax(0,1fr)_auto]">

                                    
                                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-xl bg-amber-400/15 text-3xl text-amber-400 sm:mx-0 sm:h-13 sm:w-13 sm:text-xl">
                                        <i
                                            class="fa-regular fa-file-lines"
                                            aria-hidden="true"
                                        ></i>
                                    </div>

                                    <p class="min-w-0 text-center text-base font-medium leading-7 text-gray-200 sm:text-left sm:text-sm sm:leading-6">
                                        Curriculum di

                                        <span class="block wrap-break-word font-bold text-white">
                                            {{ $user->name }} {{ $user->surname }}
                                        </span>
                                    </p>

                                    <x-button-open-file
                                        :file="$user->curriculum"
                                        class="mx-auto items-center sm:mx-0 sm:items-start sm:mt-0"
                                    />

                                </div>
                            </div>
                        </section>
                    @endif

                </div>
            </section>

        </article>
    </main>
</x-layout-public>