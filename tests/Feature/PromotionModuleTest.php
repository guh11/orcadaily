<?php

namespace Tests\Feature;

use App\Models\ProductReview;
use App\Models\Products;
use App\Models\Promotion;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PromotionModuleTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attributes = []): Products
    {
        return Products::create($attributes + [
            'category_name' => 'Ayam',
            'name' => 'Frozen Food Ayam',
            'description' => 'Ayam beku siap goreng.',
            'price' => 20000,
            'stock' => 30,
            'weight_gram' => 200,
            'image' => 'img',
        ]);
    }

    private function promotion(Products $product, array $attributes = []): Promotion
    {
        return Promotion::create($attributes + [
            'product_id' => $product->id,
            'title' => 'Promo Uji',
            'type' => 'flash_sale',
            'discount_type' => 'percentage',
            'discount_value' => 25,
            'flash_stock' => 20,
            'sold_count' => 5,
            'start_date' => now()->subHour(),
            'end_date' => now()->addHours(3),
            'is_active' => true,
        ]);
    }

    private int $userCounter = 0;

    private function admin(): User
    {
        return $this->makeUser(['role' => 'admin', 'name' => 'Admin Test']);
    }

    private function customer(array $attributes = []): User
    {
        return $this->makeUser($attributes + ['role' => 'customer', 'name' => 'Customer Test']);
    }

    private function makeUser(array $attributes): User
    {
        $this->userCounter++;

        return User::create($attributes + [
            'email' => "user{$this->userCounter}@example.test",
            'password' => 'secret123',
        ]);
    }

    public function test_promotion_price_and_stock_are_calculated(): void
    {
        $promotion = $this->promotion($this->product());

        $this->assertSame(15000.0, $promotion->promo_price);
        $this->assertSame(25, $promotion->discount_percent);
        $this->assertSame(15, $promotion->remaining_stock);
        $this->assertSame(25, $promotion->sold_percent);

        $fixed = $this->promotion($promotion->product, ['discount_type' => 'fixed', 'discount_value' => 5000]);
        $this->assertSame(15000.0, $fixed->promo_price);
    }

    public function test_voucher_discount_respects_minimum_and_cap(): void
    {
        $voucher = Voucher::create([
            'code' => ' orcahijau ',
            'description' => 'Diskon 20%',
            'discount_type' => 'percentage',
            'discount_value' => 20,
            'min_purchase' => 50000,
            'max_discount' => 15000,
            'quota' => 10,
            'valid_until' => now()->addWeek(),
            'is_active' => true,
        ]);

        $this->assertSame('ORCAHIJAU', $voucher->code);
        $this->assertSame(0.0, $voucher->discountFor(40000));
        $this->assertSame(10000.0, $voucher->discountFor(50000));
        $this->assertSame(15000.0, $voucher->discountFor(200000));
    }

    public function test_promo_page_lists_active_deals_and_vouchers(): void
    {
        $product = $this->product();
        $this->promotion($product);
        $this->promotion($product, ['title' => 'Deal', 'type' => 'deal_of_the_day', 'flash_stock' => null]);
        $this->promotion($product, ['title' => 'Spesial', 'type' => 'special_promo', 'flash_stock' => null]);
        $this->promotion($product, ['title' => 'Kedaluwarsa', 'type' => 'special_promo', 'end_date' => now()->subDay()]);

        Voucher::create([
            'code' => 'HEMATBATAM', 'description' => 'Potongan', 'discount_type' => 'fixed', 'discount_value' => 15000,
            'quota' => 5, 'valid_until' => now()->addDay(), 'is_active' => true,
        ]);
        Voucher::create([
            'code' => 'SUDAHHABIS', 'description' => 'Habis', 'discount_type' => 'fixed', 'discount_value' => 1000,
            'quota' => 1, 'used_count' => 1, 'valid_until' => now()->addDay(), 'is_active' => true,
        ]);

        $this->get('/promo')
            ->assertOk()
            ->assertSee('FLASH SALE EKSKLUSIF')
            ->assertSee('data-promo-countdown', false)
            ->assertSee('Deal of the Day')
            ->assertSee('HEMATBATAM')
            ->assertDontSee('SUDAHHABIS')
            ->assertSee('Salin Kode');
    }

    public function test_home_shows_flash_sale_and_only_featured_testimonials(): void
    {
        $product = $this->product();
        $this->promotion($product);

        $featured = ProductReview::create([
            'product_id' => $product->id, 'user_id' => $this->customer(['name' => 'Dina Novita'])->id,
            'rating' => 5, 'comment' => 'Enak sekali dan praktis.', 'is_featured' => true,
        ]);
        ProductReview::create([
            'product_id' => $product->id, 'user_id' => $this->customer()->id,
            'rating' => 4, 'comment' => 'Ulasan biasa tanpa sematan.', 'is_featured' => false,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('FLASH SALE EKSKLUSIF')
            ->assertSee('Testimoni Pelanggan')
            ->assertSee($featured->comment)
            ->assertDontSee('Ulasan biasa tanpa sematan.');
    }

    public function test_product_page_shows_review_summary_and_login_prompt_for_guests(): void
    {
        $product = $this->product();
        ProductReview::create(['product_id' => $product->id, 'user_id' => $this->customer()->id, 'rating' => 5, 'comment' => 'Mantap sekali rasanya.']);
        ProductReview::create(['product_id' => $product->id, 'user_id' => $this->customer()->id, 'rating' => 4, 'comment' => 'Cukup enak dan empuk.']);

        $this->get(route('products.show', $product->id))
            ->assertOk()
            ->assertSee('4.5')
            ->assertSee('Berdasarkan 2 ulasan')
            ->assertSee('Masuk untuk Mengulas');
    }

    public function test_user_can_review_once_and_edit_it(): void
    {
        $product = $this->product();
        $user = $this->customer();

        $this->actingAs($user)
            ->post(route('products.reviews.store', $product->id), ['rating' => 5, 'comment' => 'Bumbunya meresap banget.'])
            ->assertRedirect(route('products.show', $product->id) . '#ulasan');

        ProductReview::first()->update(['is_featured' => true]);

        $this->actingAs($user)
            ->post(route('products.reviews.store', $product->id), ['rating' => 3, 'comment' => 'Setelah dicoba lagi ternyata biasa.'])
            ->assertSessionHas('review_success', 'Ulasanmu berhasil diperbarui.');

        $this->assertDatabaseCount('product_reviews', 1);
        $this->assertDatabaseHas('product_reviews', ['rating' => 3, 'is_featured' => false]);
    }

    public function test_review_validation_and_guest_restriction(): void
    {
        $product = $this->product();

        $this->post(route('products.reviews.store', $product->id), ['rating' => 5, 'comment' => 'Tanpa login tidak boleh.'])
            ->assertRedirect(route('login'));

        $this->actingAs($this->customer())
            ->post(route('products.reviews.store', $product->id), ['rating' => 9, 'comment' => 'pendek'])
            ->assertSessionHasErrors(['rating', 'comment']);
    }

    public function test_admin_can_manage_promotions(): void
    {
        $product = $this->product();
        $admin = $this->admin();
        $payload = [
            'product_id' => $product->id,
            'title' => 'Flash Sale Ayam',
            'type' => 'flash_sale',
            'discount_type' => 'percentage',
            'discount_value' => 30,
            'flash_stock' => 12,
            'start_date' => now()->format('Y-m-d\TH:i'),
            'end_date' => now()->addDay()->format('Y-m-d\TH:i'),
            'is_active' => 1,
        ];

        $this->actingAs($admin)->get(route('admin.promotions.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.promotions.create'))->assertOk();
        $this->actingAs($admin)->post(route('admin.promotions.store'), $payload)->assertRedirect(route('admin.promotions.index'));

        $promotion = Promotion::firstOrFail();
        $this->assertTrue($promotion->is_active);

        $this->actingAs($admin)->get(route('admin.promotions.edit', $promotion))->assertOk();
        $this->actingAs($admin)
            ->put(route('admin.promotions.update', $promotion), array_merge($payload, ['type' => 'special_promo', 'flash_stock' => 99, 'is_active' => 0]))
            ->assertRedirect(route('admin.promotions.index'));

        $promotion->refresh();
        $this->assertSame('special_promo', $promotion->type);
        $this->assertNull($promotion->flash_stock);
        $this->assertFalse($promotion->is_active);

        $this->actingAs($admin)->delete(route('admin.promotions.destroy', $promotion))->assertRedirect();
        $this->assertDatabaseCount('promotions', 0);
    }

    public function test_promotion_validation_rules(): void
    {
        $product = $this->product();

        $this->actingAs($this->admin())
            ->post(route('admin.promotions.store'), [
                'product_id' => $product->id, 'title' => 'X', 'type' => 'flash_sale',
                'discount_type' => 'percentage', 'discount_value' => 150,
                'start_date' => now()->addDay()->format('Y-m-d\TH:i'), 'end_date' => now()->format('Y-m-d\TH:i'),
            ])
            ->assertSessionHasErrors(['flash_stock', 'discount_value', 'end_date']);
    }

    public function test_admin_can_manage_vouchers(): void
    {
        $admin = $this->admin();
        $payload = [
            'code' => 'orcahijau', 'description' => 'Diskon 20%', 'discount_type' => 'percentage', 'discount_value' => 20,
            'min_purchase' => 50000, 'max_discount' => 25000, 'quota' => 100,
            'valid_until' => now()->addMonth()->format('Y-m-d\TH:i'), 'is_active' => 1,
        ];

        $this->actingAs($admin)->post(route('admin.vouchers.store'), $payload)->assertRedirect(route('admin.vouchers.index'));
        $this->assertDatabaseHas('vouchers', ['code' => 'ORCAHIJAU']);

        $this->actingAs($admin)->post(route('admin.vouchers.store'), $payload)->assertSessionHasErrors('code');

        $voucher = Voucher::firstOrFail();
        $voucher->update(['used_count' => 20]);

        $this->actingAs($admin)->get(route('admin.vouchers.index'))->assertOk()->assertSee('ORCAHIJAU');
        $this->actingAs($admin)->put(route('admin.vouchers.update', $voucher), array_merge($payload, ['quota' => 10]))
            ->assertSessionHasErrors('quota');
        $this->actingAs($admin)->put(route('admin.vouchers.update', $voucher), array_merge($payload, ['quota' => 150]))
            ->assertRedirect(route('admin.vouchers.index'));
        $this->assertSame(150, $voucher->refresh()->quota);
    }

    public function test_admin_can_moderate_reviews(): void
    {
        $product = $this->product();
        $review = ProductReview::create([
            'product_id' => $product->id, 'user_id' => $this->customer(['name' => 'Rizal Santoso'])->id,
            'rating' => 5, 'comment' => 'Pengiriman cepat dan rapi.',
        ]);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.reviews.index', ['q' => 'Rizal']))->assertOk()->assertSee('Pengiriman cepat');

        $this->actingAs($admin)->patch(route('admin.reviews.featured', $review))->assertRedirect();
        $this->assertTrue($review->refresh()->is_featured);

        $this->actingAs($admin)->delete(route('admin.reviews.destroy', $review))->assertRedirect();
        $this->assertDatabaseCount('product_reviews', 0);
    }

    public function test_customer_cannot_access_admin_modules(): void
    {
        $customer = $this->customer();

        $this->actingAs($customer)->get(route('admin.promotions.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.vouchers.index'))->assertForbidden();
        $this->actingAs($customer)->get(route('admin.reviews.index'))->assertForbidden();
    }

    public function test_integrated_catalog_auth_and_admin_dashboard_render(): void
    {
        $product = $this->product();

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Katalog Menu Orca Daily')
            ->assertSee($product->name);

        $this->get(route('login'))->assertOk()->assertSee('Masuk');
        $this->get(route('register'))->assertOk()->assertSee('Daftar Sekarang');

        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Overview');

        $this->actingAs($this->admin())
            ->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Manajemen Katalog');
    }
}
