@extends('layouts.app')

@section('content')
    <!-- Header -->
    @include('components.header')

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content -->
    <main class="ml-24 pt-[150px] p-10 overflow-y-auto">
        <div id="profile" class="p-5 bg-[#1d2649] rounded-[15px] flex-col flex gap-5">
            <h1 class="text-white text-3xl font-medium flex items-center gap-2 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                    class="bi bi-person-circle" viewBox="0 0 16 16">
                    <path
                        d="M13.468 12.37C12.758 11.226 10.833 10.5 8 10.5s-4.758.726-5.468 1.87C2.032 13.298 2 14.241 2 14.5c0 .276.224.5.5.5h11a.5.5 0 0 0 .5-.5c0-.259-.032-1.202-.532-2.13z" />
                    <path fill-rule="evenodd" d="M8 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm0 1a4 4 0 1 0 0-8 4 4 0 0 0 0 8z" />
                </svg>
                User Profiles
            </h1>

            <!-- Horizontal Scroll for Profiles -->
            <div class="flex gap-5 overflow-x-auto pb-5 hide-profile-scrollbar">
                @if ($users->isNotEmpty())
                    @foreach ($users as $user)
                        <div class="flex-none w-[220px] bg-[#1d2649] rounded-lg p-4">
                            <a href="{{ route('profile.search', $user->username) }}" class="flex gap-5 items-center">
                                @if ($user->profile->avatar == null)
                                    <img src="{{ asset('assets/picture.jpg') }}" alt="Profile Picture"
                                        class="w-20 h-20 rounded-full">
                                @else
                                    <img src="{{ $user->profile->avatar }}" alt="Profile Picture"
                                        class="w-20 h-20 rounded-full">
                                @endif
                                <div>
                                    <p class="text-white text-xl font-medium">{{ Str::limit($user->name, 10, '...') }}</p>
                                    <p class="text-gray-400">{{ '@' . $user->username }}</p>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @else
                    <p class="text-gray-400 text-center w-full">User Not found.</p>
                @endif
            </div>
        </div>
    </main>

    {{-- Search Results --}}
    <main class="ml-24 p-10 overflow-y-auto">
        <div id="searchResults" class="p-5 bg-[#1d2649] rounded-[15px] flex-col">
            <h1 class="text-white text-3xl font-medium flex items-center gap-3 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                    class="bi bi-search" viewBox="0 0 16 16">
                    <path
                        d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                </svg>
                Search Results for: "{{ $query }}"
            </h1>

            <div class="flex gap-10 justify-between flex-wrap">
                @if ($games->isNotEmpty())
                    @foreach ($games as $game)
                        <a href="game/{{ $game->slug }}" class="w-1/4 p-4 hover:bg-[#00000020] rounded-lg">
                            <img src="{{ $game->thumbnail }}" loading="lazy" class="w-full rounded-xl h-[400px]"
                                alt="{{ $game->title }}">
                            <p class="text-white text-[16px] font-medium mt-1">{{ $game->title }}</p>
                        </a>
                    @endforeach
                @else
                    <p class="text-gray-400 text-center w-full">No games found.</p>
                @endif
            </div>
        </div>
    </main>
@endsection
