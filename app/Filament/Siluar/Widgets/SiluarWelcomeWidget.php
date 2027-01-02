<?php

namespace App\Filament\Siluar\Widgets;

use Filament\Widgets\Widget;

class SiluarWelcomeWidget extends Widget
{
    protected static string $view = 'filament.siluar.widgets.welcome-widget';

    protected static ?int $sort = -10;

    protected int | string | array $columnSpan = 'full';
}
