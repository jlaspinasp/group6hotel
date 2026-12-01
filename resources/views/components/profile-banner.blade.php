@if(auth()->user()->guest && blank(auth()->user()->guest->last_name))
    <div class="mb-4 rounded-md bg-yellow-100 px-4 py-3 text-yellow-900">
        Your profile is incomplete.
        <a href="{{ route('profile.edit') }}" class="font-medium underline">Add your last name</a> to start booking.
    </div>
@endif