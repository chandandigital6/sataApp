@extends('admin.layouts.master')

@section('content')
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-12">
    @include('utlis.errors')
    @include('utlis.message')
            <div class=" card ">
                <div class=" card-header">
                    <a class="btn btn-primary btn-sm p-2" href="{{route('admin.category.index')}}">All Category</a><br>
                    <h2 class="text-center mt-3">Update Game</h2>
                </div>
                <div class="card-body">
                    <form action="{{route('admin.category.update',$category->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" name="title" id="title" placeholder="Enter new Game name" class="form-control text-white"value="{{$category->title}}">
                        </div>
                        <div class="form-group">
                            <label for="time">Time</label>
                            <input type="text" class="timepicker form-control" placeholder="please Select time" name="time" id="time" autocomplete="off"value="{{$category->time}}"/>
                        </div>
                        <br>
                        <div class="text-center">
                            <button class="btn btn-primary rounded  btn-lg" type="submit">Update</button>
                        </div>
                    </form>
                </div>
            </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-styles')
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
@endsection

@section('custom-scripts')
    <script src="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>
    <script>
        $(document).ready(function(){
            $('input.timepicker').timepicker({
                interval: 1,
                dynamic:true
            });
        });

    </script>
@endsection
