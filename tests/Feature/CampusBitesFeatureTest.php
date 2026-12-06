<?php

namespace Tests\Feature;

use App\Models\Canteen;
use App\Models\Menu;
use App\Models\MenuRating;
use App\Models\Order;
use App\Models\PickupSlot;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CampusBitesFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_create_an_account_and_sign_back_in(): void
    {
        $this->post('/student/login', [
            'student_name' => 'Marsha Alya',
            'student_id_number' => '6625600099',
            'password' => 'secret123',
        ])->assertRedirect(route('home'));

        $student = Student::where('nim', '6625600099')->firstOrFail();

        $this->assertSame('Marsha Alya', $student->name);
        $this->assertTrue(Hash::check('secret123', $student->password));
        $this->assertSame($student->id, session('student_account_id'));

        $this->post('/student/logout')->assertRedirect(route('home'));
        $this->assertNull(session('student_account_id'));

        $this->post('/student/login', [
            'student_id_number' => '6625600099',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('password');

        $this->post('/student/login', [
            'student_id_number' => '6625600099',
            'password' => 'secret123',
        ])->assertRedirect(route('home'));

        $this->assertSame($student->id, session('student_account_id'));
    }

    public function test_owner_login_uses_hashed_password_and_username(): void
    {
        $canteen = $this->makeCanteen([
            'owner_username' => 'owner-pojok',
            'owner_password' => Hash::make('owner-secret'),
        ]);

        $this->post('/owner/login', [
            'username' => 'owner-pojok',
            'password' => 'owner-secret',
        ])->assertRedirect(route('owner.dashboard'));

        $this->assertSame($canteen->id, session('owner_canteen_id'));

        $this->post('/owner/logout')->assertRedirect(route('owner.login'));
        $this->assertNull(session('owner_canteen_id'));

        $this->post('/owner/login', [
            'username' => 'owner-pojok',
            'password' => 'plain-text-password',
        ])->assertSessionHasErrors('username');

        $this->assertNull(session('owner_canteen_id'));
    }

    public function test_menu_soft_delete_restore_and_permanent_delete(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->delete(route('owner.menus.destroy', $menu->id))
            ->assertRedirect();

        $this->assertSoftDeleted('menus', ['id' => $menu->id]);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->post(route('owner.menus.restore', $menu->id))
            ->assertRedirect();

        $this->assertNotSoftDeleted('menus', ['id' => $menu->id]);

        Menu::whereKey($menu->id)->delete();

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->delete(route('owner.menus.force-delete', $menu->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('menus', ['id' => $menu->id]);
    }

    public function test_owner_can_fully_edit_a_menu(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->get(route('owner.menus.edit', $menu->id))
            ->assertOk()
            ->assertSee('Edit menu');

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->patch(route('owner.menus.details', $menu->id), [
                'name' => 'Updated Menu',
                'category' => 'Drinks',
                'description' => 'Fresh and cold.',
                'price' => 15000,
                'stock' => 8,
            ])->assertRedirect(route('owner.menus.edit', $menu->id));

        $menu->refresh();

        $this->assertSame('Updated Menu', $menu->name);
        $this->assertSame('Drinks', $menu->category);
        $this->assertSame('8', (string) $menu->stock);
        $this->assertSame('15000.00', (string) $menu->price);
    }

    public function test_owner_can_open_and_close_the_stall(): void
    {
        $canteen = $this->makeCanteen(['is_open' => true]);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->patch(route('owner.canteen.update'), [
                'location' => 'Updated Location',
                'open_hours' => '08:00 - 15:00',
                'description' => 'Updated description.',
            ])
            ->assertRedirect();

        $canteen->refresh();

        $this->assertFalse($canteen->is_open);
        $this->assertSame('Updated Location', $canteen->location);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->patch(route('owner.canteen.update'), [
                'location' => 'Updated Location',
                'open_hours' => '08:00 - 15:00',
                'description' => 'Updated description.',
                'is_open' => '1',
            ])
            ->assertRedirect();

        $this->assertTrue($canteen->fresh()->is_open);
    }

    public function test_owner_cannot_manage_another_canteen_menu(): void
    {
        $ownerCanteen = $this->makeCanteen(['slug' => 'owner-a']);
        $otherCanteen = $this->makeCanteen(['slug' => 'owner-b']);
        $otherMenu = $this->makeMenu($otherCanteen);

        $this->withSession(['owner_canteen_id' => $ownerCanteen->id])
            ->delete(route('owner.menus.destroy', $otherMenu->id))
            ->assertNotFound();
    }

    public function test_checkout_decreases_stock_and_cancelling_restores_it(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen, ['stock' => 10]);
        $slot = $this->makeSlot(['capacity' => 20]);
        $student = $this->makeStudent();

        $this->placeOrder($student, $menu, $slot);

        $order = Order::firstOrFail();
        $menu->refresh();

        $this->assertSame('Pending', $order->status);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame(9, $menu->stock);
        $this->assertDatabaseHas('order_status_events', [
            'order_id' => $order->id,
            'status' => 'Pending',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'order_id' => $order->id,
            'type' => 'order',
            'change' => -1,
        ]);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->patch(route('owner.orders.status', $order->id), [
                'status' => 'Preparing',
            ])->assertRedirect();

        $order->refresh();
        $this->assertSame('Preparing', $order->status);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->patch(route('owner.orders.status', $order->id), [
                'status' => 'Completed',
            ])->assertRedirect();

        $order->refresh();
        $this->assertSame('Completed', $order->status);
        $this->assertNotNull($order->completed_at);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->patch(route('owner.orders.status', $order->id), [
                'status' => 'Cancelled',
                'cancelled_reason' => 'Too late',
            ])->assertRedirect();

        $order->refresh();
        $this->assertSame('Completed', $order->status);
        $this->assertSame(9, $menu->fresh()->stock);

        $this->placeOrder($student, $menu, $slot, 1);

        $secondOrder = Order::latest('id')->firstOrFail();

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->patch(route('owner.orders.status', $secondOrder->id), [
                'status' => 'Cancelled',
                'cancelled_reason' => 'Kitchen closed early',
            ])->assertRedirect();

        $secondOrder->refresh();
        $this->assertSame('Cancelled', $secondOrder->status);
        $this->assertSame('Kitchen closed early', $secondOrder->cancelled_reason);
        $this->assertSame(9, $menu->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'order_id' => $secondOrder->id,
            'type' => 'cancel',
            'change' => 1,
        ]);
    }

    public function test_pickup_slot_capacity_is_enforced(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen, ['stock' => 10]);
        $slot = $this->makeSlot(['capacity' => 1]);
        $student = $this->makeStudent();

        $this->placeOrder($student, $menu, $slot);

        $this->withSession([
            'student_account_id' => $student->id,
            'student_user' => ['id' => $student->id, 'name' => $student->name, 'nim' => $student->nim],
            'cart' => [
                $menu->id => [
                    'menu_id' => $menu->id,
                    'name' => $menu->name,
                    'price' => (float) $menu->price,
                    'canteen_id' => $canteen->id,
                    'canteen_name' => $canteen->name,
                    'qty' => 1,
                ],
            ],
        ]);

        $response = $this->post('/checkout', [
            'order_type' => 'take_away',
            'pickup_slot_id' => $slot->id,
            'payment_method' => 'qris',
        ]);

        $response->assertSessionHasErrors('pickup_slot_id');
        $this->assertSame(1, Order::count());
    }

    public function test_closed_canteen_rejects_cart_additions_and_orders(): void
    {
        $canteen = $this->makeCanteen(['is_open' => false]);
        $menu = $this->makeMenu($canteen);

        $this->postJson('/cart/add', ['menu_id' => $menu->id])
            ->assertStatus(422)
            ->assertJson([
                'ok' => false,
            ]);

        $student = $this->makeStudent();
        $slot = $this->makeSlot();

        $this->withSession([
            'student_account_id' => $student->id,
            'student_user' => ['id' => $student->id, 'name' => $student->name, 'nim' => $student->nim],
            'cart' => [
                $menu->id => [
                    'menu_id' => $menu->id,
                    'name' => $menu->name,
                    'price' => (float) $menu->price,
                    'canteen_id' => $canteen->id,
                    'canteen_name' => $canteen->name,
                    'qty' => 1,
                ],
            ],
        ]);

        $this->post('/checkout', [
            'order_type' => 'dine_in',
            'pickup_slot_id' => $slot->id,
            'payment_method' => 'cash_counter',
        ])->assertSessionHasErrors('cart');

        $this->assertSame(0, Order::count());
    }

    public function test_favorites_can_be_toggled_from_the_menu_cards(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen);

        $token = 'test-favorite-token';

        $this->withSession(['favorite_token' => $token])
            ->postJson(route('menus.favorite', $menu))
            ->assertOk()
            ->assertJson(['ok' => true, 'favorite' => true]);

        $this->assertDatabaseHas('favorites', ['menu_id' => $menu->id, 'token' => $token]);

        $this->withSession(['favorite_token' => $token])
            ->postJson(route('menus.favorite', $menu))
            ->assertOk()
            ->assertJson(['ok' => true, 'favorite' => false]);

        $this->assertDatabaseMissing('favorites', ['menu_id' => $menu->id, 'token' => $token]);
    }

    public function test_reviews_require_owner_approval_before_they_appear_publicly(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen);

        MenuRating::create([
            'menu_id' => $menu->id,
            'rating' => 5,
            'rater_token' => hash('sha256', 'approved-student'),
            'reviewer_name' => 'Approved Student',
            'comment' => 'This approved review is delicious.',
            'review_status' => 'approved',
        ]);

        $pending = MenuRating::create([
            'menu_id' => $menu->id,
            'rating' => 1,
            'rater_token' => hash('sha256', 'pending-student'),
            'reviewer_name' => 'Pending Student',
            'comment' => 'This pending review should stay hidden.',
            'review_status' => 'pending',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('This approved review is delicious.')
            ->assertDontSee('This pending review should stay hidden.');

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->patch(route('owner.reviews.update', $pending->id), ['action' => 'approve'])
            ->assertRedirect();

        $this->assertDatabaseHas('menu_ratings', [
            'id' => $pending->id,
            'review_status' => 'approved',
        ]);
    }

    public function test_submitting_a_review_creates_a_pending_review(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen);
        $student = $this->makeStudent();

        $this->withSession([
            'student_account_id' => $student->id,
            'student_user' => ['id' => $student->id, 'name' => $student->name, 'nim' => $student->nim],
        ])->post(route('menus.review', $menu), [
            'rating' => 4,
            'comment' => 'The sambal is excellent.',
        ])->assertRedirect();

        $this->assertDatabaseHas('menu_ratings', [
            'menu_id' => $menu->id,
            'rating' => 4,
            'comment' => 'The sambal is excellent.',
            'review_status' => 'pending',
        ]);
    }

    public function test_reorder_and_live_status_feeds(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen, ['stock' => 10]);
        $slot = $this->makeSlot();
        $student = $this->makeStudent();

        $this->placeOrder($student, $menu, $slot);

        $order = Order::firstOrFail();

        $this->withSession([
            'student_account_id' => $student->id,
            'student_user' => ['id' => $student->id, 'name' => $student->name, 'nim' => $student->nim],
        ])->post(route('orders.reorder', $order))
            ->assertRedirect(route('checkout.index'));

        $this->assertSame(1, session('cart')[$menu->id]['qty']);

        $this->withSession([
            'student_account_id' => $student->id,
            'student_user' => ['id' => $student->id, 'name' => $student->name, 'nim' => $student->nim],
        ])->getJson(route('orders.feed'))
            ->assertOk()
            ->assertJson(['authenticated' => true])
            ->assertJsonPath('orders.0.status', 'Pending');

        $this->getJson(route('owner.orders.feed'))->assertStatus(401);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->getJson(route('owner.orders.feed'))
            ->assertOk()
            ->assertJson([
                'authenticated' => true,
                'pending_count' => 1,
            ]);
    }

    public function test_payment_verification_and_reports_export(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen, ['stock' => 10]);
        $slot = $this->makeSlot();
        $student = $this->makeStudent();

        $this->placeOrder($student, $menu, $slot);

        $order = Order::firstOrFail();

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->patch(route('owner.orders.payment', $order->id), [
                'payment_status' => 'paid',
            ])->assertRedirect();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertNotNull($order->paid_at);

        $this->withSession(['owner_canteen_id' => $canteen->id])
            ->get(route('owner.reports'))
            ->assertOk()
            ->assertSee('Sales reports');

        $response = $this->withSession(['owner_canteen_id' => $canteen->id])
            ->get(route('owner.reports.export'));

        $response->assertOk();
        $this->assertStringContainsString('Order code', $response->streamedContent());
    }

    public function test_canteen_detail_page_shows_the_stall_and_its_menus(): void
    {
        $canteen = $this->makeCanteen(['name' => 'Kantin Test', 'slug' => 'kantin-test']);
        $menu = $this->makeMenu($canteen, ['name' => 'Test Noodles']);

        $this->get(route('canteens.show', $canteen))
            ->assertOk()
            ->assertSee('Kantin Test')
            ->assertSee('Test Noodles')
            ->assertSee('Order from this stall');
    }

    public function test_payment_proof_upload_marks_the_order_for_verification(): void
    {
        $canteen = $this->makeCanteen();
        $menu = $this->makeMenu($canteen, ['stock' => 10]);
        $slot = $this->makeSlot();
        $student = $this->makeStudent();

        $this->placeOrder($student, $menu, $slot);

        $order = Order::firstOrFail();

        $this->withSession([
            'student_account_id' => $student->id,
            'student_user' => ['id' => $student->id, 'name' => $student->name, 'nim' => $student->nim],
        ])->post(route('orders.payment-proof', $order), [
            'payment_proof' => UploadedFile::fake()->image('proof.jpg', 800, 600),
        ])->assertRedirect();

        $order->refresh();

        $this->assertSame('pending_verification', $order->payment_status);
        $this->assertNotNull($order->payment_proof);

        \App\Support\ImageUploader::deleteManaged($order->payment_proof);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeCanteen(array $overrides = []): Canteen
    {
        static $sequence = 0;
        $sequence++;

        return Canteen::create(array_merge([
            'name' => 'Test Canteen ' . $sequence,
            'slug' => 'test-canteen-' . $sequence,
            'owner_username' => 'owner-' . $sequence,
            'owner_password' => Hash::make('canteen123'),
            'location' => 'Engineering Building',
            'open_hours' => '07:00 - 16:00',
            'description' => 'A test canteen.',
            'badge_label' => 'Test stall',
            'is_open' => true,
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeMenu(Canteen $canteen, array $overrides = []): Menu
    {
        return Menu::create(array_merge([
            'canteen_id' => $canteen->id,
            'name' => 'Test Fried Rice',
            'category' => 'Main Meals',
            'description' => 'A test menu.',
            'price' => 12000,
            'stock' => 10,
            'is_available' => true,
        ], $overrides));
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function makeSlot(array $overrides = []): PickupSlot
    {
        return PickupSlot::create(array_merge([
            'label' => '12:00 - 12:30',
            'start_time' => '12:00',
            'end_time' => '12:30',
            'capacity' => 10,
            'is_active' => true,
        ], $overrides));
    }

    private function makeStudent(): Student
    {
        return Student::create([
            'name' => 'Test Student',
            'nim' => '6625600001',
            'password' => 'secret123',
        ]);
    }

    private function placeOrder(Student $student, Menu $menu, PickupSlot $slot, int $qty = 1): void
    {
        $canteen = $menu->canteen;

        $this->withSession([
            'student_account_id' => $student->id,
            'student_user' => ['id' => $student->id, 'name' => $student->name, 'nim' => $student->nim],
            'cart' => [
                $menu->id => [
                    'menu_id' => $menu->id,
                    'name' => $menu->name,
                    'price' => (float) $menu->price,
                    'canteen_id' => $canteen->id,
                    'canteen_name' => $canteen->name,
                    'qty' => $qty,
                ],
            ],
        ]);

        $this->post('/checkout', [
            'order_type' => 'take_away',
            'pickup_slot_id' => $slot->id,
            'payment_method' => 'qris',
        ])->assertRedirect(route('orders.history'));
    }
}
