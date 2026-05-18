@extends('admin.layouts.master')

@section('content')
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-12">
                @include('utlis.errors')
                @include('utlis.message')
                <div class="card">
                    <div class="card-header">
                        <h2 class="text-center mt-4">Add Game Random-Result</h2>
                    </div>
                    <div class="card-body">
                        <form action="{{route('admin.random.create')}}" method="post">
                            @csrf
                            <div class="form-group">
                                <label for="game_name">Select a Game</label>
                                <select name="game" id="game" class="form-control">
                                    @foreach($categories as $key => $category)
                                        <option value="{{$category->id}}" name="category_id"@if(request('game')==$category->id)selected @endif>{{$category->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="game_name">StartedDate</label>
                                <input type="date" class="form-control"name="start">
                            </div>
                            <div class="form-group">
                                <label for="game_name">EndDate</label>
                                <input type="date" class="form-control" name="end">
                            </div>
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-sm" >
                                    Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
