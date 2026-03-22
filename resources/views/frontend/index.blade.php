<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sandeep Timalsina - Backend Developer Portfolio</title>
    <meta name="description" content="Experienced backend developer specializing in Laravel, Python, Linux servers, and DevOps.">
    <meta name="description" content="Experienced backend developer specializing in Laravel, Python, Linux servers, and DevOps.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/frontend.css', 'resources/js/frontend.js']) 

</head>
<body>
    <!-- Background -->
    <div class="grid-bg"></div>
    <div class="particles" id="particles"></div>

    <!-- Header -->
    <header id="header">
        <a href="javascript:void(0)" data-scroll="hero" class="logo">
            <div class="logo-icon">👨‍💻</div>
            <span class="logo-text">Sandeep<span>Timalsina</span></span>
        </a>
        <nav id="nav">
            <a href="javascript:void(0)" data-scroll="hero">Home</a>
            <a href="javascript:void(0)" data-scroll="about">About</a>
            <a href="javascript:void(0)" data-scroll="projects">Projects</a>
            <a href="javascript:void(0)" data-scroll="skills">Skills</a>
            <a href="javascript:void(0)" data-scroll="contact" class="nav-cta">Contact</a>
        </nav>
        <div class="nav-toggle" id="navToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </header>

    <!-- Hero Section -->
    
    @include('frontend.components.hero')

    <!-- About Section -->
    
    @include('frontend.components.about')

    <!-- Events Section -->
    
    @include('frontend.components.projects')

    <!-- Traditions Section -->
    
    @include('frontend.components.skills')

    <!-- Newsletter Section -->
    
    @include('frontend.components.contact')

    <!-- Footer -->
    <footer>
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="#hero" class="logo">
                    <div class="logo-icon">👨‍💻</div>
                    <span class="logo-text">Sandeep<span>Timalsina</span></span>
                </a>
                <p>Passionate backend developer crafting robust solutions with Laravel, Python, and DevOps expertise.</p>
                <div class="footer-social">
                    <a href="#" title="GitHub">🐙</a>
                    <a href="#" title="LinkedIn">💼</a>
                    <a href="#" title="Twitter">𝕏</a>
                    <a href="#" title="Email">✉</a>
                </div>
            </div>
            <div class="footer-column">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="#hero">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#projects">Projects</a></li>
                    <li><a href="#skills">Skills</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Technologies</h4>
                <ul>
                    <li><a href="#">Laravel</a></li>
                    <li><a href="#">Python</a></li>
                    <li><a href="#">Linux</a></li>
                    <li><a href="#">DevOps</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h4>Contact</h4>
                <ul>
                    <li><a href="mailto:st400971@gmail.com">st400971@gmail.com</a></li>
                    <li><a href="#">Resume</a></li>
                    <li><a href="#">GitHub</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 Sandeep Timalsina. Built with Laravel</p>
            <div class="footer-legal">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
            </div>
        </div>
    </footer>
</body>
</html>