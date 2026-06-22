<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Healthy Bites - Fast, Fresh, Healthy Meals')</title>
    
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    @yield('styles')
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
                <a href="{{ route('home') }}" class="logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Healthy Bites Logo">
                    <span>Healthy Bites</span>
                </a>
                <ul class="nav-menu">
                    <li><a href="{{ route('meals') }}">Meals</a></li>
                    <li><a href="{{ route('plans') }}">Plans</a></li>
                    <li><a href="{{ route('nutrition') }}">Nutrition</a></li>
                    <li><a href="{{ route('about') }}">About</a></li>
                </ul>
                <div class="nav-actions">
                    <a href="{{ route('signin') }}" class="nav-link">Sign In</a>
                    <a href="{{ route('cart') }}" class="nav-link">🛒 Cart</a>
                    <a href="{{ route('meals') }}" class="btn-primary">Get Started</a>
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
                        <li><a href="{{ route('meals') }}">Meals</a></li>
                        <li><a href="{{ route('plans') }}">Plans</a></li>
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

    <div id="chatbot-toggle" class="chatbot-toggle"><span>💬</span></div>
    <div id="chatbot-window" class="chatbot-window hidden">
        <div class="chatbot-header">
            <h3>AI Health Assistant</h3>
            <button id="chatbot-close" class="chatbot-close">&times;</button>
        </div>
        <div id="chatbot-messages" class="chatbot-messages">
            <div class="bot-message">
                <p>Hello! I'm your AI health assistant. Ask me anything about nutrition, healthy diets, or health concerns.</p>
            </div>
        </div>
        <div class="chatbot-input-area">
            <input type="text" id="chatbot-input" placeholder="Type your question...">
            <button id="chatbot-send">Send</button>
        </div>
    </div>

    <script src="{{ asset('js/script.js') }}"></script>
    @yield('scripts')
</body>
</html>