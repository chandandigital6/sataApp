@extends('front.layouts.app')
@section('content')
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
<h2>Sponser</h2>
<form action="{{route('storesponser')}}"method="Post">
    @csrf
        <label for="Sponser_id">Sponser_id</label>
        <input type="number" name="Sponser_id" id="Sponser_id" placeholder="Sponser_id"class="form-control"/>
    <Br>
    <br>
        <label for="name">Sponser_Name</label>
        <input type="text" name="name" placeholder="name"class="form-control"/>
    <br>
    <br>
    <button class="btn btn-primary btn-sm" type="submit" value="submit">Next</button>
{{--    <button class="btn btn-success btn-sm" type="submit">Don't have any refel id</button>--}}
</form>
        </div>
    </div>
@endsection
