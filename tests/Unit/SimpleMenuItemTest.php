<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SimpleMenuItemTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_menu_item()
    {
        $menuItemData = [
            'name' => 'Poulet Grillé',
            'price' => 2500.00,
            'category' => 'Plat Principal',
            'description' => 'Poulet grillé avec riz et légumes',
            'is_available' => true,
            'image_url' => 'https://example.com/poulet.jpg'
        ];

        $menuItem = MenuItem::create($menuItemData);

        $this->assertInstanceOf(MenuItem::class, $menuItem);
        $this->assertEquals('Poulet Grillé', $menuItem->name);
        $this->assertEquals(2500.00, $menuItem->price);
        $this->assertEquals('Plat Principal', $menuItem->category);
        $this->assertTrue($menuItem->is_available);
    }

    /** @test */
    public function it_can_be_marked_as_unavailable()
    {
        $menuItem = MenuItem::factory()->create(['is_available' => true]);

        $menuItem->update(['is_available' => false]);

        $this->assertFalse($menuItem->fresh()->is_available);
    }

    /** @test */
    public function it_can_be_marked_as_daily_special()
    {
        $menuItem = MenuItem::factory()->create(['is_daily_special' => false]);

        $menuItem->update(['is_daily_special' => true]);

        $this->assertTrue($menuItem->fresh()->is_daily_special);
    }

    /** @test */
    public function it_can_have_different_categories()
    {
        $categories = ['Entrée', 'Plat Principal', 'Dessert', 'Boisson', 'Salade'];

        foreach ($categories as $category) {
            $menuItem = MenuItem::factory()->create(['category' => $category]);
            $this->assertEquals($category, $menuItem->category);
        }
    }

    /** @test */
    public function it_can_have_price_with_decimals()
    {
        $menuItem = MenuItem::factory()->create(['price' => 1250.75]);

        $this->assertEquals(1250.75, $menuItem->price);
    }

    /** @test */
    public function it_can_have_null_image_url()
    {
        $menuItem = MenuItem::factory()->create(['image_url' => null]);

        $this->assertNull($menuItem->image_url);
    }

    /** @test */
    public function it_can_have_long_description()
    {
        $longDescription = 'Une description très longue qui peut contenir beaucoup de détails sur le plat, ses ingrédients, sa préparation, etc.';

        $menuItem = MenuItem::factory()->create(['description' => $longDescription]);

        $this->assertEquals($longDescription, $menuItem->description);
    }

    /** @test */
    public function it_has_required_fields()
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        MenuItem::create([
            'name' => 'Test Item'
            // Price manquant - devrait échouer
        ]);
    }

    /** @test */
    public function it_can_be_searched_by_name()
    {
        MenuItem::factory()->create(['name' => 'Poulet Grillé']);
        MenuItem::factory()->create(['name' => 'Poisson Frit']);
        MenuItem::factory()->create(['name' => 'Poulet Rôti']);

        $results = MenuItem::where('name', 'like', '%Poulet%')->get();

        $this->assertCount(2, $results);
        $this->assertTrue($results->contains('name', 'Poulet Grillé'));
        $this->assertTrue($results->contains('name', 'Poulet Rôti'));
    }

    /** @test */
    public function it_can_be_filtered_by_category()
    {
        MenuItem::factory()->create(['category' => 'Plat Principal']);
        MenuItem::factory()->create(['category' => 'Dessert']);
        MenuItem::factory()->create(['category' => 'Plat Principal']);

        $results = MenuItem::where('category', 'Plat Principal')->get();

        $this->assertCount(2, $results);
    }

    /** @test */
    public function it_can_be_filtered_by_availability()
    {
        MenuItem::factory()->create(['is_available' => true]);
        MenuItem::factory()->create(['is_available' => false]);
        MenuItem::factory()->create(['is_available' => true]);

        $availableItems = MenuItem::where('is_available', true)->get();
        $unavailableItems = MenuItem::where('is_available', false)->get();

        $this->assertGreaterThan(0, $availableItems->count());
        $this->assertGreaterThan(0, $unavailableItems->count());
    }

    /** @test */
    public function it_can_be_ordered_by_price()
    {
        MenuItem::factory()->create(['price' => 1000]);
        MenuItem::factory()->create(['price' => 3000]);
        MenuItem::factory()->create(['price' => 2000]);

        $ascending = MenuItem::orderBy('price', 'asc')->get();
        $descending = MenuItem::orderBy('price', 'desc')->get();

        $this->assertLessThanOrEqual($ascending->last()->price, $ascending->first()->price);
        $this->assertGreaterThanOrEqual($descending->last()->price, $descending->first()->price);
    }

    /** @test */
    public function it_can_be_created_with_factory()
    {
        $menuItem = MenuItem::factory()->create();

        $this->assertInstanceOf(MenuItem::class, $menuItem);
        $this->assertNotNull($menuItem->name);
        $this->assertNotNull($menuItem->price);
        $this->assertNotNull($menuItem->category);
    }

    /** @test */
    public function it_can_be_updated()
    {
        $menuItem = MenuItem::factory()->create(['name' => 'Original Name']);

        $menuItem->update(['name' => 'Updated Name']);

        $this->assertEquals('Updated Name', $menuItem->fresh()->name);
    }

    /** @test */
    public function it_can_be_deleted()
    {
        $menuItem = MenuItem::factory()->create();
        $menuItemId = $menuItem->id;

        $menuItem->delete();

        $this->assertNull(MenuItem::find($menuItemId));
    }
}
