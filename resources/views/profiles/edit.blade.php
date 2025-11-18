@extends('layouts.app')


@section('content')
    <!-- Header -->
    @include('components.header')

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content -->
    <main class="ml-24 pt-[150px] p-10 overflow-y-auto flex-row">
        <div class="flex flex-col gap-6">
            <div class="flex flex-col">
                <p class="text-5xl font-semibold">Profile</p>
                <div class="flex text-sm gap-2">
                    <a href="{{ route('profile.index') }}" class="text-blue-400 hover:underline">Profile</a>
                    <span>></span>
                    <a class="text-blue-400">Edit Profile</a>
                </div>

            </div>

            {{-- Profile Auth::user() --}}
            <div class="bg-[#273158] w-full rounded-md flex gap-5">
                <div class="flex flex-col gap-3 align-middle items-center py-16 px-20 border-r-4 border-[#ffffff]">
                    @if ($profile->avatar == null)
                        <img src="{{ asset('assets/picture.jpg') }}" alt="" class="w-28 rounded-full">
                    @else
                        <img src="{{ $profile->avatar }}" alt="" class="w-28 rounded-full">
                    @endif
                    <div class="flex flex-col gap-1 items-center">
                        <p class="text-3xl font-semibold">{{ $profile->user->username }}</p>
                        <p class="text-sm text-[#dfdddd]">{{ $profile->user->email }}</p>
                    </div>
                    <div class="flex">
                        <div class="text-center">
                            <p class="text-xl font-semibold">15</p>
                            <p class="text-sm">Friends</p>
                        </div>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST">
                    <div class="flex flex-wrap gap-16  py-16 px-20">
                        @csrf
                        @method('PUT')
                        <div
                            class="flex flex-col gap-2 border-1 border-blue-300 border-solid rounded-md w-[250px] h-[120px] px-5 py-3 border-2">
                            <p class="text-xl font-medium">Status</p>
                            @if ($profile->status == null)
                                <p class="font-semibold text-gray-300 bg-transparent">-</p>
                            @elseif ($profile->status == 'online')
                                <p class="font-bold text-gray-300 px-2 py-1 rounded-[5px] bg-green-800 w-16">
                                    {{ $profile->status }}</p>
                            @elseif ($profile->status == 'offline')
                                <p class="font-bold text-gray-300 px-2 py-1 rounded-[5px] bg-red-800 w-16">
                                    {{ $profile->status }}</p>
                            @endif
                        </div>
                        <div
                            class="flex flex-col gap-2 border-1 border-blue-300 border-solid rounded-md w-[250px] h-[120px] px-5 py-3 border-2">
                            <p class="text-xl font-medium">Bio</p>
                            @if ($profile->bio == null)
                                <input class="font-semibold text-gray-300 bg-transparent focus:outline-none focus:ring-0"
                                    name="bio" value="-">
                                <button type="submit"></button>
                            @else
                                <input class="font-semibold text-gray-300 bg-transparent focus:outline-none focus:ring-0"
                                    name="bio" value="{{ $profile->bio }}">
                                <button type="submit"></button>
                            @endif
                        </div>
                        <div
                            class="flex flex-col gap-2 border-1 border-blue-300 border-solid rounded-md w-[250px] h-[120px] px-5 py-3 border-2">
                            <p class="text-xl font-medium">Gender</p>
                            <select name="gender"
                                class="font-semibold text-gray-300 bg-transparent border-none focus:outline-none">
                                <option value="" {{ $profile->gender == null ? 'selected' : '' }} disabled>Select
                                    Gender
                                </option>
                                <option value="Male" {{ $profile->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $profile->gender == 'Female' ? 'selected' : '' }}>Female</option>
                            </select>
                            <button type="submit"></button>
                        </div>

                        <div
                            class="flex flex-col gap-2 border-1 border-blue-300 border-solid rounded-md w-[250px] h-[120px] px-5 py-3 border-2">
                            <p class="text-xl font-medium">City</p>
                            @if ($profile->city == null)
                                <input class="font-semibold text-gray-300 bg-transparent focus:outline-none focus:ring-0"
                                    name="city" value="-">
                                <button type="submit"></button>
                            @else
                                <input class="font-semibold text-gray-300 bg-transparent focus:outline-none focus:ring-0"
                                    name="city" value="{{ $profile->city }}">
                                <button type="submit"></button>
                            @endif
                        </div>
                        <div
                            class="flex flex-col gap-2 border-1 border-blue-300 border-solid rounded-md w-[250px] h-[120px] px-5 py-3 border-2">
                            <p class="text-xl font-medium">Birth</p>
                            <input type="date" name="birth" value="{{ $profile->birth }}"
                                class="font-semibold text-gray-300 bg-transparent border-none focus:outline-none focus:ring-0">
                        </div>
                    </div>
                </form>
            </div>

            <!-- Game History -->
            <div class="bg-[#273158] w-full rounded-md mt-6 p-6">
                <p class="text-2xl font-medium mb-4 text-white">Game History</p>
                <div class="overflow-y-auto max-h-60">
                    <table class="w-full text-left text-gray-400">
                        <thead class="border-b-2 border-gray-500">
                            <tr>
                                <th class="py-2">Date</th>
                                <th>Game</th>
                                <th>Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($profile->user->game_matchs as $entry)
                                <tr class="border-b border-gray-700">
                                    <td class="py-2">{{ $entry->date }}</td>
                                    <td>{{ $entry->game_name }}</td>
                                    <td>{{ $entry->score }}</td>
                                    {{-- <td>
                                        <span
                                            class="px-3 py-1 rounded-full text-sm font-semibold 
                            {{ $entry->result === 'Win' ? 'bg-green-500 text-white' : 'bg-red-500 text-white' }}">
                                            {{ $entry->result }}
                                        </span>
                                    </td> --}}
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-2 text-gray-500">No game history found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

            <!-- Social Media -->
            {{-- <div class="bg-[#1E293B] w-full rounded-md mt-6 p-6 justify-center items-center flex flex-col gap-5">
                <p class="text-2xl font-medium mb-4 text-white">Connect with me</p>
                <div class="flex gap-16">
                    <a href="" target="_blank"
                        class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-500 text-white">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href=" target="_blank" class="w-10 h-10 flex items-center justify-center rounded-full bg-blue-400">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="}" target="_blank"
                        class="w-10 h-10 flex items-center justify-center rounded-full bg-pink-500">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div> --}}
        </div>
    </main>

    <script>
        document.querySelectorAll('input, select').forEach(element => {
            element.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    this.closest('form').submit();
                }
            });
        });
    </script>
@endsection
