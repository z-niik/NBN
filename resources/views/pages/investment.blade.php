@extends('layouts.header')
    <!-- Header -->
       @include('layouts.nav')



    <!-- Hero Section -->
    <section class="page-hero">
        <h1>فرصت‌های <span class="highlight">سرمایه‌گذاری</span></h1>
        <p>با سرمایه‌گذاری هوشمندانه در پروژه‌های منتخب ما، آینده مالی خود را بسازید</p>

        <div class="hero-stats">
            <div class="hero-stat">
                <span class="hero-stat-number">۴۵+</span>
                <span class="hero-stat-label">پروژه فعال</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-number">۱۲۰۰+</span>
                <span class="hero-stat-label">سرمایه‌گذار</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat-number">۸۵٪</span>
                <span class="hero-stat-label">نرخ موفقیت</span>
            </div>
        </div>
    </section>

<!-- ادامه از قسمت قبل -->

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="filter-header">
            <h2 class="filter-title">همه فرصت‌ها</h2>
            <div class="filter-controls">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" placeholder="جستجو در فرصت‌ها...">
                </div>
            </div>
        </div>

        <div class="filters">
            <button class="filter-btn active" data-filter="all">همه</button>
            <button class="filter-btn" data-filter="tech">فناوری</button>
            <button class="filter-btn" data-filter="real-estate">املاک</button>
            <button class="filter-btn" data-filter="agriculture">کشاورزی</button>
            <button class="filter-btn" data-filter="industry">صنعت</button>
            <button class="filter-btn" data-filter="service">خدمات</button>
        </div>
    </section>

    <!-- Investments Grid -->
    <section class="investments-section">
        <div class="investments-grid">

            <!-- Investment Card 1 -->
            <div class="investment-card" data-category="tech">

                <div class="investment-body">
                    <div class="investment-badge badge-hot">🔥 پرطرفدار</div>
                    <p class="investment-category">فناوری اطلاعات</p>
                    <h3 class="investment-title">استارتاپ هوش مصنوعی</h3>
                    <p class="investment-description">توسعه پلتفرم هوش مصنوعی برای تحلیل داده‌های کسب و کار و ارائه پیشنهادات هوشمند به مدیران</p>

                    <div class="investment-meta">
                        <div class="meta-item">
                            <span class="meta-label">حداقل سرمایه</span>
                            <span class="meta-value">۵۰ میلیون</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">بازده پیش‌بینی</span>
                            <span class="meta-value highlight">۳۵٪</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">مدت زمان</span>
                            <span class="meta-value">۲۴ ماه</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">ریسک</span>
                            <span class="meta-value">متوسط</span>
                        </div>
                    </div>

                    <div class="investment-progress">
                        <div class="progress-header">
                            <span class="progress-label">میزان تأمین شده</span>
                            <span class="progress-percent">۷۵٪</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 75%"></div>
                        </div>
                    </div>

                    <div class="investment-tags">
                        <span class="tag">هوش مصنوعی</span>
                        <span class="tag">تحلیل داده</span>
                        <span class="tag">B2B</span>
                    </div>

                    <div class="investment-footer">
                        <button class="btn-primary">سرمایه‌گذاری</button>
                        <button class="btn-secondary">جزئیات</button>
                    </div>
                </div>
            </div>

            <!-- Investment Card 2 -->
            <div class="investment-card" data-category="real-estate">

                <div class="investment-body">
                     <div class="investment-badge badge-new">✨ جدید</div>
                    <p class="investment-category">املاک و مستغلات</p>
                    <h3 class="investment-title">مجتمع تجاری شمال تهران</h3>
                    <p class="investment-description">ساخت و توسعه مجتمع تجاری-اداری در منطقه برتر شمال تهران با پتانسیل رشد بالا</p>

                    <div class="investment-meta">
                        <div class="meta-item">
                            <span class="meta-label">حداقل سرمایه</span>
                            <span class="meta-value">۲۰۰ میلیون</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">بازده پیش‌بینی</span>
                            <span class="meta-value highlight">۴۵٪</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">مدت زمان</span>
                            <span class="meta-value">۳۶ ماه</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">ریسک</span>
                            <span class="meta-value">کم</span>
                        </div>
                    </div>

                    <div class="investment-progress">
                        <div class="progress-header">
                            <span class="progress-label">میزان تأمین شده</span>
                            <span class="progress-percent">۴۵٪</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 45%"></div>
                        </div>
                    </div>

                    <div class="investment-tags">
                        <span class="tag">املاک</span>
                        <span class="tag">ساخت و ساز</span>
                        <span class="tag">تجاری</span>
                    </div>

                    <div class="investment-footer">
                        <button class="btn-primary">سرمایه‌گذاری</button>
                        <button class="btn-secondary">جزئیات</button>
                    </div>
                </div>
            </div>

            <!-- Investment Card 3 -->
            <div class="investment-card" data-category="agriculture">

                <div class="investment-body">
                     <div class="investment-badge badge-featured">⭐ ویژه</div>
                    <p class="investment-category">کشاورزی</p>
                    <h3 class="investment-title">گلخانه هیدروپونیک هوشمند</h3>
                    <p class="investment-description">راه‌اندازی گلخانه مدرن هیدروپونیک با سیستم‌های هوشمند کنترل محیط برای تولید محصولات ارگانیک</p>

                    <div class="investment-meta">
                        <div class="meta-item">
                            <span class="meta-label">حداقل سرمایه</span>
                            <span class="meta-value">۱۰۰ میلیون</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">بازده پیش‌بینی</span>
                            <span class="meta-value highlight">۴۰٪</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">مدت زمان</span>
                            <span class="meta-value">۱۸ ماه</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">ریسک</span>
                            <span class="meta-value">متوسط</span>
                        </div>
                    </div>

                    <div class="investment-progress">
                        <div class="progress-header">
                            <span class="progress-label">میزان تأمین شده</span>
                            <span class="progress-percent">۶۰٪</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 60%"></div>
                        </div>
                    </div>

                    <div class="investment-tags">
                        <span class="tag">کشاورزی</span>
                        <span class="tag">هیدروپونیک</span>
                        <span class="tag">ارگانیک</span>
                    </div>

                    <div class="investment-footer">
                        <button class="btn-primary">سرمایه‌گذاری</button>
                        <button class="btn-secondary">جزئیات</button>
                    </div>
                </div>
            </div>

            <!-- Investment Card 4 -->
            <div class="investment-card" data-category="industry">

                <div class="investment-body">
                    <p class="investment-category">صنعت</p>
                    <h3 class="investment-title">کارخانه بازیافت پلاستیک</h3>
                    <p class="investment-description">راه‌اندازی خط تولید بازیافت و تبدیل ضایعات پلاستیکی به مواد اولیه با تکنولوژی روز دنیا</p>

                    <div class="investment-meta">
                        <div class="meta-item">
                            <span class="meta-label">حداقل سرمایه</span>
                            <span class="meta-value">۳۰۰ میلیون</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">بازده پیش‌بینی</span>
                            <span class="meta-value highlight">۳۰٪</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">مدت زمان</span>
                            <span class="meta-value">۳۰ ماه</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">ریسک</span>
                            <span class="meta-value">کم</span>
                        </div>
                    </div>

                    <div class="investment-progress">
                        <div class="progress-header">
                            <span class="progress-label">میزان تأمین شده</span>
                            <span class="progress-percent">۳۵٪</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 35%"></div>
                        </div>
                    </div>

                    <div class="investment-tags">
                        <span class="tag">بازیافت</span>
                        <span class="tag">محیط زیست</span>
                        <span class="tag">صنعت</span>
                    </div>

                    <div class="investment-footer">
                        <button class="btn-primary">سرمایه‌گذاری</button>
                        <button class="btn-secondary">جزئیات</button>
                    </div>
                </div>
            </div>

            <!-- Investment Card 5 -->
            <div class="investment-card" data-category="tech">

                <div class="investment-body">
                     <div class="investment-badge badge-hot">🔥 پرطرفدار</div>
                    <p class="investment-category">فناوری</p>
                    <h3 class="investment-title">اپلیکیشن حمل و نقل درون‌شهری</h3>
                    <p class="investment-description">توسعه پلتفرم هوشمند حمل و نقل برای اتصال مسافران و رانندگان با ویژگی‌های منحصر به فرد</p>

                    <div class="investment-meta">
                        <div class="meta-item">
                            <span class="meta-label">حداقل سرمایه</span>
                            <span class="meta-value">۸۰ میلیون</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">بازده پیش‌بینی</span>
                            <span class="meta-value highlight">۵۰٪</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">مدت زمان</span>
                            <span class="meta-value">۲۰ ماه</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">ریسک</span>
                            <span class="meta-value">بالا</span>
                        </div>
                    </div>

                    <div class="investment-progress">
                        <div class="progress-header">
                            <span class="progress-label">میزان تأمین شده</span>
                            <span class="progress-percent">۸۵٪</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 85%"></div>
                        </div>
                    </div>

                    <div class="investment-tags">
                        <span class="tag">اپلیکیشن</span>
                        <span class="tag">حمل و نقل</span>
                        <span class="tag">استارتاپ</span>
                    </div>

                    <div class="investment-footer">
                        <button class="btn-primary">سرمایه‌گذاری</button>
                        <button class="btn-secondary">جزئیات</button>
                    </div>
                </div>
            </div>

            <!-- Investment Card 6 -->
            <div class="investment-card" data-category="service">

                <div class="investment-body">
                     <div class="investment-badge badge-new">✨ جدید</div>
                    <p class="investment-category">خدمات</p>
                    <h3 class="investment-title">کلینیک درمانی تخصصی</h3>
                    <p class="investment-description">راه‌اندازی کلینیک تخصصی با تجهیزات پیشرفته و پزشکان مجرب در منطقه پرتقاضا</p>

                    <div class="investment-meta">
                        <div class="meta-item">
                            <span class="meta-label">حداقل سرمایه</span>
                            <span class="meta-value">۱۵۰ میلیون</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">بازده پیش‌بینی</span>
                            <span class="meta-value highlight">۳۸٪</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">مدت زمان</span>
                            <span class="meta-value">۲۴ ماه</span>
                        </div>
                        <div class="meta-item">
                            <span class="meta-label">ریسک</span>
                            <span class="meta-value">کم</span>
                        </div>
                    </div>

                    <div class="investment-progress">
                        <div class="progress-header">
                            <span class="progress-label">میزان تأمین شده</span>
                            <span class="progress-percent">۵۰٪</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: 50%"></div>
                        </div>
                    </div>

                    <div class="investment-tags">
                        <span class="tag">درمان</span>
                        <span class="tag">خدمات پزشکی</span>
                        <span class="tag">سلامت</span>
                    </div>

                    <div class="investment-footer">
                        <button class="btn-primary">سرمایه‌گذاری</button>
                        <button class="btn-secondary">جزئیات</button>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <!-- CTA Section -->
    <section class="cta-section">
        <h2>فرصت سرمایه‌گذاری خود را پیدا نکردید؟</h2>
        <p>با مشاوران ما تماس بگیرید تا بهترین فرصت را برای شما پیدا کنیم</p>
        <a href="contact.html" class="cta-button">مشاوره رایگان</a>
    </section>

    <!-- Footer -->
   @include('layouts.footer')
    <script>
        // Filter functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const investmentCards = document.querySelectorAll('.investment-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                investmentCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = 'flex';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 10);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
            });
        });

        // Search functionality
        const searchInput = document.querySelector('.search-box input');
        searchInput.addEventListener('input', (e) => {
            const searchTerm = e.target.value.toLowerCase();

            investmentCards.forEach(card => {
                const title = card.querySelector('.investment-title').textContent.toLowerCase();
                const description = card.querySelector('.investment-description').textContent.toLowerCase();
                const category = card.querySelector('.investment-category').textContent.toLowerCase();

                if (title.includes(searchTerm) || description.includes(searchTerm) || category.includes(searchTerm)) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });

        // Animate progress bars on page load
        window.addEventListener('load', () => {
            const progressBars = document.querySelectorAll('.progress-fill');
            progressBars.forEach((bar, index) => {
                setTimeout(() => {
                    const width = bar.style.width;
                    bar.style.width = '0';
                    setTimeout(() => {
                        bar.style.width = width;
                    }, 100);
                }, index * 100);
            });
        });

        // Investment button click handlers
        document.querySelectorAll('.btn-primary').forEach(btn => {
            btn.addEventListener('click', () => {
                alert('برای سرمایه‌گذاری لطفا ابتدا وارد حساب کاربری خود شوید.');
            });
        });

        document.querySelectorAll('.btn-secondary').forEach(btn => {
            btn.addEventListener('click', () => {
                alert('صفحه جزئیات فرصت سرمایه‌گذاری در حال بارگذاری است...');
            });
        });
    </script>
</body>
</html>
