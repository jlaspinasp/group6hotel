<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" name="name" value="{{ old('name', $roomType->name ?? '') }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
        @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea name="description" rows="3"
                  class="mt-1 w-full rounded-md border-gray-300 shadow-sm">{{ old('description', $roomType->description ?? '') }}</textarea>
        @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label class="block text-sm font-medium text-gray-700">Base price per night (₱)</label>
            <input type="number" step="0.01" name="base_price" value="{{ old('base_price', $roomType->base_price ?? '') }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('base_price')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Capacity (guests)</label>
            <input type="number" name="capacity" value="{{ old('capacity', $roomType->capacity ?? 2) }}"
                   class="mt-1 w-full rounded-md border-gray-300 shadow-sm">
            @error('capacity')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
</div>