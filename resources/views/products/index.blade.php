@extends('layouts.app')

@section('content')
<h1>Inventory</h1>

@if ($lowStockCount > 0)
    <div class="banner">⚠ {{ $lowStockCount }} product(s) at or below reorder level.</div>
@endif

<div class="card" style="background:var(--card);border-radius:10px;padding:16px 20px">
    <form class="form-row" method="POST" action="{{ route('products.store') }}">
        @csrf
        <input name="sku" placeholder="SKU" value="{{ old('sku') }}" required>
        <input name="name" placeholder="Product name" value="{{ old('name') }}" required>
        <select name="category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <input name="unit_price" type="number" step="0.01" min="0.01" placeholder="Price" required>
        <input name="reorder_level" type="number" min="0" placeholder="Reorder at" required>
        <button>Add product</button>
    </form>
</div>

<div class="tablewrap"><table>
    <tr><th>SKU</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th></th></tr>
    @foreach ($products as $product)
        @php $stock = (int) $product->stock; @endphp
        <tr>
            <td>{{ $product->sku }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->category->name }}</td>
            <td>{{ $product->unitPrice() }}</td>
            <td class="{{ $stock <= $product->reorder_level ? 'low' : '' }}">{{ $stock }}</td>
            <td>
                <form class="inline" method="POST" action="{{ route('products.movements.store', $product) }}">
                    @csrf
                    <select name="type"><option value="in">+ in</option><option value="out">- out</option></select>
                    <input name="quantity" type="number" min="1" value="1" style="width:70px">
                    <button>Apply</button>
                </form>
                <form class="inline" method="POST" action="{{ route('products.destroy', $product) }}"
                      onsubmit="return confirm('Delete this product?')">
                    @csrf @method('DELETE')
                    <button class="danger">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
</table></div>

{{ $products->links('pagination::bootstrap-4') }}
@endsection
