@extends('admin.layouts.master')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
    @include('utlis.errors')
    @include('utlis.message')
    <div class="card">
        <div class=" card-header">
            <a class="btn btn-primary  btn-sm p-1" href="{{route('admin.user.index')}}">All-User</a>
            <h3 class="text-center ">Edit User</h3>
        </div>
        <div class="card-body">
            <form action="{{route('admin.user.update',$users->id)}}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <select name="role" id="role" class="form-control text-white" >
                            <option @if($users->role == 'SuperAdmin') selected @endif value="SuperAdmin">SuperAdmin</option>
                            <option @if($users->role == 'Admin') selected @endif value="Admin">Admin</option>
                        </select>
                </div>
                <div class="form-group">
                    <label for="username">UserName</label>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Please Enter UserName" value="{{$users->username}}"/>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Please Enter Email"value="{{$users->email}}"/>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" class="form-control" name="phone" id="phone" placeholder="Please Enter PhoneNumber"value="{{$users->phone}}"/>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary btn-sm">update</button>
                </div>
            </form>
        </div>
    </div>
            </div>
        </div>
    </div>
@endsection

