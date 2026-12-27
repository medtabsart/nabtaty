<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Client;
use App\Models\Complaint;
use App\Models\Employee;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Order;
use App\Models\Product;
use App\Models\Training;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function product(array $attributes = []): Product
    {
        return Product::create($attributes + [
            'user_id' => $this->user('seller')->id,
            'category_id' => Category::firstOrCreate(['name' => 'Plantes'])->id,
            'name' => 'Olivier', 'price' => 100, 'stock' => 5, 'status' => 'active',
        ]);
    }

    public function test_public_pages_load(): void
    {
        $product = $this->product();
        $training = Training::create(['titre' => 'Irrigation', 'video_url' => 'https://youtu.be/abc123']);
        Job::create(['title' => 'Ouvrier', 'status' => 'active']);

        foreach (['/', '/products', '/products?search=Oli&category=1', "/products/{$product->id}", '/jobs', '/trainings',
            "/trainings/{$training->id}/watch", '/diagnosis', '/login', '/register', '/password/reset'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_every_page_loads_for_each_role_with_data(): void
    {
        $client = $this->user('client');
        $seller = $this->user('seller');
        $worker = $this->user('employee');
        $admin = $this->user('admin');
        $product = $this->product(['user_id' => $seller->id]);
        $this->product(['user_id' => $seller->id, 'status' => 'pending']);
        $order = Order::create(['user_id' => $client->id, 'total' => 100]);
        $order->details()->create(['product_id' => $product->id, 'quantity' => 1, 'price' => 100, 'subtotal' => 100]);
        Complaint::create(['user_id' => $client->id, 'order_id' => $order->id, 'subject' => 'S', 'message' => 'M']);
        Training::create(['titre' => 'T', 'created_by' => $admin->id]);
        $job = Job::create(['title' => 'Ouvrier', 'created_by' => $admin->id, 'status' => 'active']);
        $employee = Employee::create(['user_id' => $worker->id]);
        JobApplication::create(['job_listing_id' => $job->id, 'employee_id' => $employee->id]);

        $pages = [
            [$client, ['/client/dashboard', '/client/profile', '/client/orders', "/client/orders/{$order->id}", '/client/wishlist', '/client/complaints', '/cart', "/products/{$product->id}"]],
            [$seller, ['/seller/dashboard', '/seller/products', '/seller/products/create', "/seller/products/{$product->id}/edit", '/seller/orders']],
            [$worker, ['/employee/dashboard', '/employee/profile', '/employee/applications', '/jobs']],
            [$admin, ['/admin/dashboard', '/admin/users', '/admin/products/pending', '/admin/categories', '/admin/orders', '/admin/jobs', '/admin/trainings', '/admin/trainings/create', '/admin/complaints']],
        ];

        foreach ($pages as [$user, $urls]) {
            foreach ($urls as $url) {
                $this->actingAs($user)->get($url)->assertOk();
            }
        }

        $this->actingAs($client)->get('/admin/dashboard')->assertForbidden();
    }

    public function test_new_employee_without_profile_can_browse(): void
    {
        $worker = $this->user('employee');
        $job = Job::create(['title' => 'Ouvrier', 'status' => 'active']);

        $this->actingAs($worker)->get('/jobs')->assertOk();
        $this->actingAs($worker)->get('/employee/applications')->assertOk();
        $this->actingAs($worker)->post("/jobs/{$job->id}/apply")->assertRedirect('/employee/profile');
    }

    public function test_cart_checkout_and_cancel_keep_stock_correct(): void
    {
        $client = $this->user('client');
        $product = $this->product();

        $this->actingAs($client)->post("/cart/add/{$product->id}", ['quantity' => 2])->assertRedirect('/cart');
        $this->actingAs($client)->get('/cart')->assertOk()->assertSee('200.00');
        $this->actingAs($client)->post('/checkout', ['shipping_address' => 'A', 'shipping_city' => 'Fès', 'shipping_phone' => '06'])
            ->assertSessionHas('success');
        $this->assertSame(3, $product->fresh()->stock);

        $order = Order::firstOrFail();
        $this->actingAs($client)->post("/client/orders/{$order->id}/cancel");
        $this->assertSame(5, $product->fresh()->stock);

        $this->actingAs($this->user('admin'))->put("/admin/orders/{$order->id}", ['status' => 'pending'])->assertSessionHas('error');
        $this->assertSame('cancelled', $order->fresh()->status);
    }

    public function test_unapproved_product_cannot_be_bought(): void
    {
        $product = $this->product(['status' => 'pending']);

        $this->actingAs($this->user('client'))->post("/cart/add/{$product->id}")->assertNotFound();
        $this->actingAs($this->user('client'))->withSession(['cart' => [$product->id => ['quantity' => 1]]])
            ->post('/checkout', ['shipping_address' => 'A', 'shipping_city' => 'B', 'shipping_phone' => 'C'])
            ->assertSessionHas('error');
        $this->assertSame(0, Order::count());
    }

    public function test_seller_product_lifecycle(): void
    {
        Storage::fake('public');
        $seller = $this->user('seller');

        $this->actingAs($seller)->post('/seller/products', [
            'name' => 'Menthe', 'price' => 10, 'stock' => 3, 'images' => [UploadedFile::fake()->image('a.jpg')],
        ])->assertRedirect('/seller/products');
        $product = Product::firstOrFail();
        $this->assertSame('pending', $product->status);

        $this->actingAs($this->user('admin'))->post("/admin/products/{$product->id}/approve");
        $this->actingAs($seller)->put("/seller/products/{$product->id}", ['name' => 'Menthe', 'price' => 12, 'stock' => 9]);
        $this->assertSame('active', $product->fresh()->status);
        $this->actingAs($seller)->put("/seller/products/{$product->id}", ['name' => 'Autre', 'price' => 12, 'stock' => 9]);
        $this->assertSame('pending', $product->fresh()->status);

        // Un produit déjà commandé est archivé, l'historique reste
        $order = Order::create(['user_id' => $this->user('client')->id]);
        $order->details()->create(['product_id' => $product->id]);
        $this->actingAs($seller)->delete("/seller/products/{$product->id}");
        $this->assertSame('archived', $product->fresh()->status);
        $this->assertSame(1, $order->details()->count());
    }

    public function test_admin_manages_content(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Semences'])->assertSessionHas('success');
        $this->actingAs($admin)->post('/admin/jobs', ['title' => 'Récolte'])->assertSessionHas('success');
        $this->actingAs($admin)->post('/admin/trainings', ['titre' => 'T', 'video_url' => 'https://example.com/x'])
            ->assertSessionHasErrors('video_url');
        $this->actingAs($admin)->put("/admin/users/{$admin->id}/role", ['role' => 'client']);
        $this->assertSame('admin', $admin->fresh()->role);
    }

    public function test_complaint_cannot_reference_another_users_order(): void
    {
        $order = Order::create(['user_id' => $this->user('client')->id]);

        $this->actingAs($this->user('client'))
            ->post('/client/complaints', ['subject' => 'S', 'message' => 'M', 'order_id' => $order->id])
            ->assertSessionHasErrors('order_id');
    }

    public function test_password_reset_works_end_to_end(): void
    {
        Notification::fake();
        $user = $this->user('client');

        $this->post('/password/email', ['email' => $user->email])->assertSessionHas('status');
        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $this->get("/password/reset/{$notification->token}?email={$user->email}")->assertOk();
            $this->post('/password/reset', [
                'token' => $notification->token, 'email' => $user->email,
                'password' => 'nouveau-mdp-123', 'password_confirmation' => 'nouveau-mdp-123',
            ])->assertRedirect('/login');

            return true;
        });
        $this->post('/login', ['email' => $user->email, 'password' => 'nouveau-mdp-123'])->assertRedirect('/');
    }

    public function test_diagnosis_sends_key_in_header_and_shows_result(): void
    {
        config(['services.gemini.key' => 'test-key']);
        Http::fake(['*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => '{"plant_identification":{"plant_name":"Tomate"}}']]]]]])]);

        $this->post('/diagnosis', ['description' => 'feuilles jaunes'])->assertOk()->assertSee('Tomate');
        Http::assertSent(fn ($request) => $request->hasHeader('x-goog-api-key', 'test-key') && !str_contains($request->url(), 'test-key'));
    }
}
