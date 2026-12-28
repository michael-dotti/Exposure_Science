@props([
    'file',
    'text' => null,
    'buttonText' => 'Apri',
])

<div
    {{ $attributes->class([
        'flex flex-col items-start gap-3 mt-2'
    ]) }}
>
    @if ($text)
        <p class="max-w-md text-base font-medium leading-6 text-gray-200">
            {{ $text }}
        </p>
    @endif

    <x-primary-link-button
        :href="route('files.show', $file->id)" 
        :title="$file->file_name" 
        target="_blank" 
        rel="noopener noreferrer" 
        icon="fa-solid fa-arrow-up-right-from-square"
    >
        {{ $buttonText }}
    </x-primary-link-button>
</div>