<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Conference Details') }}
            </h2>

            <a
                href="{{ route('conferences.index') }}"
                class="text-sm font-semibold text-gray-600 hover:text-indigo-600"
            >
                {{ __('← Back to Conferences') }}
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-3xl sm:px-6 lg:px-8">
            @php
                $cfpBadge = match (true) {
                    now()->between($conference->cfp_start_date, $conference->cfp_end_date) => [
                        'label' => __('CFP Open'),
                        'class' => 'bg-green-50 text-green-700 ring-green-600/20',
                    ],
                    now()->lt($conference->cfp_start_date) => [
                        'label' => __('CFP Upcoming'),
                        'class' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                    ],
                    default => [
                        'label' => __('CFP Closed'),
                        'class' => 'bg-gray-100 text-gray-600 ring-gray-500/20',
                    ],
                };
            @endphp

            <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5">
                <div class="flex flex-col gap-y-4 p-6">
                    <div class="flex items-start justify-between gap-x-2">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $conference->title }}</h3>
                        <x-favorite-button :conference="$conference" class="shrink-0" />
                    </div>

                    <span
                        class="{{ $cfpBadge['class'] }} inline-flex w-fit items-center rounded-full px-2 py-1 text-xs font-medium ring-1 ring-inset"
                    >
                        {{ $cfpBadge['label'] }}
                    </span>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">{{ __('Location') }}</h4>
                            <p class="mt-1 text-sm text-gray-600">{{ $conference->location }}</p>
                        </div>

                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">{{ __('Dates') }}</h4>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ $conference->start_date->format('M j') }} &ndash;
                                {{ $conference->end_date->format('M j, Y') }}
                            </p>
                        </div>

                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">{{ __('CFP Window') }}</h4>
                            <p class="mt-1 text-sm text-gray-600">
                                {{ $conference->cfp_start_date->format('M j') }} &ndash;
                                {{ $conference->cfp_end_date->format('M j, Y') }}
                            </p>
                        </div>

                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">{{ __('Website') }}</h4>
                            <p class="mt-1 text-sm text-gray-600">
                                <a
                                    href="{{ $conference->url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-indigo-600 hover:text-indigo-500 hover:underline"
                                >
                                    {{ $conference->url }}
                                </a>
                            </p>
                        </div>
                    </div>

                    @if ($conference->description)
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">{{ __('About') }}</h4>
                            <p class="mt-1 whitespace-pre-line text-sm text-gray-600">{{ $conference->description }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
