<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minty Vision Forge</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@100;200;300;400;500;600;700;800;900&display=swap');

        * {
            font-family: 'Vazirmatn', sans-serif;
        }

        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="gradient-bg min-h-screen">
    <!-- Navigation -->
    <nav class="glass-effect rounded-2xl m-4 p-4">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center space-x-4 space-x-reverse">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-leaf text-green-500 text-xl"></i>
                </div>
                <span class="text-white text-xl font-bold">NBN</span>
            </div>

            <div class="hidden md:flex space-x-6 space-x-reverse">
                <a href="#" class="text-white hover:text-green-300 transition duration-300">خانه</a>
                <a href="#" class="text-white hover:text-green-300 transition duration-300">خدمات</a>
                <a href="#" class="text-white hover:text-green-300 transition duration-300">سرمایه گذاری</a>
                <a href="#" class="text-white hover:text-green-300 transition duration-300">دریافت مشاوره </a>
                <a href="#" class="text-white hover:text-green-300 transition duration-300">درباره ما</a>
                <a href="#" class="text-white hover:text-green-300 transition duration-300">تماس با ما</a>
            </div>

            <a type="button" href="{{ route('login') }}" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-full transition duration-300">
                شروع کنید
            </a>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="container mx-auto px-4 py-16">
        <div class="text-center">
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6">
               NBN
                <span class="text-green-300 block">شبکه ملی کسب و کار</span>
            </h1>
            <p class="text-xl md:text-2xl text-gray-200 mb-8 max-w-3xl mx-auto leading-relaxed">
                پلتفرم خلاقانه ما برای تبدیل ایده‌های شما به واقعیت دیجیتال. با تکنولوژی‌های مدرن و طراحی‌های نوآورانه.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4 mb-12">
                <button class="bg-white text-purple-600 px-8 py-4 rounded-full text-lg font-semibold hover:bg-gray-100 transition duration-300 shadow-lg">
                    <i class="fas fa-rocket ml-2"></i>
                    شروع پروژه
                </button>
                <button class="glass-effect text-white px-8 py-4 rounded-full text-lg font-semibold hover:bg-white/20 transition duration-300">
                    <i class="fas fa-play-circle ml-2"></i>
                    مشاهده دمو
                </button>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="container mx-auto px-4 py-16">
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div class="glass-effect rounded-2xl p-8 text-center hover:transform hover:scale-105 transition duration-300">
                <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-lightbulb text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">ایده‌پردازی</h3>
                <p class="text-gray-200 leading-relaxed">
                    تبدیل ایده‌های خلاقانه شما به طرح‌های عملی و قابل اجرا با جدیدترین متدهای روز
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="glass-effect rounded-2xl p-8 text-center hover:transform hover:scale-105 transition duration-300">
                <div class="w-20 h-20 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-code text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">توسعه مدرن</h3>
                <p class="text-gray-200 leading-relaxed">
                    پیاده‌سازی با آخرین تکنولوژی‌های وب و موبایل برای عملکرد بهینه و تجربه کاربری عالی
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="glass-effect rounded-2xl p-8 text-center hover:transform hover:scale-105 transition duration-300">
                <div class="w-20 h-20 bg-purple-500 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-rocket text-white text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-white mb-4">راه‌اندازی</h3>
                <p class="text-gray-200 leading-relaxed">
                    پشتیبانی کامل از مرحله توسعه تا راه‌اندازی و نگهداری پروژه در محیط عملیاتی
                </p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="container mx-auto px-4 py-16">
        <div class="glass-effect rounded-2xl p-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-green-300 mb-2">150+</div>
                    <div class="text-gray-200">پروژه موفق</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-300 mb-2">98%</div>
                    <div class="text-gray-200">رضایت مشتری</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-300 mb-2">50+</div>
                    <div class="text-gray-200">همکار متخصص</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-green-300 mb-2">24/7</div>
                    <div class="text-gray-200">پشتیبانی</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="container mx-auto px-4 py-8">
        <div class="text-center text-gray-300">
            <p>© NBN. تمام حقوق محفوظ است.</p>
            <div class="flex justify-center space-x-4 space-x-reverse mt-4">
                <a href="#" class="hover:text-green-300 transition duration-300">
                    <i class="fab fa-twitter text-xl"></i>
                </a>
                <a href="#" class="hover:text-green-300 transition duration-300">
                    <i class="fab fa-linkedin text-xl"></i>
                </a>
                <a href="#" class="hover:text-green-300 transition duration-300">
                    <i class="fab fa-instagram text-xl"></i>
                </a>
                <a href="#" class="hover:text-green-300 transition duration-300">
                    <i class="fab fa-github text-xl"></i>
                </a>
            </div>
        </div>
    </footer>
</body>
</html>
