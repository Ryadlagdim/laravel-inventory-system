<?php
namespace Tests\Feature;
use App\Models\{Category, Product};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvTest extends TestCase
{
    use RefreshDatabase;

    public function test_flow(): void
    {
        $this->get('/')->assertRedirect('/products');
        $this->get('/products')->assertOk();
        $c = Category::create(['name' => 'Acc']);
        $this->post('/products', ['sku' => 'ab1', 'name' => 'Mouse', 'category_id' => $c->id, 'unit_price' => '19.99', 'reorder_level' => 3])->assertRedirect('/products');
        $p = Product::first();
        $this->assertSame('AB1', $p->sku);
        $this->assertSame(1999, $p->unit_price_cents);
        $this->post("/products/{$p->id}/movements", ['type' => 'in', 'quantity' => 5])->assertRedirect('/products');
        $this->assertSame(5, $p->currentStock());
        $this->post("/products/{$p->id}/movements", ['type' => 'out', 'quantity' => 9])->assertSessionHasErrors('quantity');
        $this->post("/products/{$p->id}/movements", ['type' => 'out', 'quantity' => 4])->assertRedirect('/products');
        $this->assertSame(1, $p->currentStock());
        $this->get('/products')->assertOk()->assertSee('Mouse')->assertSee('at or below reorder level');
        $this->post('/products', ['sku' => 'AB1', 'name' => 'X', 'category_id' => $c->id, 'unit_price' => 1, 'reorder_level' => 1])->assertSessionHasErrors('sku');
        $this->delete("/products/{$p->id}")->assertRedirect('/products');
        $this->assertSame(0, Product::count());
    }
}
