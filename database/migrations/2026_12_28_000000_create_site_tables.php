<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $t) {
            $t->id();
            $t->text('body');
            $t->string('image')->nullable();
            $t->date('published_on')->index();
            $t->timestamps();
        });

        Schema::create('artists', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('slug')->unique();
            $t->text('bio')->nullable();
            $t->string('image')->nullable();
            $t->string('link')->nullable();
            $t->timestamps();
        });

        Schema::create('releases', function (Blueprint $t) {
            $t->id();
            $t->foreignId('artist_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title');
            $t->date('released_on')->index();
            $t->string('image')->nullable();
            $t->text('body')->nullable();
            $t->string('bandcamp')->nullable(); // "album=123" or "track=123", never raw HTML
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('release_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name');
            $t->string('category', 20)->index();
            $t->unsignedInteger('price')->nullable(); // whole SEK
            $t->string('sizes')->nullable();          // comma separated
            $t->boolean('sold_out')->default(false);
            $t->date('released_on')->nullable();
            $t->string('image')->nullable();
            $t->text('body')->nullable();
            $t->timestamps();
        });

        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->date('starts_on')->index();
            $t->string('venue')->nullable();
            $t->text('lineup')->nullable();
            $t->text('body')->nullable();
            $t->string('image')->nullable();
            $t->timestamps();
        });

        Schema::create('texts', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->text('body');
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->text('address');
            $t->string('email');
            $t->json('items'); // snapshot, so later product edits don't rewrite old requests
            $t->timestamp('mailed_at')->nullable();
            $t->timestamps();
        });

        DB::table('texts')->insert([
            ['slug' => 'about', 'body' => "Swedish moonlight label and promoter. Introvert, dark synth pop/wave/gaze etc.\n\nNo profit, no borders, no sleep, no orders."],
            ['slug' => 'contact', 'body' => "[info@inatbakat.se](mailto:info@inatbakat.se)\n\n[Bandcamp](https://inatbakat.bandcamp.com/)"],
        ]);
    }

    public function down(): void
    {
        foreach (['orders', 'texts', 'events', 'products', 'releases', 'artists', 'posts'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
