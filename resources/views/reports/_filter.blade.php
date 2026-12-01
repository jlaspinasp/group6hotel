<style>
    @media print {
        nav, header, .no-print { display: none !important; }
        body { background: #fff !important; }
    }
</style>

<form method="GET" class="no-print mb-6 grid grid-cols-1 gap-3 sm:grid-cols-5">
    <input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="rounded-md border-gray-300 shadow-sm">
    <input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="rounded-md border-gray-300 shadow-sm">

    @if(!empty($withStatus))
        <select name="status" class="rounded-md border-gray-300 shadow-sm">
            <option value="">All statuses</option>
            @foreach(\App\Models\Reservation::STATUSES as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
            @endforeach
        </select>
    @endif

    <button class="rounded-md bg-gray-800 px-4 py-2 text-white">Apply</button>
    <div class="flex gap-3">
        <button type="button" onclick="window.print()" class="rounded-md bg-indigo-600 px-4 py-2 text-white">Print</button>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="rounded-md bg-green-600 px-4 py-2 text-white">CSV</a>
    </div>
</form>

@if($errors->any())
    <div class="no-print mb-4 rounded-md bg-red-100 px-4 py-3 text-red-800">
        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif