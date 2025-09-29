<?php

namespace App\Livewire\Postcode;

use App\Models\Polling;
use App\Services\PostcodeSearchService;
use HCKeyService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class SearchAddress extends Component
{
    public $search = '';
    public $addresses = [];
    public $selected_address = [];
    public $loading = false;
    public $minLength = 2;

    public $successMessage = null;
    public $statusMessage = false;

    public function render()
    {

        $this->addresses = [];
        $this->updatedSearch();

        return view('livewire.postcode.search-address');
    }

    // This method is called whenever the search property is updated
    public function updatedSearch()
    {
        // Reset addresses when search changes
        $this->loading = true;

        // Only search if search length is greater than 2
        if (strlen(trim($this->search)) > $this->minLength) {
            $this->searchPostcodes();
        }
        $this->loading = false;
    }

    public function searchPostcodes()
    {
        $this->addresses = PostcodeSearchService::getPostcodeAddresses(trim($this->search));
    }

    public function selectAddress($address)
    {
        $this->loading = false;
        $address = json_decode($address, true);
        $this->selected_address = $address['properties'] ?? [];
        $this->addresses = [];
        $this->successMessage = null;
    }

    public function changeAddress()
    {
        $this->loading = false;
        $this->search = '';
        $this->selected_address = [];
        $this->addresses = [];
        $this->successMessage = null;
    }

    public function save()
    {

        try {
            //code...

            if (empty($this->selected_address)) {
                return;
            } else {
                // $this->loading = true;

                $pollingExists = Polling::where('email', Auth::user()->email)->first();

                if ($pollingExists) {

                    $this->successMessage = "You have already submitted your polling.";
                    return;
                }
                $selected_address = $this->selected_address;
                $iso3166_2 = $selected_address['iso3166_2'] ?? null;

                $hcproperty = \App\Services\HCKeyService::getHCKeyAddresses(trim($iso3166_2));
                // dd($hcproperty['hc-key']);
                if (!$hcproperty) {
                    $this->statusMessage = false;
                    $this->successMessage = "Failed to find HCKey for the selected address.";
                    return;
                }


                Polling::create([
                    'username' => Auth::user()->name ?? null,
                    'email' => Auth::user()->email ?? '',
                    'avatar' => Auth::user()->avatar ?? null,
                    'login_type' => $selected_address['login_type'] ?? null,
                    'postcode' => $selected_address['postcode'] ?? null,
                    'municipality' => $selected_address['municipality'] ?? null,
                    'formatted_address' => $selected_address['formatted'] ?? null,
                    'formatted_address' => $selected_address['formatted'] ?? null,
                    'formatted_address' => $selected_address['formatted'] ?? null,
                    'state' => $selected_address['state'] ?? null,
                    'county' => $selected_address['county'],
                    'hckey' => $hcproperty['hc-key'] ?? null,
                    'city' => $selected_address['city'] ?? null,
                    'country' => $selected_address['country'] ?? null,
                    'lat' => $selected_address['lat'] ?? null,
                    'lng' => $selected_address['lon'] ?? null,
                ]);

                $this->statusMessage = true;
                $this->successMessage = "Vote submitted successfully!";
            }
        } catch (\Exception  $e) {
            $this->statusMessage = false;
            $this->successMessage = "Failed to submit vote. Please try again.";
        }
    }
}
