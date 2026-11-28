<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApotekFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_add_to_cart_and_checkout(): void
    {
        $user = User::factory()->create();
        $medicine = Medicine::create([
            'name' => 'Paracetamol',
            'category' => 'Flu & Batuk',
            'medicine_type' => 'Bebas',
            'price' => 5000,
            'stock' => 10,
        ]);

        $response = $this->actingAs($user)->post(route('cart.store', $medicine), ['quantity' => 2]);
        $response->assertRedirect();

        $this->assertSame(2, session('cart.' . $medicine->id));

        $checkoutResponse = $this->actingAs($user)->post(route('checkout.store'), [
            'shipping_address' => 'Jl. Merdeka No. 10, Jakarta',
        ]);

        $checkoutResponse->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'shipping_address' => 'Jl. Merdeka No. 10, Jakarta',
            'total_price' => 10000,
        ]);
        $this->assertDatabaseHas('medicines', [
            'id' => $medicine->id,
            'stock' => 8,
        ]);
    }

    public function test_customer_can_upload_prescription(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $file = UploadedFile::fake()->image('resep.jpg');

        $response = $this->actingAs($user)->post(route('prescriptions.store'), [
            'image' => $file,
            'notes' => 'Tolong disiapkan segera.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('prescriptions', [
            'user_id' => $user->id,
            'notes' => 'Tolong disiapkan segera.',
            'status' => 'pending',
        ]);
    }

    public function test_admin_can_manage_medicines_and_orders(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $response = $this->actingAs($admin)->post(route('admin.medicines.store'), [
            'name' => 'Amoxicillin',
            'category' => 'Antibiotik',
            'medicine_type' => 'Keras',
            'price' => 25000,
            'stock' => 30,
            'description' => 'Antibiotik resep dokter',
        ]);

        $response->assertRedirect(route('admin.medicines.index'));
        $this->assertDatabaseHas('medicines', ['name' => 'Amoxicillin']);

        $medicine = Medicine::first();
        $stockResponse = $this->actingAs($admin)->patch(route('admin.medicines.stock', $medicine), ['stock' => 50]);
        $stockResponse->assertRedirect();
        $this->assertDatabaseHas('medicines', ['id' => $medicine->id, 'stock' => 50]);
    }
}
