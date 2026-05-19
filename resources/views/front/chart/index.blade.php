@extends('front.layouts.app')

@section('content')
    <!-- =====GAME PRIMARY START=====-->
    <section class="circlebox">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <div class="liveresult">
                        <div class="datetime">
                            <div id="clockbox"></div>
                        </div>

                        <p class="hintext">हा भाई यही आती हे सबसे पहले खबर रूको और देखो</p>

                        @forelse($services ?? [] as $service)
                            <div class="sattaname">
                                <p>{{ $service['game_name'] ?? '' }}</p>
                            </div>

                            <div class="sattaresult">
                                <font>
                                    <span>{{ $service['result'] ?? '-' }}</span>
                                </font>
                            </div>
                        @empty
                            <div class="sattaresult">
                                <font>
                                    <span>
                                        <p>
                                            <strong class="waitimg">
                                                <img class="lazy"
                                                     src="{{ asset('tamplate/admin/upimages/d.gif') }}"
                                                     alt="waiting"
                                                     width="40"
                                                     height="40">
                                            </strong>
                                        </p>
                                    </span>
                                </font>
                            </div>
                        @endforelse

                        @if(!empty($nextservices))
                            <div class="sattaname">
                                <p>{{ $nextservices->title ?? '' }}</p>
                            </div>

                            <div class="sattaresult">
                                <font>
                                    <span>
                                        <p>
                                            <strong class="waitimg">
                                                <img class="lazy"
                                                     src="{{ asset('m/d.gif') }}"
                                                     alt="waiting">
                                            </strong>
                                        </p>
                                    </span>
                                </font>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- =====GAME PRIMARY ENDS=====-->


    @foreach($chartMonths ?? [] as $chart)
        <section class="octoberresultchart">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <p class="h1">{{ $chart['title'] ?? 'Result Chart' }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="newtable">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12 nopadding">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                @forelse($chart['data'] ?? [] as $key => $row)
                                    @if($key === 0)
                                        <thead>
                                            <tr>
                                                @foreach($row as $col)
                                                    <th class="table_chart_section_01 forfirtcolor text-center">
                                                        <strong class="fon">{{ !empty($col) ? $col : '-' }}</strong>
                                                    </th>
                                                @endforeach
                                            </tr>
                                        </thead>

                                        <tbody class="colorchange">
                                    @else
                                        <tr>
                                            @foreach($row as $col)
                                                <td class="text-center {{ $loop->first ? 'forfirtcolor' : '' }}">
                                                    {{ !empty($col) ? $col : '-' }}
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endif
                                @empty
                                    <tbody>
                                        <tr>
                                            <td class="text-center">No chart data found.</td>
                                        </tr>
                                @endforelse

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    <style>
        .h1 {
            font-size: 22px;
        }
    </style>
@endsection