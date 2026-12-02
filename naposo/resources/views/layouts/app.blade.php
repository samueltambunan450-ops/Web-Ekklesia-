<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">
    <title>@yield('title', 'Naposo Ekklesia - HKBP Mahanaim Batam')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('logo-ekklesia.svg') }}">
    <link rel="alternate icon" href="{{ asset('logo-ekklesia.svg') }}">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            dark: '#0B1426',
                            DEFAULT: '#0B3D91',
                        },
                        blue: {
                            bright: '#1E6BFF',
                        },
                        cyan: {
                            bright: '#3CC8FF',
                        },
                        light: {
                            bg: '#F4F8FC',
                            border: '#D8E4F0',
                        },
                    },
                    borderRadius: {
                        'card': '28px',
                        'pill': '9999px',
                    },
                },
            },
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }
        
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
            html {
                scroll-behavior: auto;
            }
        }
        
        /* HD Image Rendering - OPTIMIZED FOR QUALITY */
        img {
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            image-rendering: high-quality;
            -webkit-backface-visibility: hidden;
            -webkit-transform: translateZ(0) scale(1, 1);
            backface-visibility: hidden;
            transform: translateZ(0) scale(1, 1);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Force GPU Acceleration for Images */
        img,
        .image-container {
            will-change: transform;
            transform: translateZ(0);
        }
        
        /* Better Image Smoothing on Scale */
        img:hover {
            image-rendering: auto;
            -webkit-filter: contrast(1.05) saturate(1.1);
            filter: contrast(1.05) saturate(1.1);
        }
        
        /* Radial Gradient for Vignette */
        .bg-gradient-radial {
            background: radial-gradient(circle at center, var(--tw-gradient-stops));
        }
        
        /* Glass Effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(62, 200, 255, 0.25);
            backdrop-filter: blur(12px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .glass-card:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(62, 200, 255, 0.4);
            transform: translateY(-4px);
        }
        
        /* Hover Lift with Spring */
        .hover-lift {
            transition: all 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
            transform-origin: center;
        }
        
        .hover-lift:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .hover-lift:active {
            transform: translateY(-5px) scale(0.98);
            transition: all 0.1s ease;
        }
        
        /* Label Small */
        .label-small {
            letter-spacing: 2.5px;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            line-height: 1;
        }
        
        /* Scroll Reveal Animation */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        
        .scroll-reveal.revealed {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Button Press Effect */
        .btn-press:active {
            transform: scale(0.95);
            transition: transform 0.1s ease;
        }
        
        /* Image Zoom on Hover */
        .img-zoom {
            overflow: hidden;
        }
        
        .img-zoom img {
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .img-zoom:hover img {
            transform: scale(1.15);
        }
        
        /* Gradient Text */
        .gradient-text {
            background: linear-gradient(135deg, #1E6BFF 0%, #3CC8FF 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Shimmer Effect */
        @keyframes shimmer {
            0% { background-position: -1000px 0; }
            100% { background-position: 1000px 0; }
        }
        
        .shimmer {
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            background-size: 1000px 100%;
            animation: shimmer 2s infinite;
        }
        
        /* Pulse Animation */
        @keyframes pulse-slow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .pulse-slow {
            animation: pulse-slow 3s ease-in-out infinite;
        }
        
        /* Floating Animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .float {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Card Shadow Layers */
        .shadow-layered {
            box-shadow: 
                0 2px 4px rgba(0, 0, 0, 0.05),
                0 4px 8px rgba(0, 0, 0, 0.05),
                0 8px 16px rgba(0, 0, 0, 0.05);
        }
        
        .shadow-layered:hover {
            box-shadow: 
                0 4px 8px rgba(0, 0, 0, 0.08),
                0 8px 16px rgba(0, 0, 0, 0.08),
                0 16px 32px rgba(0, 0, 0, 0.08);
        }
    </style>
    
    @stack('styles')
</head>
<body class="font-sans antialiased text-[#1B1B1F]">
    @yield('content')
    
    @stack('scripts')
    
    <!-- Scroll Reveal Animation -->
    <script>
        // Intersection Observer for Scroll Reveal
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('revealed');
                }
            });
        }, observerOptions);

        // Observe all scroll-reveal elements
        document.addEventListener('DOMContentLoaded', () => {
            const revealElements = document.querySelectorAll('.scroll-reveal');
            revealElements.forEach(el => observer.observe(el));
        });

        // Admin Shortcut: Ctrl + Shift + A
        document.addEventListener('keydown', (e) => {
            if (e.ctrlKey && e.shiftKey && e.key === 'A') {
                e.preventDefault();
                window.location.href = '{{ route("admin.login") }}';
            }
        });
    </script>
</body>
</html>
