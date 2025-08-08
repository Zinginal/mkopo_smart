<?php
// Note: Session is already handled by Laravel middleware
?>
<!DOCTYPE html>
<html lang="{{ config('app.locale', 'sw') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="pageTitle">Mkopaji Smart - Jisajili</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        .banner {
            background-image: url('{{ asset('images/loan_banner.jpg') }}');
            background-size: cover;
            background-position: center;
        }
        .hamburger-menu {
            display: none;
        }
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            .nav-links.active {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 64px;
                left: 0;
                right: 0;
                background-color: #1f2937;
                padding: 1rem;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }
            .hamburger-menu {
                display: block;
            }
        }
    </style>
</head>
<body class="font-sans bg-gray-50 text-gray-800">
    <!-- Header -->
    <header class="bg-gray-800 text-white py-4 px-4 md:px-8 sticky top-0 z-50 shadow-lg">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div class="text-2xl md:text-3xl font-bold" id="brandName">Mkopaji Smart</div>
            <button class="hamburger-menu md:hidden text-2xl" aria-label="Toggle menu" id="hamburgerBtn">
                <i class="fas fa-bars"></i>
            </button>
            <nav class="nav-links flex items-center space-x-4 md:space-x-6" id="navMenu">
                <a href="{{ route('welcome') }}" id="navHome" class="hover:text-green-400 transition text-base md:text-lg">Nyumbani</a>
                <a href="" id="navAbout" class="hover:text-green-400 transition text-base md:text-lg">Kuhusu Sisi</a>
                <a href="" id="navLogin" class="hover:text-green-400 transition text-base md:text-lg">Ingia</a>
                <a href="" id="navRegister" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition text-base md:text-lg">Jisajili</a>
                <button id="langToggle" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded-lg transition text-base">English</button>
            </nav>
        </div>
    </header>

    <!-- Register Section -->
    <section class="py-12 px-4 md:px-8 bg-white">
        <div class="max-w-md mx-auto">
            <h2 id="registerTitle" class="text-3xl md:text-4xl font-bold text-center mb-10">Jisajili</h2>
            <div class="bg-gray-100 p-6 rounded-xl shadow-lg">
                <form method="POST" action="">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label id="nameLabel" for="name" class="block text-sm font-medium text-gray-700">Jina Kamili</label>
                            <input type="text" id="name" name="name" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500" value="{{ old('name') }}" required>
                            @error('name')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label id="emailLabel" for="email" class="block text-sm font-medium text-gray-700">Barua Pepe</label>
                            <input type="email" id="email" name="email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500" value="{{ old('email') }}" required>
                            @error('email')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label id="phoneLabel" for="phone" class="block text-sm font-medium text-gray-700">Namba ya Simu</label>
                            <input type="tel" id="phone" name="phone" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500" value="{{ old('phone') }}" required>
                            @error('phone')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label id="passwordLabel" for="password" class="block text-sm font-medium text-gray-700">Nenosiri</label>
                            <input type="password" id="password" name="password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500" required>
                            @error('password')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label id="confirmPasswordLabel" for="password_confirmation" class="block text-sm font-medium text-gray-700">Hakiki Nenosiri</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-green-500 focus:border-green-500" required>
                        </div>
                        <button id="registerButton" type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg text-lg font-semibold transition shadow-md">Jisajili Sasa</button>
                    </div>
                </form>
                <p id="loginPrompt" class="mt-4 text-center text-gray-600">Tayari una akaunti? <a href="{{ route('login') }}" class="text-green-500 hover:text-green-600">Ingia hapa</a></p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-8">
        <div class="max-w-7xl mx-auto">
            <p id="footerContact" class="mb-2">Wasiliana nasi: +255 7XX XXX XXX | Email: info@mkopajismart.co.tz</p>
            <p id="footerCopyright">© 2025 Mkopaji Smart. Haki zote zimehifadhiwa.</p>
        </div>
    </footer>

    <script>
        const translations = {
            sw: {
                pageTitle: "Mkopaji Smart - Jisajili",
                brandName: "Mkopaji Smart",
                navHome: "Nyumbani",
                navAbout: "Kuhusu Sisi",
                navLogin: "Ingia",
                navRegister: "Jisajili",
                registerTitle: "Jisajili",
                nameLabel: "Jina Kamili",
                emailLabel: "Barua Pepe",
                phoneLabel: "Namba ya Simu",
                passwordLabel: "Nenosiri",
                confirmPasswordLabel: "Hakiki Nenosiri",
                registerButton: "Jisajili Sasa",
                loginPrompt: "Tayari una akaunti? Ingia hapa",
                footerContact: "Wasiliana nasi: +255 7XX XXX XXX | Email: info@mkopajismart.co.tz",
                footerCopyright: "© 2025 Mkopaji Smart. Haki zote zimehifadhiwa.",
                langButton: "English"
            },
            en: {
                pageTitle: "Mkopaji Smart - Register",
                brandName: "Mkopaji Smart",
                navHome: "Home",
                navAbout: "About Us",
                navLogin: "Login",
                navRegister: "Register",
                registerTitle: "Register",
                nameLabel: "Full Name",
                emailLabel: "Email",
                phoneLabel: "Phone Number",
                passwordLabel: "Password",
                confirmPasswordLabel: "Confirm Password",
                registerButton: "Register Now",
                loginPrompt: "Already have an account? Login here",
                footerContact: "Contact us: +255 7XX XXX XXX | Email: info@mkopajismart.co.tz",
                footerCopyright: "© 2025 Mkopaji Smart. All rights reserved.",
                langButton: "Kiswahili"
            }
        };

        const langToggle = document.getElementById('langToggle');
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const navMenu = document.getElementById('navMenu');
        let currentLang = '{{ config('app.locale', 'sw') }}';

        function updateContent(lang) {
            document.getElementById('pageTitle').textContent = translations[lang].pageTitle;
            document.title = translations[lang].pageTitle;
            document.getElementById('brandName').textContent = translations[lang].brandName;
            document.getElementById('navHome').textContent = translations[lang].navHome;
            document.getElementById('navAbout').textContent = translations[lang].navAbout;
            document.getElementById('navLogin').textContent = translations[lang].navLogin;
            document.getElementById('navRegister').textContent = translations[lang].navRegister;
            document.getElementById('registerTitle').textContent = translations[lang].registerTitle;
            document.getElementById('nameLabel').textContent = translations[lang].nameLabel;
            document.getElementById('emailLabel').textContent = translations[lang].emailLabel;
            document.getElementById('phoneLabel').textContent = translations[lang].phoneLabel;
            document.getElementById('passwordLabel').textContent = translations[lang].passwordLabel;
            document.getElementById('confirmPasswordLabel').textContent = translations[lang].confirmPasswordLabel;
            document.getElementById('registerButton').textContent = translations[lang].registerButton;
            document.getElementById('loginPrompt').innerHTML = translations[lang].loginPrompt;
            document.getElementById('footerContact').textContent = translations[lang].footerContact;
            document.getElementById('footerCopyright').textContent = translations[lang].footerCopyright;
            document.getElementById('langToggle').textContent = translations[lang].langButton;
            document.documentElement.lang = lang;
        }

        langToggle.addEventListener('click', () => {
            currentLang = currentLang === 'sw' ? 'en' : 'sw';
            updateContent(currentLang);
        });

        hamburgerBtn.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            hamburgerBtn.innerHTML = navMenu.classList.contains('active') ? '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        });

        // Initialize with current language
        updateContent(currentLang);
    </script>
</body>
</html>
```
