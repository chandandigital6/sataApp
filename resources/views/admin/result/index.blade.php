@extends('admin.layouts.master')

@section('content')
    @include('utlis.errors')
    @include('utlis.message')

    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4 class="text-center mb-0">Today Result</h4>
            </div>

            <div class="card-body">
                <div class="table-responsive-lg">
                    <table class="table table-bordered table-striped w-100">
                        <thead>
                            <tr>
                                <th class="game-col">Game</th>
                                <th class="result-col">Result</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($categories ?? [] as $category)
                                <tr>
                                    <td>
                                        {{ ucwords($category->title) }}
                                    </td>

                                    <td>
                                        <form class="w-100"
                                              action="{{ route('admin.result.update') }}"
                                              method="POST">
                                            @csrf
                                            @method('PUT')

                                            <input type="hidden"
                                                   name="category_id"
                                                   value="{{ $category->id }}">

                                            <div class="input-group">
                                                <input type="text"
                                                       class="form-control"
                                                       name="result"
                                                       placeholder="Today Result"
                                                       value="{{ $category->today_result_value ?? '' }}">

                                                <div class="input-group-append">
                                                    <button type="submit"
                                                            class="btn btn-success btn-sm">
                                                        Update
                                                    </button>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center">
                                        <p class="mt-3 mb-3">Don't have any data</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('custom-styles')
    <style>
        .game-col {
            width: 40%;
        }

        .result-col {
            width: 60%;
        }

        .table td,
        .table th {
            vertical-align: middle;
        }

        .input-group {
            flex-wrap: nowrap;
        }
    </style>
@endsection