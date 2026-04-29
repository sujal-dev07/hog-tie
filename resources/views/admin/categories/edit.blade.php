<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
</head>
<body>

<h1>Edit Category</h1>

<form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div>
        <label>Name:</label>
        <input type="text" name="name" value="{{ $category->name }}" required>
    </div>

    <br>

    <div>
        <label>Parent Category:</label>
        <select name="parent_id">
            <option value="">-- None --</option>

            @foreach($categories as $parent)
                <option value="{{ $parent->id }}"
                    {{ $category->parent_id == $parent->id ? 'selected' : '' }}>
                    {{ $parent->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <button type="submit">Update</button>

</form>

</body>
</html>