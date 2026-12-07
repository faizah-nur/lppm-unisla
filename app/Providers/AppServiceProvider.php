<?php

namespace App\Providers;

use App\Support\AdminUserPageResolver;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Actions\Action as NotificationAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Support\ServiceProvider;
use Livewire\Component;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Gunakan non-native JS picker agar state tidak ter-reset saat re-render Livewire
        DatePicker::configureUsing(function (DatePicker $component): void {
            $component->native(false)
                ->displayFormat('d/m/Y');
        });

        DateTimePicker::configureUsing(function (DateTimePicker $component): void {
            $component->native(false)
                ->displayFormat('d/m/Y H:i');
        });

        // Pastikan default storage disk file upload & image column di Filament selalu public
        FileUpload::configureUsing(function (FileUpload $component): void {
            $component->disk('public');
        });

        ImageColumn::configureUsing(function (ImageColumn $column): void {
            $column->disk('public');
        });

        // Tampilkan tooltip teks penuh saat hover jika kolom TextColumn terpotong oleh limit()
        TextColumn::configureUsing(function (TextColumn $column): void {
            $column->tooltip(function (TextColumn $col): ?string {
                $limit = $col->getCharacterLimit();
                if (! $limit) {
                    return null;
                }

                $state = $col->getState();
                if (! is_scalar($state) && ! ($state instanceof \Stringable)) {
                    return null;
                }

                $text = (string) $state;

                return mb_strlen($text) > $limit ? $text : null;
            });
        });

        // Catat target halaman user aktif saat Livewire merender halaman Filament
        Livewire::listen('render', function (Component $component): void {
            $resolved = AdminUserPageResolver::resolveForComponent($component);
            if ($resolved !== null) {
                AdminUserPageResolver::setCurrent($resolved);
            }
        });

        // Tambahkan tombol & info "Lihat di halaman user" ke setiap notifikasi sukses di panel admin
        Livewire::listen('dehydrate', function (Component $component): void {
            $resolved = AdminUserPageResolver::resolveForComponent($component);
            if ($resolved === null) {
                return;
            }

            $notifications = session()->get('filament.notifications', []);
            if (empty($notifications)) {
                return;
            }

            $updated = false;

            foreach ($notifications as &$notification) {
                if (($notification['status'] ?? null) !== 'success') {
                    continue;
                }

                $actions = $notification['actions'] ?? [];
                $alreadyHasAction = collect($actions)->contains(
                    fn ($action): bool => ($action['name'] ?? null) === 'view_user_page'
                );

                if ($alreadyHasAction) {
                    continue;
                }

                $actions[] = NotificationAction::make('view_user_page')
                    ->label('Lihat di ' . $resolved['label'])
                    ->url($resolved['url'], shouldOpenInNewTab: true)
                    ->button()
                    ->color('primary')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->toArray();

                $notification['actions'] = $actions;

                if (blank($notification['body'] ?? null)) {
                    $notification['body'] = 'Klik tombol di bawah untuk melihat perubahan pada ' . $resolved['label'] . '.';
                }

                $updated = true;
            }
            unset($notification);

            if ($updated) {
                session()->put('filament.notifications', $notifications);
            }
        });
    }
}
