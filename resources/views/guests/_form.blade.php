<div class="space-y-4">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">First name</label>
            <input type="text" name="first_name" value="{{ old('first_name', $guest->first_name ?? '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('first_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Last name</label>
            <input type="text" name="last_name" value="{{ old('last_name', $guest->last_name ?? '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('last_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">Email</label>
            <input type="text" name="email" value="{{ old('email', $guest->email ?? '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $guest->phone ?? '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Address</label>
        <input type="text" name="address" value="{{ old('address', $guest->address ?? '') }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
        @error('address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">ID type</label>
            <select name="id_type" class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
                <option value="">Select ID type</option>
                @foreach(\App\Models\Guest::ID_TYPES as $t)
                    <option value="{{ $t }}" @selected(old('id_type', $guest->id_type ?? '') === $t)>{{ $t }}</option>
                @endforeach
            </select>
            @error('id_type')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">ID number</label>
            <input type="text" name="id_number" value="{{ old('id_number', $guest->id_number ?? '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('id_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">ID scan (JPG, PNG or PDF, max 4 MB)</label>
        @if(!empty($guest->id_file))
            <a href="{{ Storage::disk('s3')->url($guest->id_file) }}" target="_blank" class="mt-1 block text-sm text-indigo-600">View current file</a>
        @endif
        <input type="file" name="id_file" accept=".jpg,.jpeg,.png,.pdf" class="mt-2 block w-full text-sm">
        @error('id_file')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
</div>