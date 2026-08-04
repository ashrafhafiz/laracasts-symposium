<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Talk Details') }}
            </h2>

            <a href="{{ route('talks.index') }}" class="text-sm font-semibold text-gray-600 hover:text-indigo-600">
                {{ __('← Back to Talks') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            @php
                $badgeClasses = match ($talk->type) {
                    \App\Enums\TalkType::LIGHTNING->value => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                    \App\Enums\TalkType::STANDARD->value => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                    \App\Enums\TalkType::KEYNOTE->value => 'bg-purple-50 text-purple-700 ring-purple-600/20',
                    default => 'bg-gray-50 text-gray-700 ring-gray-600/20',
                };
            @endphp

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5">
                <div class="flex flex-col gap-y-4 p-6">
                    <div class="flex items-start justify-between gap-x-2">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $talk->title }}</h3>
                        <span
                            class="{{ $badgeClasses }} inline-flex shrink-0 items-center rounded-full px-2 py-1 text-xs font-medium ring-1 ring-inset"
                        >
                            {{ ucfirst($talk->type) }}
                        </span>
                    </div>

                    @if ($talk->length)
                        <p class="flex items-center gap-x-1.5 text-sm text-gray-500">
                            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path
                                    fill-rule="evenodd"
                                    d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .27.108.53.3.721l3.5 3.5a.75.75 0 1 0 1.06-1.06l-3.36-3.361V5Z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            {{ $talk->length }} {{ __('minutes') }}
                        </p>
                    @endif

                    @if ($talk->abstract)
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">{{ __('Abstract') }}</h4>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-600">{{ $talk->abstract }}</p>
                        </div>
                    @endif

                    @if ($talk->organizer_notes)
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">{{ __('Organizer Notes') }}</h4>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-600">{{ $talk->organizer_notes }}</p>
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-end gap-x-3 border-t border-gray-100 bg-gray-50/60 px-6 py-4">
                    <a
                        href="{{ route('talks.edit', $talk) }}"
                        class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition ease-in-out hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        {{ __('Edit') }}
                    </a>

                    <form
                        method="post"
                        action="{{ route('talks.destroy', $talk) }}"
                        onsubmit="return confirm('{{ __('Delete this talk? This cannot be undone.') }}');"
                    >
                        @csrf
                        @method('DELETE')

                        <x-danger-button>
                            {{ __('Delete') }}
                        </x-danger-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
