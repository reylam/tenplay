<header class="fixed top-0 left-0 right-0 z-10 flex items-center justify-between p-6 bg-[#1d2649] text-white shadow-md shadow-gray-700">
    <div class="left flex items-center space-x-4 gap-10">
        <div class="flex">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('assets/logo.png') }}" alt="" class="w-16 h-auto object-cover">
            </a>
        </div>
        <form action="{{ route('search') }}" method="POST">
            @csrf
            <div class="flex px-[1rem] py-[0.7rem] bg-[#011025] rounded-2xl w-[600px] gap-4 items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" fill="currentColor"
                    class="bi bi-search" class="bg-gray-600" viewBox="0 0 16 16">
                    <path
                        d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
                </svg>
                <input type="text"
                    class="focus:outline-none focus:ring-0 bg-transparent w-full font-medium focus:bg-transparent"
                    placeholder="Search" name="query">
                <button type="submit"></button>
            </div>
        </form>
    </div>

    <nav class="navbar flex space-x-6 items-center">
        <a href="{{ route('profile.friend') }}"
            class="relative p-3 rounded-md transition-all bg-[#d5f785] hover:bg-[#bddb78] text-black font-black group">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                class="bi bi-people" viewBox="0 0 16 16">
                <path
                    d="M15 14s1 0 1-1-1-4-5-4-5 3-5 4 1 1 1 1zm-7.978-1L7 12.996c.001-.264.167-1.03.76-1.72C8.312 10.629 9.282 10 11 10c1.717 0 2.687.63 3.24 1.276.593.69.758 1.457.76 1.72l-.008.002-.014.002zM11 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4m3-2a3 3 0 1 1-6 0 3 3 0 0 1 6 0M6.936 9.28a6 6 0 0 0-1.23-.247A7 7 0 0 0 5 9c-4 0-5 3-5 4q0 1 1 1h4.216A2.24 2.24 0 0 1 5 13c0-1.01.377-2.042 1.09-2.904.243-.294.526-.569.846-.816M4.92 10A5.5 5.5 0 0 0 4 13H1c0-.26.164-1.03.76-1.724.545-.636 1.492-1.256 3.16-1.275ZM1.5 5.5a3 3 0 1 1 6 0 3 3 0 0 1-6 0m3-2a2 2 0 1 0 0 4 2 2 0 0 0 0-4" />
            </svg>

            <div
                class="absolute left-1/2 transform -translate-x-1/2 top-full mt-4 bg-white text-black text-sm font-medium rounded-md shadow-lg px-4 py-2 hidden group-hover:block z-50">
                Friends
                <div
                    class="absolute transform top-0 left-1/2 w-0 h-0 border-l-8 border-r-8 border-t-8 border-transparent border-t-white">
                </div>
            </div>
        </a>
        {{-- <a href="#"
            class="relative p-3 rounded-md transition-all bg-[#d5f785] hover:bg-[#bddb78] text-black font-black group">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                class="bi bi-archive" viewBox="0 0 16 16">
                <path
                    d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1-1 12.5V5zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5zm13-3H1v2h14zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5" />
            </svg>

            <div
                class="absolute left-1/2 transform -translate-x-1/2 top-full mt-4 bg-white text-black text-sm font-medium rounded-md shadow-lg px-4 py-2 hidden group-hover:block z-50">
                Notifications
                <div
                    class="absolute transform top-0 left-1/2 w-0 h-0 border-l-8 border-r-8 border-t-8 border-transparent border-t-white">
                </div>
            </div>
        </a> --}}

        <a href="{{ route('profile.index') }}">
            @if (Auth::user()->profile->avatar == null)
                <img src="{{ asset('assets/picture.jpg') }}" alt="" class="w-14 rounded-md"
                    style="border: 4px solid #d5f785">
            @else
                <img src="{{ $profile->avatar }}" alt="" class="w-14 rounded-md"
                    style="border: 4px solid #d5f785">
            @endif
        </a>
    </nav>
</header>
