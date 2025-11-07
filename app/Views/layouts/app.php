<?php
// Get current user
$user = \Core\Auth::user();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - ' . $site_name : $site_name ?></title>
    <meta name="description" content="<?= $site_description ?>">
    
    <!-- CSRF Token -->
    <?= \Core\CSRF::meta() ?>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#ea2a33",
                        "background-light": "#f8f6f6",
                        "background-dark": "#211111",
                        // Veterinary page colors
                        "card-light": "#F9FAFB",
                        "card-dark": "#374151",
                        "text-light": "#111827",
                        "text-dark": "#F9FAFB",
                        "text-muted-light": "#6B7280",
                        "text-muted-dark": "#D1D5DB",
                        "border-light": "#E5E7EB",
                        "border-dark": "#4B5563",
                        // Professional Corporate Colors
                        primary_old: {
                            50: '#eff6ff', 100: '#dbeafe', 200: '#bfdbfe', 300: '#93c5fd', 400: '#60a5fa',
                            500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8', 800: '#1e40af', 900: '#1e3a8a',
                            950: '#172554',
                        },
                        // Sophisticated Pet Colors
                        pet: {
                            50: '#fff7ed', 100: '#ffedd5', 200: '#fed7aa', 300: '#fdba74', 400: '#fb923c',
                            500: '#f97316', 600: '#ea580c', 700: '#c2410c', 800: '#9a3412', 900: '#7c2d12',
                            950: '#431407',
                        },
                        // Premium Nature Colors
                        nature: {
                            50: '#f0fdf4', 100: '#dcfce7', 200: '#bbf7d0', 300: '#86efac', 400: '#4ade80',
                            500: '#22c55e', 600: '#16a34a', 700: '#15803d', 800: '#166534', 900: '#14532d',
                            950: '#052e16',
                        },
                        // Elegant Warm Colors
                        warm: {
                            50: '#fdf4ff', 100: '#fae8ff', 200: '#f5d0fe', 300: '#f0abfc', 400: '#e879f9',
                            500: '#d946ef', 600: '#c026d3', 700: '#a21caf', 800: '#86198f', 900: '#701a75',
                            950: '#4a044e',
                        },
                        // Professional Neutral Colors
                        neutral: {
                            50: '#fafafa', 100: '#f5f5f5', 200: '#e5e5e5', 300: '#d4d4d4', 400: '#a3a3a3',
                            500: '#737373', 600: '#525252', 700: '#404040', 800: '#262626', 900: '#171717',
                            950: '#0a0a0a',
                        },
                        // Premium Accent Colors
                        accent: {
                            50: '#fefce8', 100: '#fef9c3', 200: '#fef08a', 300: '#fde047', 400: '#facc15',
                            500: '#eab308', 600: '#ca8a04', 700: '#a16207', 800: '#854d0e', 900: '#713f12',
                            950: '#422006',
                        }
                    },
                    fontFamily: {
                        display: ["Manrope"],
                        'sans': ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        'mono': ['JetBrains Mono', 'ui-monospace', 'monospace'],
                        inter: ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px",
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-out',
                        'fade-in-up': 'fadeInUp 0.8s ease-out',
                        'slide-up': 'slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1)',
                        'slide-down': 'slideDown 0.6s cubic-bezier(0.16, 1, 0.3, 1)',
                        'scale-in': 'scaleIn 0.4s cubic-bezier(0.16, 1, 0.3, 1)',
                        'bounce-gentle': 'bounceGentle 2s ease-in-out infinite',
                        'pulse-slow': 'pulseSlow 3s ease-in-out infinite',
                        'float': 'float 6s ease-in-out infinite',
                        'shimmer': 'shimmer 2s linear infinite',
                        'gradient': 'gradient 3s ease infinite',
                    },
                    boxShadow: {
                        'xs': '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
                        'sm': '0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06)',
                        'DEFAULT': '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                        'md': '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
                        'lg': '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                        'xl': '0 25px 50px -12px rgba(0, 0, 0, 0.25)',
                        '2xl': '0 25px 50px -12px rgba(0, 0, 0, 0.25)',
                        'inner': 'inset 0 2px 4px 0 rgba(0, 0, 0, 0.06)',
                        'soft': '0 2px 15px -3px rgba(0, 0, 0, 0.07), 0 10px 20px -2px rgba(0, 0, 0, 0.04)',
                        'medium': '0 4px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                        'large': '0 10px 40px -10px rgba(0, 0, 0, 0.15), 0 2px 10px -2px rgba(0, 0, 0, 0.05)',
                        'glow': '0 0 20px rgba(59, 130, 246, 0.15)',
                        'glow-lg': '0 0 30px rgba(59, 130, 246, 0.2)',
                        'premium': '0 20px 60px -12px rgba(0, 0, 0, 0.25), 0 8px 16px -8px rgba(0, 0, 0, 0.1)',
                    },
                    borderRadius: {
                        'none': '0',
                        'sm': '0.125rem',
                        'DEFAULT': '0.375rem',
                        'md': '0.5rem',
                        'lg': '0.75rem',
                        'xl': '1rem',
                        '2xl': '1.5rem',
                        '3xl': '2rem',
                        'full': '9999px',
                    },
                    spacing: {
                        '18': '4.5rem',
                        '88': '22rem',
                        '128': '32rem',
                    },
                    backdropBlur: {
                        'xs': '2px',
                        'sm': '4px',
                        'md': '8px',
                        'lg': '12px',
                        'xl': '16px',
                        '2xl': '24px',
                        '3xl': '40px',
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
        /* Professional Enhanced Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        
        @keyframes bounceGentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        @keyframes pulseSlow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        
        @keyframes gradient {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }
        
        .loading-spinner {
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        /* Professional Form Styles */
        .form-input {
            @apply w-full px-4 py-3.5 bg-white/80 backdrop-blur-sm border border-neutral-200 rounded-2xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-300 placeholder:text-neutral-400 shadow-sm hover:shadow-md focus:shadow-lg;
        }
        
        .form-select {
            @apply w-full px-4 py-3.5 bg-white/80 backdrop-blur-sm border border-neutral-200 rounded-2xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-all duration-300 shadow-sm hover:shadow-md focus:shadow-lg;
        }
        
        .form-label {
            @apply block text-sm font-semibold text-neutral-700 mb-3 tracking-wide;
        }
        
        .form-group {
            @apply relative mb-6;
        }
        
        .form-error {
            @apply text-sm text-red-600 mt-2 flex items-center;
        }
        
        .form-success {
            @apply text-sm text-green-600 mt-2 flex items-center;
        }
        
        /* Enhanced button styles */
        .btn {
            @apply px-8 py-4 rounded-2xl font-semibold transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-offset-2 transform hover:scale-105 active:scale-95 relative overflow-hidden;
        }
        
        .btn-primary {
            @apply bg-gradient-to-r from-primary-600 via-primary-700 to-primary-800 text-white hover:from-primary-700 hover:via-primary-800 hover:to-primary-900 focus:ring-primary-500 shadow-lg hover:shadow-xl;
        }
        
        .btn-secondary {
            @apply bg-gradient-to-r from-nature-600 via-nature-700 to-nature-800 text-white hover:from-nature-700 hover:via-nature-800 hover:to-nature-900 focus:ring-nature-500 shadow-lg hover:shadow-xl;
        }
        
        .btn-outline {
            @apply border-2 border-primary-600 text-primary-600 hover:bg-primary-600 hover:text-white focus:ring-primary-500 bg-white/80 backdrop-blur-sm shadow-md hover:shadow-lg;
        }
        
        .btn-ghost {
            @apply text-neutral-600 hover:text-primary-600 hover:bg-primary-50/50 focus:ring-primary-500 backdrop-blur-sm;
        }
        
        .btn-pet {
            @apply bg-gradient-to-r from-pet-500 via-pet-600 to-pet-700 text-white hover:from-pet-600 hover:via-pet-700 hover:to-pet-800 focus:ring-pet-500 shadow-lg hover:shadow-xl;
        }
        
        .btn-warm {
            @apply bg-gradient-to-r from-warm-500 via-warm-600 to-warm-700 text-white hover:from-warm-600 hover:via-warm-700 hover:to-warm-800 focus:ring-warm-500 shadow-lg hover:shadow-xl;
        }
        
        /* Professional Card Styles */
        .card {
            @apply bg-white/90 backdrop-blur-sm rounded-3xl shadow-lg border border-neutral-100/50 p-8 hover:shadow-xl transition-all duration-500 hover:-translate-y-2 hover:scale-105;
        }
        
        .card-product {
            @apply bg-white/90 backdrop-blur-sm rounded-3xl shadow-lg border border-neutral-100/50 overflow-hidden hover:shadow-2xl transition-all duration-500 hover:-translate-y-3 hover:scale-105;
        }
        
        .card-premium {
            @apply bg-gradient-to-br from-white/95 to-neutral-50/95 backdrop-blur-md rounded-3xl shadow-premium border border-neutral-200/50 p-10 hover:shadow-2xl transition-all duration-500 hover:-translate-y-3;
        }
        
        /* Professional Alert Styles */
        .alert {
            @apply p-6 rounded-2xl border-l-4 backdrop-blur-sm shadow-lg;
        }
        
        .alert-success {
            @apply bg-green-50/90 border-green-400 text-green-800 shadow-green-100;
        }
        
        .alert-error {
            @apply bg-red-50/90 border-red-400 text-red-800 shadow-red-100;
        }
        
        .alert-warning {
            @apply bg-yellow-50/90 border-yellow-400 text-yellow-800 shadow-yellow-100;
        }
        
        .alert-info {
            @apply bg-blue-50/90 border-blue-400 text-blue-800 shadow-blue-100;
        }
        
        /* Enhanced navigation styles */
        .nav-link {
            @apply px-4 py-2 text-gray-600 hover:text-primary-600 hover:bg-primary-50 rounded-xl transition-all duration-200 font-medium relative group;
        }
        
        .nav-link.active {
            @apply text-primary-600 bg-primary-50;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: 80%;
        }
        
        /* Enhanced dropdown styles */
        .dropdown {
            position: absolute;
            left: 0;
            margin-top: 12px;
            width: 280px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.15), 0 2px 10px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 50;
            transform: translateY(-10px);
            pointer-events: none;
            backdrop-filter: blur(10px);
        }
        
        .dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
            pointer-events: auto;
        }
        
        /* Mobile menu styles */
        .mobile-menu {
            @apply md:hidden bg-white border-t border-gray-200;
            transform: translateY(-100%);
            transition: transform 0.3s ease;
        }
        
        .mobile-menu.show {
            transform: translateY(0);
        }
        
        /* Enhanced glass effect */
        .glass {
            backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Enhanced gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Pet-friendly gradient text */
        .pet-gradient-text {
            background: linear-gradient(135deg, #f97316 0%, #22c55e 50%, #d946ef 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Professional gradient text */
        .pro-gradient-text {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 50%, #0369a1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Typography styles */
        .heading-xl {
            @apply text-5xl md:text-6xl font-display font-bold leading-tight;
        }
        
        .heading-lg {
            @apply text-3xl md:text-4xl font-display font-bold leading-tight;
        }
        
        .heading-md {
            @apply text-2xl md:text-3xl font-display font-semibold leading-tight;
        }
        
        .heading-sm {
            @apply text-xl md:text-2xl font-display font-semibold leading-tight;
        }
        
        .text-body-lg {
            @apply text-lg text-gray-600 leading-relaxed;
        }
        
        .text-body {
            @apply text-base text-gray-600 leading-relaxed;
        }
        
        .text-body-sm {
            @apply text-sm text-gray-500 leading-relaxed;
        }
        
        /* Badge styles */
        .badge {
            @apply inline-flex items-center px-3 py-1 rounded-full text-xs font-medium;
        }
        
        .badge-primary {
            @apply bg-primary-100 text-primary-800;
        }
        
        .badge-pet {
            @apply bg-pet-100 text-pet-800;
        }
        
        .badge-nature {
            @apply bg-nature-100 text-nature-800;
        }
        
        .badge-warm {
            @apply bg-warm-100 text-warm-800;
        }
        
        .badge-success {
            @apply bg-green-100 text-green-800;
        }
        
        .badge-warning {
            @apply bg-yellow-100 text-yellow-800;
        }
        
        .badge-danger {
            @apply bg-red-100 text-red-800;
        }
        
        /* Pet-friendly badges */
        .badge-pet-friendly {
            @apply bg-pet-100 text-pet-700 border border-pet-200;
        }
        
        .badge-ecosystem {
            @apply bg-nature-100 text-nature-700 border border-nature-200;
        }
        
        /* Price styles */
        .price {
            @apply text-2xl font-bold text-gray-900;
        }
        
        .price-original {
            @apply text-lg text-gray-400 line-through;
        }
        
        .price-discount {
            @apply text-lg font-semibold text-red-600;
        }
        
        /* Rating styles */
        .rating {
            @apply flex items-center space-x-1;
        }
        
        .rating-star {
            @apply text-yellow-400;
        }
        
        /* Hero section */
        .hero {
            @apply relative overflow-hidden;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
        }
        
        /* Pet-friendly hero */
        .hero-pet {
            @apply relative overflow-hidden;
            background: linear-gradient(135deg, #f97316 0%, #22c55e 50%, #d946ef 100%);
        }
        
        .hero-pet::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="paw-pattern" width="20" height="20" patternUnits="userSpaceOnUse"><circle cx="10" cy="10" r="2" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23paw-pattern)"/></svg>');
            opacity: 0.2;
        }
        
        /* Professional hero */
        .hero-professional {
            @apply relative overflow-hidden;
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 50%, #0369a1 100%);
        }
        
        .hero-professional::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="professional-pattern" width="30" height="30" patternUnits="userSpaceOnUse"><rect x="0" y="0" width="2" height="2" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23professional-pattern)"/></svg>');
            opacity: 0.2;
        }
        
        /* Section styles */
        .section {
            @apply py-16;
        }
        
        .section-sm {
            @apply py-8;
        }
        
        .section-lg {
            @apply py-24;
        }
        
        /* Container styles */
        .container {
            @apply max-w-7xl mx-auto px-4 sm:px-6 lg:px-8;
            width: 100%;
            margin: 0 auto;
        }
    </style>
</head>
<body class="bg-background-light font-display text-gray-800">
    <!-- Header -->
    <header class="sticky top-0 z-50 w-full border-b border-gray-200/50 bg-background-light/80 backdrop-blur-sm">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-4">
                <svg class="h-6 w-6 text-primary" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path d="M36.7273 44C33.9891 44 31.6043 39.8386 30.3636 33.69C29.123 39.8386 26.7382 44 24 44C21.2618 44 18.877 39.8386 17.6364 33.69C16.3957 39.8386 14.0109 44 11.2727 44C7.25611 44 4 35.0457 4 24C4 12.9543 7.25611 4 11.2727 4C14.0109 4 16.3957 8.16144 17.6364 14.31C18.877 8.16144 21.2618 4 24 4C26.7382 4 29.123 8.16144 30.3636 14.31C31.6043 8.16144 33.9891 4 36.7273 4C40.7439 4 44 12.9543 44 24C44 35.0457 40.7439 44 36.7273 44Z" fill="currentColor"></path>
                </svg>
                <h2 class="text-xl font-bold tracking-tight text-gray-900">PetShop</h2>
            </div>

            <nav class="hidden items-center gap-8 lg:flex">
                <a class="text-sm font-medium text-gray-700 hover:text-primary" href="/">Ana Sayfa</a>
                <a class="text-sm font-medium text-gray-700 hover:text-primary" href="/products">Ürünler</a>
                <a class="text-sm font-medium text-gray-700 hover:text-primary" href="/appointments">Veteriner</a>
                <a class="text-sm font-medium text-gray-700 hover:text-primary" href="/adoption">Sahiplendirme</a>
                <a class="text-sm font-medium text-gray-700 hover:text-primary" href="/lost-pets">Kayıp Pet</a>
                <a class="text-sm font-medium text-gray-700 hover:text-primary" href="/breeding">Çiftleştirme</a>
                <a class="text-sm font-medium text-gray-700 hover:text-primary" href="/ai/chatbot">AI Asistan</a>
            </nav>
            <div class="flex items-center gap-4">
                <?php if ($user): ?>
                    <!-- User Dropdown Menu -->
                    <div class="relative group hidden sm:block">
                        <button class="flex items-center gap-2 rounded-lg bg-primary/10 px-4 py-2 text-sm font-bold text-primary transition-colors hover:bg-primary/20">
                            <span>Hoşgeldin, <?= htmlspecialchars($user->name ?? '') ?></span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute right-0 mt-1 w-56 bg-white rounded-lg shadow-xl py-2 hidden group-hover:block z-50 border border-gray-200">
                            <?php if ($user->role === 'vendor'): ?>
                                <a href="/vendor" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                    </svg>
                                    Vendor Panelim
                                </a>
                            <?php elseif ($user->role === 'admin'): ?>
                                <a href="/admin" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    Admin Panelim
                                </a>
                            <?php elseif ($user->role === 'vet'): ?>
                                <a href="/vet" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    Veteriner Panelim
                                </a>
                            <?php else: ?>
                                <a href="/profile" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Profilim
                                </a>
                            <?php endif; ?>
                            <a href="/orders" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                </svg>
                                Siparişlerim
                            </a>
                            <a href="/favorites" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                Favorilerim
                            </a>
                            <div class="border-t border-gray-200 my-2"></div>
                            <a href="/auth/logout" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 font-medium">
                                <svg class="w-4 h-4 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Çıkış Yap
                            </a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="/auth/login" class="hidden rounded-lg bg-primary/10 px-4 py-2 text-sm font-bold text-primary transition-colors hover:bg-primary/20 sm:block">
                        Giriş Yap
                    </a>
                <?php endif; ?>
                <a href="/cart" class="relative flex h-10 w-10 items-center justify-center rounded-lg bg-gray-200/50 text-gray-700 transition-colors hover:bg-gray-300/50">
                    <svg fill="currentColor" height="20" viewBox="0 0 24 24" width="20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7 4V2C7 1.45 7.45 1 8 1H16C16.55 1 17 1.45 17 2V4H20C20.55 4 21 4.45 21 5S20.55 6 20 6H19V19C19 20.1 18.1 21 17 21H7C5.9 21 5 20.1 5 19V6H4C3.45 6 3 5.55 3 5S3.45 4 4 4H7ZM9 3V4H15V3H9ZM7 6V19H17V6H7Z"/>
                        <circle cx="9" cy="22" r="1"/>
                        <circle cx="15" cy="22" r="1"/>
                    </svg>
                    <span id="cart-count" class="absolute -top-2 -right-2 h-5 w-5 bg-primary text-white text-xs rounded-full flex items-center justify-center font-bold">0</span>
                </a>
                <button class="flex h-10 w-10 items-center justify-center rounded-lg bg-gray-200/50 text-gray-700 transition-colors hover:bg-gray-300/50">
                    <svg fill="currentColor" height="20" viewBox="0 0 256 256" width="20" xmlns="http://www.w3.org/2000/svg">
                        <path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"></path>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="min-h-screen">
        <!-- Flash Messages -->
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4">
                <?php foreach ($_SESSION['flash'] as $type => $message): ?>
                    <div class="alert alert-<?= $type === 'error' ? 'error' : ($type === 'warning' ? 'warning' : ($type === 'info' ? 'info' : 'success')) ?>">
                        <?= \Core\View::e($message) ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>
        <?php 
        if (isset($content)) {
            echo $content;
        }
        ?>
    </main>

    <!-- Bottom Navigation (Mobile) -->
    <?php if ($user && $user->role === 'customer'): ?>
    <nav class="fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-200 shadow-lg md:hidden">
        <div class="flex justify-around items-center h-16">
            <a href="/products" class="flex flex-col items-center justify-center flex-1 h-full transition-colors hover:bg-gray-50 <?= (strpos($_SERVER['REQUEST_URI'] ?? '', '/products') === 0) ? 'text-blue-600' : 'text-gray-600' ?>">
                <i class="fas fa-store text-xl mb-1"></i>
                <span class="text-xs font-medium">Satış</span>
            </a>
            <a href="/appointments" class="flex flex-col items-center justify-center flex-1 h-full transition-colors hover:bg-gray-50 <?= (strpos($_SERVER['REQUEST_URI'] ?? '', '/appointments') === 0) ? 'text-green-600' : 'text-gray-600' ?>">
                <i class="fas fa-stethoscope text-xl mb-1"></i>
                <span class="text-xs font-medium">Veteriner</span>
            </a>
            <a href="/ai" class="flex flex-col items-center justify-center flex-1 h-full transition-colors hover:bg-gray-50 <?= (strpos($_SERVER['REQUEST_URI'] ?? '', '/ai') === 0) ? 'text-purple-600' : 'text-gray-600' ?>">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center mb-1 shadow-lg">
                    <span class="text-white text-sm font-bold">A1</span>
                </div>
                <span class="text-xs font-medium">Asistan</span>
            </a>
            <a href="/adoption" class="flex flex-col items-center justify-center flex-1 h-full transition-colors hover:bg-gray-50 <?= (strpos($_SERVER['REQUEST_URI'] ?? '', '/adoption') === 0) ? 'text-green-600' : 'text-gray-600' ?>">
                <i class="fas fa-heart-circle-check text-xl mb-1"></i>
                <span class="text-xs font-medium">Sahiplendirme</span>
            </a>
            <a href="/lost-pets" class="flex flex-col items-center justify-center flex-1 h-full transition-colors hover:bg-gray-50 <?= (strpos($_SERVER['REQUEST_URI'] ?? '', '/lost') === 0) ? 'text-orange-600' : 'text-gray-600' ?>">
                <i class="fas fa-search text-xl mb-1"></i>
                <span class="text-xs font-medium">Kayıp</span>
            </a>
            <a href="/breeding" class="flex flex-col items-center justify-center flex-1 h-full transition-colors hover:bg-gray-50 <?= (strpos($_SERVER['REQUEST_URI'] ?? '', '/breeding') === 0) ? 'text-red-600' : 'text-gray-600' ?>">
                <i class="fas fa-heart text-xl mb-1"></i>
                <span class="text-xs font-medium">Çiftleştirme</span>
            </a>
        </div>
    </nav>
    <!-- Spacer for fixed bottom nav on mobile -->
    <div class="h-16 md:hidden"></div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="bg-gray-50 md:mt-0">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="flex flex-wrap justify-center gap-x-8 gap-y-4">
                <a class="text-sm text-gray-600 hover:text-primary" href="/contact">İletişim</a>
                <a class="text-sm text-gray-600 hover:text-primary" href="/help">SSS</a>
                <a class="text-sm text-gray-600 hover:text-primary" href="/privacy">Gizlilik Politikası</a>
                <a class="text-sm text-gray-600 hover:text-primary" href="/terms">Kullanım Şartları</a>
            </div>
            <div class="mt-8 flex justify-center space-x-6">
                <a class="text-gray-400 hover:text-primary" href="#">
                    <span class="sr-only">Facebook</span>
                    <svg aria-hidden="true" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path clip-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" fill-rule="evenodd"></path>
                    </svg>
                </a>
                <a class="text-gray-400 hover:text-primary" href="#">
                    <span class="sr-only">Instagram</span>
                    <svg aria-hidden="true" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path clip-rule="evenodd" d="M12 2C6.477 2 2 6.477 2 12s4.477 10 10 10 10-4.477 10-10S17.523 2 12 2zm3.36 4.968c.28.01.517.022.753.034.482.023.83.054 1.107.115.35.08.62.204.857.44.237.237.36.508.44.858.06.276.092.624.114 1.106.012.237.024.473.034.753.01.272.016.36.016.966 0 .605-.005.694-.016.966-.01.28-.022.517-.034.753-.023.482-.054.83-.114 1.106a2.09 2.09 0 01-.44.858 2.09 2.09 0 01-.857.44c-.277.06-.625.092-1.107.114-.236.012-.473.024-.753.034-.272.01-.36.016-.966.016-.605 0-.694-.005-.966-.016-.28-.01-.517-.022-.753-.034a3.91 3.91 0 01-1.107-.114 2.09 2.09 0 01-.857-.44 2.09 2.09 0 01-.44-.858 3.91 3.91 0 01-.114-1.106c-.012-.236-.024-.473-.034-.753-.01-.272-.016-.36-.016-.966s.005-.694.016-.966c.01-.28.022-.517.034-.753.023-.482.054-.83.114-1.106.08-.35.203-.62.44-.858.237-.237.508-.36.857-.44.276-.06.624-.092 1.107-.114.237-.012.473-.024.753-.034.272-.01.36-.016.966-.016.605 0 .694.005.966.016zM12 7.25a4.75 4.75 0 100 9.5 4.75 4.75 0 000-9.5zm0 7.5a2.75 2.75 0 110-5.5 2.75 2.75 0 010 5.5zm4.838-8.438a1.125 1.125 0 10-2.25 0 1.125 1.125 0 002.25 0z" fill-rule="evenodd"></path>
                    </svg>
                </a>
                <a class="text-gray-400 hover:text-primary" href="#">
                    <span class="sr-only">Twitter</span>
                    <svg aria-hidden="true" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.71v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"></path>
                    </svg>
                </a>
            </div>
            <p class="mt-8 text-center text-sm text-gray-400">© <?= date('Y') ?> PetShop. Tüm hakları saklıdır.</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>

        // User menu toggle
        function toggleUserMenu() {
            const menu = document.getElementById('user-menu');
            menu.classList.toggle('hidden');
        }

        // Features dropdown toggle
        function toggleFeaturesDropdown() {
            const dropdown = document.getElementById('features-dropdown');
            const isVisible = dropdown.style.display !== 'none';
            
            if (isVisible) {
                // Hide dropdown
                dropdown.style.display = 'none';
                dropdown.style.opacity = '0';
                dropdown.style.visibility = 'hidden';
                dropdown.style.transform = 'translateY(-10px)';
                dropdown.classList.remove('show');
            } else {
                // Show dropdown
                dropdown.style.display = 'block';
                dropdown.style.opacity = '1';
                dropdown.style.visibility = 'visible';
                dropdown.style.transform = 'translateY(0)';
                dropdown.classList.add('show');
            }
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            const userMenu = document.getElementById('user-menu');
            const userButton = event.target.closest('[onclick="toggleUserMenu()"]');
            const featuresDropdown = document.getElementById('features-dropdown');
            const featuresButton = event.target.closest('[onclick="toggleFeaturesDropdown()"]');
            
            // Close user menu
            if (userMenu && !userMenu.contains(event.target) && !userButton) {
                userMenu.classList.add('hidden');
            }
            
            // Close features dropdown
            if (featuresDropdown && !featuresDropdown.contains(event.target) && !featuresButton) {
                featuresDropdown.style.display = 'none';
                featuresDropdown.style.opacity = '0';
                featuresDropdown.style.visibility = 'hidden';
                featuresDropdown.style.transform = 'translateY(-10px)';
                featuresDropdown.classList.remove('show');
            }
            
            // Close mobile menu
            if (mobileMenu && !mobileMenu.contains(event.target) && !mobileButton) {
                mobileMenu.classList.remove('show');
                const icon = document.querySelector('#mobile-menu-button i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }
        });

        // Update cart count
        function updateCartCount() {
            fetch('/cart/count')
                .then(response => response.json())
                .then(data => {
                    const cartCount = document.getElementById('cart-count');
                    if (cartCount) {
                        cartCount.textContent = data.count || 0;
                        
                        // Add animation when count changes
                        if (data.count > 0) {
                            cartCount.classList.add('animate-pulse');
                            setTimeout(() => {
                                cartCount.classList.remove('animate-pulse');
                            }, 1000);
                        }
                    }
                })
                .catch(error => console.error('Error:', error));
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Form loading states
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"], input[type="submit"]');
                if (submitBtn) {
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Yükleniyor...';
                    submitBtn.disabled = true;
                    
                    // Re-enable after 5 seconds as fallback
                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }, 5000);
                }
            });
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.addEventListener('DOMContentLoaded', function() {
            // Update cart count on page load
            updateCartCount();
            
            // Observe cards and sections for animations
            document.querySelectorAll('.card, section').forEach(el => {
                observer.observe(el);
            });
        });

        // Add to cart function (global)
        window.addToCart = function(productId, quantity = 1) {
            const addButton = event.target;
            const originalText = addButton.innerHTML;
            addButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Ekleniyor...';
            addButton.disabled = true;
            
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    addButton.innerHTML = '<i class="fas fa-check mr-1"></i>Eklendi!';
                    addButton.classList.add('bg-green-600', 'hover:bg-green-700');
                    updateCartCount();
                    
                    // Reset button after 2 seconds
                    setTimeout(() => {
                        addButton.innerHTML = originalText;
                        addButton.disabled = false;
                        addButton.classList.remove('bg-green-600', 'hover:bg-green-700');
                    }, 2000);
                } else {
                    addButton.innerHTML = '<i class="fas fa-times mr-1"></i>Hata!';
                    addButton.classList.add('bg-red-600', 'hover:bg-red-700');
                    
                    setTimeout(() => {
                        addButton.innerHTML = originalText;
                        addButton.disabled = false;
                        addButton.classList.remove('bg-red-600', 'hover:bg-red-700');
                    }, 2000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                addButton.innerHTML = '<i class="fas fa-times mr-1"></i>Hata!';
                addButton.classList.add('bg-red-600', 'hover:bg-red-700');
                
                setTimeout(() => {
                    addButton.innerHTML = originalText;
                    addButton.disabled = false;
                    addButton.classList.remove('bg-red-600', 'hover:bg-red-700');
                }, 2000);
            });
        };
    </script>
    
    <!-- Dropdown Menu Script -->
    <script>
        // Click-based dropdown for better UX
        document.addEventListener('DOMContentLoaded', function() {
            const dropdownButton = document.querySelector('.relative.group button');
            const dropdownMenu = document.querySelector('.relative.group > div:last-child');
            
            if (dropdownButton && dropdownMenu) {
                // Toggle dropdown on click
                dropdownButton.addEventListener('click', function(e) {
                    e.stopPropagation();
                    dropdownMenu.classList.toggle('hidden');
                });
                
                // Close dropdown when clicking outside
                document.addEventListener('click', function(e) {
                    if (!dropdownButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                        dropdownMenu.classList.add('hidden');
                    }
                });
                
                // Prevent dropdown from closing when clicking inside
                dropdownMenu.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        });
    </script>
</body>
</html>