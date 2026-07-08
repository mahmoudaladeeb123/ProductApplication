<h1>Create New Product</h1>
<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <div class="form-group">
        <label>name</label>
        <input type="text" name="name" placeholder="Enter name" class="form-control">
    </div>
    <div class="form-group">
        <label>price</label>
        <input type="text" name="price" placeholder="Enter price" class="form-control">
    </div>
    <div class="form-group">
        <label>quantity</label>
        <input type="text" name="quantity" placeholder="Enter quantity" class="form-control">
    </div>
    <button type="submit">insert</button>
</form>
{{--
 action="{{ route('post.insert') }}"
 action="/posts/insert"
  --}}
