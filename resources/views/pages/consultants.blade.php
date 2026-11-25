
@extends('layouts.header')
    <!-- Header -->
       @include('layouts.nav')

    <!-- Page Hero -->
    <section class="page-hero">
        <h1>هیئت <span class="highlight">مشاوران و خبرگان</span> </h1>
        <p>تیمی از بهترین متخصصان کشور در خدمت رشد کسب و کار شما</p>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="filters">
            <button class="filter-btn active" data-filter="all">همه مشاوران</button>
            <button class="filter-btn" data-filter="strategy">مشاوره استراتژیک</button>
            <button class="filter-btn" data-filter="finance">مالی</button>
            <button class="filter-btn" data-filter="marketing">بازاریابی</button>
            <button class="filter-btn" data-filter="hr">منابع انسانی</button>
        </div>
    </section>

    <!-- Consultants Grid -->
    <section class="consultants-section">
        <div class="consultants-grid">
            <!-- Consultant 1 -->
            <div class="consultant-card" data-category="strategy">
                <div class="consultant-header">
                    <span class="consultant-badge">⭐ مشاور ارشد</span>
                    {{--  👨‍💼  --}}
                    <img  src="{{ asset('images/user/2.jpg') }}" >
                </div>
                <div class="consultant-body">
                    <h3>دکتر محمد احمدی</h3>
                    <p class="consultant-role">مشاور استراتژی کسب و کار</p>
                    <p class="consultant-bio">متخصص برنامه‌ریزی استراتژیک با بیش از ۱۵ سال تجربه در صنایع مختلف. تمرکز بر تحول دیجیتال و نوآوری کسب و کار.</p>

                    <div class="consultant-skills">
                        <span class="skill-tag">استراتژی</span>
                        <span class="skill-tag">تحول دیجیتال</span>
                        <span class="skill-tag">نوآوری</span>
                    </div>

                    <div class="consultant-stats">
                        <div class="stat">
                            <span class="stat-number">۱۵+</span>
                            <span class="stat-label">سال تجربه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۲۰۰+</span>
                            <span class="stat-label">پروژه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۹۸٪</span>
                            <span class="stat-label">رضایت</span>
                        </div>
                    </div>

                    <div class="consultant-actions">
                        <a href="#" class="btn-primary">رزرو مشاوره</a>
                        <a href="#" class="btn-secondary">مشاهده رزومه</a>
                    </div>
                </div>
            </div>

            <!-- Consultant 2 -->
            <div class="consultant-card" data-category="finance">
                <div class="consultant-header">
                    <span class="consultant-badge">⭐ متخصص ارشد</span>
                      <img  src="{{ asset('images/user/4.jpg') }}" >
                </div>
                <div class="consultant-body">
                    <h3>مهندس سارا کریمی</h3>
                    <p class="consultant-role">مشاور مالی و سرمایه‌گذاری</p>
                    <p class="consultant-bio">کارشناس ارشد مدیریت مالی و دارای مدرک CFA. متخصص در تحلیل مالی، بودجه‌بندی و مدیریت ریسک.</p>

                    <div class="consultant-skills">
                        <span class="skill-tag">تحلیل مالی</span>
                        <span class="skill-tag">سرمایه‌گذاری</span>
                        <span class="skill-tag">ارزیابی ریسک</span>
                    </div>

                    <div class="consultant-stats">
                        <div class="stat">
                            <span class="stat-number">۱۲+</span>
                            <span class="stat-label">سال تجربه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۱۵۰+</span>
                            <span class="stat-label">پروژه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۹۷٪</span>
                            <span class="stat-label">رضایت</span>
                        </div>
                    </div>

                    <div class="consultant-actions">
                        <a href="#" class="btn-primary">رزرو مشاوره</a>
                        <a href="#" class="btn-secondary">مشاهده رزومه</a>
                    </div>
                </div>
            </div>

            <!-- Consultant 3 -->
            <div class="consultant-card" data-category="marketing">
                <div class="consultant-header">
                    <span class="consultant-badge">⭐ متخصص</span>
                     <img  src="{{ asset('images/user/6.jpg') }}" >
                </div>
                <div class="consultant-body">
                    <h3>دکتر علی رضایی</h3>
                    <p class="consultant-role">مشاور بازاریابی دیجیتال</p>
                    <p class="consultant-bio">متخصص بازاریابی دیجیتال و رسانه‌های اجتماعی. تجربه کار با برندهای معتبر داخلی و بین‌المللی.</p>

                    <div class="consultant-skills">
                        <span class="skill-tag">SEO</span>
                        <span class="skill-tag">تبلیغات آنلاین</span>
                        <span class="skill-tag">شبکه‌های اجتماعی</span>
                    </div>

                    <div class="consultant-stats">
                        <div class="stat">
                            <span class="stat-number">۱۰+</span>
                            <span class="stat-label">سال تجربه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۱۸۰+</span>
                            <span class="stat-label">پروژه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۹۶٪</span>
                            <span class="stat-label">رضایت</span>
                        </div>
                    </div>

                    <div class="consultant-actions">
                        <a href="#" class="btn-primary">رزرو مشاوره</a>
                        <a href="#" class="btn-secondary">مشاهده رزومه</a>
                    </div>
                </div>
            </div>

            <!-- Consultant 4 -->
            <div class="consultant-card" data-category="hr">
                <div class="consultant-header">
                    <span class="consultant-badge">⭐ مشاور ارشد</span>
                    <img  src="{{ asset('images/user/7.jpg') }}" >
                </div>
                <div class="consultant-body">
                    <h3>دکتر مریم محمدی</h3>
                    <p class="consultant-role">مشاور منابع انسانی و توسعه سازمانی</p>
                    <p class="consultant-bio">دکترای مدیریت منابع انسانی با تخصص در توسعه سازمانی، مدیریت استعداد و فرهنگ سازمانی.</p>

                    <div class="consultant-skills">
                        <span class="skill-tag">مدیریت استعداد</span>
                        <span class="skill-tag">فرهنگ سازمانی</span>
                        <span class="skill-tag">آموزش</span>
                    </div>

                    <div class="consultant-stats">
                        <div class="stat">
                            <span class="stat-number">۱۳+</span>
                            <span class="stat-label">سال تجربه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۱۶۰+</span>
                            <span class="stat-label">پروژه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۹۹٪</span>
                            <span class="stat-label">رضایت</span>
                        </div>
                    </div>

                    <div class="consultant-actions">
                        <a href="#" class="btn-primary">رزرو مشاوره</a>
                        <a href="#" class="btn-secondary">مشاهده رزومه</a>
                    </div>
                </div>
            </div>

            <!-- Consultant 5 -->
            <div class="consultant-card" data-category="strategy">
                <div class="consultant-header">
                    <span class="consultant-badge">⭐ متخصص</span>
                      <img  src="{{ asset('images/user/9.jpg') }}" >
                </div>
                <div class="consultant-body">
                    <h3>مهندس رضا نوری</h3>
                    <p class="consultant-role">مشاور بهینه‌سازی فرآیندها</p>
                    <p class="consultant-bio">متخصص مهندسی صنایع با تمرکز بر بهینه‌سازی فرآیندهای کسب و کار و افزایش بهره‌وری سازمانی.</p>

                    <div class="consultant-skills">
                        <span class="skill-tag">بهینه‌سازی</span>
                        <span class="skill-tag">Lean Management</span>
                        <span class="skill-tag">Six Sigma</span>
                    </div>

                    <div class="consultant-stats">
                        <div class="stat">
                            <span class="stat-number">۸+</span>
                            <span class="stat-label">سال تجربه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۱۲۰+</span>
                            <span class="stat-label">پروژه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۹۵٪</span>
                            <span class="stat-label">رضایت</span>
                        </div>
                    </div>

                    <div class="consultant-actions">
                        <a href="#" class="btn-primary">رزرو مشاوره</a>
                        <a href="#" class="btn-secondary">مشاهده رزومه</a>
                    </div>
                </div>
            </div>

            <!-- Consultant 6 -->
            <div class="consultant-card" data-category="marketing">
                <div class="consultant-header">
                    <span class="consultant-badge">⭐ متخصص</span>
                     <img  src="{{ asset('images/user/3.jpg') }}" >
                </div>
                <div class="consultant-body">
                    <h3>آقای مسعود منصوری</h3>
                    <p class="consultant-role">مشاور برندینگ و ارتباطات</p>
                    <p class="consultant-bio">کارشناس ارشد برندینگ و ارتباطات بازاریابی با سابقه کار در آژانس‌های تبلیغاتی معتبر.</p>

                    <div class="consultant-skills">
                        <span class="skill-tag">برندینگ</span>
                        <span class="skill-tag">استراتژی محتوا</span>
                        <span class="skill-tag">روابط عمومی</span>
                    </div>

                    <div class="consultant-stats">
                        <div class="stat">
                            <span class="stat-number">۹+</span>
                            <span class="stat-label">سال تجربه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۱۴۰+</span>
                            <span class="stat-label">پروژه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۹۷٪</span>
                            <span class="stat-label">رضایت</span>
                        </div>
                    </div>

                    <div class="consultant-actions">
                        <a href="#" class="btn-primary">رزرو مشاوره</a>
                        <a href="#" class="btn-secondary">مشاهده رزومه</a>
                    </div>
                </div>
            </div>
            <!-- Consultant 7 -->
            <div class="consultant-card" data-category="marketing">
                <div class="consultant-header">
                    <span class="consultant-badge">⭐ متخصص</span>
                     <img  src="{{ asset('images/user/1.jpg') }}" >
                </div>
                <div class="consultant-body">
                    <h3>آقای ایمان صالحی</h3>
                    <p class="consultant-role">مشاور برندینگ و ارتباطات</p>
                    <p class="consultant-bio">کارشناس ارشد برندینگ و ارتباطات بازاریابی با سابقه کار در آژانس‌های تبلیغاتی معتبر.</p>

                    <div class="consultant-skills">
                        <span class="skill-tag">برندینگ</span>
                        <span class="skill-tag">استراتژی محتوا</span>
                        <span class="skill-tag">روابط عمومی</span>
                    </div>

                    <div class="consultant-stats">
                        <div class="stat">
                            <span class="stat-number">۹+</span>
                            <span class="stat-label">سال تجربه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۱۴۰+</span>
                            <span class="stat-label">پروژه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۹۷٪</span>
                            <span class="stat-label">رضایت</span>
                        </div>
                    </div>

                    <div class="consultant-actions">
                        <a href="#" class="btn-primary">رزرو مشاوره</a>
                        <a href="#" class="btn-secondary">مشاهده رزومه</a>
                    </div>
                </div>
            </div>
            <!-- Consultant 8 -->
            <div class="consultant-card" data-category="marketing">
                <div class="consultant-header">
                    <span class="consultant-badge">⭐ متخصص</span>
                     <img  src="{{ asset('images/user/8.jpg') }}" >
                </div>
                <div class="consultant-body">
                    <h3>آقای محسن داوری</h3>
                    <p class="consultant-role">مشاور برندینگ و ارتباطات</p>
                    <p class="consultant-bio">کارشناس ارشد برندینگ و ارتباطات بازاریابی با سابقه کار در آژانس‌های تبلیغاتی معتبر.</p>

                    <div class="consultant-skills">
                        <span class="skill-tag">برندینگ</span>
                        <span class="skill-tag">استراتژی محتوا</span>
                        <span class="skill-tag">روابط عمومی</span>
                    </div>

                    <div class="consultant-stats">
                        <div class="stat">
                            <span class="stat-number">۹+</span>
                            <span class="stat-label">سال تجربه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۱۴۰+</span>
                            <span class="stat-label">پروژه</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">۹۷٪</span>
                            <span class="stat-label">رضایت</span>
                        </div>
                    </div>

                    <div class="consultant-actions">
                        <a href="#" class="btn-primary">رزرو مشاوره</a>
                        <a href="#" class="btn-secondary">مشاهده رزومه</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <h2>مشاور مناسب پیدا نکردید؟</h2>
        <p>با ما تماس بگیرید تا بهترین مشاور را برای نیاز شما پیدا کنیم...</p>
        <a href="contact.html" class="cta-button">تماس با ما</a>
    </section>

    <!-- Footer -->
   @include('layouts.footer')

    <script>
        // Filter functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const consultantCards = document.querySelectorAll('.consultant-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                consultantCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'flex';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>
