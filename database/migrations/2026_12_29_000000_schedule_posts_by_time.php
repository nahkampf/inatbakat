<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', fn (Blueprint $t) => $t->renameColumn('published_on', 'published_at'));
        Schema::table('posts', fn (Blueprint $t) => $t->dateTime('published_at')->change());
    }

    public function down(): void
    {
        Schema::table('posts', fn (Blueprint $t) => $t->date('published_at')->change());
        Schema::table('posts', fn (Blueprint $t) => $t->renameColumn('published_at', 'published_on'));
    }
};
