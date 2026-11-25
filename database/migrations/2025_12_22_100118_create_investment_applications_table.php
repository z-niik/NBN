<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('investment_applications', function (Blueprint $table) {
            $table->id();

            /** بخش ۱: اطلاعات هویتی **/
            $table->string('investor_name');
            $table->enum('investor_type', ['individual', 'legal']);
            $table->string('national_id')->nullable();
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('province');
            $table->string('city');

            /** بخش ۲: حقوقی و اعتباری **/
            $table->integer('investment_experience_years')->nullable();
            $table->text('previous_investment_fields')->nullable();
            $table->boolean('identity_verification')->default(false);
            $table->boolean('accept_rules')->default(false);

            /** بخش ۳: مشخصات سرمایه‌گذاری **/
            $table->json('investment_types');
            // cash, partnership, vc, acceleration

            $table->bigInteger('min_investment_amount')->nullable();
            $table->bigInteger('max_investment_amount')->nullable();

            $table->enum('investment_period', [
                'short_term',
                'mid_term',
                'long_term'
            ]);

            /** بخش ۴: حوزه‌های مورد علاقه **/
            $table->json('interest_fields');

            /** بخش ۵: ترجیحات **/
            $table->json('preferred_business_stages');
            // idea, mvp, growth, mature

            $table->enum('geographical_preference', ['no_limit', 'specific'])
                  ->default('no_limit');

            $table->string('preferred_provinces')->nullable();
            $table->decimal('expected_min_return', 5, 2)->nullable();

            /** بخش ۶: توضیحات تکمیلی **/
            $table->text('additional_notes')->nullable();

            /** بخش ۸: تأیید نهایی **/
            $table->boolean('confirm_information')->default(false);
            $table->boolean('allow_matching')->default(false);

            /** وضعیت بررسی (پیشنهادی) **/
            $table->enum('status', ['pending', 'approved', 'rejected'])
                  ->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_applications');
    }
};
