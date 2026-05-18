@extends('admin.layouts.master')

@section('content')
    <div class="row">
        <div class="col-md-12">
    @include('utlis.errors')
    @include('utlis.message')
   <div class="container-fluid">
       <div class="card">
           <div class="card-header">
               <a class="btn btn-primary p-2" href="{{route('admin.category.create')}}">Create a Game</a>
               <br>
               <h4 class="text-center mt-3">All Game</h4>
           </div>
           <div class="card-body ">
               <div class="table-responsive-lg" style="overflow-x:auto;">
               <table class="w-100 text-center ">
                   <tr>
                       <th>Change</th>
                       <th>Id</th>
                       <th>Name</th>
                       <th>Time</th>
                       <th>Actions</th>
                   </tr>
                   <tbody class="sort_menu">
                   @forelse($categories as $key=> $category)
                    @if ( Auth::user()->role == 'superAdmin' ||  Auth::user()->id == $category->user)
                        <tr data-id="{{$category->id}}" style="height: 36px">
                       <td class="handle"></td>
                       <td>
                           <p class="mt-4">{{($category->id)}}</p>
                       </td>
                       <td>
                           <p class="mt-4">{{ucwords($category->title)}}</p>
                       </td>
                       <td>
                           <p style="white-space: nowrap;" class="mt-4 d-flex justify-content-center ">{{ucwords($category->time)}}</p>
                       </td>
                       <td class=" mt-4 d-flex justify-content-between">
                           <a href="{{route('admin.old-result.index', $category)}}" class="btn btn-success  btn-sm p-1 mr-1">View</a>
                           <a class="btn btn-primary  btn-sm p-1 mr-1" href="{{route('admin.category.edit',[$category->id])}}">
                               Edit
                           </a>
                           <form action="{{route('admin.category.destroy',[$category->id])}}" method="post" class="mr-1">
                               @csrf
                               @method('Delete')
                           <button class="btn btn-danger btn-sm p-1">
                                 Delete
                           </button>
                           </form>
                       </td>
                       </tr>
                       @endif
                       @empty
                       <tr>
                           <td colspan="5" >
                              <p class="mt-3">Don't have any data</p>
                           </td>
                   </tr>
                     
                   @endforelse
                   </tbody>
               </table>
               </div>
           </div>
       </div>
   </div>
        </div>
   </div>
@endsection
@section('custom-scripts')
<script src="//code.jquery.com/ui/1.11.4/jquery-ui.min.js"></script>
<script>
    $(document).ready(function () {
        function updateToDatabase(idString) {
            $.ajaxSetup({headers: {'X-CSRF-TOKEN': '{{csrf_token()}}'}});

            $.ajax({
                url: '/admin/category/update-order',
                method: 'POST',
                data: {ids: idString},
                success: function () {
                    alert('Successfully updated')
                    //do whatever after success
                }
            })
        }

        var target = $('.sort_menu');
        target.sortable({
            handle: '.handle',
            placeholder: 'highlight',
            axis: "y",
            update: function (e, ui) {
                var sortData = target.sortable('toArray', {attribute: 'data-id'})
                updateToDatabase(sortData.join(','))
            }
        })

    })
</script>
@endsection


@section('custom-styles')
    <link href="//code.jquery.com/ui/1.11.3/themes/smoothness/jquery-ui.css"/>
    <style>
        .list-group-item {
            align-items: center;
        }

        .highlight {
            background: #f7e7d3;
            min-height: 30px;
            list-style-type: none;
        }

        .handle {
            min-width: 18px;
            background: #607D8B;
            height: 15px;
            display: inline-block;
            cursor: move;
            margin-right: 10px;
            margin-top: 15px;
        }

    </style>
@endsection
