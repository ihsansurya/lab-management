<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');

            $table->enum('category', [
                'Jaringan',
                'Komputer',
                'Multimedia',
                'IoT'
            ]);

            $table->unsignedInteger('total_stock');
            $table->unsignedInteger('available_stock');

            $table->enum('condition', [
                'baik',
                'rusak_ringan',
                'rusak_berat',
                'maintenance'
            ])->default('baik');

            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['category', 'condition']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};