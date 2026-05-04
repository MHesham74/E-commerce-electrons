@extends('dashboard.layout.main')
@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Edit Admin form</h4>
                <form class="forms-sample" action="{{ route('admin.update', $data->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Name"
                            value="{{ $data->name }}">
                    </div>
                    @error('name')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label for="age">age</label>
                        <input type="number" class="form-control" name="age" id="age" placeholder="age"
                            value="{{ $data->age }}">
                    </div>
                    @error('age')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label for="phone">phone</label>
                        <input type="text" class="form-control" name="phone" id="phone" placeholder="phone"
                            value="{{ $data->phone }}">
                    </div>
                    @error('phone')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label for="exampleInputEmail3">Email address</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Email"
                            value="{{ $data->email }}">
                    </div>
                    @error('email')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select class="form-control" name="gender" id="gender">
                            <option value="0" {{ $data->gender == 0 ? 'selected' : '' }}>Male</option>
                            <option value="1" {{ $data->gender == 1 ? 'selected' : '' }}>Female</option>
                        </select>
                    </div>
                    @error('gender')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                    <a class="btn btn-light" href="{{ route('admin.index') }}">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection
