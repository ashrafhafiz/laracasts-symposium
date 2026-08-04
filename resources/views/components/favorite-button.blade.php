@props(['conference'])

<button
    type="button"
    x-data="{ favorited: @js((bool) ($conference->is_favorited ?? false)), loading: false }"
    @click.stop="
        if (loading) return;
        loading = true;
        const previous = favorited;
        favorited = !favorited;
        fetch('{{ route('conferences.favorite', $conference) }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                Accept: 'application/json',
            },
        })
            .then((response) => {
                if (!response.ok) throw new Error('Request failed');
                return response.json();
            })
            .then((data) => {
                favorited = data.favorited;
            })
            .catch(() => {
                favorited = previous;
            })
            .finally(() => {
                loading = false;
            });
    "
    :aria-pressed="favorited"
    :aria-label="favorited ? '{{ __('Remove from favorites') }}' : '{{ __('Add to favorites') }}'"
    :disabled="loading"
    :class="loading ? 'opacity-50 cursor-wait' : 'hover:scale-110'"
    {{
        $attributes->merge([
            'class' => 'inline-flex items-center justify-center rounded-full bg-white/90 p-2 shadow-sm ring-1 ring-gray-900/5 backdrop-blur transition active:scale-95',
        ])
    }}
>
    <svg
        class="size-5 transition-colors"
        :class="favorited ? 'fill-rose-500 text-rose-500' : 'fill-none text-gray-400'"
        viewBox="0 0 24 24"
        stroke-width="1.8"
        stroke="currentColor"
        aria-hidden="true"
    >
        <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M11.645 20.91a.75.75 0 0 1-.69 0C7.61 18.6 3 14.7 3 9.75 3 6.9 5.4 4.5 8.25 4.5c1.94 0 3.63 1.06 4.5 2.6.87-1.54 2.56-2.6 4.5-2.6C19.6 4.5 21 6.9 21 9.75c0 4.95-4.61 8.85-9.355 11.16Z"
        />
    </svg>
</button>
