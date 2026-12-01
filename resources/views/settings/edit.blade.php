<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Site Settings</h2>
            <a href="{{ route('home') }}" target="_blank" class="text-sm text-indigo-600">View site</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <x-flash />

            <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data"
                  class="space-y-8 rounded-lg bg-white p-6 shadow">
                @csrf @method('PUT')

                <div class="space-y-4">
                    <h3 class="font-semibold text-gray-800">Headline and tagline</h3>
                    <p class="text-sm text-gray-500">Shown on the home page and beside the login form.</p>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Headline</label>
                        <input type="text" name="hero_title" value="{{ old('hero_title', $heroTitle) }}"
                               class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                        @error('hero_title')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tagline</label>
                        <textarea name="hero_subtitle" rows="2"
                                  class="mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('hero_subtitle', $heroSubtitle) }}</textarea>
                        @error('hero_subtitle')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                @foreach([
                    ['hero_image', 'Home page photo', $heroImage, 'A wide landscape photo works best.'],
                    ['login_image', 'Login and register photo', $loginImage, 'Shown on the left side of the login page.'],
                ] as [$field, $label, $current, $hint])
                    <div class="space-y-3 border-t pt-6">
                        <h3 class="font-semibold text-gray-800">{{ $label }}</h3>
                        <p class="text-sm text-gray-500">{{ $hint }} JPG or PNG, max 10 MB.</p>

                        @if($current)
                            <img src="{{ $current }}" alt="" class="h-40 w-full rounded-md object-cover sm:w-80">
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" name="remove_{{ $field }}" value="1" class="rounded border-gray-300">
                                Remove this photo
                            </label>
                        @else
                            <div class="flex h-40 items-center justify-center rounded-md bg-gradient-to-br from-indigo-700 to-purple-700 text-sm text-indigo-100 sm:w-80">
                                No photo (using gradient)
                            </div>
                        @endif

                        <input type="file" name="{{ $field }}" accept="image/*" class="block w-full text-sm">
                        @error($field)<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                @endforeach

                <div class="flex gap-3 border-t pt-6">
                    <button class="rounded-md bg-indigo-600 px-4 py-2 text-white">Save settings</button>
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 text-gray-600">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>