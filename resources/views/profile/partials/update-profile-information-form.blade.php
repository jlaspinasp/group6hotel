@php
    $isGuest = $user->hasRole('guest') && $user->guest;
    $guest = $user->guest;

    // Guests read from their guest record; admin/staff from the users table
    $firstName = $isGuest ? $guest->first_name : ($user->first_name ?? \Illuminate\Support\Str::before($user->name, ' '));
    $lastName = $isGuest
        ? $guest->last_name
        : ($user->last_name ?? (str_contains($user->name, ' ') ? \Illuminate\Support\Str::after($user->name, ' ') : ''));
@endphp

<section>
    <x-flash />

    @if($isGuest && blank($guest->last_name))
        <div class="mb-4 rounded-md bg-yellow-100 px-4 py-3 text-sm text-yellow-900">
            Your profile is incomplete. Add your last name to start booking.
        </div>
    @endif

    <header>
        <h2 class="text-lg font-medium text-gray-900">{{ __('Profile Information') }}</h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="first_name" :value="__('First name')" />
                <x-text-input id="first_name" name="first_name" type="text" class="mt-1 block w-full"
                              :value="old('first_name', $firstName)" required autocomplete="given-name" />
                <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
            </div>
            <div>
                <x-input-label for="last_name" :value="__('Last name')" />
                <x-text-input id="last_name" name="last_name" type="text" class="mt-1 block w-full"
                              :value="old('last_name', $lastName)" required autocomplete="family-name" />
                <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
            </div>
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                          :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="mt-2 text-sm text-gray-800">
                        {{ __('Your email address is unverified.') }}
                        <button form="send-verification" class="rounded-md text-sm text-gray-600 underline hover:text-gray-900">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        @if($isGuest)
            <div>
                <x-input-label for="phone" :value="__('Phone (optional)')" />
                <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
                              :value="old('phone', $guest->phone)" autocomplete="tel" />
                <x-input-error class="mt-2" :messages="$errors->get('phone')" />
            </div>
            <div>
                <x-input-label for="address" :value="__('Address (optional)')" />
                <x-text-input id="address" name="address" type="text" class="mt-1 block w-full"
                              :value="old('address', $guest->address)" autocomplete="street-address" />
                <x-input-error class="mt-2" :messages="$errors->get('address')" />
            </div>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="id_type" :value="__('ID type (optional)')" />
                    <select id="id_type" name="id_type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">Select ID type</option>
                        @foreach(\App\Models\Guest::ID_TYPES as $t)
                            <option value="{{ $t }}" @selected(old('id_type', $guest->id_type) === $t)>{{ $t }}</option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('id_type')" />
                </div>
                <div>
                    <x-input-label for="id_number" :value="__('ID number (optional)')" />
                    <x-text-input id="id_number" name="id_number" type="text" class="mt-1 block w-full"
                                  :value="old('id_number', $guest->id_number)" />
                    <x-input-error class="mt-2" :messages="$errors->get('id_number')" />
                </div>
            </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                   class="text-sm text-gray-600">{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>