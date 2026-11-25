<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('investment_requests', function (Blueprint $table) {
            $table->id();

            /** بخش ۱: اطلاعات پایه **/
            $table->string('business_name');
            $table->enum('applicant_type', ['individual', 'legal']);
            $table->string('national_id')->nullable();
            $table->string('manager_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('province');
            $table->string('city');
            $table->string('website')->nullable();

            /** بخش ۲: وضعیت حقوقی **/
            $table->enum('registration_status', ['not_registered', 'in_progress', 'registered']);
            $table->enum('company_type', ['llc', 'private_joint_stock', 'cooperative', 'other'])
                  ->nullable();
            $table->year('foundation_year')->nullable();

            /** بخش ۳: معرفی کسب‌وکار **/
            $table->string('activity_field');
            $table->text('idea_description');
            $table->text('problem_statement');
            $table->text('competitive_advantage');

            /** بخش ۴: مرحله فعلی **/
            $table->enum('business_stage', ['idea', 'mvp', 'selling', 'scaling']);
            $table->bigInteger('monthly_revenue')->nullable();

            /** بخش ۵: تیم **/
            $table->integer('team_size')->nullable();
            $table->text('team_background')->nullable();
            $table->enum('team_type', ['full_time', 'part_time'])->nullable();

            /** بخش ۶: سرمایه‌پذیری **/
            $table->bigInteger('required_capital');
            $table->text('investment_goal');
            $table->json('investment_usage'); // توسعه محصول، بازاریابی، ...
            $table->enum('investment_method', ['partnership', 'equity', 'hybrid']);
            $table->decimal('offered_equity', 5, 2)->nullable();

            /** بخش ۷: مالی **/
            $table->enum('profitability_time', ['less_1_year', '1_3_years', 'more_3_years']);
            $table->string('revenue_model');
            $table->decimal('expected_roi', 5, 2)->nullable();

            /** بخش ۸: بازار **/
            $table->enum('target_market', ['b2b', 'b2c', 'b2g']);
            $table->string('market_size')->nullable();
            $table->text('scalability_plan')->nullable();

            /** بخش ۹: ریسک **/
            $table->text('risks')->nullable();
            $table->json('non_financial_needs')->nullable();

            /** بخش ۱۱: تعهدات **/
            $table->boolean('confirm_information')->default(false);
            $table->boolean('accept_rules')->default(false);
            $table->boolean('allow_verification')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_requests');
    }
};
