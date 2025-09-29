<?php

namespace App\Livewire\Postcode;

use App\Models\Polling;
use App\Models\VotingDate;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ShowPostcodeVote extends Component
{

    use WithPagination;

    // Tell Livewire to use Bootstrap pagination
    protected string $paginationTheme = 'bootstrap';

    public $votes = [];
    public $vote = null;
    public $search = '';
    public $loading = false;
    public $minLength = 3;

    public function render()
    {

        $period = VotingDate::latest()->first();

        $cities = Polling::select('city', 'county', DB::raw('COUNT(*) as total'))
            ->groupBy('city', 'county')
            ->orderByDesc('total')
            ->orderBy('city')
            ->paginate(20);

        $total_votes = Polling::count();
        $number_of_cities = Polling::distinct('city')->count('city');




        return view('livewire.postcode.show-postcode-vote', compact('period', 'cities', 'total_votes', 'number_of_cities'));
    }

    public function showCityDetails($vote)
    {
        $data = json_decode($vote);
        $this->vote = $data;

        $this->votes = Polling::where('city', trim($data->city))->get();
    }



    public function updatedSearch()
    {
        // Reset addresses when search changes
        $this->loading = true;

        $this->searchUser();

        $this->loading = false;
    }


    public function searchUser()
    {
        // Only search if search length is greater than minLength
        if (strlen(trim($this->search)) > $this->minLength) {
            $this->votes = Polling::where(function ($query) {
                $query->where('username', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('formatted_address', 'LIKE', '%' . $this->search . '%');
            })
                ->get();
        } else {
            $this->votes = Polling::get();
        }
    }
}
