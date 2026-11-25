@extends('layouts.header')
    <!-- Header -->
       @include('layouts.nav')



    <!-- Hero Section -->
    <section class="page-hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>میزخدمت <span class="highlight">کسب و کار</span></h1>
                <p>از ایده تا اجرا، همراه شما هستیم. خدمات جامع برای راه‌اندازی، توسعه و بهبود کسب و کار شما</p>
                <div class="hero-buttons">
                    <a href="#services" class="btn-primary">مشاهده خدمات</a>
                    <a href="#contact" class="btn-secondary">درخواست مشاوره</a>
                </div>
            </div>
            <div class="hero-visual">
                <div class="hero-image">
                    <img  src="{{ asset('images/service.jpg') }}" >
                </div>
            </div>
        </div>
    </section>

    <!-- Services Overview -->
    <section class="services-overview" id="services">
        <div class="section-header">
            <span class="section-label">خدمات میزخدمت</span>
            <h2 class="section-title">خدمات جامع کسب و کار</h2>
            <p class="section-description">ما تمام خدمات مورد نیاز برای موفقیت کسب و کار شما را در یک مکان گردآوری کرده‌ایم</p>
        </div>


        <div class="main-services">
            <!-- Service 1: بوم کسب و کار -->
            <div class="service-card">
                <div class="service-icon">📋</div>
                <h3>بوم کسب و کار</h3>
                <p>طراحی و تدوین مدل کسب و کار شما با استفاده از ابزار Business Model Canvas</p>
                <ul class="service-features">
                    <li>تحلیل مشتریان هدف</li>
                    <li>ارزش پیشنهادی</li>
                    <li>جریان درآمد</li>
                    <li>منابع کلیدی</li>
                </ul>
                <a href="#bmc" class="service-link">بیشتر بخوانید →</a>
            </div>

            <!-- Service 2: ایده‌ها -->
            <div class="service-card">
                <div class="service-icon">💡</div>
                <h3>ایده‌پردازی و نوآوری</h3>
                <p>تبدیل ایده‌های خلاقانه به طرح‌های عملیاتی و قابل اجرا</p>
                <ul class="service-features">
                    <li>ارزیابی ایده</li>
                    <li>تحقیقات بازار</li>
                    <li>طرح توجیهی</li>
                    <li>مدل‌سازی مالی</li>
                </ul>
                <a href="#ideas" class="service-link">بیشتر بخوانید →</a>
            </div>

            <!-- Service 3: مشاوره -->
            <div class="service-card">
                <div class="service-icon">🎓</div>
                <h3>مشاوره تخصصی</h3>
                <p>دسترسی به تیم متخصص برای راهنمایی در تمام مراحل کسب و کار</p>
                <ul class="service-features">
                    <li>مشاوره استراتژیک</li>
                    <li>مشاوره مالی</li>
                    <li>مشاوره بازاریابی</li>
                    <li>مشاوره عملیاتی</li>
                </ul>
                <a href="#consulting" class="service-link">بیشتر بخوانید →</a>
            </div>
        </div>
    </section>

    <!-- Detailed Service: بوم کسب و کار -->
    <section class="detailed-service" id="bmc">

        <div class="service-detail-content">
             <div class="detail-visual">
                 <img  src="{{ asset('images/convase.jpg') }}" >
            </div>
            <div class="detail-text">
                <h2>بوم کسب و کار (Business Model Canvas)</h2>
                <p>بوم مدل کسب و کار یک ابزار استراتژیک برای توصیف، تحلیل و طراحی مدل کسب و کار است. ما به شما کمک می‌کنیم تا با استفاده از این ابزار قدرتمند، تمام جنبه‌های کسب و کار خود را به صورت یکپارچه ببینید.</p>

                <div class="detail-features">
                    <div class="feature-item">
                        <div class="feature-icon">👥</div>
                        <div class="feature-text">
                            <h4>مشتریان هدف</h4>
                            <p>شناسایی دقیق گروه‌های مشتریان</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">💎</div>
                        <div class="feature-text">
                            <h4>ارزش پیشنهادی</h4>
                            <p>تعیین ارزش منحصر به فرد شما</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">📡</div>
                        <div class="feature-text">
                            <h4>کانال‌های ارتباطی</h4>
                            <p>راه‌های دستیابی به مشتری</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">💰</div>
                        <div class="feature-text">
                            <h4>جریان درآمد</h4>
                            <p>مدل‌های کسب درآمد پایدار</p>
                        </div>
                    </div>
                </div>

                <a href="#contact" class="btn-primary">درخواست خدمت</a>
            </div>

        </div>
    </section>

    <!-- Detailed Service: ایده‌ها -->
    <section class="detailed-service" id="ideas">
        <div class="service-detail-content reverse">
            <div class="detail-visual">
                 <img  src="{{ asset('images/idea1.jpg') }}" >
            </div>
            <div class="detail-text">
                <h2>ایده‌پردازی و توسعه نوآوری</h2>
                <p>ایده خوب، نیمی از موفقیت است. ما به شما کمک می‌کنیم ایده‌های خام را به طرح‌های کاملا عملیاتی تبدیل کنید. از تحقیقات بازار تا طرح توجیهی، همه چیز را پوشش می‌دهیم.</p>

                <div class="detail-features">
                    <div class="feature-item">
                        <div class="feature-icon">🔍</div>
                        <div class="feature-text">
                            <h4>ارزیابی ایده</h4>
                            <p>بررسی امکان‌سنجی و پتانسیل ایده</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">📊</div>
                        <div class="feature-text">
                            <h4>تحقیقات بازار</h4>
                            <p>شناخت عمیق بازار و رقبا</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">📝</div>
                        <div class="feature-text">
                            <h4>طرح توجیهی</h4>
                            <p>تهیه طرح کامل و حرفه‌ای</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">💵</div>
                        <div class="feature-text">
                            <h4>مدل‌سازی مالی</h4>
                            <p>پیش‌بینی درآمد و هزینه‌ها</p>
                        </div>
                    </div>
                </div>

                <a href="#contact" class="btn-primary">شروع کنید</a>
            </div>
        </div>
    </section>

    <!-- Detailed Service: مشاوره -->
    <section class="detailed-service" id="consulting">
        <div class="service-detail-content">
             <div class="detail-visual">
                 <img  src="{{ asset('images/consult.jpg') }}" >
            </div>
            <div class="detail-text">
                <h2>مشاوره تخصصی کسب و کار</h2>
                <p>دسترسی به تیم حرفه‌ای مشاوران در تمام حوزه‌های کسب و کار. چه در مرحله راه‌اندازی باشید چه در حال توسعه، مشاوران ما همراه شما هستند.</p>

                <div class="detail-features">
                    <div class="feature-item">
                        <div class="feature-icon">🎯</div>
                        <div class="feature-text">
                            <h4>مشاوره استراتژیک</h4>
                            <p>برنامه‌ریزی بلندمدت و استراتژی رشد</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">💼</div>
                        <div class="feature-text">
                            <h4#eef9e6>مشاوره مالی</h4#eef9e6>
                            <p>مدیریت مالی و بودجه‌بندی</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">📈</div>
                        <div class="feature-text">
                            <h4>مشاوره بازاریابی</h4>
                            <p>استراتژی‌های رشد و جذب مشتری</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon">⚙️</div>
                        <div class="feature-text">
                            <h4>مشاوره عملیاتی</h4>
                            <p>بهینه‌سازی فرآیندها و عملیات</p>
                        </div>
                    </div>
                </div>

                <a href="#contact" class="btn-primary">رزرو مشاوره</a>
            </div>

        </div>
    </section>

    <!-- Process Section -->
    <section class="process-section">
        <div class="section-header">
            <span class="section-label">فرآیند کار</span>
            <h2 class="section-title">چگونه با ما کار کنید؟</h2>
            <p class="section-description">فرآیند ساده و شفاف ما برای ارائه بهترین خدمات به شما</p>
        </div>

        <div class="process-steps">
            <div class="step-card">
                <div class="step-number">۱</div>
                <h4>درخواست مشاوره</h4>
                <p>با ما تماس بگیرید و نیاز خود را مطرح کنید</p>
            </div>

            <div class="step-card">
                <div class="step-number">۲</div>
                <h4>تحلیل نیاز</h4>
                <p>مشاور ما با شما جلسه دارد و نیازها را بررسی می‌کند</p>
            </div>

            <div class="step-card">
                <div class="step-number">۳</div>
                <h4>ارائه پیشنهاد</h4>
                <p>طرح جامع و قیمت‌گذاری شفاف را دریافت می‌کنید</p>
            </div>

            <div class="step-card">
                <div class="step-number">۴</div>
                <h4>اجرا و پیگیری</h4>
                <p>شروع همکاری و پیگیری مستمر تا رسیدن به نتیجه</p>
            </div>
        </div>
    </section>


    <!-- Pricing Section -->
    <section class="pricing-section">
        <div class="pricing-container">
            <div class="section-header">
                <span class="section-label">پکیج‌های خدمات</span>
                <h2 class="section-title">انتخاب پکیج مناسب</h2>
                <p class="section-description">بسته‌های متنوع برای هر نوع کسب و کاری</p>
            </div>

            <div class="pricing-grid">
                <!-- Basic Package -->
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>پکیج پایه</h3>
                        <div class="price">
                            <span class="currency">از</span>
                            <span class="amount">۵ میلیون</span>
                            <span class="period">تومان</span>
                        </div>
                    </div>
                    <ul class="pricing-features">
                        <li>✓ مشاوره اولیه رایگان</li>
                        <li>✓ طراحی بوم کسب و کار</li>
                        <li>✓ تحلیل بازار اولیه</li>
                        <li>✓ ۳ جلسه مشاوره</li>
                        <li>✓ پشتیبانی ۱ ماهه</li>
                    </ul>
                    <button class="pricing-btn">انتخاب پکیج</button>
                </div>

                <!-- Professional Package -->
                <div class="pricing-card featured">
                    <div class="badge">محبوب‌ترین</div>
                    <div class="pricing-header">
                        <h3>پکیج حرفه‌ای</h3>
                        <div class="price">
                            <span class="currency">از</span>
                            <span class="amount">۱۵ میلیون</span>
                            <span class="period">تومان</span>
                        </div>
                    </div>
                    <ul class="pricing-features">
                        <li>✓ تمام موارد پکیج پایه</li>
                        <li>✓ طرح توجیهی کامل</li>
                        <li>✓ مدل‌سازی مالی</li>
                        <li>✓ ۸ جلسه مشاوره تخصصی</li>
                        <li>✓ پشتیبانی ۳ ماهه</li>
                        <li>✓ گزارش‌های تحلیلی</li>
                    </ul>
                    <button class="pricing-btn primary">انتخاب پکیج</button>
                </div>

                <!-- Enterprise Package -->
                <div class="pricing-card">
                    <div class="pricing-header">
                        <h3>پکیج سازمانی</h3>
                        <div class="price">
                            <span class="currency">قیمت</span>
                            <span class="amount">توافقی</span>
                        </div>
                    </div>
                    <ul class="pricing-features">
                        <li>✓ تمام موارد پکیج حرفه‌ای</li>
                        <li>✓ مشاوره نامحدود</li>
                        <li>✓ تیم اختصاصی</li>
                        <li>✓ پیاده‌سازی عملیاتی</li>
                        <li>✓ پشتیبانی ۱ ساله</li>
                        <li>✓ آموزش تیم شما</li>
                    </ul>
                    <button class="pricing-btn">تماس با ما</button>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="faq-container">
            <div class="section-header">
                <span class="section-label">سوالات متداول</span>
                <h2 class="section-title">پاسخ به سوالات شما</h2>
            </div>

            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>آیا مشاوره اولیه رایگان است؟</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        بله، اولین جلسه مشاوره به صورت کاملا رایگان است. در این جلسه با یکی از مشاوران ما آشنا می‌شوید و نیازهای خود را مطرح می‌کنید.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>چقدر زمان می‌برد تا بوم کسب و کار من آماده شود؟</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        معمولا طراحی بوم کسب و کار بین ۲ تا ۴ هفته زمان می‌برد، بسته به پیچیدگی کسب و کار و میزان اطلاعات موجود.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>آیا می‌توانم فقط یک بخش از خدمات را انتخاب کنم؟</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        بله، شما می‌توانید به صورت جداگانه هر یک از خدمات را سفارش دهید. پکیج‌ها برای صرفه‌جویی در هزینه طراحی شده‌اند.
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>پشتیبانی شما چگونه است؟</span>
                        <span class="faq-icon">+</span>
                    </div>
                    <div class="faq-answer">
                        ما از طریق تلفن، ایمیل و پلتفرم آنلاین پشتیبانی ارائه می‌دهیم. در پکیج‌های بالاتر، پشتیبانی اختصاصی و تیم مشاور اختصاصی نیز در اختیار شما قرار می‌گیرد.
                    </div>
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

    <!-- Footer -->
   @include('layouts.footer')


    <script>
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // FAQ Toggle
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', () => {
                const faqItem = question.parentElement;
                const isActive = faqItem.classList.contains('active');

                // Close all FAQs
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });

                // Open clicked FAQ if it wasn't active
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });

        // Pricing button clicks
        document.querySelectorAll('.pricing-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                alert('لطفا برای ادامه با ما تماس بگیرید یا فرم درخواست را پر کنید.');
            });
        });
    </script>
</body>
</html>
