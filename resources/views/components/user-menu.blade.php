@php
    $user = auth()->user();
@endphp

<div class="relative" id="user-menu">

    <!-- User Button -->
    <button
        type="button"
        id="user-menu-button"
        class="flex items-center gap-3 focus:outline-none"
    >

        <!-- User Image -->
        {{-- <img
            src="{{ $user->image
                ? asset('storage/'.$user->image)
                : asset('images/default-avatar.png') }}"
            class="w-10 h-10 rounded-full object-cover border border-gray-200"
            alt="User Avatar"
        > --}}


        <!-- User Info -->
        <div class="text-right hidden sm:block">
            <p class="font-label-md text-primary font-bold">
                {{ $user->name }}
            </p>

            <p class="text-xs text-on-surface-variant">
                {{ ucfirst($user->role) }}
            </p>
        </div>


        <!-- Arrow -->
        <span class="material-symbols-outlined text-gray-500">
            expand_more
        </span>

    </button>


    <!-- Dropdown -->
    <div
        id="user-dropdown"
        class="hidden absolute right-0 mt-3 w-56 bg-white rounded-lg shadow-lg border border-gray-200 p-2 z-50"
    >

        <!-- User Details -->
        <div class="px-3 py-2 border-b border-gray-100">

            <p class="font-bold text-gray-800">
                {{ $user->name }}
            </p>

            <p class="text-sm text-gray-500 truncate">
                {{ $user->email }}
            </p>

            <p class="text-xs text-primary mt-1">
                {{ ucfirst($user->role) }}
            </p>

        </div>


        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button
                type="submit"
                class="w-full text-left px-3 py-2 mt-2 rounded-md text-red-600 hover:bg-red-50 transition"
            >
                <span class="material-symbols-outlined align-middle text-[18px]">
                    logout
                </span>

                Logout
            </button>

        </form>

    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const button = document.getElementById('user-menu-button');
    const dropdown = document.getElementById('user-dropdown');

    if (!button || !dropdown) return;


    // فتح وإغلاق القائمة عند الضغط على المستخدم
    button.addEventListener('click', function (event) {

        event.stopPropagation();

        dropdown.classList.toggle('hidden');

    });


    // إغلاق القائمة عند الضغط خارجها
    document.addEventListener('click', function () {

        dropdown.classList.add('hidden');

    });


    // منع إغلاقها عند الضغط داخل القائمة
    dropdown.addEventListener('click', function (event) {

        event.stopPropagation();

    });

});
</script>
