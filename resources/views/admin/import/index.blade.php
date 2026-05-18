@extends('admin.layouts.master')

@section('content')
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-12">
                @include('utlis.errors')
                @include('utlis.message')
                <div class="card">
                    <div class="card-header">
                        <br>
                        <h2 class="text-center mt-3">Add All Result</h2>
                    </div>
                    <div class="card-body">
                        <form action="{{route('admin.upload.store')}}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="File">Import-File</label>
                                <input type="file" class="timepicker form-control" placeholder="please Select file"
                                       name="file" id="file"/>
                            </div>
                            <br>
                            <div class="text-center">
                                <button class="btn btn-primary rounded  btn-sm" type="submit">Upload</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
