@extends('admin.layouts.master')

@section('content')
    @include('utlis.errors')
    @include('utlis.message')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4 class="text-center">Today Result</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive-lg">
                     <table class="w-100 justify-content-between">
                        <tr>
                            <th id="col-6">Game</th>
                            <th id="col-6">Result</th>
                        </tr>
                       @forelse($categories as $key => $category)
                    
                            <tr>
                                    @if ( Auth::user()->role == 'superAdmin' ||  Auth::user()->id == $category->user)
                                {{-- <td>{{$key + 1}}</td> --}}
                                <td>{{ucwords($category->title)}}</td>
                                {{-- <td style="white-space: nowrap;" class="justify-content-center">{{strtoupper($category->time)}}</td> --}}
                                <td style="white-space: nowrap; display: flex;" >
                                    <form class="w-100" action="{{route('admin.result.update')}}" method="post">
                                        @csrf
                                        @method("PUT")
                                        <input type="hidden" name="category_id" value="{{$category->id}}">
                                        <div class="input-group">
                                            <input type="text"
                                                   class="form-control"
                                                   name="result"
                                                 
                                                   placeholder="Today Result"
                                                   value="{{optional($category->todayResult())->result}}">
                                            <div class="input-group-append">
                                            <button class="btn btn-success btn-sm">
                                                   Update
                                            </button>
                                            </div>
                                        </div>
                                    </form>
                                </td>
                                  @endif
                                @empty
                                    <td colspan="5" >
                                        <p class="mt-3">Don't have any data</p>
                                    </td>
                            </tr>
                      
                        @endforelse
                    </table>
                <!--<table class="w-100 justify-content-between">-->
                <!--    <tr>-->
                <!--        <th id="col">No.</th>-->
                <!--        <th id="col-2">Game</th>-->
                <!--        <th id="col-4">Time</th>-->
                <!--        <th id="col-5">Result</th>-->
                <!--    </tr>-->
                <!--    @forelse($categories as $key => $category)-->
                <!--        <tr>-->
                <!--            <td>{{$key + 1}}</td>-->
                <!--            <td>{{ucwords($category->title)}}</td>-->
                <!--            <td style="white-space: nowrap;" class="justify-content-center">{{strtoupper($category->time)}}</td>-->
                <!--            <td style="white-space: nowrap; display: flex;" >-->
                <!--                <form action="{{route('admin.result.update')}}" method="post">-->
                <!--                    @csrf-->
                <!--                    @method("PUT")-->
                <!--                    <input type="hidden" name="category_id" value="{{$category->id}}">-->
                <!--                    <div class="input-group">-->
                <!--                        <input type="text"-->
                <!--                               class="form-control"-->
                <!--                               name="result"-->
                <!--                               style="width:150px!important;"-->
                <!--                               placeholder="Today Result"-->
                <!--                               value="{{optional($category->todayResult())->result}}">-->
                <!--                        <div class="input-group-append">-->
                <!--                        <button class="btn btn-success btn-sm">-->
                <!--                               Update-->
                <!--                        </button>-->
                <!--                        </div>-->
                <!--                    </div>-->
                <!--                </form>-->
                <!--            </td>-->
                <!--            @empty-->
                <!--                <td colspan="5" >-->
                <!--                    <p class="mt-3">Don't have any data</p>-->
                <!--                </td>-->
                <!--        </tr>-->
                <!--    @endforelse-->
                </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('custom-styles')
    <style>
        #col{
            width: 25%;
        }
        #col-2{
            width: 25%
        }
        #col-4{
            width: 25%
        }
        #col-5{
            width: 25%
        }
    </style>
@endsection
