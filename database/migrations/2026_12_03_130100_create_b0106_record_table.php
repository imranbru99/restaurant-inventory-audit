<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0106_record', function (Blueprint $table) {
            $table->id();
            $table->string('sku_code');
            $table->string('bin_code');
            $table->unsignedInteger('on_hand')->default(0);
            $table->string('barcode_value');
            $table->decimal('balance_due', 12, 2)->default(0);
            $table->string('source_name');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0106_record');
    }
};
