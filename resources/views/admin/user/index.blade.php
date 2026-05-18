@extends('admin.layouts.master')

@section('content')
    <div class="row">
        <div class="col-md-12">
    @include('utlis.errors')
    @include('utlis.message')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <a class="btn btn-primary p-1 btn-sm" href="{{route('admin.user.create')}}">Create User</a>
                <br>
                <h2 class="text-center">All-Users</h2>
            </div>
            <div class="card-body">
                <div class="table-responsive-lg" >
                <table class="w-100">
                    <tr>
                        <th style="width: 12%;"class="justify-content-center">Sr</th>
                        <th style="width: 16%;"class="justify-content-center">Name</th>
                        <th style="width: 20%;"class="justify-content-center">Email</th>
                        <th style="width: 20%;"class="justify-content-center">Phone</th>
                        <th style="width: 16%;"class="justify-content-center">Edit</th>
                        <th style="width: 16%;"class="justify-content-center">Delete</th>
                    </tr>
                    @forelse($users as $user)
                        <tr>
                            <td class="justify-content-center">{{$user->id}}</td>
                            <td class="justify-content-center">{{$user->username}}</td>
                            <td class="justify-content-center">{{$user->email}}</td>
                            <td class="justify-content-center">{{$user->phone}}</td>
                            <td><a class="btn btn-primary" href="{{route('admin.user.edit',[$user->id])}}">
                                 Edit
                                </a></td>
                            <td>
                                <form action="{{route('admin.user.destroy',[$user->id])}}" method="post">
                                    @csrf
                                    @method('Delete')
                                    <button class="btn btn-danger">
                                  Delete
                                    </button>
                                </form>
                            </td>
                            @empty
                                <td colspan="5" >
                                    <p class="mt-3">Don't have any data</p>
                                </td>
                        </tr>
                    @endforelse
                </table>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
@endsection
