<x-filament-panels::page>
    @include('filament.pages.partials.grant-import-ui', [
        'heading' => 'Upload File Data Pengabdian',
        'entityLabel' => 'Pengabdian',
        'templateUrl' => asset('templates/template_pengabdian.xlsx'),
        'submitLabel' => 'Proses Import Pengabdian',
        'manageLabel' => 'Data Pengabdian',
        'manageUrl' => \App\Filament\Resources\CommunityServiceGrantResource::getUrl('index'),
    ])
</x-filament-panels::page>
