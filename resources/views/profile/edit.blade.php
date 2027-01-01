<x-app-layout title="Profil Saya">
    @php
        $role = Auth::user()?->role;
        $dashboardRoute = match ($role) {
            'admin' => 'admin.dashboard',
            'sekretaris' => 'sekretaris.dashboard',
            'owner' => 'owner.dashboard',
            default => null,
        };
        $crumbs = $dashboardRoute
            ? [['label' => 'Dashboard', 'url' => route($dashboardRoute)], ['label' => 'Profil Saya']]
            : [['label' => 'Profil Saya']];
    @endphp

    <x-page-header
        title="Profil & Keamanan Akun"
        description="Perbarui nama tampilan, alamat email, dan password akun Anda."
        :breadcrumbs="$crumbs"
    />

    <div class="space-y-6 max-w-3xl">
        <section class="ui-card p-5 sm:p-6">
            @include('profile.partials.update-profile-information-form')
        </section>

        <section class="ui-card p-5 sm:p-6">
            @include('profile.partials.update-password-form')
        </section>

        <section class="ui-card p-5 sm:p-6 border-red-200">
            @include('profile.partials.delete-user-form')
        </section>
    </div>
</x-app-layout>
