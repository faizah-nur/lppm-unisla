@php
    $userPage = \App\Support\AdminUserPageResolver::resolveFromScopes($scopes ?? []);
@endphp

@if ($userPage)
    <x-filament::button
        tag="a"
        :href="$userPage['url']"
        target="_blank"
        rel="noopener noreferrer"
        color="gray"
        outlined
        icon="heroicon-o-arrow-top-right-on-square"
        title="Buka {{ $userPage['label'] }} di tab baru"
    >
        Lihat di {{ $userPage['label'] }}
    </x-filament::button>
@endif
