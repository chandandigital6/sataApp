@extends('admin.layouts.master')

@section('content')
    <div class="container">
    <div class="row mt-2">
        <div class="col-md-12">
            @include('utlis.errors')
            @include('utlis.message')
            <div class="card">
                <div class="card-header">
                    <a class="btn btn-primary btn-sm p-2" href="{{route('admin.category.index')}}">All Category</a>
                    <br>
                    <h2 class="text-center mt-4">Add New Game</h2>
                </div>
             <div class="card-body">
                 <form action="{{route('admin.category.store')}}" method="post">
                     @csrf
                     <div class="form-group">
                         <label for="name">Name</label>
                         <input type="text" name="title" id="title" placeholder="Enter new Game name" class="form-control text-white">
                     </div>
                     <div class="form-group">
                         <label for="time">Time</label>
                         <input type="text" class="timepicker form-control" placeholder="please Select time" name="time" id="time" autocomplete="off"/>
                     </div>
                     <br>
                     <div class="text-center">
                         <button class="btn btn-primary btn-sm rounded  btn-lg" type="submit">Submit</button>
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
