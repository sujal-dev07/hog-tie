<h2>Images for {{ $product->name }}</h2>

<form method="POST" action="{{ route('admin.products.images.store', $product->id) }}" enctype="multipart/form-data">
    @csrf
    <input type="file" name="image">
    <button type="submit">Upload</button>
</form>

<hr>

<ul>
@foreach ($images as $image)
    <li>
        {{ $image->image }}

        <form method="POST" action="{{ route('admin.products.images.destroy', $image->id) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
@endforeach
</ul>
