<?php

namespace App\View\Composers;

use App\Models\Scholar;
use Illuminate\View\View;

class ScholarSidebarComposer
{
    public function compose(View $view): void
    {
        $view->with(
            'sidebarScholars',
            Scholar::orderBy('birth_ah')->orderBy('id')->get(['id', 'slug', 'name', 'arabic_name', 'madhab'])
        );
    }
}
