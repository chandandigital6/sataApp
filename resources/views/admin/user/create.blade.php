@extends('admin.layouts.master')

@section('content')
    <div class="container">
    <div class="row">
        <div class="col-md-12">
    @include('utlis.errors')
    @include('utlis.message')
    <div class="card">
        <div class="card-header">
            <a class="btn btn-primary" href="{{route('admin.user.index')}}">All User</a>
            <br>
            <h2 class="text-center mt-3">Create User</h2>
        </div>
        <div class="card-body">
            <form action="{{route('admin.user.store')}}" method="POST">
                @csrf
                <div class="form-group">
                    <select name="role" id="role" class="form-control">
                        <option value="SuperAdmin">SuperAdmin</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="username">UserName</label>
                    <input type="text" class="form-control" name="username" id="username" placeholder="Please Enter UserName"/>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" name="email" id="email" placeholder="Please Enter Email"/>
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" class="form-control" name="phone" id="phone" placeholder="Please Enter Ph.No"/>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="Please Enter Password"/>
                </div>
                <div class="text-center">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </form>
        </div>
    </div>
        </div>
    </div>
    </div>
@endsection
