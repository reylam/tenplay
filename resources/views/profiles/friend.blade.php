@extends('layouts.app')

@section('content')
    @include('components.header')
    @include('components.sidebar')

    <div class="ml-24 pt-[150px] p-10 overflow-y-auto">
        <h1 class="text-4xl font-bold mb-4">Friends List</h1>

        @if ($friends->isEmpty())
            <p>No friends found.</p>
        @else
            <ul class="space-y-4">
                @foreach ($friends as $friend)
                    <li class="flex items-center justify-between bg-[#1d2649] p-4 rounded-md shadow-md">
                        <!-- Kiri: Profile -->
                        <div class="flex items-center space-x-4">
                            @if ($friend->profile->avatar)
                                <img src="{{ $friend->profile->avatar }}" alt="{{ $friend->name }}'s Avatar"
                                    class="w-16 h-16 rounded-full">
                            @else
                                <img src="{{ asset('assets/picture.jpg') }}" alt="" class="w-16 h-16 rounded-full">
                            @endif
                            <div>
                                <span class="text-lg font-semibold">{{ $friend->name }}</span><br>
                                <span class="text-sm text-gray-500">{{ '@' . $friend->username }}</span>
                            </div>
                        </div>

                        <!-- Kanan: Status -->
                        <div class="text-xl text-gray-500">
                            @if ($friend->status)
                                <span class="text-green-500 font-medium">Online</span>
                            @else
                                <span class="text-red-500 font-medium">Offline</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
