@extends('layouts.app')

@section('content')
    <div class="p-6">

        <h1 class="text-2xl font-bold mb-4">Data Absensi</h1>

        <form method="POST" action="{{ route('attendance.checkin') }}">
            @csrf
            <button class="bg-blue-500 text-white px-4 py-2 rounded mb-4">
                Absen Sekarang
            </button>
        </form>

        <div class="bg-white shadow rounded p-4">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="p-2">Nama</th>
                        <th class="p-2">Check In</th>
                        <th class="p-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $item)
                    <tr class="border-b">
                        <td class="p-2">{{ $item->user->name }}</td>
                        <td class="p-2">{{ $item->check_in }}</td>
                        <td class="p-2">{{ $item->status }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
<a href="{{ route('attendance.export') }}"
   class="bg-green-500 text-white px-4 py-2 rounded">
    Export PDF
</a>
    </div>
@endsection