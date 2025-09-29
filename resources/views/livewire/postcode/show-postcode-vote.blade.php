<div>
    {{-- Success is as dangerous as failure. --}}

    <!-- Button trigger modal -->

    {{-- <div wire:poll.10s> --}}
    <div wire:poll.10s>



        <div class="row">


            <div class="col-1"></div>


            <div class="col-10">
                <h3 class="fw-bold">Leaderboard</h3>

                <div class=" row ">

                    <div class="col-md-3">
                        <div class="card border-danger mb-3">

                            <div class="card-body text-danger">
                                <div class="d-flex justify-content-between">
                                    <div class="mt-0">
                                        <h3 class="card-title fw-bold ">{{ $total_votes }}</h3>
                                        <small>Total Votes</small>
                                    </div>

                                    <div class="feature-icon" style="width:45px;height:45px; font-size:1rem">
                                        <i class="fas fa-user-check"></i>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card border-danger mb-3">

                            <div class="card-body text-danger" data-bs-toggle="modal" data-bs-target="#showChartModal"
                                    class="postcode-city"
                                     >
                                <div class="d-flex justify-content-between">
                                    <div class="mt-0">
                                        <h3 class="card-title fw-bold">{{ $number_of_cities }}</h3>
                                        <small>City / Town</small>
                                    </div>

                                    <div class="feature-icon" style="width:45px;height:45px; font-size:1rem">
                                        <i class="fas fa-location-dot"></i>
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>


                    <div class="col-md-6" wire:ignore>
                        <div class="alert alert-secondary p-4 fs-5 fw-bold ">



                            <div class="card-body text-danger">
                                <div class="d-flex justify-content-between">


                                    <div class="mt-1">

                                        <h2 class="fw-bold " id="postcode-voting-time-countdown"> 00:00:00:00
                                        </h2>

                                    </div>


                                </div>

                            </div>



                        </div>
                    </div>
                </div>

                <div class="  row row-cols-1 row-cols-md-3 g-4">

                    <div class="col">
                        <div class="card border-danger mb-3 postcode-item-city" style="cursor: pointer;"
                            data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                            wire:click="showCityDetails('{{ json_encode($cities[0]) }}')">

                            <div class="card-body text-danger">
                                <div class="d-flex justify-content-between">
                                    <div class="speaker-image">🏆</div>
                                    <div class="mt-3">
                                        <h5 class="card-title">{{ $cities[0]['city'] ?? '-' }}</h5>
                                        <p class="card-text">{{ $cities[0]['county'] ?? '' }}</p>
                                    </div>
                                    <div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <div>Leading</div>
                                    <div class="lead"> <strong> {{ $cities[0]['total'] ?? '0' }}</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card border-danger mb-3 postcode-item-city" style="cursor: pointer;"
                            data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                            wire:click="showCityDetails('{{ json_encode($cities[1]) }}')">

                            <div class="card-body text-danger">
                                <div class="d-flex justify-content-between">
                                    <div class="speaker-image">🥈</div>
                                    <div class="mt-3">
                                        <h5 class="card-title">{{ $cities[1]['city'] ?? '-' }}</h5>
                                        <p class="card-text">{{ $cities[1]['county'] ?? '' }}</p>
                                    </div>
                                    <div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <div>Strong</div>
                                    <div class="lead"> <strong> {{ $cities[1]['total'] ?? '0' }}</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="col">
                        <div class="card border-danger mb-3 postcode-item-city" style="cursor: pointer;"
                            data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                            wire:click="showCityDetails('{{ json_encode($cities[2]) }}')">

                            <div class="card-body text-danger">
                                <div class="d-flex justify-content-between">
                                    <div class="speaker-image">✨</div>
                                    <div class="mt-3">
                                        <h5 class="card-title">{{ $cities[2]['city'] ?? '-' }}</h5>
                                        <p class="card-text">{{ $cities[2]['county'] ?? '' }}</p>
                                    </div>
                                    <div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-footer">
                                <div class="d-flex justify-content-between">
                                    <div>Rising</div>
                                    <div class="lead"> <strong> {{ $cities[2]['total'] ?? '0' }}</strong></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>


            </div>
            <div class="col-1"></div>
        </div>


        <div class="row">
            <div class="col-1"></div>
            <div class="col-10">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center">#</th>
                            <th scope="col">City</th>
                            <th scope="col">Count</th>
                            {{-- <th scope="col" class="text-center">Total Votes</th> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cities as $index => $city)
                            <tr>


                                <td class="text-center  mt-5">
                                    <p class="lead">
                                    <h3>
                                        <span
                                            class="badge rounded-pill text-2xl text-bg-dark">{{ $index + 1 }}</span>
                                    </h3>

                                    </p>
                                </td>
                                <td style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#staticBackdrop"
                                    class="postcode-item-city"
                                    wire:click="showCityDetails('{{ json_encode($city) }}')">

                                    <p class="lead">
                                    <h4>
                                        {{ $city->city }}
                                    </h4>
                                    <small>{{ $city->county }}</small>
                                    </p>




                                </td>
                                <td class="text-center  mt-5">
                                    <p class="lead">
                                    <h3>
                                        {{ $city->total }}
                                    </h3>

                                    </p>
                                </td>
                                {{-- <td>{{ $city->county }}</td> --}}

                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $cities->links() }}
                </div>


            </div>
            <div class="col-1"></div>
        </div>

    </div>




    <!-- Modal for users -->
    <div wire:ignore.self class="modal fade" id="staticBackdrop" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel">
        <div class="modal-dialog modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 postcode-city-name" id="staticBackdropLabel">
                        {{ $vote->city ?? null }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    {{-- @json($votes) --}}

                    @if (empty($votes))
                        <h1 class="text-center">No votes found</h1>
                    @else
                        <input wire:model.live.debounce.500ms="search" type="text" class="form-control"
                            placeholder=" search user" id="postcodeAddressSelect" placeholder="" autocomplete="off"
                            required>
                        <br>

                        <table class="table">

                            <thead>
                                <th scope="col">#</th>
                                <th scope="col"></th>
                                <th scope="col">Name</th>
                                </tr>
                            </thead>
                            <tbody id="postcode-list-votes">


                                </tr>
                                @foreach ($votes as $index => $vote)
                                    <tr>
                                        <th scope="row">
                                            <p class="mt-4">
                                            <div> {{ $index + 1 }}</div>
                                            {{-- <small></small> --}}
                                            </p>

                                        </th>
                                        <th scope="row">



                                            @if ($vote->avatar)
                                                <p>
                                                <div>
                                                    <img src="{{ $vote->avatar }}" class="rounded-circle img-fluid"
                                                        alt="" width="40" height="30">
                                                </div>
                                                {{-- <small></small> --}}
                                                </p>
                                            @else
                                            @endif


                                        </th>
                                        <td>
                                            <p>
                                            <div> <strong> {{ $vote->username }} </strong> </div>
                                            <small>{{ $vote->formatted_address }}</small>
                                            </p>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>

        <!-- Modal for Chart -->
    <div wire:ignore.self class="modal fade" id="showChartModal" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="showChartModalLabel">
        <div class="modal-dialog modal-dialog modal-dialog modal-fullscreen modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5 postcode-city-name" id="showChartModalLabel">
                        City / Town
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                        @livewire('postcode.show-chart')
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>


</div>


@script
    <script>


        let targetDate = new Date(@json($period->end_date)).getTime();

        let timer = setInterval(function() {
            let now = new Date().getTime();
            let distance = targetDate - now;

            if (distance < 0) {
                clearInterval(timer);
                document.getElementById("postcode-voting-time-countdown").innerHTML = "🎉 Countdown Finished!";
                document.getElementById("postcode-voting-time-countdown").classList.replace("alert-primary",
                    "alert-success");
                return;
            }

            // Calculate days, hours, minutes, seconds
            let days = Math.floor(distance / (1000 * 60 * 60 * 24));
            let hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((distance % (1000 * 60)) / 1000);

            // Format with leading zeros
            document.getElementById("postcode-voting-time-countdown").innerHTML =
                days + " Days,  " +
                String(hours).padStart(2, '0') + "H : " +
                String(minutes).padStart(2, '0') + "m : " +
                String(seconds).padStart(2, '0') + "s";


        }, 1000);
    </script>
@endscript
