<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class PrintLayout extends Component
{
    public function __construct(
        public ?string $title = 'Preview',
        public ?string $downloadUrl = null,
        public ?string $backUrl = null,
        public string $paperSize = 'A4',
        public string $orientation = 'portrait',
        public string $margin = '2.5cm'
    ) {
    }

    public function render(): View
    {
        return view('layouts.print');
    }
}
