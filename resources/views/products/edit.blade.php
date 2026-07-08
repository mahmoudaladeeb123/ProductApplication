<h1>Edit Product : {{ $product->name }}</h1>
<form action="{{ route('products.update', $product->id) }}" method="POST">
    @method('PUT')
    @csrf
    <input type="text" name="name" value="{{ $product->name }}">
    <br>
    <br>
    <input type="text" name="price" value="{{ $product->price }}">
    <br>
    <br>
    <input type="text" name="quantity" value="{{ $product->	quantity }}">
    <br>
    <br>
    <button type="submit">update</button>
</form>

