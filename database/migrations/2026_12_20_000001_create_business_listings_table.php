<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('business_listings')) {
            Schema::create('business_listings', function (Blueprint $table) {
                $table->id();
                $table->string('business_name', 160);
                $table->string('slug', 180)->unique();
                $table->string('category', 60)->index(); // Restaurant, Hotel, Cafe, Rooftop & Lounge
                $table->string('city', 100)->index();
                $table->string('state', 100)->default('India')->index();
                $table->string('address', 255);
                $table->text('description');
                $table->string('date_perk', 200)->nullable();
                $table->string('phone', 40)->nullable();
                $table->string('website_url', 255)->nullable();
                $table->string('google_maps_url', 500)->nullable();
                $table->string('owner_email', 180)->nullable()->index();
                $table->string('manage_token', 64)->index();
                $table->decimal('rating_avg', 3, 2)->default(4.80);
                $table->unsignedInteger('review_count')->default(0);
                $table->boolean('is_verified')->default(true);
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();

                $table->index(['city', 'is_active', 'category'], 'idx_business_city_active_cat');
            });
        }

        if (! Schema::hasTable('business_reviews')) {
            Schema::create('business_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('business_listing_id')->constrained('business_listings')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('reviewer_name', 120);
                $table->unsignedTinyInteger('rating');
                $table->text('review_text');
                $table->boolean('is_approved')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Preserve business directory & review records
    }
};
