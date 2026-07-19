<!-- Top Navigation Bar -->
<header class="w-full top-0 sticky bg-surface border-b border-outline-variant flex justify-between items-center px-margin-desktop py-2 z-40">
    <div class="flex items-center gap-stack-md">
        <span class="font-headline-md text-headline-md font-semibold text-primary">UniEquiv Admin</span>
    </div>
    <div class="flex-1 max-w-md mx-8 hidden md:block">
        <div class="relative flex items-center">
            <span class="material-symbols-outlined absolute left-3 text-on-surface-variant">search</span>
            <input class="w-full bg-surface-container border border-outline-variant rounded-lg py-2 pl-10 pr-4 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all" placeholder="Search requests or entities..." type="text"/>
        </div>
    </div>
    <div class="flex items-center gap-4">
        <div class="flex gap-2 mr-4">
            <button class="p-2 text-on-surface-variant hover:bg-surface-container-low transition-colors rounded-full cursor-pointer active:scale-95 duration-150">
                <span class="material-symbols-outlined">notifications</span>
            </button>
            <button class="p-2 text-on-surface-variant hover:bg-surface-container-low transition-colors rounded-full cursor-pointer active:scale-95 duration-150">
                <span class="material-symbols-outlined">settings</span>
            </button>
        </div>
        <div class="flex items-center gap-3 border-l pl-4 border-outline-variant">
            <div class="text-right hidden sm:block">
                <x-user-menu />
            </div>
            <div class="w-10 h-10 rounded-full overflow-hidden border-2 border-primary-container">
                <img class="w-full h-full object-cover" alt="Admin Profile" src="https://lh3.googleusercontent.com/aida-public/AB6AXuANErMDfJfhVBd5KAbSwm6U0gB-sbKJ0mC0q3v_ujecQjUudUp5Ql7mQ9XdCkAx53Wr95QQJl5tN2LoCDrgu8SAhaxcmTKde4y8LRWPTNyc9bqlD_d28GsDLP2TPe4mnFY02Idq3DpHIRAD4OL-J31PcfsIkOsf0JK6sjvQex1gYEU5AP6PyNiHdFaLuVWA4mUHaG-81gbQJz24v0LGm0jglHvWbznAWCh5tjbfbhrygq5CFln-IwbvnQhI9_V_k090SSXLZRKGXck"/>
            </div>
        </div>
    </div>
</header>

<!-- Side Navigation Bar -->
<aside class="h-screen w-64 fixed left-0 top-[60px] bg-surface-container-low shadow-sm flex flex-col p-4 gap-stack-md hidden md:flex z-30">
    <div class="mb-4 px-2">
        <p class="font-headline-lg text-headline-lg text-primary">Admin Panel</p>
        <p class="font-label-md text-label-md text-on-surface-variant">Institutional Access</p>
    </div>
    <nav class="flex-1 flex flex-col gap-1">
        <a class="flex items-center gap-3 px-4 py-3 bg-secondary-container text-on-secondary-container rounded-lg font-bold transition-transform active:scale-[0.98]" href="#">
            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">dashboard</span>
            <span class="font-label-md">Dashboard</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant/50 rounded-lg transition-all active:scale-[0.98]" href="#">
            <span class="material-symbols-outlined">description</span>
            <span class="font-label-md">Equivalency Requests</span>
        </a>
        <a class="flex items-center gap-3 px-4 py-3 text-on-surface-variant hover:bg-surface-variant/50 rounded-lg transition-all active:scale-[0.98]" href="#">
            <span class="material-symbols-outlined">person_add</span>
            <span class="font-label-md">Add User</span>
        </a>
    </nav>
    <div class="mt-auto flex flex-col gap-stack-md">
        <a href="{{ route('editor.requests.create')}}" class="w-full bg-primary text-on-primary py-3 px-4 rounded-lg font-bold flex items-center justify-center gap-2 shadow-md hover:bg-primary-container transition-all active:scale-95">
            <span class="material-symbols-outlined">add_circle</span>
            <span>Submit New Request</span>
        </a>
        <div class="pt-4 border-t border-outline-variant flex flex-col gap-1">
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all" href="#">
                <span class="material-symbols-outlined">help</span>
                <span class="font-label-md">Help Center</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-2 text-error hover:bg-error-container/20 rounded-lg transition-all" href="#">
                <span class="material-symbols-outlined">logout</span>
                <span class="font-label-md">Logout</span>
            </a>
        </div>
    </div>
</aside>

<!-- Mobile Bottom Navigation -->
<nav class="fixed bottom-0 left-0 right-0 bg-surface border-t border-outline-variant px-margin-mobile py-2 flex justify-around items-center md:hidden z-50">
    <a class="flex flex-col items-center gap-1 text-primary" href="#">
        <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1;">dashboard</span>
        <span class="text-[10px] font-bold">Dashboard</span>
    </a>
    <a class="flex flex-col items-center gap-1 text-on-surface-variant" href="#">
        <span class="material-symbols-outlined">description</span>
        <span class="text-[10px]">Requests</span>
    </a>
    <button class="bg-primary text-on-primary p-3 rounded-full -mt-8 shadow-lg active:scale-90 transition-transform">
        <span class="material-symbols-outlined">add</span>
    </button>
    <a class="flex flex-col items-center gap-1 text-on-surface-variant" href="#">
        <span class="material-symbols-outlined">person</span>
        <span class="text-[10px]">Profile</span>
    </a>
    <a class="flex flex-col items-center gap-1 text-on-surface-variant" href="#">
        <span class="material-symbols-outlined">settings</span>
        <span class="text-[10px]">Settings</span>
    </a>
</nav>
