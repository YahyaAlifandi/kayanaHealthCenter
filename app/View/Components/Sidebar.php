<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidebar extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $menuItems = [
        ['name' => 'Dashboard', 'icon' => 'grid', 'route' => route('dashboard'), 'is_group' => false],
        [
            'name' => 'Layanan Medis',
            'icon' => 'activity',
            'is_group' => true,
            'sub_items' => [
                ['name' => 'Pendaftaran Pasien', 'route' => route('registration.index')],
                ['name' => 'Jadwal Dokter', 'route' => route('doctors.schedule')],
                ['name' => 'Rekam Medis', 'route' => route('medical-records.index')],
            ]
        ],
        [
            'name' => 'Rawat Inap',
            'icon' => 'bed',
            'is_group' => true,
            'sub_items' => [
                ['name' => 'Ketersediaan Kamar', 'route' => route('rooms.index')],
                ['name' => 'Pasien Aktif', 'route' => route('inpatients.active')],
            ]
        ],
        ['name' => 'Farmasi & Obat', 'icon' => 'pill', 'route' => route('pharmacy.index'), 'is_group' => false],
        ['name' => 'Keuangan', 'icon' => 'dollar', 'route' => route('finance.index'), 'is_group' => false],
        ['name' => 'Pengaturan', 'icon' => 'settings', 'route' => route('settings.index'), 'is_group' => false],
    ];

    $isActive = fn($route) => request()->url() == $route ? 'true' : 'false';
        return view('components.sidebar', [
            'menuItems' => $menuItems,
            'isActive' => $isActive,
        ]);
    }
}
