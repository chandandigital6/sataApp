@extends('admin.layouts.master')

@section('content')
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-12">
                @include('utlis.errors')
                @include('utlis.message')
                <div class="card">
                    <div class="card-header">
                        <h2 class="text-center mt-4">Add old Game Result</h2>
                    </div>
                    <div class="card-body">
                        <form method="get">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="game">Select a Game</label>
                                        <select name="game" id="game" class="form-control">
                                            @foreach($categories as $key => $category)
                                                <option value="{{$category->id}}"@if(request('game')==$category->id)selected @endif>{{$category->title}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="month">Month</label>
                                        <select class="form-control" name="month" id="month" >
                                            <option value="01"@if(request('month')==1)selected @endif>JANUARY</option>
                                            <option value="02"@if(request('month')==2)selected @endif>FEBRUARY</option>
                                            <option value="03"@if(request('month')==3)selected @endif>MARCH</option>
                                            <option value="04"@if(request('month')==4)selected @endif>APRIL</option>
                                            <option value="05"@if(request('month')==5)selected @endif>MAY</option>
                                            <option value="06"@if(request('month')==6)selected @endif>JUNE</option>
                                            <option value="07"@if(request('month')==7)selected @endif>JULY</option>
                                            <option value="08"@if(request('month')==8)selected @endif>AUGUST</option>
                                            <option value="09"@if(request('month')==9)selected @endif>SEPTEMBER</option>
                                            <option value="10"@if(request('month')==10)selected @endif>OCTOBER</option>
                                            <option value="11"@if(request('month')==11)selected @endif>NOVEMBER</option>
                                            <option value="12"@if(request('month')==12)selected @endif>DECEMBER</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="year">Year</label>
                                        <select name="year" id="year" class="form-control">
                                            @for($i=2020;$i<=now()->year;$i++)
                                                <option value="{{$i}}" @if(request('year')==$i)selected @endif>
                                                    {{$i}}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="text-center">
                                    <button class="btn btn-primary mt-4 p-2">
                                        Load
                                    </button>
                                    </div>
                                </div>
                            </div>
                            <br>
                        </form>

                        <div class="container">

                                @foreach( $results as $result)
                                <div class="row">
                                    <div class="col-md-12">
                                    <form action="{{route('admin.update-old-result', [$result['result_id']])}}" method="post">
                                        @csrf
                                        @method('PUT')
                                        <div class="col-md-12">
                                            <input type="hidden" name="game_id" value="{{$result['game_id']}}" >
                                            <input type="hidden" name="date" value="{{$result['date']}}">
                                            <strong>{{$result['date']}}</strong>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="input-group">
                                            <input type="text" name="result" value="{{$result['result']}}"class="form-control">
                                                <div class="input-group-append">
                                            <button class="btn btn-primary ">
                                                Update
                                            </button>
                                            </div>
                                            </div>
                                        </div>
                                    </form>
                                    </div>
                                </div>
                                @endforeach
                        </div>

{{--                        <div class="table-responsive">--}}
{{--                            <table class="w-100 justify-content-between">--}}
{{--                                <tr>--}}
{{--                                    <th class="text-center">Date</th>--}}
{{--                                    <th class="text-center">UpDate Result</th>--}}
{{--                                </tr>--}}
{{--                                @for( $i=1; $i<=31; $i++)--}}
{{--                                    <tr>--}}
{{--                                        <td class="text-center forfirtcolor">{{$i}}</td>--}}
{{--                                        <td class="text-center forfirtcolor">--}}
{{--                                            <div class="input-group">--}}
{{--                                                <input type="text"--}}
{{--                                                       class="form-control"--}}
{{--                                                       name="result"--}}
{{--                                                       style="width:150px!important;"--}}
{{--                                                       placeholder="update Result"--}}
{{--                                                >--}}
{{--                                                <div class="input-group-append">--}}
{{--                                                    <button class="btn btn-success btn-sm">--}}
{{--                                                        Update--}}
{{--                                                    </button>--}}
{{--                                                </div>--}}
{{--                                            </div>--}}
{{--                                        </td>--}}
{{--                                    </tr>--}}
{{--                                @endfor--}}
{{--                            </table>--}}
{{--                        </div>--}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

