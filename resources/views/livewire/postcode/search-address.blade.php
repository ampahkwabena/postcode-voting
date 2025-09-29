<div>
    {{-- The Master doesn't talk, he acts. --}}



    <form wire:submit.prevent="save">

        @empty($this->selected_address)
            <div>

                @auth
                    <h4 class="mb-3"> Welcome back, <b>{{ Auth::user()->name }}</b>! </h4>

                @endauth

                <div class="mb-3">
                    {{-- <label for="exampleInputPassword1" class="form-label">Password</label> --}}
                    <input wire:model.live.debounce.500ms="search" type="text" class="form-control"
                        id="postcodeAddressSelect" placeholder="Enter your postcode (e.g. PO21)" autocomplete="off" required>


                    <div class="spinner-border text-center text-primary" role="status" wire:loading>
                        <span class="visually-hidden">Loading...</span>
                    </div>


                    @empty(!$this->addresses)

                        <div class="list-group" id="postcode-address-list">
                            @foreach ($this->addresses as $address)
                                <button type="button" class="list-group-item list-group-item-action postcode-address-item"
                                    wire:click="selectAddress('{{ json_encode($address) }}')">
                                    {{ $address['properties']['formatted'] }}
                                </button>
                            @endforeach
                        </div>
                    @endempty

                </div>



            </div>
        @else
            <div class="alert alert-success" role="alert">
                <h4 class="alert-heading">Selected Address</h4>
                <p> {{ $this->selected_address['formatted'] ?? '' }} </p>
                <hr>
                @if (!$successMessage)
                    <button class="btn btn-secondary" wire:click="changeAddress">Change Address</button>
                @endif
            </div>
        @endempty


        @if ($successMessage)
            <div class="alert {{ $statusMessage ? 'alert-success' : 'alert-danger' }}" alert-dismissible fade show"
                role="alert">
                <strong> {{ $successMessage }} &nbsp;&nbsp; </strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @auth

            @if (!$successMessage)
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-chaotic">
                        <i class="fas fa-vote-yea me-2"></i>
                        Submit Vote
                    </button>
                </div>
            @endif

        @endauth

        @guest

            <!-- Social Login Buttons -->
            <div class="row">
                <div class="col-12">
                    <p class="text-center text-danger mb-4">Authenticate with your social account to participate in
                        democratic
                        postcode voting</p>
                </div>
                <div class="col-6">
                    <div class="social-logins mb-4">


                        <a href="{{ route('socialite.auth', 'google') }}" class="social-login-btn google-btn">
                            <i class="fab fa-google me-2"></i> Google
                        </a>


                    </div>
                </div>

                <div class="col-6">
                    <div class="social-logins mb-4">



                        <a href="{{ route('socialite.auth', 'facebook') }}" class="social-login-btn facebook-btn">
                            <i class="fab fa-facebook-f me-2"></i> Facebook
                        </a>

                    </div>
                </div>
            </div>
        @endguest



    </form>
</div>
