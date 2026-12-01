@php
    $firstName = isset($user)
        ? ($user->first_name ?? \Illuminate\Support\Str::before($user->name, ' '))
        : '';
    $lastName = isset($user)
        ? ($user->last_name ?? (str_contains($user->name, ' ') ? \Illuminate\Support\Str::after($user->name, ' ') : ''))
        : '';
@endphp

<div class="space-y-4">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">First name</label>
            <input type="text" name="first_name" value="{{ old('first_name', $firstName) }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('first_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Last name</label>
            <input type="text" name="last_name" value="{{ old('last_name', $lastName) }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('last_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Email</label>
        <input type="text" name="email" value="{{ old('email', $user->email ?? '') }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
        @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Role</label>
        <select name="role" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @foreach(\App\Models\User::ROLES as $r)
                <option value="{{ $r }}" @selected(old('role', $user->role ?? 'staff') === $r)>{{ ucfirst($r) }}</option>
            @endforeach
        </select>
        @error('role')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">
                Password @isset($user)<span class="font-normal text-gray-400">(leave blank to keep)</span>@endisset
            </label>
            <input type="password" name="password" autocomplete="new-password"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Confirm password</label>
            <input type="password" name="password_confirmation" autocomplete="new-password"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
        </div>
    </div>
</div>