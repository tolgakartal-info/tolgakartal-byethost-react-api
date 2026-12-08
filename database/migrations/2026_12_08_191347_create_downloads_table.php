<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('downloads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('file_type_id')->constrained('file_types');
            $table->foreignId('file_category_id')->constrained('file_categories');
            $table->string('title');
            $table->text('url');
            $table->double('size'); // veya hassas basamak için: $table->decimal('size', 10, 2);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('downloads');
    }
};
