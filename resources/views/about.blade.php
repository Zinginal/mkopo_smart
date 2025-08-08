<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title id="pageTitle">Mkopaji Smart - Kuhusu Sisi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        .banner {
            background-image: url('{{ asset('images/about_banner.jpg') }}');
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
                <a href="{{ route('login') }}" id="navLogin" class="hover:text-green-400 transition text-base md:text-lg">Ingia</a>
                <a href="{{ route('register') }}" id="navRegister" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition text-base md:text-lg">Jisajili</a>
                <button id="langToggle" class="bg-gray-600 hover:bg-gray-700 text-white px-3 py-1 rounded-lg transition text-base">English</button>
            </nav>
        </div>
    </header>

    <!-- Banner / Hero Section -->
    <section class="banner h-80 md:h-96 flex flex-col justify-center items-center text-white text-center px-4 bg-gradient-to-b from-gray-800/50 to-transparent">
        <h1 id="heroTitle" class="text-3xl md:text-5xl font-extrabold mb-4 drop-shadow-lg">Kuhusu Mkopaji Smart</h1>
        <p id="heroText" class="text-lg md:text-xl mb-6 max-w-2xl drop-shadow-md">Jifunze kuhusu huduma zetu, jinsi tunavyofanya kazi, na jinsi ya kuwa mkopaji wa busara.</p>
        <a href="{{ route('register') }}" id="heroButton" class="bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg text-lg font-semibold transition shadow-md">Jisajili Sasa</a>
    </section>

    <!-- About Us Content -->
    <section class="py-12 px-4 md:px-8 bg-white">
        <div class="max-w-7xl mx-auto">
            <!-- General Overview -->
            <div class="mb-12">
                <h2 id="overviewTitle" class="text-3xl md:text-4xl font-bold text-center mb-6">Mkopaji Smart ni Nani?</h2>
                <p id="overviewText" class="text-gray-600 text-lg text-center max-w-3xl mx-auto">
                    Mkopaji Smart ni jukwaa linalowasaidia wateja kukopa kwa busara na kufikia malengo yao ya kifedha bila kuanguka kwenye madeni. Kwa zaidi ya miaka 5, tumetoa huduma za mikopo salama, rahisi, na za haraka, zilizoboreshwa kwa teknolojia ya kisasa. Lengo letu ni kuwawezesha wateja wetu kuwa wakopaji wajanja wanaofanya maamuzi ya kifedha kwa ujasiri.
                </p>
            </div>

            <!-- Borrowing and Repayment Process -->
            <div class="mb-12">
                <h2 id="processTitle" class="text-3xl md:text-4xl font-bold text-center mb-6">Namna ya Kukopa na Kurejesha</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-gray-100 p-6 rounded-xl shadow-lg">
                        <h3 id="borrowingTitle" class="text-xl md:text-2xl font-semibold mb-3 text-green-600">Kukopa</h3>
                        <p id="borrowingText" class="text-gray-600">
                            1. Jisajili kwenye tovuti yetu au programu ya simu.<br>
                            2. Jaza maelezo yako ya kibinafsi na uchague kiasi cha mkopo.<br>
                            3. Tuma ombi lako, na utapokea idhini ndani ya dakika chache.<br>
                            4. Pesa zitaingia kwenye akaunti yako ya benki au pochi ya simu mara moja.
                        </p>
                    </div>
                    <div class="bg-gray-100 p-6 rounded-xl shadow-lg">
                        <h3 id="repaymentTitle" class="text-xl md:text-2xl font-semibold mb-3 text-green-600">Kurejesha</h3>
                        <p id="repaymentText" class="text-gray-600">
                            1. Angalia salio lako na tarehe ya mwisho ya kulipa kwenye akaunti yako.<br>
                            2. Chagua njia rahisi ya malipo (benki, simu, au ofisini).<br>
                            3. Lipa mkopo wako pamoja na riba ya 20% kwa kila malipo.<br>
                            4. Pata uthibitisho wa malipo na uendelee kukopa tena inapohitajika.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Borrowing Conditions -->
            <div class="mb-12">
                <h2 id="borrowConditionsTitle" class="text-3xl md:text-4xl font-bold text-center mb-6">Masharti ya Kukopa</h2>
                <ul id="borrowConditionsText" class="text-gray-600 text-lg max-w-3xl mx-auto list-disc pl-6">
                    <li>Lazima uwe na umri wa miaka 18 au zaidi.</li>
                    <li>Lazima uwe na kitambulisho cha Taifa au hati nyingine inayokubalika.</li>
                    <li>Ombi lako litakaguliwa kulingana na uwezo wako wa kifedha.</li>
                    <li>Mikopo inapatikana kwa siku 7, 14, au 30 kulingana na mahitaji yako.</li>
                    <li>Hakuna ada za siri; riba ya 20% inahesabiwa kwa uwazi.</li>
                </ul>
            </div>

            <!-- Repayment Conditions -->
            <div class="mb-12">
                <h2 id="repayConditionsTitle" class="text-3xl md:text-4xl font-bold text-center mb-6">Masharti ya Kurejesha</h2>
                <ul id="repayConditionsText" class="text-gray-600 text-lg max-w-3xl mx-auto list-disc pl-6">
                    <li>Malipo yanapaswa kufanyika kabla ya tarehe ya mwisho iliyowekwa.</li>
                    <li>Riba ya 20% inahesabiwa kwa kila mkopo uliyolindwa.</li>
                    <li>Unaweza kulipa mapema bila adhabu yoyote.</li>
                    <li>Malipo yanapaswa kufanywa kupitia njia zilizoidhinishwa (benki, simu, au ofisini).</li>
                    <li>Kukosa kulipa kwa wakati kunaweza kusababisha adhabu ya ziada au kizuizi cha kukopa tena.</li>
                </ul>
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
                pageTitle: "Mkopaji Smart - Kuhusu Sisi",
                brandName: "Mkopaji Smart",
                navHome: "Nyumbani",
                navAbout: "Kuhusu Sisi",
                navLogin: "Ingia",
                navRegister: "Jisajili",
                heroTitle: "Kuhusu Mkopaji Smart",
                heroText: "Jifunze kuhusu huduma zetu, jinsi tunavyofanya kazi, na jinsi ya kuwa mkopaji wa busara.",
                heroButton: "Jisajili Sasa",
                overviewTitle: "Mkopaji Smart ni Nani?",
                overviewText: "Mkopaji Smart ni jukwaa linalowasaidia wateja kukopa kwa busara na kufikia malengo yao ya kifedha bila kuanguka kwenye madeni. Kwa zaidi ya miaka 5, tumetoa huduma za mikopo salama, rahisi, na za haraka, zilizoboreshwa kwa teknolojia ya kisasa. Lengo letu ni kuwawezesha wateja wetu kuwa wakopaji wajanja wanaofanya maamuzi ya kifedha kwa ujasiri.",
                processTitle: "Namna ya Kukopa na Kurejesha",
                borrowingTitle: "Kukopa",
                borrowingText: "1. Jisajili kwenye tovuti yetu au programu ya simu.\n2. Jaza maelezo yako ya kibinafsi na uchague kiasi cha mkopo.\n3. Tuma ombi lako, na utapokea idhini ndani ya dakika chache.\n4. Pesa zitaingia kwenye akaunti yako ya benki au pochi ya simu mara moja.",
                repaymentTitle: "Kurejesha",
                repaymentText: "1. Angalia salio lako na tarehe ya mwisho ya kulipa kwenye akaunti yako.\n2. Chagua njia rahisi ya malipo (benki, simu, au ofisini).\n3. Lipa mkopo wako pamoja na riba ya 20% kwa kila malipo.\n4. Pata uthibitisho wa malipo na uendelee kukopa tena inapohitajika.",
                borrowConditionsTitle: "Masharti ya Kukopa",
                borrowConditionsText: "<li>Lazima uwe na umri wa miaka 18 au zaidi.</li><li>Lazima uwe na kitambulisho cha Taifa au hati nyingine inayokubalika.</li><li>Ombi lako litakaguliwa kulingana na uwezo wako wa kifedha.</li><li>Mikopo inapatikana kwa siku 7, 14, au 30 kulingana na mahitaji yako.</li><li>Hakuna ada za siri; riba ya 20% inahesabiwa kwa uwazi.</li>",
                repayConditionsTitle: "Masharti ya Kurejesha",
                repayConditionsText: "<li>Malipo yanapaswa kufanyika kabla ya tarehe ya mwisho iliyowekwa.</li><li>Riba ya 20% inahesabiwa kwa kila mkopo uliyolindwa.</li><li>Unaweza kulipa mapema bila adhabu yoyote.</li><li>Malipo yanapaswa kufanyika kupitia njia zilizoidhinishwa (benki, simu, au ofisini).</li><li>Kukosa kulipa kwa wakati kunaweza kusababisha adhabu ya ziada au kizuizi cha kukopa tena.</li>",
                footerContact: "Wasiliana nasi: +255 7XX XXX XXX | Email: info@mkopajismart.co.tz",
                footerCopyright: "© 2025 Mkopaji Smart. Haki zote zimehifadhiwa.",
                langButton: "English"
            },
            en: {
                pageTitle: "Mkopaji Smart - About Us",
                brandName: "Mkopaji Smart",
                navHome: "Home",
                navAbout: "About Us",
                navLogin: "Login",
                navRegister: "Register",
                heroTitle: "About Mkopaji Smart",
                heroText: "Learn about our services, how we operate, and how to become a smart borrower.",
                heroButton: "Register Now",
                overviewTitle: "Who is Mkopaji Smart?",
                overviewText: "Mkopaji Smart is a platform that helps clients borrow wisely and achieve their financial goals without falling into debt traps. For over 5 years, we have provided safe, easy, and fast loan services, enhanced by modern technology. Our goal is to empower our clients to be smart borrowers who make confident financial decisions.",
                processTitle: "How to Borrow and Repay",
                borrowingTitle: "Borrowing",
                borrowingText: "1. Register on our website or mobile app.\n2. Fill in your personal details and select the loan amount.\n3. Submit your application and receive approval within minutes.\n4. Funds will be transferred to your bank account or mobile wallet instantly.",
                repaymentTitle: "Repayment",
                repaymentText: "1. Check your balance and repayment due date in your account.\n2. Choose a convenient payment method (bank, mobile, or in-office).\n3. Pay your loan with only 20% interest per repayment.\n4. Receive payment confirmation and continue borrowing as needed.",
                borrowConditionsTitle: "Borrowing Conditions",
                borrowConditionsText: "<li>You must be 18 years or older.</li><li>You must have a National ID or other acceptable identification.</li><li>Your application will be reviewed based on your financial capacity.</li><li>Loans are available for 7, 14, or 30 days based on your needs.</li><li>No hidden fees; 20% interest is calculated transparently.</li>",
                repayConditionsTitle: "Repayment Conditions",
                repayConditionsText: "<li>Payments must be made before the set due date.</li><li>20% interest is calculated for each loan taken.</li><li>You can pay early without any penalties.</li><li>Payments must be made through authorized methods (bank, mobile, or in-office).</li><li>Failure to pay on time may result in additional penalties or borrowing restrictions.</li>",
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
            document.getElementById('overviewTitle').textContent = translations[lang].overviewTitle;
            document.getElementById('overviewText').textContent = translations[lang].overviewText;
            document.getElementById('processTitle').textContent = translations[lang].processTitle;
            document.getElementById('borrowingTitle').textContent = translations[lang].borrowingTitle;
            document.getElementById('borrowingText').textContent = translations[lang].borrowingText;
            document.getElementById('repaymentTitle').textContent = translations[lang].repaymentTitle;
            document.getElementById('repaymentText').textContent = translations[lang].repaymentText;
            document.getElementById('borrowConditionsTitle').textContent = translations[lang].borrowConditionsTitle;
            document.getElementById('borrowConditionsText').innerHTML = translations[lang].borrowConditionsText;
            document.getElementById('repayConditionsTitle').textContent = translations[lang].repayConditionsTitle;
            document.getElementById('repayConditionsText').innerHTML = translations[lang].repayConditionsText;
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
