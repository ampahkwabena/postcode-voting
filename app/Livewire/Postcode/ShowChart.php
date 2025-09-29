<?php

namespace App\Livewire\Postcode;

use App\Models\Polling;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class ShowChart extends Component
{
    public function render()
    {
        $cities = Polling::select('city', DB::raw('COUNT(*) as total'))
            ->groupBy('city')
            ->orderByDesc('total')
            ->get();

        return view('livewire.postcode.show-chart', [
            'cities' => $cities,
        ]);
    }
    
}
