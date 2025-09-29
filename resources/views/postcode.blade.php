<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chaotic - Postcode Voting Platform</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        :root {
            --chaotic-red: #e31e24;
            --chaotic-dark: #2c2c2c;
            --chaotic-black: #1a1a1a;
            --chaotic-white: #ffffff;
            --accent-purple: #8e44ad;
            --accent-teal: #1abc9c;
            --accent-yellow: #f1c40f;
            --gradient-header: linear-gradient(135deg, var(--accent-purple), var(--accent-teal), var(--accent-yellow));
        }

        body {
            font-family: 'Arial', sans-serif;
            background: var(--chaotic-white);
            color: var(--chaotic-dark);
            line-height: 1.6;
        }

        .chaotic-logo {
            font-family: 'Arial Black', Arial, sans-serif;
            font-weight: 900;
            font-size: 2.5rem;
            color: var(--chaotic-red);
            text-shadow: 3px 3px 0px var(--chaotic-black);
            letter-spacing: -2px;
            transform: perspective(500px) rotateY(-5deg);
        }

        .header-strip {
            height: 20px;
            background: var(--gradient-header);
        }

        .hero-section {
            background: var(--chaotic-white);
            /* padding: 3rem 0; */
            /* border-bottom: 3px solid #e9ecef; */
        }

        .debate-container {
            background: var(--chaotic-white);
            border-radius: 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            overflow: hidden;
            border: 1px solid #dee2e6;
        }

        .debate-header {
            background: var(--chaotic-white);
            color: var(--chaotic-dark);
            padding: 2rem;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }

        .debate-title {
            font-size: 1.1rem;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 1rem;
            color: var(--chaotic-dark);
        }

        .main-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            color: var(--chaotic-dark);
        }

        .subtitle {
            font-size: 1rem;
            color: #6c757d;
            margin-bottom: 0;
        }

        .speaker-comparison {
            display: flex;
            align-items: center;
            padding: 2rem;
            background: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
        }

        .speaker-profile {
            display: flex;
            align-items: center;
            flex: 1;
        }

        .speaker-image {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #ddd, #bbb);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--chaotic-dark);
            font-size: 3rem;
            font-weight: bold;
            margin-right: 1.5rem;
            border: 3px solid var(--chaotic-white);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .speaker-info h4 {
            margin-bottom: 0.5rem;
            font-weight: bold;
            color: var(--chaotic-dark);
        }

        .speaker-info p {
            margin-bottom: 0.25rem;
            color: #6c757d;
            font-size: 0.9rem;
        }

        .vs-divider {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--chaotic-red);
            margin: 0 2rem;
        }

        .metrics-section {
            background: var(--chaotic-black);
            color: var(--chaotic-white);
        }

        .metrics-header {
            display: flex;
            background: var(--chaotic-black);
            color: var(--chaotic-white);
        }

        .metric-year {
            flex: 1;
            padding: 1rem 2rem;
            text-align: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .metric-year.current {
            background: var(--accent-teal);
            color: var(--chaotic-white);
        }

        .postcode-row {
            display: flex;
            align-items: center;
            padding: 1.2rem 2rem;
            border-bottom: 1px solid #34495e;
            transition: all 0.3s ease;
        }

        .postcode-row:hover {
            background: rgba(255, 255, 255, 0.05);
        }

        .postcode-name {
            flex: 1;
            font-weight: 600;
            font-size: 1.1rem;
            text-transform: uppercase;
        }

        .postcode-count {
            color: #95a5a6;
            margin: 0 2rem;
            font-size: 0.9rem;
        }

        .score-2023 {
            width: 120px;
            text-align: center;
            font-weight: bold;
            padding: 0.5rem;
        }

        .score-current {
            width: 120px;
            text-align: center;
            font-weight: bold;
            background: var(--accent-teal);
            margin-left: 1rem;
            padding: 1rem;
            border-radius: 0;
            color: var(--chaotic-black);
            font-size: 1.2rem;
        }

        .double-points {
            background: var(--accent-yellow) !important;
            color: var(--chaotic-black) !important;
        }

        .positive-score {
            color: #27ae60;
        }

        .negative-score {
            color: #e74c3c;
        }

        .bonus-text {
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }

        .carousel-item img {
            height: 350px;
            object-fit: cover;
            border-radius: 0;
        }

        .carousel-caption {
            background: rgba(0, 0, 0, 0.8);
            border-radius: 0;
            padding: 1.5rem;
        }

        .feature-card {
            background: var(--chaotic-white);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #e9ecef;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: var(--chaotic-red);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--chaotic-white);
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .stats-section {
            background: var(--chaotic-red);
            color: var(--chaotic-white);
            padding: 4rem 0;
        }

        .stat-item {
            text-align: center;
            padding: 2rem;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: bold;
            color: var(--chaotic-white);
        }

        .btn-chaotic {
            background: var(--chaotic-red);
            border: 2px solid var(--chaotic-red);
            color: var(--chaotic-white);
            font-weight: bold;
            padding: 0.8rem 1.5rem;
            border-radius: 5px;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        .btn-chaotic:hover {
            background: var(--chaotic-dark);
            border-color: var(--chaotic-dark);
            color: var(--chaotic-white);
        }

        .btn-vote {
            background: var(--chaotic-red);
            border: none;
            color: var(--chaotic-white);
            padding: 0.6rem 1.2rem;
            border-radius: 4px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-vote:hover {
            background: var(--chaotic-dark);
            color: var(--chaotic-white);
        }

        .btn-vote:disabled {
            background: #6c757d;
            cursor: not-allowed;
        }

        .navbar-dark {
            background: var(--chaotic-white) !important;
            border-bottom: 1px solid #dee2e6;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand,
        .nav-link {
            color: var(--chaotic-dark) !important;
        }

        .login-modal .modal-content {
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }

        .login-modal .modal-header {
            background: var(--chaotic-red);
            color: var(--chaotic-white);
            border-radius: 8px 8px 0 0;
        }

        .social-login-btn {
            width: 100%;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .facebook-btn {
            background: #1877f2;
            color: white;
            border-color: #1877f2;
        }

        .facebook-btn:hover {
            background: #166fe5;
            color: white;
        }

        .google-btn {
            background: white;
            color: #333;
            border-color: #ddd;
        }

        .google-btn:hover {
            background: #f8f9fa;
            color: #333;
        }

        .form-control {
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 0.75rem;
        }

        .form-control:focus {
            border-color: var(--chaotic-red);
            box-shadow: 0 0 0 0.2rem rgba(227, 30, 36, 0.25);
        }

        .user-info {
            background: var(--chaotic-red);
            color: var(--chaotic-white);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            display: block;
            font-size: 0.9rem;
        }
    </style>
      @stack('styles')
    @livewireStyles
</head>

<body >
    <!-- Header Color Strip -->
    <div class="header-strip"></div>


    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                {{-- <span class="chaotic-logo me-3">CHAOTIC</span> --}}
                <img src="https://chaoticcommunity.co.uk/wp-content/uploads/2025/05/cropped-Chaotic-Community-Logo-143x48.png"
                    alt="" class="img-fluid">
            </a>
            <button class="navbar-toggler bg-danger" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">


                    <li class="nav-item"><a class="nav-link" href="#prizes">Prize </a></li>
                    <li class="nav-item"><a class="nav-link" href="#voting"><b>Who is Winning ?</b></a></li>

                    &nbsp;&nbsp;


                    @auth



                        <li class="nav-item dropdown">

                            <div class="user-info dropdown-toggle" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="fas fa-user me-1"></i>
                                <span>{{ Auth::user()->name }} </span>
                            </div>
                            <ul class="dropdown-menu">

                                <li>
                                    <a class="dropdown-item" href="#"
                                        onclick="event.preventDefault(); document.getElementById('logging-out-form').submit();">
                                        Logout
                                    </a>

                                    <form id="logging-out-form" action="{{ route('logout') }}" method="POST"
                                        class="d-none">
                                        @csrf
                                    </form>
                                </li>


                            </ul>
                        </li>
                    @endauth

                    @guest
                        <li class="nav-item">
                            <button class="btn btn-chaotic btn-sm" onclick="showLoginModal()" id="loginBtn">
                                <i class="fas fa-sign-in-alt me-1"></i> Vote your Postcode
                            </button>
                        </li>
                    @endguest

                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Carousel -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <!-- Carousel -->
                    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0"
                                class="active"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"
                                    class="d-block w-100" alt="Community Development">
                                <div class="carousel-caption">
                                    <h5><i class="fas fa-hammer me-2"></i>Community Development</h5>
                                    <p>Transform your neighborhood with winning development projects</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"
                                    class="d-block w-100" alt="Social Events">
                                <div class="carousel-caption">
                                    <h5><i class="fas fa-calendar-alt me-2"></i>Community Events</h5>
                                    <p>Celebrate together with amazing social gatherings</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80"
                                    class="d-block w-100" alt="Democratic Voting">
                                <div class="carousel-caption">
                                    <h5><i class="fas fa-users me-2"></i>Democratic Power</h5>
                                    <p>Your voice matters in shaping community futures</p>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>

                <div class="col-lg-6">
                    <br>
                    <h3 class="display-7 fw-bold mb-1" style="color: var(--chaotic-dark);">Postcode Voting Platform
                    </h3>
                    <p class="lead mb-4" style="color: #6c757d;">Unite your community through democratic voting. Win
                        development projects and social events for your postcode area through the power of collective
                        participation.</p>



                    <p>

                        @if ($pollingInformation)
                            <div class="alert alert-success" role="alert">
                                <h4 class="alert-heading">Thanks, <b>{{ Auth::user()->name }} </b> </h4>
                                <hr>

                                {{-- <p class="lead fw-bold"> {{ $pollingInformation->formatted_address ?? '' }} </p> --}}

                                <p class="lead fw-bold">
                                <address>
                                    <span class="lead fw-bold">{{ $pollingInformation->city ?? '' }},
                                        {{ $pollingInformation->postcode ?? '' }} </span>
                                    <br>
                                    <span>{{ $pollingInformation->county ?? '' }}</span><br>
                                    {{ $pollingInformation->state ?? '' }}

                                </address>
                    </p>
                    </p>


                </div>
            @else
                @livewire('postcode.search-address')
                @endif


                </p>
                <br>
            </div>
        </div>
        </div>
    </section>



    <!-- Main Voting Section -->
    <section id="voting" class="py-1">
        <div class="container">


            <div class="debate-container">
                <!-- Header -->


                <br>
                <div class="row">


                    <div class="col-12">
                        @livewire('postcode.show-postcode-vote')

                    </div>



                </div>
                <br><br>







            </div>


        </div>
    </section>

    <!-- Prizes Section -->
    <section id="prizes" class="py-5" style="background: #f8f9fa;">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold" style="color: var(--chaotic-dark);">What Winners Receive</h2>
                <p class="lead text-muted">Transformative rewards for the winning postcode community</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-tools"></i>
                        </div>
                        <h4 style="color: var(--chaotic-red);">£100,000 Development Project</h4>
                        <p>A substantial community development project chosen and designed by local residents. From
                            playground upgrades to community centers, the winning postcode decides how to invest in
                            their future.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h4 style="color: var(--chaotic-red);">Epic Community Event</h4>
                        <p>A spectacular celebration including street festivals, entertainment, catering, and activities
                            for all ages. Bring your community together with an unforgettable social experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="community" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold" style="color: var(--chaotic-dark);">How Chaotic Voting Works</h2>
                <p class="lead text-muted">Simple, transparent, and impactful community participation</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-user-check"></i>
                        </div>
                        <h4 style="color: var(--chaotic-red);">1. Authenticate</h4>
                        <p>Login securely using Facebook or Google. Provide your username, email, and select your
                            postcode to ensure fair voting.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-vote-yea"></i>
                        </div>
                        <h4 style="color: var(--chaotic-red);">2. Cast Your Vote</h4>
                        <p>Vote for your registered postcode area. Each verified resident gets exactly one vote to
                            maintain democratic fairness.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4 style="color: var(--chaotic-red);">3. Win Together</h4>
                        <p>The postcode with the most votes wins development funding and an amazing community event for
                            everyone to enjoy.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Community Impact</h2>
                <p class="lead">Building stronger neighborhoods across the UK</p>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">4,126</div>
                        <p>Total Votes</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">47</div>
                        <p>Active Postcodes</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">£250K</div>
                        <p>Community Investment</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">12</div>
                        <p>Successful Events</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer style="background: var(--chaotic-dark); color: var(--chaotic-white);" class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5 class="chaotic-logo" style="font-size: 1.8rem; color: var(--chaotic-red);">
                        <img src="https://chaoticcommunity.co.uk/wp-content/uploads/2025/05/cropped-Chaotic-Community-Logo-143x48.png"
                            alt="chaotic logo" class="img-fluid">
                    </h5>
                    <p>Empowering communities through democratic participation and local development</p>
                    <p class="mb-0">
                        <i class="fas fa-globe me-2"></i>
                        Organized by <a href="https://chaoticcommunity.co.uk/"
                            style="color: var(--chaotic-red); text-decoration: none;">chaoticcommunity.co.uk</a>
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="social-links mb-3">
                        <a href="#" style="color: var(--chaotic-red);" class="me-3"><i
                                class="fab fa-twitter"></i></a>
                        <a href="#" style="color: var(--chaotic-red);" class="me-3"><i
                                class="fab fa-facebook"></i></a>
                        <a href="#" style="color: var(--chaotic-red);"><i class="fab fa-instagram"></i></a>
                    </div>
                    <p class="mb-0">&copy; 2025 Chaotic Community. Building better neighborhoods together.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal fade login-modal" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginModalLabel">
                        <i class="fas fa-sign-in-alt me-2"></i>Vote Your Community
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="text-center mb-4">Authenticate with your social account to participate in democratic
                        postcode voting</p>

                    <!-- Social Login Buttons -->
                    <div class="social-logins mb-4">

                        <a href="{{ route('socialite.auth', 'facebook') }}" class="social-login-btn facebook-btn">
                            <i class="fab fa-facebook-f me-2"></i>Continue with Facebook
                        </a>
                        <a href="{{ route('socialite.auth', 'google') }}" class="social-login-btn google-btn">
                            <i class="fab fa-google me-2"></i>Continue with Google
                        </a>
                        {{--

                        <a href="#" class="social-login-btn facebook-btn" onclick="loginWithFacebook()">
                            <i class="fab fa-facebook-f me-2"></i>Continue with Facebook
                        </a>
                        <a href="#" class="social-login-btn google-btn" onclick="loginWithGoogle()">
                            <i class="fab fa-google me-2"></i>Continue with Google
                        </a>
                        --}}
                    </div>

                    <!-- User Information Form (shown after social login) -->
                    <div id="userForm" style="display: none;">
                        <hr class="my-4">
                        <h6 class="mb-3">Complete Your Profile</h6>

                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username"
                                placeholder="Enter your username" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" placeholder="your@email.com"
                                required>
                        </div>

                        <div class="mb-4">
                            <label for="postcodeSelect" class="form-label">Select Your Postcode</label>
                            <select class="form-select" id="postcodeSelect" required>
                                <option value="">Choose your postcode...</option>
                                <option value="SW1A 1AA">SW1A 1AA - Westminster, London</option>
                                <option value="M1 4BT">M1 4BT - Manchester City Centre</option>
                                <option value="B1 1AA">B1 1AA - Birmingham City Centre</option>
                                <option value="LS1 1AA">LS1 1AA - Leeds City Centre</option>
                                <option value="G1 1AA">G1 1AA - Glasgow City Centre</option>
                                <option value="EH1 1AA">EH1 1AA - Edinburgh City Centre</option>
                                <option value="CF10 1AA">CF10 1AA - Cardiff City Centre</option>
                                <option value="BT1 1AA">BT1 1AA - Belfast City Centre</option>
                            </select>
                        </div>

                        <button class="btn btn-chaotic w-100" onclick="completeRegistration()">
                            <i class="fas fa-check me-2"></i>Complete Registration & Start Voting
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>




    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/postcode/customer.js') }}"></script>



    <script>
        $(document).ready(function() {
            $(".postcode-item-city").on("click", function() {
                $(".postcode-city-name").hide();
                $("#postcode-list-votes").hide();
            });
        });
    </script>






    @livewireScripts
</body>

</html>
