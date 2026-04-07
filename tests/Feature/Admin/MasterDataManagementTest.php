<?php

namespace Tests\Feature\Admin;

use App\Models\Brand;
use App\Models\Attribute;
use App\Models\AttributeValue;
use App\Models\Category;
use App\Models\Color;
use App\Models\Coupon;
use App\Models\Courier;
use App\Models\Invoice;
use App\Models\LandingPage;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Size;
use App\Models\Supplier;
use App\Models\User;
use App\Models\WebsiteSetting;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MasterDataManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_a_category(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->post(route('admin.categories.store'), [
            'name' => 'Electronics',
            'description' => 'Electronic products',
            'sort_order' => 1,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Electronics',
            'slug' => 'electronics',
            'is_active' => true,
        ]);
    }

    public function test_user_without_permission_cannot_access_category_management(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('admin.categories.index'));

        $response->assertForbidden();
    }

    public function test_super_admin_can_open_brand_and_color_pages(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $this->actingAs($user)->get(route('admin.brands.index'))->assertOk();
        $this->actingAs($user)->get(route('admin.colors.index'))->assertOk();
    }

    public function test_super_admin_can_create_a_size(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->post(route('admin.sizes.store'), [
            'name' => 'Medium',
            'code' => 'M',
            'sort_order' => 2,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.sizes.index'));

        $this->assertDatabaseHas('sizes', [
            'name' => 'Medium',
            'slug' => 'medium',
            'code' => 'M',
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_create_an_attribute(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->post(route('admin.attributes.store'), [
            'name' => 'Material',
            'type' => 'select',
            'description' => 'Product material options',
            'is_variant' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.attributes.index'));

        $this->assertDatabaseHas('attributes', [
            'name' => 'Material',
            'slug' => 'material',
            'type' => 'select',
            'is_variant' => true,
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_create_a_product_with_opening_stock(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Fashion',
            'slug' => 'fashion',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $brand = Brand::create([
            'name' => 'Urban Wear',
            'slug' => 'urban-wear',
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'brand_id' => $brand->id,
            'name' => 'Premium T-Shirt',
            'sku' => 'TSHIRT-001',
            'barcode' => '1234567890123',
            'short_description' => 'Comfortable t-shirt',
            'description' => 'Soft cotton premium t-shirt',
            'cost_price' => 10,
            'price' => 20,
            'sale_price' => 18,
            'stock_quantity' => 25,
            'min_stock_alert' => 5,
            'status' => 'active',
            'track_inventory' => '1',
            'has_variants' => '0',
            'is_featured' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Premium T-Shirt',
            'slug' => 'premium-t-shirt',
            'sku' => 'TSHIRT-001',
            'stock_quantity' => 25,
            'status' => 'active',
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'type' => 'opening',
            'quantity' => 25,
            'new_stock' => 25,
        ]);
    }

    public function test_super_admin_can_create_an_attribute_value(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $attribute = Attribute::create([
            'name' => 'Material',
            'slug' => 'material',
            'type' => 'select',
            'is_variant' => true,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.attribute-values.store'), [
            'attribute_id' => $attribute->id,
            'name' => 'Cotton',
            'value' => 'cotton',
            'sort_order' => 1,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.attribute-values.index'));

        $this->assertDatabaseHas('attribute_values', [
            'attribute_id' => $attribute->id,
            'name' => 'Cotton',
            'slug' => 'cotton',
            'value' => 'cotton',
        ]);
    }

    public function test_super_admin_can_create_a_product_variant(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Shoes',
            'slug' => 'shoes',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $productResponse = $this->actingAs($user)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Runner Shoe',
            'sku' => 'RUNNER-001',
            'cost_price' => 30,
            'price' => 50,
            'stock_quantity' => 10,
            'status' => 'active',
            'track_inventory' => '1',
            'has_variants' => '1',
            'is_active' => '1',
        ]);

        $productResponse->assertRedirect(route('admin.products.index'));

        $productId = Product::query()->where('sku', 'RUNNER-001')->value('id');

        $color = Color::create([
            'name' => 'Black',
            'slug' => 'black',
            'hex_code' => '#000000',
            'is_active' => true,
        ]);

        $size = Size::create([
            'name' => '42',
            'slug' => '42',
            'code' => '42',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.variants.store', $productId), [
            'color_id' => $color->id,
            'size_id' => $size->id,
            'name' => 'Black / 42',
            'sku' => 'RUNNER-001-BLK-42',
            'price' => 55,
            'stock_quantity' => 8,
            'is_default' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.products.variants.index', $productId));

        $this->assertDatabaseHas('product_variants', [
            'product_id' => $productId,
            'sku' => 'RUNNER-001-BLK-42',
            'stock_quantity' => 8,
            'is_default' => true,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $productId,
            'type' => 'variant_opening',
            'quantity' => 8,
            'new_stock' => 8,
        ]);
    }

    public function test_super_admin_can_upload_a_product_image(): void
    {
        Storage::fake('public');
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Accessories',
            'slug' => 'accessories',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Leather Belt',
            'slug' => 'leather-belt',
            'sku' => 'BELT-001',
            'cost_price' => 8,
            'price' => 15,
            'stock_quantity' => 5,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => false,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.images.store', $product), [
            'image' => UploadedFile::fake()->image('belt.jpg'),
            'alt_text' => 'Leather belt front',
            'sort_order' => 1,
            'is_primary' => '1',
        ]);

        $response->assertRedirect(route('admin.products.images.index', $product));

        $image = ProductImage::query()->where('product_id', $product->id)->first();

        $this->assertNotNull($image);
        Storage::disk('public')->assertExists($image->path);
        $this->assertTrue($image->is_primary);
    }

    public function test_super_admin_can_update_product_image_order_and_variant_assignment(): void
    {
        Storage::fake('public');
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Gloves',
            'slug' => 'gloves',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Winter Gloves',
            'slug' => 'winter-gloves',
            'sku' => 'GLOVE-001',
            'cost_price' => 7,
            'price' => 14,
            'stock_quantity' => 5,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => true,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Black / Large',
            'sku' => 'GLOVE-001-BLK-L',
            'price' => 14,
            'stock_quantity' => 2,
            'is_default' => false,
            'is_active' => true,
        ]);

        $uploadResponse = $this->actingAs($user)->post(route('admin.products.images.store', $product), [
            'image' => UploadedFile::fake()->image('glove.jpg'),
            'alt_text' => 'Winter gloves base',
            'sort_order' => 1,
            'is_primary' => '1',
        ]);

        $uploadResponse->assertRedirect(route('admin.products.images.index', $product));

        $image = ProductImage::query()->where('product_id', $product->id)->firstOrFail();

        $updateResponse = $this->actingAs($user)->put(route('admin.products.images.update', [$product, $image]), [
            'product_variant_id' => $variant->id,
            'alt_text' => 'Variant glove image',
            'sort_order' => 5,
        ]);

        $updateResponse->assertRedirect(route('admin.products.images.index', $product));

        $primaryResponse = $this->actingAs($user)->post(route('admin.products.images.primary', [$product, $image]));

        $primaryResponse->assertRedirect(route('admin.products.images.index', $product));

        $this->assertDatabaseHas('product_images', [
            'id' => $image->id,
            'product_variant_id' => $variant->id,
            'alt_text' => 'Variant glove image',
            'sort_order' => 5,
            'is_primary' => true,
        ]);
    }

    public function test_super_admin_can_create_manual_stock_adjustment(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Bags',
            'slug' => 'bags',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Travel Bag',
            'slug' => 'travel-bag',
            'sku' => 'BAG-001',
            'cost_price' => 20,
            'price' => 35,
            'stock_quantity' => 12,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => false,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.stock-adjustments.store', $product), [
            'movement_type' => 'manual_adjustment',
            'direction' => 'out',
            'quantity' => 3,
            'note' => 'Damaged stock removed',
        ]);

        $response->assertRedirect(route('admin.products.stock-adjustments.index', $product));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 9,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'manual_adjustment',
            'quantity' => -3,
            'previous_stock' => 12,
            'new_stock' => 9,
        ]);
    }

    public function test_super_admin_can_generate_variants_from_attribute_values(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Shirts',
            'slug' => 'shirts',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Polo Shirt',
            'slug' => 'polo-shirt',
            'sku' => 'POLO-001',
            'cost_price' => 12,
            'price' => 25,
            'stock_quantity' => 6,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => false,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $colorAttribute = Attribute::create([
            'name' => 'Color',
            'slug' => 'color',
            'type' => 'select',
            'is_variant' => true,
            'is_active' => true,
        ]);

        $sizeAttribute = Attribute::create([
            'name' => 'Size',
            'slug' => 'size',
            'type' => 'select',
            'is_variant' => true,
            'is_active' => true,
        ]);

        $black = AttributeValue::create([
            'attribute_id' => $colorAttribute->id,
            'name' => 'Black',
            'slug' => 'black',
            'value' => 'black',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $white = AttributeValue::create([
            'attribute_id' => $colorAttribute->id,
            'name' => 'White',
            'slug' => 'white',
            'value' => 'white',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $medium = AttributeValue::create([
            'attribute_id' => $sizeAttribute->id,
            'name' => 'Medium',
            'slug' => 'medium',
            'value' => 'M',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $large = AttributeValue::create([
            'attribute_id' => $sizeAttribute->id,
            'name' => 'Large',
            'slug' => 'large',
            'value' => 'L',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.variants.generate.store', $product), [
            'attribute_values' => [
                $colorAttribute->id => [$black->id, $white->id],
                $sizeAttribute->id => [$medium->id, $large->id],
            ],
        ]);

        $response->assertRedirect(route('admin.products.variants.index', $product));

        $this->assertDatabaseCount('product_variants', 4);
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $product->id,
            'sku' => 'POLO-001-'.$black->id.'-'.$medium->id,
        ]);
        $this->assertDatabaseHas('product_variant_attribute_value', [
            'attribute_value_id' => $black->id,
        ]);
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'has_variants' => true,
        ]);
    }

    public function test_super_admin_can_bulk_update_selected_variants(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Jackets',
            'slug' => 'jackets',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Winter Jacket',
            'slug' => 'winter-jacket',
            'sku' => 'JACKET-001',
            'cost_price' => 30,
            'price' => 60,
            'stock_quantity' => 4,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => true,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $first = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Black / M',
            'sku' => 'JACKET-001-BLK-M',
            'price' => 60,
            'stock_quantity' => 2,
            'is_default' => false,
            'is_active' => true,
        ]);

        $second = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Black / L',
            'sku' => 'JACKET-001-BLK-L',
            'price' => 60,
            'stock_quantity' => 2,
            'is_default' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.variants.bulk-update', $product), [
            'variant_ids' => [$first->id, $second->id],
            'price' => 65,
            'sale_price' => 58,
            'status_action' => 'deactivate',
            'default_variant_id' => $second->id,
        ]);

        $response->assertRedirect(route('admin.products.variants.index', $product));

        $this->assertDatabaseHas('product_variants', [
            'id' => $first->id,
            'price' => 65,
            'sale_price' => 58,
            'is_active' => false,
            'is_default' => false,
        ]);

        $this->assertDatabaseHas('product_variants', [
            'id' => $second->id,
            'price' => 65,
            'sale_price' => 58,
            'is_active' => false,
            'is_default' => true,
        ]);
    }

    public function test_super_admin_can_delete_selected_variants_in_bulk(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Socks',
            'slug' => 'socks',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Daily Socks',
            'slug' => 'daily-socks',
            'sku' => 'SOCK-001',
            'cost_price' => 4,
            'price' => 8,
            'stock_quantity' => 5,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => true,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $first = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Black / M',
            'sku' => 'SOCK-001-BLK-M',
            'price' => 8,
            'stock_quantity' => 1,
            'is_default' => true,
            'is_active' => true,
        ]);

        $second = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Black / L',
            'sku' => 'SOCK-001-BLK-L',
            'price' => 8,
            'stock_quantity' => 1,
            'is_default' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.variants.bulk-update', $product), [
            'variant_ids' => [$first->id],
            'status_action' => 'delete',
        ]);

        $response->assertRedirect(route('admin.products.variants.index', $product));

        $this->assertDatabaseMissing('product_variants', [
            'id' => $first->id,
        ]);

        $this->assertDatabaseHas('product_variants', [
            'id' => $second->id,
            'is_default' => true,
        ]);
    }

    public function test_super_admin_can_regenerate_missing_variants(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Tees',
            'slug' => 'tees',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Basic Tee',
            'slug' => 'basic-tee',
            'sku' => 'TEE-001',
            'cost_price' => 8,
            'price' => 16,
            'stock_quantity' => 4,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => true,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $colorAttribute = Attribute::create([
            'name' => 'Color',
            'slug' => 'color',
            'type' => 'select',
            'is_variant' => true,
            'is_active' => true,
        ]);

        $sizeAttribute = Attribute::create([
            'name' => 'Size',
            'slug' => 'size',
            'type' => 'select',
            'is_variant' => true,
            'is_active' => true,
        ]);

        $black = AttributeValue::create([
            'attribute_id' => $colorAttribute->id,
            'name' => 'Black',
            'slug' => 'black',
            'value' => 'black',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $white = AttributeValue::create([
            'attribute_id' => $colorAttribute->id,
            'name' => 'White',
            'slug' => 'white',
            'value' => 'white',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $medium = AttributeValue::create([
            'attribute_id' => $sizeAttribute->id,
            'name' => 'Medium',
            'slug' => 'medium',
            'value' => 'M',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $large = AttributeValue::create([
            'attribute_id' => $sizeAttribute->id,
            'name' => 'Large',
            'slug' => 'large',
            'value' => 'L',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        $existing = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Black / Medium',
            'sku' => 'TEE-001-'.$black->id.'-'.$medium->id,
            'price' => 16,
            'stock_quantity' => 0,
            'is_default' => true,
            'is_active' => true,
        ]);
        $existing->attributeValues()->sync([$black->id, $medium->id]);

        $response = $this->actingAs($user)->post(route('admin.products.variants.regenerate', $product));

        $response->assertRedirect(route('admin.products.variants.index', $product));

        $this->assertDatabaseCount('product_variants', 4);
        $this->assertDatabaseHas('product_variants', [
            'product_id' => $product->id,
            'sku' => 'TEE-001-'.$white->id.'-'.$large->id,
        ]);
    }

    public function test_super_admin_can_create_purchase_stock_entry_with_reference(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $supplier = Supplier::create([
            'name' => 'Prime Leather Ltd',
            'contact_person' => 'Amin',
            'phone' => '01700000000',
            'email' => 'supplier@example.com',
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Wallets',
            'slug' => 'wallets',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Classic Wallet',
            'slug' => 'classic-wallet',
            'sku' => 'WALLET-001',
            'cost_price' => 10,
            'price' => 20,
            'stock_quantity' => 5,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => false,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.products.stock-adjustments.store', $product), [
            'movement_type' => 'purchase',
            'direction' => 'in',
            'supplier_id' => $supplier->id,
            'quantity' => 7,
            'reference' => 'PO-1001',
            'note' => 'Supplier purchase',
        ]);

        $response->assertRedirect(route('admin.products.stock-adjustments.index', $product));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 12,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'supplier_id' => $supplier->id,
            'type' => 'purchase',
            'reference' => 'PO-1001',
            'quantity' => 7,
            'previous_stock' => 5,
            'new_stock' => 12,
        ]);
    }

    public function test_super_admin_can_create_a_supplier(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->post(route('admin.suppliers.store'), [
            'name' => 'North Trade House',
            'contact_person' => 'Rahim',
            'phone' => '01811111111',
            'email' => 'north@example.com',
            'address' => 'Dhaka',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.suppliers.index'));

        $this->assertDatabaseHas('suppliers', [
            'name' => 'North Trade House',
            'contact_person' => 'Rahim',
            'email' => 'north@example.com',
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_view_purchase_history_dashboard(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $supplier = Supplier::create([
            'name' => 'Trade Source',
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Belts',
            'slug' => 'belts',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Formal Belt',
            'slug' => 'formal-belt',
            'sku' => 'BELT-101',
            'cost_price' => 9,
            'price' => 18,
            'stock_quantity' => 3,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => false,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('admin.products.stock-adjustments.store', $product), [
            'movement_type' => 'purchase',
            'direction' => 'in',
            'supplier_id' => $supplier->id,
            'quantity' => 5,
            'reference' => 'PO-2001',
            'note' => 'Restock',
        ]);

        $response = $this->actingAs($user)->get(route('admin.purchases.index'));

        $response->assertOk();
        $response->assertSee('Trade Source');
        $response->assertSee('PO-2001');
    }

    public function test_super_admin_can_view_supplier_analytics(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $supplier = Supplier::create([
            'name' => 'Metro Supplies',
            'is_active' => true,
        ]);

        $category = Category::create([
            'name' => 'Caps',
            'slug' => 'caps',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Sports Cap',
            'slug' => 'sports-cap',
            'sku' => 'CAP-001',
            'cost_price' => 6,
            'price' => 12,
            'stock_quantity' => 2,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => false,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('admin.products.stock-adjustments.store', $product), [
            'movement_type' => 'purchase',
            'direction' => 'in',
            'supplier_id' => $supplier->id,
            'quantity' => 10,
            'reference' => 'PO-3001',
            'note' => 'Bulk cap order',
        ]);

        $response = $this->actingAs($user)->get(route('admin.suppliers.analytics'));

        $response->assertOk();
        $response->assertSee('Metro Supplies');
        $response->assertSee('10');
    }

    public function test_super_admin_can_create_an_order_and_reduce_stock(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $category = Category::create([
            'name' => 'Trousers',
            'slug' => 'trousers',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Chino Pant',
            'slug' => 'chino-pant',
            'sku' => 'PANT-001',
            'cost_price' => 20,
            'price' => 35,
            'stock_quantity' => 12,
            'status' => 'active',
            'track_inventory' => true,
            'has_variants' => false,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->post(route('admin.orders.store'), [
            'customer_name' => 'Hasib',
            'customer_phone' => '01712345678',
            'payment_status' => 'pending',
            'status' => 'pending',
            'discount_amount' => 5,
            'shipping_amount' => 2,
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 2,
                    'unit_price' => 35,
                ],
                [
                    'product_id' => '',
                    'quantity' => '',
                    'unit_price' => '',
                ],
            ],
        ]);

        $response->assertRedirect(route('admin.orders.index'));

        $order = Order::query()->firstOrFail();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'customer_name' => 'Hasib',
            'subtotal' => 70,
            'discount_amount' => 5,
            'shipping_amount' => 2,
            'total_amount' => 67,
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price' => 35,
            'line_total' => 70,
        ]);

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'stock_quantity' => 10,
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'order_sale',
            'quantity' => -2,
            'previous_stock' => 12,
            'new_stock' => 10,
        ]);
    }

    public function test_super_admin_can_update_order_status(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-STATUS01',
            'customer_name' => 'Customer',
            'subtotal' => 100,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total_amount' => 100,
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)->patch(route('admin.orders.update-status', $order), [
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);

        $response->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'confirmed',
            'payment_status' => 'paid',
        ]);
    }

    public function test_super_admin_can_create_a_coupon(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->post(route('admin.coupons.store'), [
            'code' => 'eid25',
            'type' => 'percent',
            'value' => 25,
            'minimum_purchase_amount' => 100,
            'usage_limit' => 50,
            'starts_at' => '2026-04-08T10:00',
            'ends_at' => '2026-04-30T23:59',
            'description' => 'Eid promotional coupon',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.coupons.index'));

        $this->assertDatabaseHas('coupons', [
            'code' => 'EID25',
            'type' => 'percent',
            'value' => 25,
            'minimum_purchase_amount' => 100,
            'usage_limit' => 50,
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_update_a_coupon(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $coupon = Coupon::create([
            'code' => 'SAVE10',
            'type' => 'fixed',
            'value' => 10,
            'minimum_purchase_amount' => 50,
            'usage_limit' => 20,
            'used_count' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->put(route('admin.coupons.update', $coupon), [
            'code' => 'SAVE15',
            'type' => 'fixed',
            'value' => 15,
            'minimum_purchase_amount' => 80,
            'usage_limit' => 30,
            'used_count' => 2,
            'description' => 'Updated coupon',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.coupons.index'));

        $this->assertDatabaseHas('coupons', [
            'id' => $coupon->id,
            'code' => 'SAVE15',
            'value' => 15,
            'minimum_purchase_amount' => 80,
            'usage_limit' => 30,
            'used_count' => 2,
        ]);
    }

    public function test_super_admin_can_generate_invoice_from_order(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-INV001',
            'customer_name' => 'Invoice Customer',
            'subtotal' => 120,
            'discount_amount' => 0,
            'shipping_amount' => 10,
            'total_amount' => 130,
            'payment_status' => 'pending',
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->post(route('admin.invoices.generate', $order));

        $invoice = Invoice::query()->where('order_id', $order->id)->first();

        $response->assertRedirect(route('admin.invoices.show', $invoice));

        $this->assertDatabaseHas('invoices', [
            'order_id' => $order->id,
            'total_amount' => 130,
            'status' => 'issued',
        ]);
    }

    public function test_super_admin_can_update_invoice_status(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-INV002',
            'customer_name' => 'Invoice Paid Customer',
            'subtotal' => 90,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total_amount' => 90,
            'payment_status' => 'pending',
            'status' => 'confirmed',
        ]);

        $invoice = Invoice::create([
            'order_id' => $order->id,
            'invoice_number' => 'INV-TEST001',
            'status' => 'issued',
            'total_amount' => 90,
            'issued_at' => now(),
        ]);

        $response = $this->actingAs($user)->patch(route('admin.invoices.update-status', $invoice), [
            'status' => 'paid',
            'notes' => 'Paid by bank transfer',
        ]);

        $response->assertRedirect(route('admin.invoices.show', $invoice));

        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'status' => 'paid',
            'notes' => 'Paid by bank transfer',
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'paid',
        ]);
    }

    public function test_super_admin_can_create_a_courier(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->post(route('admin.couriers.store'), [
            'name' => 'Pathao',
            'contact_person' => 'Delivery Manager',
            'phone' => '01911111111',
            'tracking_url' => 'https://example.com/track',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.couriers.index'));

        $this->assertDatabaseHas('couriers', [
            'name' => 'Pathao',
            'contact_person' => 'Delivery Manager',
            'phone' => '01911111111',
            'is_active' => true,
        ]);
    }

    public function test_super_admin_can_assign_delivery_details_to_order(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $courier = Courier::create([
            'name' => 'Steadfast',
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-DEL001',
            'customer_name' => 'Delivery Customer',
            'subtotal' => 150,
            'discount_amount' => 0,
            'shipping_amount' => 10,
            'total_amount' => 160,
            'payment_status' => 'pending',
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->patch(route('admin.orders.update-delivery', $order), [
            'courier_id' => $courier->id,
            'tracking_number' => 'TRK-1001',
            'delivery_status' => 'in_transit',
            'shipped_at' => '2026-04-08 12:00:00',
        ]);

        $response->assertRedirect(route('admin.orders.show', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'courier_id' => $courier->id,
            'tracking_number' => 'TRK-1001',
            'delivery_status' => 'in_transit',
            'status' => 'shipped',
        ]);
    }

    public function test_super_admin_can_create_a_landing_page(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->post(route('admin.landing-pages.store'), [
            'name' => 'Home Landing',
            'slug' => 'home',
            'eyebrow' => 'Starter CMS',
            'hero_title' => 'Manage Your Ecommerce Front Page',
            'hero_description' => 'Dynamic home page content from admin.',
            'primary_button_label' => 'Shop Now',
            'primary_button_url' => '/shop',
            'secondary_button_label' => 'Contact Us',
            'secondary_button_url' => '/contact',
            'feature_items_text' => "Hero Banner\nFeature Grid\nCTA Section",
            'footer_note' => 'Managed via admin panel.',
            'is_home' => '1',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.landing-pages.index'));

        $this->assertDatabaseHas('landing_pages', [
            'name' => 'Home Landing',
            'slug' => 'home',
            'hero_title' => 'Manage Your Ecommerce Front Page',
            'is_home' => true,
            'is_active' => true,
        ]);
    }

    public function test_home_page_uses_active_home_landing_page_content(): void
    {
        LandingPage::create([
            'name' => 'Public Home',
            'slug' => 'home',
            'eyebrow' => 'CMS Eyebrow',
            'hero_title' => 'Dynamic Storefront',
            'hero_description' => 'Managed hero description',
            'primary_button_label' => 'Explore',
            'primary_button_url' => '/explore',
            'secondary_button_label' => 'Login',
            'secondary_button_url' => '/login',
            'feature_items' => ['Managed Feature One', 'Managed Feature Two'],
            'footer_note' => 'Custom footer note',
            'is_home' => true,
            'is_active' => true,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Dynamic Storefront');
        $response->assertSee('Managed Feature One');
        $response->assertSee('Custom footer note');
    }

    public function test_super_admin_can_view_reports_dashboard(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->get(route('admin.reports.index'));

        $response->assertOk();
        $response->assertSee('Reports');
        $response->assertSee('Inventory Snapshot');
    }

    public function test_super_admin_can_update_website_settings(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $response = $this->actingAs($user)->put(route('admin.website-settings.update'), [
            'site_name' => 'Managed Commerce',
            'site_tagline' => 'Smarter ecommerce setup',
            'support_email' => 'support@example.com',
            'support_phone' => '01800000000',
            'address' => 'Dhaka, Bangladesh',
            'currency_code' => 'BDT',
            'currency_symbol' => 'Tk',
            'is_store_open' => '1',
        ]);

        $response->assertRedirect(route('admin.website-settings.edit'));

        $this->assertDatabaseHas('website_settings', [
            'site_name' => 'Managed Commerce',
            'site_tagline' => 'Smarter ecommerce setup',
            'support_email' => 'support@example.com',
            'currency_code' => 'BDT',
            'currency_symbol' => 'Tk',
            'is_store_open' => true,
        ]);

        $homeResponse = $this->get(route('home'));
        $homeResponse->assertOk();
        $homeResponse->assertSee('Managed Commerce');
        $homeResponse->assertSee('support@example.com');
    }

    public function test_super_admin_can_view_printable_invoice(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        WebsiteSetting::create([
            'site_name' => 'Billing Store',
            'support_email' => 'billing@example.com',
            'currency_code' => 'BDT',
            'currency_symbol' => 'Tk',
            'is_store_open' => true,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-PRINT01',
            'customer_name' => 'Print Customer',
            'subtotal' => 150,
            'discount_amount' => 10,
            'shipping_amount' => 20,
            'total_amount' => 160,
            'payment_status' => 'pending',
            'status' => 'confirmed',
        ]);

        $invoice = Invoice::create([
            'order_id' => $order->id,
            'invoice_number' => 'INV-PRINT01',
            'status' => 'issued',
            'total_amount' => 160,
            'issued_at' => now(),
            'notes' => 'Printable invoice note',
        ]);

        $response = $this->actingAs($user)->get(route('admin.invoices.print', $invoice));

        $response->assertOk();
        $response->assertSee('Billing Store');
        $response->assertSee('INV-PRINT01');
        $response->assertSee('Print Customer');
        $response->assertSee('Printable invoice note');
    }

    public function test_super_admin_can_export_invoice_html(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('Super Admin');

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-EXPORT01',
            'customer_name' => 'Export Customer',
            'subtotal' => 100,
            'discount_amount' => 0,
            'shipping_amount' => 0,
            'total_amount' => 100,
            'payment_status' => 'pending',
            'status' => 'confirmed',
        ]);

        $invoice = Invoice::create([
            'order_id' => $order->id,
            'invoice_number' => 'INV-EXPORT01',
            'status' => 'issued',
            'total_amount' => 100,
            'issued_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('admin.invoices.export', $invoice));

        $response->assertOk();
        $response->assertHeader('content-disposition', 'attachment; filename="INV-EXPORT01.html"');
        $response->assertSee('INV-EXPORT01');
        $response->assertSee('Export Customer');
    }
}
