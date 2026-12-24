<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('title');
            $table->json('subtitle')->nullable();
            $table->json('body')->nullable();
            $table->json('content')->nullable();
            $table->json('seo')->nullable();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('key')->nullable()->unique();
            $table->json('title');
            $table->json('slug');
            $table->string('icon', 64)->nullable();
            $table->json('excerpt')->nullable();
            $table->json('problem')->nullable();
            $table->json('approach')->nullable();
            $table->json('outcome')->nullable();
            $table->json('industries')->nullable();
            $table->json('deliverables')->nullable();
            $table->json('process')->nullable();
            $table->json('highlights')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 16)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('sort')->default(0)->index();
            $table->json('seo')->nullable();
            $table->timestamps();
        });

        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->json('position');
            $table->json('bio')->nullable();
            $table->string('credentials')->nullable();
            $table->string('email')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->boolean('is_leadership')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->json('quote');
            $table->string('author_name');
            $table->json('author_role')->nullable();
            $table->string('company')->nullable();
            $table->unsignedTinyInteger('rating')->default(5);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('testimonial_id')->nullable()->constrained()->nullOnDelete();
            $table->json('title');
            $table->json('slug');
            $table->string('client_name');
            $table->json('industry')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->json('duration')->nullable();
            $table->json('summary')->nullable();
            $table->json('challenge')->nullable();
            $table->json('solution')->nullable();
            $table->json('body')->nullable();
            $table->json('results')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 16)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('sort')->default(0)->index();
            $table->json('seo')->nullable();
            $table->timestamps();
        });

        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type', 24)->default('client')->index();
            $table->json('description')->nullable();
            $table->json('industry')->nullable();
            $table->string('url')->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->nullable()->constrained()->cascadeOnDelete();
            $table->json('question');
            $table->json('answer');
            $table->boolean('is_visible')->default(true);
            $table->unsignedInteger('sort')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('post_categories', function (Blueprint $table) {
            $table->id();
            $table->json('name');
            $table->json('slug');
            $table->json('description')->nullable();
            $table->unsignedInteger('sort')->default(0)->index();
            $table->timestamps();
        });

        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('team_members')->nullOnDelete();
            $table->json('title');
            $table->json('slug');
            $table->json('excerpt')->nullable();
            $table->json('body')->nullable();
            $table->unsignedSmallInteger('reading_time')->default(1);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('views')->default(0);
            $table->string('status', 16)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->json('seo')->nullable();
            $table->timestamps();
        });

        Schema::create('job_openings', function (Blueprint $table) {
            $table->id();
            $table->json('title');
            $table->json('slug');
            $table->json('department')->nullable();
            $table->string('location')->nullable();
            $table->string('employment_type', 24)->default('full_time');
            $table->string('work_mode', 16)->default('hybrid');
            $table->string('salary_range')->nullable();
            $table->json('summary')->nullable();
            $table->json('body')->nullable();
            $table->date('closes_at')->nullable();
            $table->string('status', 16)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->unsignedInteger('sort')->default(0)->index();
            $table->json('seo')->nullable();
            $table->timestamps();
        });

        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_opening_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->text('cover_letter')->nullable();
            $table->string('status', 24)->default('new')->index();
            $table->text('notes')->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->string('locale', 5)->default('id');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
        });

        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('company')->nullable();
            $table->string('position')->nullable();
            $table->string('company_size', 24)->nullable();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->json('needs')->nullable();
            $table->string('budget', 32)->nullable();
            $table->string('timeline', 32)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 24)->default('new')->index();
            $table->integer('sort')->default(0); // bertanda: prospek baru disisipkan di atas (sort negatif)
            $table->string('source', 32)->default('website')->index();
            $table->json('utm')->nullable();
            $table->string('landing_page')->nullable();
            $table->string('referrer')->nullable();
            $table->string('locale', 5)->default('id');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('value_estimate')->nullable();
            $table->timestamp('last_contacted_at')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });

        Schema::create('lead_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type', 16)->default('note');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['lead_notes', 'leads', 'job_applications', 'job_openings', 'posts', 'post_categories', 'faqs', 'clients', 'case_studies', 'testimonials', 'team_members', 'services', 'pages', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
