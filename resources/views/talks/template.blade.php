<form method="post" action="{{ $talk->exists ? route('talks.update', $talk) : route('talks.store') }}" class="mt-6">
    @csrf
    @if ($talk->exists)
        @method('PUT')
    @endif

    <div class="border-b border-gray-900/10 pb-12">
        <h2 class="text-base/7 font-semibold text-gray-900">Submit a Talk</h2>
        <p class="mt-1 text-sm/6 text-gray-600">Share the details of the talk you'd like to submit.</p>

        <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">
            <div class="sm:col-span-5">
                <x-input-label for="title" :value="__('Title')" />
                <x-text-input
                    id="title"
                    name="title"
                    type="text"
                    class="mt-2 block w-full"
                    :value="old('title', $talk->title)"
                    autofocus
                />
                <x-input-error class="mt-2" :messages="$errors->get('title')" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="type" :value="__('Type')" />
                <select
                    id="type"
                    name="type"
                    class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
                    @foreach (\App\Enums\TalkType::cases() as $type)
                        <option value="{{ $type->value }}" @selected(old('type', $talk->type) === $type->value)>
                            {{ ucfirst($type->value) }}
                        </option>
                    @endforeach
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('type')" />
            </div>

            <div class="sm:col-span-2">
                <x-input-label for="length" :value="__('Length (minutes)')" />
                <x-text-input
                    id="length"
                    name="length"
                    type="text"
                    class="mt-2 block w-full"
                    :value="old('length', $talk->length)"
                    min="1"
                />
                <x-input-error class="mt-2" :messages="$errors->get('length')" />
            </div>

            <div class="col-span-full">
                <x-input-label for="abstract" :value="__('Abstract')" />
                <textarea
                    id="abstract"
                    name="abstract"
                    rows="4"
                    class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
{{ old('abstract', $talk->abstract) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('abstract')" />
            </div>

            <div class="col-span-full">
                <x-input-label for="organizer_notes" :value="__('Organizer Notes')" />
                <textarea
                    id="organizer_notes"
                    name="organizer_notes"
                    rows="4"
                    class="mt-2 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >
{{ old('organizer_notes', $talk->organizer_notes) }}</textarea>
                <x-input-error class="mt-2" :messages="$errors->get('organizer_notes')" />
            </div>
        </div>
    </div>

    <div class="mt-6 flex items-center justify-end gap-x-6">
        <a
            href="{{ $talk->exists ? route('talks.show', $talk) : route('talks.index') }}"
            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition duration-150 ease-in-out hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
        >
            {{ __('Cancel') }}
        </a>
        <x-primary-button class="bg-indigo-600 text-white hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900">
            {{ __('Save') }}
        </x-primary-button>
    </div>
</form>
