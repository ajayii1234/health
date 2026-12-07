<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_submissions', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('organisation')->nullable();
            $table->string('job_title')->nullable();
            $table->string('email');
            $table->string('phone_number')->nullable();
            $table->string('country')->nullable();
            $table->string('organisation_type');
            $table->string('enquiry_topic');
            $table->string('facility_size')->nullable();
            $table->string('estimated_units')->nullable();
            $table->string('preferred_contact')->nullable();
            $table->string('estimated_budget')->nullable();
            $table->string('procurement_timeline')->nullable();
            $table->text('project_details');
            $table->string('status')->default('new');
            $table->timestamp('handled_at')->nullable();
            $table->boolean('privacy_consent')->default(false);
            $table->boolean('marketing_consent')->default(false);
            $table->string('ip_address')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_submissions');
    }
};
