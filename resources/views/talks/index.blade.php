<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Talks List') }}
            </h2>

            <a
                href="{{ route('talks.create') }}"
                class="inline-flex items-center gap-x-1.5 rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm transition ease-in-out hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
            >
                <svg class="-ml-0.5 size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path
                        d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"
                    />
                </svg>
                {{ __('New Talk') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-50 p-4 text-sm font-medium text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($talks->isEmpty())
                <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                    <h3 class="text-sm font-semibold text-gray-900">{{ __('No talks yet') }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ __('Get started by submitting your first talk.') }}</p>
                    <a
                        href="{{ route('talks.create') }}"
                        class="mt-6 inline-flex items-center rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500"
                    >
                        {{ __('New Talk') }}
                    </a>
                </div>
            @else
                <ul role="list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($talks as $talk)
                        @php
                            $badgeClasses = match ($talk->type) {
                                \App\Enums\TalkType::LIGHTNING->value => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                \App\Enums\TalkType::STANDARD->value => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                \App\Enums\TalkType::KEYNOTE->value => 'bg-purple-50 text-purple-700 ring-purple-600/20',
                                default => 'bg-gray-50 text-gray-700 ring-gray-600/20',
                            };
                        @endphp

                        <li
                            class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 transition hover:shadow-md"
                        >
                            <div class="flex flex-1 flex-col gap-y-3 p-6">
                                <div class="flex items-start justify-between gap-x-2">
                                    <h3 class="text-base font-semibold text-gray-900">
                                        <a
                                            href="{{ route('talks.show', $talk) }}"
                                            class="hover:text-indigo-600 hover:underline"
                                        >
                                            {{ $talk->title }}
                                        </a>
                                    </h3>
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
                                    <p class="line-clamp-3 text-sm text-gray-600">{{ $talk->abstract }}</p>
                                @endif

                                @if ($talk->organizer_notes)
                                    <p class="line-clamp-2 text-sm italic text-gray-400">
                                        {{ __('Notes:') }} {{ $talk->organizer_notes }}
                                    </p>
                                @endif
                            </div>

                            <div
                                class="flex items-center justify-end gap-x-3 border-t border-gray-100 bg-gray-50/60 px-6 py-3"
                            >
                                <a
                                    href="{{ route('talks.edit', $talk) }}"
                                    class="text-sm font-semibold text-gray-700 hover:text-indigo-600"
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

                                    <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-500">
                                        {{ __('Delete') }}
                                    </button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-app-layout>
