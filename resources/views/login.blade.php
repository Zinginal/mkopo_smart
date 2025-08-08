<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="pageTitle">Mkopaji Smart - Ingia</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        .banner {
            background-image: url('loan_banner.jpg');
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

    <!-- Login Section -->
    <section class="py-12 px-4 md:px-8 bg-gray-100 flex items-center justify-center min-h-[calc(100vh-160px)]">
        <div class="w-full max-w-md mx-auto bg-white p-6 md:p-8 rounded-xl shadow-lg">
            <h2 id="loginTitle" class="text-2xl md:text-3xl lg:text-4xl font-bold text-center mb-6 text-green-600">Ingia</h2>
            <form id="loginForm" class="space-y-5">
                <div>
                    <label for="usernameOrEmail" id="usernameOrEmailLabel" class="block text-sm font-medium text-gray-700">Jina la Mtumiaji au Barua Pepe</label>
                    <input type="text" id="usernameOrEmail" name="usernameOrEmail" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 text-sm md:text-base">
                </div>
                <div>
                    <label for="password" id="passwordLabel" class="block text-sm font-medium text-gray-700">Neno la Siri</label>
                    <input type="password" id="password" name="password" required class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-green-500 focus:border-green-500 text-sm md:text-base">
                </div>
                <div class="flex items-center justify-between">
                    <a href="#" id="forgotPassword" class="text-sm text-green-600 hover:text-green-700">Umesahau Neno la Siri?</a>
                </div>
                <button type="submit" id="loginButton" class="w-full bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg font-semibold transition text-sm md:text-base">Ingia</button>
            </form>
            <p class="mt-4 text-center text-sm text-gray-600">
                <span id="registerPrompt">Huna akaunti?</span> <a href="{{ route('register') }}" id="registerLink" class="text-green-600 hover:text-green-700">Jisajili Sasa</a>
            </p>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white text-center py-8">
        <div class="max-w-7xl mx-auto">
            <p id="footerContact" class="mb-2 text-sm md:text-base">Wasiliana nasi: +255 7XX XXX XXX | Email: info@mkopajismart.co.tz</p>
            <p id="footerCopyright" class="text-sm md:text-base">© 2025 Mkopaji Smart. Haki zote zimehifadhiwa.</p>
        </div>
    </footer>

    <script>
        const translations = {
            sw: {
                pageTitle: "Mkopaji Smart - Ingia",
                brandName: "Mkopaji Smart",
                navHome: "Nyumbani",
                navAbout: "Kuhusu Sisi",
                navLogin: "Ingia",
                navRegister: "Jisajili",
                loginTitle: "Ingia",
                usernameOrEmailLabel: "Jina la Mtumiaji au Barua Pepe",
                passwordLabel: "Neno la Siri",
                forgotPassword: "Umesahau Neno la Siri?",
                loginButton: "Ingia",
                registerPrompt: "Huna akaunti?",
                registerLink: "Jisajili Sasa",
                footerContact: "Wasiliana nasi: +255 7XX XXX XXX | Email: info@mkopajismart.co.tz",
                footerCopyright: "© 2025 Mkopaji Smart. Haki zote zimehifadhiwa.",
                langButton: "English"
            },
            en: {
                pageTitle: "Mkopaji Smart - Login",
                brandName: "Mkopaji Smart",
                navHome: "Home",
                navAbout: "About Us",
                navLogin: "Login",
                navRegister: "Register",
                loginTitle: "Login",
                usernameOrEmailLabel: "Username or Email",
                passwordLabel: "Password",
                forgotPassword: "Forgot Password?",
                loginButton: "Login",
                registerPrompt: "Don't have an account?",
                registerLink: "Register Now",
                footerContact: "Contact us: +255 7XX XXX XXX | Email: info@mkopajismart.co.tz",
                footerCopyright: "© 2025 Mkopaji Smart. All rights reserved.",
                langButton: "Kiswahili"
            }
        };

        const langToggle = document.getElementById('langToggle');
        const hamburgerBtn = document.getElementById('hamburgerBtn');
        const navMenu = document.getElementById('navMenu');
        let currentLang = 'sw';

        function updateContent(lang) {
            document.getElementById('pageTitle').textContent = translations[lang].pageTitle;
            document.title = translations[lang].pageTitle;
            document.getElementById('brandName').textContent = translations[lang].brandName;
            document.getElementById('navHome').textContent = translations[lang].navHome;
            document.getElementById('navAbout').textContent = translations[lang].navAbout;
            document.getElementById('navLogin').textContent = translations[lang].navLogin;
            document.getElementById('navRegister').textContent = translations[lang].navRegister;
            document.getElementById('loginTitle').textContent = translations[lang].loginTitle;
            document.getElementById('usernameOrEmailLabel').textContent = translations[lang].usernameOrEmailLabel;
            document.getElementById('passwordLabel').textContent = translations[lang].passwordLabel;
            document.getElementById('forgotPassword').textContent = translations[lang].forgotPassword;
            document.getElementById('loginButton').textContent = translations[lang].loginButton;
            document.getElementById('registerPrompt').textContent = translations[lang].registerPrompt;
            document.getElementById('registerLink').textContent = translations[lang].registerLink;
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

        // Initialize with Swahili
        updateContent('sw');

        // Basic form submission handling (client-side example)
        document.getElementById('loginForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const usernameOrEmail = document.getElementById('usernameOrEmail').value;
            const password = document.getElementById('password').value;
            // Basic validation
            if (usernameOrEmail && password) {
                alert(currentLang === 'sw' ? 'Ingia imefaulu! (Hii ni onyesho tu)' : 'Login successful! (This is a demo only)');
                // Add actual login logic here (e.g., API call to backend)
            } else {
                alert(currentLang === 'sw' ? 'Tafadhali jaza maelezo yote.' : 'Please fill in all fields.');
            }
        });
    </script>
</body>
</html>
