<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Cart;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate:fresh --seed');
    }

    /** @test */
    public function can_get_menu_items()
    {
        MenuItem::factory()->count(5)->create();

        $response = $this->getJson('/api/menus');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    '*' => [
                        'id',
                        'name',
                        'price',
                        'category',
                        'description',
                        'is_available',
                        'image_url'
                    ]
                ]);

        $this->assertGreaterThan(0, count($response->json()));
    }

    /** @test */
    public function can_get_active_promotions()
    {
        $response = $this->getJson('/api/promotions/active');

        // Peut retourner 200 même si pas de promotions
        $response->assertStatus(200);
    }

    /** @test */
    public function can_get_cookie_info()
    {
        $response = $this->getJson('/api/cookies/info');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'necessary',
                    'analytics',
                    'marketing',
                    'preferences'
                ]);
    }

    /** @test */
    public function can_add_item_to_cart()
    {
        $user = User::factory()->create();
        $menuItem = MenuItem::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $cartData = [
            'menu_item_id' => $menuItem->id,
            'quantity' => 2,
            'special_instructions' => 'Sans oignons'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/cart/add', $cartData);

        $response->assertStatus(201)
                ->assertJson(['message' => 'Plat ajouté au panier']);

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'menu_item_id' => $menuItem->id,
            'quantity' => 2
        ]);
    }

    /** @test */
    public function can_get_user_orders()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        Order::factory()->count(3)->create(['user_id' => $user->id]);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/commandes');

        $response->assertStatus(200)
                ->assertJsonCount(3);
    }

    /** @test */
    public function can_get_user_loyalty_points()
    {
        $user = User::factory()->create(['loyalty_points' => 150]);
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/user/points');

        $response->assertStatus(200)
                ->assertJson(['loyalty_points' => 150]);
    }

    /** @test */
    public function can_get_user_notifications()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/notifications/unread');

        $response->assertStatus(200);
    }

    /** @test */
    public function can_get_top_customers_stats()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/stats/top-customers');

        $response->assertStatus(200);
    }

    /** @test */
    public function can_place_order()
    {
        $user = User::factory()->create();
        $menuItem = MenuItem::factory()->create(['price' => 1500]);
        $token = $user->createToken('test-token')->plainTextToken;

        // Ajouter un item au panier
        Cart::factory()->create([
            'user_id' => $user->id,
            'menu_item_id' => $menuItem->id,
            'quantity' => 2
        ]);

        $orderData = [
            'delivery_address' => 'Résidence La Terrasse, Yansoki',
            'comment' => 'Sans oignons'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/order', $orderData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'order' => [
                        'id',
                        'user_id',
                        'total_amount',
                        'status'
                    ]
                ]);

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'status' => 'en préparation'
        ]);
    }

    /** @test */
    public function can_create_complaint()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $complaintData = [
            'subject' => 'Problème avec ma commande',
            'message' => 'Ma commande était froide quand elle est arrivée',
            'order_id' => null
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/complaints', $complaintData);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'complaint' => [
                        'id',
                        'user_id',
                        'subject',
                        'message',
                        'status'
                    ]
                ]);

        $this->assertDatabaseHas('complaints', [
            'user_id' => $user->id,
            'subject' => 'Problème avec ma commande'
        ]);
    }

    /** @test */
    public function can_get_user_complaints()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/complaints/me');

        $response->assertStatus(200);
    }

    /** @test */
    public function can_generate_referral_code()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/referral/generate');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'referral_code'
                ]);

        $this->assertNotNull($user->fresh()->referral_code);
    }

    /** @test */
    public function can_use_referral_code()
    {
        $referrer = User::factory()->create(['referral_code' => 'TEST1234']);
        $newUser = User::factory()->create();
        $token = $newUser->createToken('test-token')->plainTextToken;

        $referralData = [
            'code' => 'TEST1234'
        ];

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/referral/use', $referralData);

        $response->assertStatus(200)
                ->assertJson(['message' => 'Code de parrainage utilisé avec succès']);
    }

    /** @test */
    public function can_get_referral_stats()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/referral/stats');

        $response->assertStatus(200);
    }

    /** @test */
    public function can_get_referral_list()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->getJson('/api/referral/list');

        $response->assertStatus(200);
    }

    /** @test */
    public function can_set_cookie_consent()
    {
        $consentData = [
            'necessary' => true,
            'analytics' => false,
            'marketing' => true
        ];

        $response = $this->postJson('/api/cookies/consent', $consentData);

        $response->assertStatus(200)
                ->assertJson(['message' => 'Consentement enregistré avec succès']);
    }

    /** @test */
    public function can_get_cookie_consent()
    {
        $response = $this->getJson('/api/cookies/consent');

        $response->assertStatus(200);
    }

    /** @test */
    public function protected_routes_require_authentication()
    {
        $protectedRoutes = [
            ['GET', '/api/user/points'],
            ['GET', '/api/commandes'],
            ['GET', '/api/notifications/unread'],
            ['POST', '/api/cart/add'],
            ['POST', '/api/order'],
            ['GET', '/api/complaints/me'],
            ['POST', '/api/complaints']
        ];

        foreach ($protectedRoutes as [$method, $route]) {
            $response = $this->json($method, $route);
            $response->assertStatus(401);
        }
    }

    /** @test */
    public function public_routes_do_not_require_authentication()
    {
        $publicRoutes = [
            ['GET', '/api/menus'],
            ['GET', '/api/promotions/active'],
            ['GET', '/api/cookies/info'],
            ['GET', '/api/cookies/consent']
        ];

        foreach ($publicRoutes as [$method, $route]) {
            $response = $this->json($method, $route);
            $response->assertStatus(200);
        }
    }
}
