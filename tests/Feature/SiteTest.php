<?php

namespace Tests\Feature;

use AltchaOrg\Altcha\Algorithm\Pbkdf2;
use AltchaOrg\Altcha\Challenge;
use AltchaOrg\Altcha\Payload;
use AltchaOrg\Altcha\SolveChallengeOptions;
use AltchaOrg\Altcha\Altcha;
use App\Mail\OrderRequest;
use App\Models\Artist;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\Captcha;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    private function solvedCaptcha(): string
    {
        $challenge = Challenge::fromArray(Captcha::challenge());
        $solution = (new Altcha)->solveChallenge(new SolveChallengeOptions($challenge, new Pbkdf2));

        return (new Payload($challenge, $solution))->toBase64();
    }

    public function test_public_pages_render(): void
    {
        foreach (['/', '/artists', '/shop', '/events', '/about', '/contact', '/cart', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_shop_position_beats_release_date(): void
    {
        Product::create(['name' => 'Newer', 'category' => 'merch', 'released_on' => '2026-01-01']);
        Product::create(['name' => 'Older', 'category' => 'merch', 'released_on' => '2020-01-01']);
        Product::create(['name' => 'Pinned', 'category' => 'merch', 'position' => 1]);

        $this->assertSame(['Pinned', 'Newer', 'Older'], Product::shopOrder()->pluck('name')->all());
    }

    public function test_order_request_is_saved_and_mailed_and_captcha_cannot_be_replayed(): void
    {
        Mail::fake();
        $shirt = Product::create(['name' => 'Shirt', 'category' => 'merch', 'price' => 200, 'sizes' => 'S, M']);

        $this->post('/cart', ['product' => $shirt->id, 'size' => 'XXL'])->assertSessionHasErrors('size');
        $this->post('/cart', ['product' => $shirt->id, 'size' => 'M']);
        $this->post('/cart', ['product' => $shirt->id, 'size' => 'M']);

        $form = ['name' => 'Kim', 'address' => 'Street 1', 'email' => 'kim@example.com'];
        $this->post('/checkout', $form)->assertSessionHasErrors('altcha');
        $this->assertSame(0, Order::count());

        $captcha = $this->solvedCaptcha();
        $this->post('/checkout', $form + ['altcha' => $captcha])->assertSessionHasNoErrors();

        $this->assertSame(2, Order::sole()->items[0]['qty']);
        $this->assertNotNull(Order::sole()->mailed_at);
        Mail::assertSent(OrderRequest::class, fn ($mail) => $mail->hasTo('info@inatbakat.se') && $mail->hasReplyTo('kim@example.com'));
        $this->assertFalse(Captcha::verify($captcha));
    }

    public function test_admin_is_locked_and_can_manage_content(): void
    {
        Storage::fake('public');
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->post('/admin/artists', ['name' => 'Nope'])->assertRedirect('/admin/login');

        $this->actingAs(User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'a-long-password']));
        foreach (['news', 'artists', 'releases', 'products', 'events', 'pages'] as $type) {
            $this->get("/admin/$type")->assertOk();
        }
        foreach (['news', 'artists', 'releases', 'products', 'events'] as $type) {
            $this->get("/admin/$type/create")->assertOk();
        }
        $this->get('/admin/pages/create')->assertNotFound();

        $this->post('/admin/artists', ['name' => 'Gentle Touch', 'image' => UploadedFile::fake()->image('a.jpg', 3000, 2000)])
            ->assertSessionHasNoErrors();
        $artist = Artist::sole();
        $this->assertSame('gentle-touch', $artist->slug);
        $this->assertStringEndsWith('_1400x933.webp', $artist->image);
        Storage::disk('public')->assertExists($artist->image);

        $this->post('/admin/releases', [
            'title' => 'Part 3', 'artist_id' => $artist->id, 'released_on' => '2026-01-01',
            'bandcamp' => '<iframe src="https://bandcamp.com/EmbeddedPlayer/album=123/x/" onload="alert(1)"></iframe>',
        ])->assertSessionHasNoErrors();
        $this->get('/artists/gentle-touch')->assertOk()->assertSee('EmbeddedPlayer/album=123/', false)->assertDontSee('alert(1)', false);
        $this->post('/admin/releases', ['title' => 'Part 4', 'artist_id' => $artist->id, 'released_on' => '2026-06-01', 'bandcamp' => 'album=456'])
            ->assertSessionHasNoErrors();
        $this->get('/artists/gentle-touch')->assertSee('album=123/', false)->assertSee('album=456/', false);
        $this->get('/admin/artists/'.$artist->id)->assertOk()->assertSee('Part 3')->assertSee('Part 4');
        $this->get('/admin/releases/create?artist_id='.$artist->id)->assertSee('value="'.$artist->id.'" selected', false);

        $this->delete('/admin/artists/'.$artist->id);
        Storage::disk('public')->assertMissing($artist->image);
    }

    public function test_captcha_fetches_do_not_use_up_the_checkout_limit(): void
    {
        for ($i = 0; $i < 12; $i++) {
            $this->get('/altcha')->assertOk();
        }
        $this->post('/checkout', [])->assertStatus(302);
    }

    public function test_scheduled_posts_appear_at_their_time(): void
    {
        $this->actingAs(User::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'a-long-password']));
        $this->travelTo('2027-01-01 12:00');
        $this->post('/admin/news', ['published_at' => '2027-01-01T18:00', 'body' => 'Tonight!'])->assertSessionHasNoErrors();

        $this->get('/admin/news')->assertSee('Scheduled');
        $this->get('/')->assertDontSee('Tonight!');
        $this->travelTo('2027-01-01 18:01');
        $this->get('/')->assertSee('Tonight!');
    }

    public function test_markdown_cannot_inject_html(): void
    {
        $html = \App\Support\Content::markdown('<script>x()</script> [a](javascript:x())');
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('href="javascript', $html);
    }
}
