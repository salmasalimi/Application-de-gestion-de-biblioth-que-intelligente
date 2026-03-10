@extends('layouts.app')


@section('contents')
<div class="min-vh-100 d-flex justify-content-center align-items-center" style="margin-top: -11rem;">
    <div class="col-md-12">
        <div class="mb-3">
            <!-- Titre principal aligné à gauche -->
            <div class="py-4">
                <h1 class="m-1  text-gray">Profile</h1>
            </div>
            <hr  />
            <div class="card-body">
                <!-- Sous-titre aligné à gauche -->
                <div class="mb-1">
                    <h4 class=" m-3 text-gray-700">Profile Settings</h4>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="p-1">
                        
                            <div class="col-md-6">
                                <label class="text-gray-700">Name</label>
                                <input type="text" class="form-control" name="name" placeholder="First name" value="{{ old('name', auth()->user()->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="text-gray-700">Email</label>
                                <input type="email" class="form-control" name="email" placeholder="Email" value="{{ old('email', auth()->user()->email) }}" disabled>
                            </div>
                        </div>

                        
                            <div class="col-md-6">
                                <label class="text-gray-700">Phone</label>
                                <input type="text" class="form-control" name="phone" placeholder="Phone number" value="{{ old('phone', auth()->user()->phone ?? '') }}">
                            </div>
                            <div class="col-md-6">
                                <label class="text-gray-700">Address</label>
                                <input type="text" class="form-control" name="address" placeholder="Address" value="{{ old('address', auth()->user()->address ?? '') }}">
                            </div>
                       

                        <div class="text mt-4">
                            <button type="submit" class="btn btn-primary">Save Profile</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
