<aside class="w-64 bg-gray-800 text-white min-h-screen">
    <div class="p-4 text-2xl font-semibold border-b border-gray-700">
        Admin Panel
    </div>
    <nav class="mt-4">
        <x-admin.sidelink href="/dashboard" icon="home" label="Dashboard" />
        <x-admin.sidelink href="/student" icon="users" label="Data Siswa" />
        <x-admin.sidelink href="/guardian" icon="user" label="Data Wali" />
        <x-admin.sidelink href="/classroom" icon="book" label="Kelas" />
        <x-admin.sidelink href="/profil" icon="settings" label="Profil" />
    </nav>
</aside>