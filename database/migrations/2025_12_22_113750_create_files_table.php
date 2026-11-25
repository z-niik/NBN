<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('files', function (Blueprint $table) {
            $table->id();

            // polymorphic relation
            $table->nullableMorphs('fileable');
            // fileable_type
            // fileable_id

            // دسته‌بندی فایل
            $table->string('category')->index();

            // اطلاعات فایل
            $table->string('original_name')->nullable();
            $table->string('file_path');
            $table->string('mime_type')->nullable();
            $table->bigInteger('file_size')->nullable();

            // سطح دسترسی فایل
            $table->enum('visibility', [
                'admin',        // فقط ادمین
                'owner',        // صاحب فرم
                'shared',       // قابل مشاهده برای طرف مقابل
                'public'        // عمومی
            ])->default('admin');

            // آپلودکننده
            $table->foreignId('uploaded_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
