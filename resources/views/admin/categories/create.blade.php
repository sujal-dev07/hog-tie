@extends('admin.layouts.app')



@section('content')
<style>
/* Page background */
body{
    background:#f4f2ef;
    font-family:"Segoe UI", sans-serif;
}

/* Page title */
h2{
    text-align:center;
    margin-top:40px;
    margin-bottom:25px;
    font-weight:600;
    color:#333;
}

/* Form container */
form{
    width:450px;
    margin:auto;
    background:#ffffff;
    padding:35px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* Form groups */
form div{
    margin-bottom:18px;
}

/* Labels */
label{
    font-size:14px;
    font-weight:500;
    color:#444;
}

/* Inputs + select */
input,
select{
    width:100%;
    padding:12px;
    margin-top:6px;
    border:1px solid #ddd;
    border-radius:8px;
    font-size:14px;
    outline:none;
    transition:0.2s;
}

/* Focus effect */
input:focus,
select:focus{
    border-color:#b38b66;
}

/* Button */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:25px;
    background:#b38b66;
    color:white;
    font-size:15px;
    cursor:pointer;
    transition:0.3s;
}

/* Button hover */
button:hover{
    background:#9b7554;
}

/* Error box */
.error-box{
    width:450px;
    margin:20px auto;
    background:#ffe6e6;
    border-left:4px solid #e74c3c;
    padding:15px;
    border-radius:6px;
}

.error-box ul{
    margin:0;
    padding-left:18px;
}


</style>

<h2>Add Category</h2>

@if ($errors->any())
    <ul style="color:red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('admin.categories.store') }}">
    @csrf

    <div>
        <label>Category Name</label><br>
        <input type="text" name="name" placeholder="Category name" required>
    </div>

    <br>

    <div>
        <label>Parent Category (optional)</label><br>
        <select name="parent_id">
            <option value="">-- No Parent (Top Level) --</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <br>

    <button type="submit">Save</button>
</form>
@endsection