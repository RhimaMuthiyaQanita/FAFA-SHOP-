<?php

namespace Tests\Feature;

use App\Http\Controllers\WishlistController;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class WishlistToggleTest extends TestCase
{
    use RefreshDatabase;

    private function buatProduk(): Product
    {
        $category = Category::forceCreate([
            'name' => 'Hijab',
            'slug' => 'hijab',
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name'        => 'Hijab Test',
            'slug'        => 'hijab-test',
            'price_min'   => 50000,
            'price_max'   => 60000,
            'price'       => 55000,
        ]);
    }

    public function test_toggle_menambah_produk_jika_belum_ada_di_wishlist(): void
    {
        // Arrange
        $user = User::factory()->create();
        $product = $this->buatProduk();
        $this->actingAs($user);

        // Act
        $response = (new WishlistController())->toggle($product);

        // Assert
        $this->assertTrue($response->getData(true)['added']);
        $this->assertDatabaseHas('wishlists', [
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_toggle_menghapus_produk_jika_sudah_ada_di_wishlist(): void
    {
        // Arrange
        $user = User::factory()->create();
        $product = $this->buatProduk();
        Wishlist::create(['user_id' => $user->id, 'product_id' => $product->id]);
        $this->actingAs($user);

        // Act
        $response = (new WishlistController())->toggle($product);

        // Assert
        $this->assertFalse($response->getData(true)['added']);
        $this->assertDatabaseMissing('wishlists', [
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
    }

    public function test_toggle_meminta_id_user_dari_auth_tepat_satu_kali(): void
    {
        // Arrange: Mock auth, verifikasi id() dipanggil tepat 1x
        $user = User::factory()->create();
        $product = $this->buatProduk();
        Auth::shouldReceive('id')->once()->andReturn($user->id);

        // Act
        $response = (new WishlistController())->toggle($product);

        // Assert
        $this->assertTrue($response->getData(true)['added']);
        $this->assertDatabaseHas('wishlists', [
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);
    }
}
