<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="pageTitle">Mkopaji Smart - Kopesha Leo, Rejesha Kesho</title>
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
                <a href="{{ route('about') }}" id="navAbout" class="hover:text-green-400 transition text-base md:text-lg">Kuhusu Sisi</a>
                <a href="{{ route('login') }}" id="navLogin" class="hover:text-green-400 transition text-base md:text-lg">Ingia</a>
                <a href="{{ route('register') }}" id="navRegister" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition text-base md:text-lg">Jisajili</a>
                <button id="langToggle" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded-lg transition text-base">English</button>
            </nav>
        </div>
    </header>

    <!-- Banner / Hero Section -->
    <section class="banner h-80 md:h-96 flex flex-col justify-center items-center text-white text-center px-4 bg-gradient-to-b from-gray-800/50 to-transparent">
        <h1 id="heroTitle" class="text-3xl md:text-5xl font-extrabold mb-4 drop-shadow-lg">Omba Mkopo kwa Haraka</h1>
        <p id="heroText" class="text-lg md:text-xl mb-6 max-w-2xl drop-shadow-md">Rejesha kwa riba ya 20% tu! Rahisi, Salama na Haraka.</p>
        <a href="{{ route('register') }}" id="heroButton" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg text-lg font-semibold transition shadow-md">Jisajili Sasa</a>
    </section>

    <!-- Services -->
    <section class="py-12 px-4 md:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <h2 id="servicesTitle" class="text-3xl md:text-4xl font-bold text-center mb-10">Huduma Zetu</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-gray-100 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <h3 id="service1Title" class="text-xl md:text-2xl font-semibold mb-3 text-green-600">Mikopo ya Haraka</h3>
                    <p id="service1Text" class="text-gray-600">Omba mkopo wa siku, wiki au mwezi bila usumbufu.</p>
                </div>
                <div class="bg-gray-100 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <h3 id="service2Title" class="text-xl md:text-2xl font-semibold mb-3 text-green-600">Rejesho Rahisi</h3>
                    <p id="service2Text" class="text-gray-600">Lipa kwa wakati kwa riba ya 20% tu kwa kila marejesho.</p>
                </div>
                <div class="bg-gray-100 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <h3 id="service3Title" class="text-xl md:text-2xl font-semibold mb-3 text-green-600">Akaunti Yako</h3>
                    <p id="service3Text" class="text-gray-600">Angalia historia ya mikopo yako, marejesho na salio.</p>
                </div>
                <div class="bg-gray-100 p-6 rounded-xl shadow-lg hover:shadow-xl transition transform hover:-translate-y-1">
                    <h3 id="service4Title" class="text-xl md:text-2xl font-semibold mb-3 text-green-600">Usalama</h3>
                    <p id="service4Text" class="text-gray-600">Taarifa zako zinalindwa kwa kiwango cha juu.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-12 px-4 md:px-8 bg-gray-100">
        <div class="max-w-7xl mx-auto">
            <h2 id="testimonialsTitle" class="text-3xl md:text-4xl font-bold text-center mb-10">Wanasema Nini?</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <p id="testimonial1" class="text-gray-600 italic"><em>"Nilipata mkopo ndani ya dakika chache, riba iko sawa kabisa!"</em><br>– Neema, Mwanza</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow-lg">
                    <p id="testimonial2" class="text-gray-600 italic"><em>"Nimekopa zaidi ya mara tatu, kila kitu kiko wazi na salama."</em><br>– John, Arusha</p>
                </div>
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
                pageTitle: "Mkopaji Smart - Kopesha Leo, Rejesha Kesho",
                brandName: "Mkopaji Smart",
                navHome: "Nyumbani",
                navAbout: "Kuhusu Sisi",
                navLogin: "Ingia",
                navRegister: "Jisajili",
                heroTitle: "Omba Mkopo kwa Haraka",
                heroText: "Rejesha kwa riba ya 20% tu! Rahisi, Salama na Haraka.",
                heroButton: "Jisajili Sasa",
                servicesTitle: "Huduma Zetu",
                service1Title: "Mikopo ya Haraka",
                service1Text: "Omba mkopo wa siku, wiki au mwezi bila usumbufu.",
                service2Title: "Rejesho Rahisi",
                service2Text: "Lipa kwa wakati kwa riba ya 20% tu kwa kila marejesho.",
                service3Title: "Akaunti Yako",
                service3Text: "Angalia historia ya mikopo yako, marejesho na salio.",
                service4Title: "Usalama",
                service4Text: "Taarifa zako zinalindwa kwa kiwango cha juu.",
                testimonialsTitle: "Wanasema Nini?",
                testimonial1: '"Nilipata mkopo ndani ya dakika chache, riba iko sawa kabisa!" – Neema, Mwanza',
                testimonial2: '"Nimekopa zaidi ya mara tatu, kila kitu kiko wazi na salama." – John, Arusha',
                footerContact: "Wasiliana nasi: +255 7XX XXX XXX | Email: info@mkopajismart.co.tz",
                footerCopyright: "© 2025 Mkopaji Smart. Haki zote zimehifadhiwa.",
                langButton: "English"
            },
            en: {
                pageTitle: "Mkopaji Smart - Lend Today, Repay Tomorrow",
                brandName: "Mkopaji Smart",
                navHome: "Home",
                navAbout: "About Us",
                navLogin: "Login",
                navRegister: "Register",
                heroTitle: "Apply for a Loan Quickly",
                heroText: "Repay with only 20% interest! Easy, Safe, and Fast.",
                heroButton: "Register Now",
                servicesTitle: "Our Services",
                service1Title: "Quick Loans",
                service1Text: "Apply for a daily, weekly, or monthly loan without hassle.",
                service2Title: "Easy Repayment",
                service2Text: "Pay on time with only 20% interest per repayment.",
                service3Title: "Your Account",
                service3Text: "View your loan history, repayments, and balance.",
                service4Title: "Security",
                service4Text: "Your information is protected at the highest level.",
                testimonialsTitle: "What They Say",
                testimonial1: '"I got a loan in minutes, the interest is very reasonable!" – Neema, Mwanza',
                testimonial2: '"I’ve borrowed more than three times, everything is clear and safe." – John, Arusha',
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
            document.getElementById('heroTitle').textContent = translations[lang].heroTitle;
            document.getElementById('heroText').textContent = translations[lang].heroText;
            document.getElementById('heroButton').textContent = translations[lang].heroButton;
            document.getElementById('servicesTitle').textContent = translations[lang].servicesTitle;
            document.getElementById('service1Title').textContent = translations[lang].service1Title;
            document.getElementById('service1Text').textContent = translations[lang].service1Text;
            document.getElementById('service2Title').textContent = translations[lang].service2Title;
            document.getElementById('service2Text').textContent = translations[lang].service2Text;
            document.getElementById('service3Title').textContent = translations[lang].service3Title;
            document.getElementById('service3Text').textContent = translations[lang].service3Text;
            document.getElementById('service4Title').textContent = translations[lang].service4Title;
            document.getElementById('service4Text').textContent = translations[lang].service4Text;
            document.getElementById('testimonialsTitle').textContent = translations[lang].testimonialsTitle;
            document.getElementById('testimonial1').innerHTML = translations[lang].testimonial1;
            document.getElementById('testimonial2').innerHTML = translations[lang].testimonial2;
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
    </script>
</body>
</html>
