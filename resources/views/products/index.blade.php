<!DOCTYPE html>
<html lang="en">

<head>
    <name>All products</name>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>

<body>

     <a class="btn btn-primary" href="{{ route('products.create') }}" role="button">Create</a>
<br>
<br>
{{-- <a class="btn btn-danger"  role="button">Delete All by truncate</a> --}}
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
    <table class="table">
        <thead>
            <tr>
                <th scope="col">id</th>
                <th scope="col">name</th>
                <th scope="col">price</th>
                <th scope="col">quantity</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <th scope="row">{{ $product->id }}</th>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>
                        <a class="btn btn-primary" href="{{ route('products.edit',$product->id) }}" role="button">Edit</a>
                        <br>
                        <br>
                        <form action="{{ route('products.destroy',$product->id) }}" method="POST">
                            @method('DELETE')
                             @csrf
                            <button type="submit">Delete</button>
                        </form>
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>






{{-- @foreach ($products as $product)
    {{ $product->id }}
    <br>
    {{ $product->name }}
    <br>
    {{ $product->price }}
    <br>
    {{ $product->created_at}}
    <br>
    {{ $product->updated_at }}
    <br>
@endforeach --}}
