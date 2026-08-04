<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Conferences') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-md bg-green-50 p-4 text-sm font-medium text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($conferences->isEmpty())
                <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">
                    <h3 class="text-sm font-semibold text-gray-900">{{ __('No conferences yet') }}</h3>
                    <p class="mt-1 text-sm text-gray-500">{{ __('Check back soon for upcoming conferences.') }}</p>
                </div>
            @else
                <ul role="list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($conferences as $conference)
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

                        <li
                            class="flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-gray-900/5 transition hover:shadow-md"
                        >
                            <div class="flex flex-1 flex-col gap-y-3 p-6">
                                <div class="flex items-start justify-between gap-x-2">
                                    <h3 class="text-base font-semibold text-gray-900">
                                        <a
                                            href="{{ route('conferences.show', $conference) }}"
                                            class="hover:text-indigo-600 hover:underline"
                                        >
                                            {{ $conference->title }}
                                        </a>
                                    </h3>
                                    <x-favorite-button :conference="$conference" class="-mt-1 -mr-1 shrink-0" />
                                </div>

                                <span
                                    class="{{ $cfpBadge['class'] }} inline-flex w-fit items-center rounded-full px-2 py-1 text-xs font-medium ring-1 ring-inset"
                                >
                                    {{ $cfpBadge['label'] }}
                                </span>

                                <p class="flex items-center gap-x-1.5 text-sm text-gray-500">
                                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path
                                            fill-rule="evenodd"
                                            d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 0 0 .281-.14 8.6 8.6 0 0 0 .757-.433c.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 1 0 3 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 0 0 2.273 1.765 11.842 11.842 0 0 0 .976.544l.062.029.018.008.006.003ZM10 11.25a2.25 2.25 0 1 0 0-4.5 2.25 2.25 0 0 0 0 4.5Z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    {{ $conference->location }}
                                </p>

                                <p class="flex items-center gap-x-1.5 text-sm text-gray-500">
                                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path
                                            fill-rule="evenodd"
                                            d="M5.75 2a.75.75 0 0 1 .75.75V4h7V2.75a.75.75 0 0 1 1.5 0V4h.25A2.75 2.75 0 0 1 18 6.75v8.5A2.75 2.75 0 0 1 15.25 18H4.75A2.75 2.75 0 0 1 2 15.25v-8.5A2.75 2.75 0 0 1 4.75 4H5V2.75A.75.75 0 0 1 5.75 2Zm-1 5.5c-.69 0-1.25.56-1.25 1.25v6.5c0 .69.56 1.25 1.25 1.25h10.5c.69 0 1.25-.56 1.25-1.25v-6.5c0-.69-.56-1.25-1.25-1.25H4.75Z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    {{ $conference->start_date->format('M j') }} &ndash; {{ $conference->end_date->format('M j, Y') }}
                                </p>

                                @if ($conference->description)
                                    <p class="line-clamp-3 text-sm text-gray-600">{{ $conference->description }}</p>
                                @endif
                            </div>

                            <div
                                class="flex items-center justify-between gap-x-3 border-t border-gray-100 bg-gray-50/60 px-6 py-3"
                            >
                                <a
                                    href="{{ $conference->url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-sm font-semibold text-gray-700 hover:text-indigo-600"
                                >
                                    {{ __('Website') }} ↗
                                </a>

                                <a
                                    href="{{ route('conferences.show', $conference) }}"
                                    class="text-sm font-semibold text-indigo-600 hover:text-indigo-500"
                                >
                                    {{ __('View details') }} →
                                </a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</x-app-layout>
