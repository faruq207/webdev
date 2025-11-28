<div>
    <nav class="bg-gray-800">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div class="flex h-16 items-center justify-between">
        <div class="flex items-center">
          <div class="shrink-0">
            <img src="https://tailwindcss.com/plus-assets/img/logos/mark.svg?color=indigo&shade=500" alt="Your Company" class="size-8" />
          </div>
          <div class="ml-10 flex items-baseline space-x-4">

            <x-admin.nav-link
             href="/home"
             :active="request()->is('home')">home
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/kontak"
             :active="request()->is('kontak')">kontak
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/profil"
             :active="request()->is('profil')">profil
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/student"
             :active="request()->is('student')">student
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/guardian"
             :active="request()->is('guardian')">guardian
            </x-admin.nav-link>

            <x-admin.nav-link
             href="/classroom"
             :active="request()->is('classroom')">classroom
            </x-admin.nav-link>

          </div>
        </div>
      </div>
    </div>
</div>
