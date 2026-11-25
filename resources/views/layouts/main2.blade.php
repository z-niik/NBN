@extends('layouts.header')
    <!-- Header -->
    @include('layouts.nav')
    <!-- Hero Section -->

    <section class="hero-modern" id="home">
        <div class="hero-content">
            <div class="hero-text">
                {{--  <h2>کسب و کار خود را به <span class="highlight">سطح بعدی</span> برسانید</h2>  --}}
                <h2 style="font-size:35px;">شبکه ی ملی کسب و کار</h2>

                <p style="font-size:22px;">در دنیایی که سرعت تصمیم‌گیری مرز میان رشد و رکود است، ما آمده‌ایم تا این مسیر را هوشمند، شفاف و ملی کنیم.  </p>
                {{--  <div class="hero-buttons">
                    <a href="#services" class="btn-primary"> مشاوره رایگان</a>
                    <a href="#team" class="btn-secondary" style="25px;">آشنایی با تیم</a>
                </div>  --}}
            </div>
            <div class="hero-visual">
                <div class="floating-card card-2">
                    <h1>N</h1>
                    <h4>National</h4>
                </div>
                <div class="floating-card card-3">
                    <h1>B</h1>
                    <h4>Business</h4>
                </div>
                <div class="floating-card card-1">
                    <h1>N</h1>
                    <h4>Network</h4>
                </div>
            </div>
        </div>
    </section>


    <!-- About Content -->
    <section class="content-section">
        <div class="about-grid">
            <div class="about-text">
                <h2>درباره شبکه ملی کسب‌وکار</h2>
                <p>شبکه ملی کسب‌وکار یک بستر یکپارچه و هوشمند در حوزه توسعه کسب‌وکار، کارآفرینی و سرمایه‌گذاری است که با هدف ایجاد ارتباط مؤثر میان کارآفرینان، بنگاه‌های اقتصادی و سرمایه‌گذاران شکل گرفته است. این شبکه با بهره‌گیری از فناوری‌های نوین، به تسهیل تعاملات اقتصادی، شناسایی فرصت‌های کسب‌وکار و حمایت از رشد پایدار بنگاه‌ها در سطح ملی می‌پردازد.</p>
            </div>
            {{--  <div class="about-image">🎯</div>  --}}
            <div class="about-image">
                <img style="border-radius:15px;" src="{{ asset('images/nbn.jpg') }}" alt="About Us">
            </div>
        </div>

    </section>

    <!-- Services Section -->
    <section class="services-modern" id="services">
        <div class="section-header">
            <span class="section-label">خدمات ما</span>
            <h2>نقشه‌راه ملی توسعه کسب‌وکار</h2>
            <p>سیاست‌های عملیاتی برای رشد پایدار</p>
        </div>
        <div class="services-grid-modern">
            <div class="service-card-modern">
                <div class="service-icon-modern">📊</div>
                <h3>مشاوره استراتژیک</h3>
                <p>طراحی و پیاده‌سازی استراتژی‌های بلندمدت برای دستیابی به اهداف کسب و کار شما</p>
                <a href="#" class="service-link-modern">بیشتر بخوانید →</a>
            </div>

            <div class="service-card-modern">
                <div class="service-icon-modern">💰</div>
                <h3>مدیریت مالی</h3>
                <p>بهینه‌سازی منابع مالی، تحلیل هزینه‌ها و افزایش سودآوری کسب و کار</p>
                <a href="#" class="service-link-modern">بیشتر بخوانید →</a>
            </div>

            <div class="service-card-modern">
                <div class="service-icon-modern">🎯</div>
                <h3>بازاریابی دیجیتال</h3>
                <p>استراتژی‌های نوین بازاریابی برای افزایش دیده شدن و جذب مشتری</p>
                <a href="#" class="service-link-modern">بیشتر بخوانید →</a>
            </div>

            <div class="service-card-modern">
                <div class="service-icon-modern">👥</div>
                <h3>منابع انسانی</h3>
                <p>مدیریت استعداد، توسعه سازمانی و بهبود فرهنگ کاری</p>
                <a href="#" class="service-link-modern">بیشتر بخوانید →</a>
            </div>

            <div class="service-card-modern">
                <div class="service-icon-modern">⚡</div>
                <h3>بهینه‌سازی فرآیندها</h3>
                <p>شناسایی و رفع گلوگاه‌ها برای افزایش بهره‌وری سازمانی</p>
                <a href="#" class="service-link-modern">بیشتر بخوانید →</a>
            </div>

            <div class="service-card-modern">
                <div class="service-icon-modern">🚀</div>
                <h3>مشاوره استارتاپی</h3>
                <p>همراهی در مسیر راه‌اندازی و توسعه استارتاپ از ایده تا اجرا</p>
                <a href="#" class="service-link-modern">بیشتر بخوانید →</a>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-modern" id="team">
        <div class="section-header">
            <span class="section-label">تیم ما</span>
            <h2>هیئت مشاوران و خبرگان </h2>
            <p>شبکه مشاوران و خبرگان حرفه‌ای</p>
        </div>
        <div class="team-grid">
            <div class="team-card">
                {{--  <div class="team-image">👨‍💼</div>  --}}
                <div class="team-image"><img  src="{{ asset('images/user/2.jpg') }}" ></div>
                <div class="team-info">
                    <h3>دکتر محمد احمدی</h3>
                    <p class="role">مشاور ارشد استراتژی</p>
                    <a href="#" class="team-contact">رزرو مشاوره</a>
                </div>
            </div>

            <div class="team-card">
                {{--  <div class="team-image">👩‍💼</div>  --}}
                 <div class="team-image"><img  src="{{ asset('images/user/7.jpg') }}" ></div>
                <div class="team-info">
                    <h3>مهندس سارا کریمی</h3>
                    <p class="role">متخصص مدیریت مالی</p>
                    <a href="#" class="team-contact">رزرو مشاوره</a>
                </div>
            </div>

            <div class="team-card">
                {{--  <div class="team-image">👨‍💻</div>  --}}
                 <div class="team-image"><img  src="{{ asset('images/user/6.jpg') }}" ></div>
                <div class="team-info">
                    <h3>دکتر علی رضایی</h3>
                    <p class="role">مشاور بازاریابی دیجیتال</p>
                    <a href="#" class="team-contact">رزرو مشاوره</a>
                </div>
            </div>

            <div class="team-card">
                {{--  <div class="team-image">👩‍🏫</div>  --}}
                 <div class="team-image"><img  src="{{ asset('images/user/4.jpg') }}" ></div>
                <div class="team-info">
                    <h3>دکتر مریم محمدی</h3>
                    <p class="role">مشاور منابع انسانی</p>
                    <a href="#" class="team-contact">رزرو مشاوره</a>
                </div>
            </div>
        </div>
    </section>
   <!-- CTA Section -->
    <section class="cta-section" id="contact">
        <div class="cta-content">
            <h2>آماده شروع هستید؟</h2>
            <p>با ما تماس بگیرید و اولین قدم را برای موفقیت کسب و کار خود بردارید...</p>
            <div class="cta-buttons">
                <a href="contact.html" class="btn-primary">درخواست مشاوره رایگان</a>
                <a href="tel:02112345678" class="btn-secondary">تماس: ۰۲۱-۱۲۳۴۵۶۷۸</a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    {{--  <section class="stats-modern">
        <div class="stats-container">
            <div class="stat-box">
                <span class="stat-number">۱۵۰۰+</span>
                <span class="stat-label">مشتری فعال</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">۲۵۰۰+</span>
                <span class="stat-label">پروژه تکمیل شده</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">۱۵+</span>
                <span class="stat-label">سال تجربه</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">۹۸٪</span>
                <span class="stat-label">رضایت مشتریان</span>
            </div>
        </div>
    </section>  --}}

    <!-- Footer -->
  @extends('layouts.footer')
