<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Healthy Bites - Fast, Fresh, Healthy Meals')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body>

    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
        <div class="shape shape-4"></div>
    </div>

    <nav class="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <a href="{{ route('home') }}" class="logo"
                    style="text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                    <img src="{{ asset('images/logo.png') }}" alt="Healthy Bites Logo">
                    {{-- Upgraded: Text broken into custom colored spans --}}
                    <span
                        style="font-weight: 800; font-size: 1.4rem; letter-spacing: -0.5px; font-family: 'Poppins', sans-serif;">
                        <span style="color: #ff9f43;">Healthy</span><span style="color: #2e7d32;">Bites</span>
                    </span>
                </a>

                <ul class="nav-menu">
                    @auth
                        @if (auth()->user()->is_admin)
                            <li>
                                <a href="{{ route('admin.dashboard') }}"
                                    style="color: #6c757d; font-weight: bold; margin-right: 15px;">
                                    Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.meals.index') }}" style="color: #2D5016; font-weight: bold;">
                                    Manage Meals
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.plans.index') }}" style="color: #FF8C00; font-weight: bold;">
                                    Manage Plans
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.users.index') }}" style="color: #007bff; font-weight: bold;">
                                    Manage Users
                                </a>
                            </li>
                        @else
                            <li><a href="{{ route('about') }}">About</a></li>
                            <li><a href="{{ route('nutrition') }}">Nutrition</a></li>
                            <li><a href="{{ route('meals.index') }}">Meals</a></li>
                            <li><a href="{{ route('plans.index') }}">Plans</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('about') }}">About</a></li>
                        <li><a href="{{ route('nutrition') }}">Nutrition</a></li>
                        <li><a href="{{ route('meals.index') }}">Meals</a></li>
                        <li><a href="{{ route('plans.index') }}">Plans</a></li>
                    @endauth
                </ul>
                <div class="nav-actions">
                    @guest
                        <a href="{{ route('login') }}" class="nav-link">Sign In</a>
                        <a href="{{ route('register') }}" class="btn-primary">Get Started</a>

                        {{-- Show cart to guests so they can build a meal order --}}
                        <a href="{{ route('cart') }}" class="nav-link"
                            style="display: inline-flex; align-items: center; gap: 0.35rem;">
                            <i class="bi bi-cart3"></i> Cart
                        </a>
                    @endguest

                    @auth
                        @if (auth()->user()->is_admin)
                            <span class="nav-link" style="color: #6c757d; font-weight: 600; cursor: default;">
                                <i class="bi bi-shield-lock-fill"></i> Admin Mode
                            </span>

                            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="nav-link"
                                    style="background:none;border:none;cursor:pointer; display:inline-flex; align-items: center; gap: 0.25rem;">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('dashboard') }}" class="nav-link">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </a>

                            <a href="{{ route('cart') }}" class="nav-link"
                                style="display: inline-flex; align-items: center; gap: 0.35rem;">
                                <i class="bi bi-cart3"></i> Cart
                            </a>

                            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="nav-link"
                                    style="background:none;border:none;cursor:pointer; display:inline-flex; align-items: center; gap: 0.25rem;">
                                    <i class="bi bi-box-arrow-right"></i> Logout
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <img src="{{ asset('images/logo.png') }}" alt="Healthy Bites" class="footer-logo">
                    <p>Fast • Fresh • Healthy</p>
                </div>

                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('meals.index') }}">Meals</a></li>
                        <li><a href="{{ route('plans.index') }}">Plans</a></li>
                        <li><a href="{{ route('nutrition') }}">Nutrition</a></li>
                        <li><a href="{{ route('about') }}">About</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: a213396@siswa.ukm.edu.my</p>
                    <p>Phone: +6019-579 6233</p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Healthy Bites dev by CW. All rights reserved.</p>
            </div>
        </div>
    </footer>

    {{-- Upgraded Chatbot Toggles and UI Windows --}}
    <div id="chatbot-toggle" class="chatbot-toggle"
        style="display: flex; align-items: center; justify-content: center;">
        <i class="bi bi-chat-dots-fill" style="font-size: 1.4rem; color: #fff;"></i>
    </div>

    <div id="chatbot-window" class="chatbot-window hidden">
        <div class="chatbot-header">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="bi bi-robot"></i>
                <h3>AI Health Assistant</h3>
            </div>
            {{-- Upgraded: Official Close Icon --}}
            <button id="chatbot-close" class="chatbot-close"
                style="display: flex; align-items: center; justify-content: center;">
                <i class="bi bi-x-lg" style="font-size: 1rem;"></i>
            </button>
        </div>

        <div id="chatbot-messages" class="chatbot-messages">
            <div class="bot-message">
                <p>Hello! I'm your AI health assistant. Ask me anything about nutrition, healthy diets, or health
                    concerns.</p>
            </div>
        </div>

        <div class="chatbot-input-area">
            <input type="text" id="chatbot-input" placeholder="Type your question...">
            <button id="chatbot-send" style="display: inline-flex; align-items: center; gap: 0.25rem;">
                Send <i class="bi bi-send-fill" style="font-size: 0.85rem;"></i>
            </button>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>

    @stack('scripts')
</body>

</html>
