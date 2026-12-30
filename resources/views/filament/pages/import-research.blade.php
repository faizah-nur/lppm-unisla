<x-filament-panels::page>
    @include('filament.pages.partials.grant-import-ui', [
        'heading' => 'Upload File Data Riset',
        'entityLabel' => 'Penelitian',
        'templateUrl' => asset('templates/template_penelitian.xlsx'),
        'submitLabel' => 'Proses Import Riset',
        'manageLabel' => 'Data Riset',
        'manageUrl' => \App\Filament\Resources\ResearchGrantResource::getUrl('index'),
    ])
</x-filament-panels::page>
