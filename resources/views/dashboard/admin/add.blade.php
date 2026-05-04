@extends('dashboard.layout.main')
@section('content')
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add Admin form</h4>
                <form class="forms-sample" action="{{ route('admin.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                    </div>
                    @error('name')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label for="age">age</label>
                        <input type="number" class="form-control" name="age" id="age" placeholder="age">
                    </div>
                    @error('age')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label for="phone">phone</label>
                        <input type="text" class="form-control" name="phone" id="phone" placeholder="phone">
                    </div>
                    @error('phone')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label for="email">Email address</label>
                        <input type="email" class="form-control" name="email" id="email" placeholder="Email">
                    </div>
                    @error('email')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" class="form-control" name="password" id="password" placeholder="Password">
                    </div>
                    @error('password')
                        <span style="color: red;font-size:12px">{{ $message }}</span>
                    @enderror
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select class="form-control" name="gender" id="gender">
                            <option value="0">Male</option>
                            <option value="1">Female</option>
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
