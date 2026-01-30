<aside class="w-64 bg-gray-800 text-white min-h-screen">
    <div class="p-4 text-2xl font-semibold border-b border-gray-700">
        Admin Panel
    </div>

    <nav class="mt-4">
        <x-admin.sidelink href="{{ route('home.index') }}" icon="home" label="Dashboard" />
        <x-admin.sidelink href="{{ route('admin.student.index') }}" icon="users" label="Students" />
        <x-admin.sidelink href="{{ route('admin.teacher.index') }}" icon="user" label="Teachers" />
        <x-admin.sidelink href="{{ route('admin.classrooms.index') }}" icon="book" label="Classrooms" />
        <x-admin.sidelink href="{{ route('profil.index') }}" icon="settings" label="Profile" />
        <x-admin.sidelink href="{{ route('admin.subject.index') }}" icon="settings" label="Subjects" />
        <x-admin.sidelink href="{{ route('admin.guardian.index') }}" icon="settings" label="Guardians" />

        @auth
        <div class="flex items-center gap-3 px-4 py-3 border-t border-gray-700 mt-6">
            <div class="w-10 h-10 rounded-full bg-indigo-500 flex items-center justify-center font-bold">
                {{ strtoupper(substr(Auth::user()->email, 0, 1)) }}
            </div>

            <div>
                <p class="text-sm font-semibold">{{ Auth::user()->email }}</p>
                <p class="text-xs text-gray-400">Admin</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="mt-2 px-4">
            @csrf
            <button
                type="submit"
                class="w-full text-left text-red-400 hover:text-red-600"
            >
                Logout
            </button>
        </form>
        @endauth
    </nav>
</aside>
