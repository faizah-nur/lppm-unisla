<?php

namespace App\Support;

use App\Filament\Pages\ImportCommunityService;
use App\Filament\Pages\ImportResearch;
use App\Filament\Resources\BookResource;
use App\Filament\Resources\CommunityServiceGrantResource;
use App\Filament\Resources\EventRegistrationResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\HeroSliderResource;
use App\Filament\Resources\HkiResource;
use App\Filament\Resources\InformationResource;
use App\Filament\Resources\JournalResource;
use App\Filament\Resources\KknFlowResource;
use App\Filament\Resources\KknGalleryCategoryResource;
use App\Filament\Resources\KknGalleryResource;
use App\Filament\Resources\KknNewsResource;
use App\Filament\Resources\OrganizationMemberResource;
use App\Filament\Resources\PartnerResource;
use App\Filament\Resources\PartnershipDocumentResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\ProfileResource;
use App\Filament\Resources\ResearchGrantResource;
use App\Filament\Resources\ServiceResource;
use App\Filament\Resources\SintaResearcherResource;
use Illuminate\Database\Eloquent\Model;

class AdminUserPageResolver
{
    protected static ?array $currentPageTarget = null;

    public static function setCurrent(?array $target): void
    {
        static::$currentPageTarget = $target;
    }

    public static function getCurrent(): ?array
    {
        return static::$currentPageTarget;
    }

    /**
     * Resolves the corresponding public user page URL & label for a Filament Livewire component.
     *
     * @return array{url: string, directory_url: string, label: string}|null
     */
    public static function resolveForComponent(object $component): ?array
    {
        $record = null;
        if (property_exists($component, 'record') && $component->record instanceof Model) {
            $record = $component->record->exists ? $component->record : null;
        }

        if (method_exists($component, 'getResource')) {
            return static::resolve($component::getResource(), $record);
        }

        return static::resolve($component::class, $record);
    }

    /**
     * Resolves the corresponding public user page URL & label from renderHook scopes & route parameters.
     *
     * @param  array<string>  $scopes
     * @return array{url: string, directory_url: string, label: string}|null
     */
    public static function resolveFromScopes(array $scopes): ?array
    {
        if (static::$currentPageTarget !== null) {
            return static::$currentPageTarget;
        }

        foreach ($scopes as $scope) {
            if (! is_string($scope)) {
                continue;
            }

            if ($resolved = static::resolve($scope)) {
                return $resolved;
            }
        }

        return null;
    }

    /**
     * @return array{url: string, directory_url: string, label: string}|null
     */
    public static function resolve(string $targetClass, ?Model $record = null): ?array
    {
        $map = [
            BookResource::class => [
                'label' => 'Halaman Katalog Buku',
                'directory' => fn (): string => route('publikasi.buku'),
            ],
            EventResource::class => [
                'label' => 'Halaman Event',
                'directory' => fn (): string => route('event.list'),
            ],
            EventRegistrationResource::class => [
                'label' => 'Halaman Event',
                'directory' => fn (): string => route('event.list'),
            ],
            HeroSliderResource::class => [
                'label' => 'Halaman Beranda',
                'directory' => fn (): string => url('/'),
            ],
            HkiResource::class => [
                'label' => 'Halaman HKI',
                'directory' => fn (): string => route('publikasi.hki'),
                'detail' => fn (Model $item): string => route('publikasi.hki.detail', $item->getKey()),
            ],
            InformationResource::class => [
                'label' => 'Halaman Informasi Kegiatan',
                'directory' => fn (): string => url('/#informasi'),
                'detail' => fn (Model $item): string => route('informasi.detail', $item->getKey()),
            ],
            JournalResource::class => [
                'label' => 'Halaman Jurnal',
                'directory' => fn (): string => route('publikasi.jurnal'),
            ],
            KknFlowResource::class => [
                'label' => 'Halaman Alur & Skema KKN',
                'directory' => fn (): string => route('kkn.alur'),
                'detail' => fn (Model $item): ?string => ($item->is_active ?? true)
                    ? route('kkn.alur.detail', $item->getKey())
                    : null,
            ],
            KknGalleryCategoryResource::class => [
                'label' => 'Halaman Galeri KKN',
                'directory' => fn (): string => route('kkn.galeri'),
                'detail' => fn (Model $item): string => route('kkn.galeri.detail', $item->getKey()),
            ],
            KknGalleryResource::class => [
                'label' => 'Halaman Galeri KKN',
                'directory' => fn (): string => route('kkn.galeri'),
                'detail' => fn (Model $item): ?string => ($item->is_active ?? true) && filled($item->kkn_gallery_category_id)
                    ? route('kkn.galeri.detail', $item->kkn_gallery_category_id)
                    : null,
            ],
            KknNewsResource::class => [
                'label' => 'Halaman Informasi KKN',
                'directory' => fn (): string => route('kkn.informasi'),
                'detail' => fn (Model $item): ?string => ($item->is_active ?? true)
                    ? route('kkn.informasi.detail', $item->getKey())
                    : null,
            ],
            OrganizationMemberResource::class => [
                'label' => 'Halaman Profil & Struktur',
                'directory' => fn (): string => route('profil'),
            ],
            PartnerResource::class => [
                'label' => 'Halaman Kerjasama',
                'directory' => fn (): string => route('kerjasama.directory'),
            ],
            PartnershipDocumentResource::class => [
                'label' => 'Halaman Kerjasama',
                'directory' => fn (): string => route('kerjasama.directory'),
            ],
            // ProductResource::class => [
            //     'label' => 'Halaman Produk & Jasa',
            //     'directory' => fn (): string => route('produk.directory'),
            //     'detail' => fn (Model $item): ?string => ($item->is_active ?? true)
            //         ? route('produk.detail', $item->getKey())
            //         : null,
            // ],
            ProfileResource::class => [
                'label' => 'Halaman Profil',
                'directory' => fn (): string => route('profil'),
            ],
            ServiceResource::class => [
                'label' => 'Halaman Layanan & Unduhan',
                'directory' => fn (): string => route('layanan'),
            ],
            SintaResearcherResource::class => [
                'label' => 'Halaman Direktori Peneliti',
                'directory' => fn (): string => route('peneliti.index'),
            ],
            ImportResearch::class => [
                'label' => 'Halaman Penelitian',
                'directory' => fn (): string => route('penelitian.internal'),
            ],
            ImportCommunityService::class => [
                'label' => 'Halaman Pengabdian',
                'directory' => fn (): string => route('pengabdian.internal'),
            ],
            ResearchGrantResource::class => [
                'label' => 'Halaman Penelitian',
                'directory' => fn (): string => route('penelitian.internal'),
            ],
            CommunityServiceGrantResource::class => [
                'label' => 'Halaman Pengabdian',
                'directory' => fn (): string => route('pengabdian.internal'),
            ],
        ];

        if (! isset($map[$targetClass])) {
            return null;
        }

        $config = $map[$targetClass];
        $directoryUrl = ($config['directory'])();
        $url = $directoryUrl;

        if ($record && isset($config['detail'])) {
            $detailUrl = ($config['detail'])($record);
            if (filled($detailUrl)) {
                $url = $detailUrl;
            }
        }

        return [
            'url' => $url,
            'directory_url' => $directoryUrl,
            'label' => $config['label'],
        ];
    }
}
