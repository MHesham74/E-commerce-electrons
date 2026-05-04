@extends('dashboard.layout.main')
@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add Product form</h4>
                <form class="forms-sample" action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" value="{{ old('name') }}" class="form-control" name="name" id="name"
                            placeholder="Name">
                    </div>
                    @error('name')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror

                    <div class="form-group">
                        <label for="price">Price</label>
                        <input type="number" value="{{ old('price') }}" class="form-control" name="price" id="price"
                            placeholder="price">
                    </div>
                    @error('price')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror

                    <div class="form-group">
                        <label for="sale">Sale</label>
                        <input type="number" value="{{ old('sale') }}" class="form-control" name="sale" id="sale"
                            placeholder="sale">
                    </div>
                    @error('sale')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror

                    <div class="form-group">
                        <label for="count">Count</label>
                        <input type="number" value="{{ old('count') }}" class="form-control" name="count" id="count"
                            placeholder="count">
                    </div>
                    @error('count')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror

                    <div class="form-group">
                        <label for="category_id">Category</label>
                        <select class="form-control" name="category_id" id="category_id">
                            <option value="">Select Category</option>
                            @if (isset($categories))
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    @error('category_id')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label>File upload</label>
                        <input type="file" name="images[]" multiple class="form-control" accept="image/*">
                    </div>
                    @error('images')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    @error('images')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    @if ($errors->has('imgs.*'))
                        @foreach ($errors->get('imgs.*') as $fileErrors)
                            @foreach ($fileErrors as $error)
                                <span
                                    style="color: red; font-size:12px; display:block; margin-top:5px;">{{ $error }}</span>
                            @endforeach
                        @endforeach
                    @endif
                    <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                    <a class="btn btn-light" href="{{ route('product.index') }}">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
