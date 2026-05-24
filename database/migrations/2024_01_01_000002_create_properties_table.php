<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 15, 2);
            $table->enum('price_type', ['sale', 'rent'])->default('sale');
            $table->string('address');
            $table->string('city');
            $table->string('province');
            $table->string('postal_code')->nullable();
            $table->decimal('land_area', 10, 2)->comment('m²');
            $table->decimal('building_area', 10, 2)->comment('m²');
            $table->integer('bedrooms')->default(0);
            $table->integer('bathrooms')->default(0);
            $table->integer('floors')->default(1);
            $table->integer('garage')->default(0);
            $table->integer('electricity')->nullable()->comment('Watt');
            $table->string('water_source')->nullable();
            $table->boolean('wifi_available')->default(false);
            $table->enum('furnished_status', ['unfurnished', 'semi_furnished', 'fully_furnished'])->default('unfurnished');
            $table->enum('property_condition', ['new', 'good', 'fair', 'needs_renovation'])->default('good');
            $table->enum('certificate_type', ['SHM', 'HGB', 'SHSRS', 'Girik', 'Other'])->default('SHM');
            $table->boolean('legal_status')->default(true);
            $table->boolean('imb_status')->default(false);
            $table->boolean('tax_status')->default(true);
            $table->boolean('mortgage_available')->default(true);
            $table->json('nearby_facilities')->nullable();
            $table->json('advantages')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('google_maps_embed')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('agent_name')->nullable();
            $table->string('agent_phone')->nullable();
            $table->string('agent_email')->nullable();
            $table->enum('status', ['active', 'sold', 'pending', 'inactive'])->default('active');
            $table->boolean('featured')->default(false);
            $table->integer('views')->default(0);
            $table->integer('year_built')->nullable();
            $table->string('kitchen')->nullable();
            $table->string('living_room')->nullable();
            $table->string('dining_room')->nullable();
            $table->string('carport')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
