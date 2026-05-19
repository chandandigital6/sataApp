@extends('front.layouts.app')

@section('content')
    <!-- =====GAME PRIMARY START=====-->
    <section class="advotisement">
        <div>
            <div class="row p-0">
                <div class="col-md-12">
                    <div class="card" style="background: #ebad30e6;">
                        <div class="card-body" style="border:5px dotted black">
                            <div>
                                {!! $gridData->advotisement !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="circlebox">
        <div>
            <div class="row ">
                <div class="col-md-5"></div>

                <div class="col-md-12 text-center">
                    <div class="liveresult">
                        <div class="datetime">
                            <div id="clockbox"></div>
                        </div>

                        <p class="hintext">हा भाई यही आती हे सबसे पहले खबर रूको और देखो </p>

                        @foreach($services ?? [] as $service)
                            <div class="sattaname">
                                <p>{{ $service['game_name'] }}</p>
                            </div>
                            <div class="sattaresult">
                                <font>
                                    <span>
                                        @if($service['result'] <= 9)
                                            {{ str_pad((string) $service['result'], 2, '0', STR_PAD_LEFT) }}
                                        @else
                                            {{ $service['result'] }}
                                        @endif
                                    </span>
                                </font>
                            </div>
                        @endforeach

                        @if(!empty($nextservices))
                            @php
                                $nextToday = $nextservices->todayResult();
                                $nextResultVal = $nextToday ? $nextToday->result : null;
                            @endphp

                            <div class="sattaname">
                                <p>{{ $nextservices->title }}</p>
                            </div>
                            <div class="sattaresult">
                                <font>
                                    <span>
                                        @if(!empty($nextResultVal) && !in_array(strtolower((string) $nextResultVal), ['na', 'n/a']))
                                            @if($nextResultVal <= 9)
                                                {{ str_pad((string) $nextResultVal, 2, '0', STR_PAD_LEFT) }}
                                            @else
                                                {{ $nextResultVal }}
                                            @endif
                                        @else
                                            <p>
                                                <strong class="waitimg">
                                                    <img class="lazy" src="{{ asset('m/d.gif') }}" alt="waiting">
                                                </strong>
                                            </p>
                                        @endif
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

    <section class="sattadividerr">
        <div class="container">
            <div class="col-md-12 text-center">
                <h4 class="text-center text-white">
                    व्हाट्सएप पर सुपर फास्ट रिजल्ट देखने के लिए नीचे दिए गए लिंक पर जाएं और चैनल को फॉलो करें।
                </h4>
                <a href="https://whatsapp.com/channel/0029Vb67katLikgE57Pwhj0T">
                    <h4 style="color:blue">
                        <img src="{{ url('Join-WhatsApp.png') }}" width="180px">
                    </h4>
                </a>
            </div>
        </div>
    </section>

    @if(!empty($fulldata) && $fulldata['fullDetail'] != '<p>test</p>')
        <section class="top-advo">
            <div>
                <div class="row p-0">
                    <div class="col-md-12">
                        <div class="card top_card">
                            <div class="card-body">
                                <div>
                                    {!! $fulldata['fullDetail'] !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="top-advo">
        <div>
            <div class="row p-0">
                <div class="col-md-12">
                    <div class="card top_card">
                        <div class="card-body">
                            <div>
                                {!! $advice->advice !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =====GAME TABLE START=====-->
    <section class="tablebox1">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-md-12 nopadding">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="forblack">
                            <tr>
                                <th class="col-md-4 text-center">सट्टा का नाम</th>
                                <th class="col-md-4 text-center">कल आया था</th>
                                <th class="col-md-4 text-center">आज का रिज़ल्ट</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($results as $key => $result)
                                @php
                                    $slugUrl = $categorySlugs[$result['title']] ?? null;
                                @endphp

                                <tr style="height: 36px">
                                    <td class="foryellow">
                                        @if(!empty($slugUrl))
                                            <a href="{{ route('game.record', ['slug' => $slugUrl]) }}"
                                               target="_blank"
                                               class="gamenameeach">
                                                {{ $result['title'] }}
                                            </a>
                                            <br>
                                        @else
                                            <span class="gamenameeach">{{ $result['title'] }}</span>
                                            <br>
                                        @endif

                                        <span class="time">{{ $result['time'] }}</span><br>

                                        @if(!empty($slugUrl))
                                            <a style="font-size:12px;color:#000000;"
                                               target="_blank"
                                               href="{{ route('game.record', ['slug' => $slugUrl]) }}">
                                                Record Chart
                                            </a>
                                        @endif
                                    </td>

                                    <td>
                                        @if(isset($result['lastDayResult']) && $result['lastDayResult'] !== null && $result['lastDayResult'] !== '' && !in_array(strtolower((string) $result['lastDayResult']), ['na', 'n/a']))
                                            @if($result['lastDayResult'] <= 9)
                                                {{ str_pad($result['lastDayResult'], 2, '0', STR_PAD_LEFT) }}
                                            @else
                                                {{ $result['lastDayResult'] }}
                                            @endif
                                        @endif
                                    </td>

                                    <td>
                                        @if(isset($result['todayResult']) && $result['todayResult'] !== null && $result['todayResult'] !== '' && !in_array(strtolower((string) $result['todayResult']), ['na', 'n/a']))
                                            @if($result['todayResult'] <= 9)
                                                {{ str_pad($result['todayResult'], 2, '0', STR_PAD_LEFT) }}
                                            @else
                                                {{ $result['todayResult'] }}
                                            @endif
                                        @else
                                            @if(now()->lte(\Carbon\Carbon::parse($result['time'])))
                                                <p>
                                                    <strong class="waitimg">
                                                        <img class="lazy" alt="waiting" src="{{ asset('m/d.gif') }}">
                                                    </strong>
                                                </p>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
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
    </section>

    <br>

    <section class="tablebox1">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-md-12 nopadding">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="forblack">
                            <tr>
                                <th class="col-md-4 text-center">सट्टा का नाम</th>
                                <th class="col-md-4 text-center">कल आया था</th>
                                <th class="col-md-4 text-center">आज का रिज़ल्ट</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse($ressect as $key => $result)
                                @php
                                    $slugUrl = $categorySlugs[$result['title']] ?? null;
                                @endphp

                                <tr style="height: 36px">
                                    <td class="foryellow">
                                        @if(!empty($slugUrl))
                                            <a href="{{ route('game.record', ['slug' => $slugUrl]) }}"
                                               target="_blank"
                                               class="gamenameeach">
                                                {{ $result['title'] }}
                                            </a>
                                            <br>
                                        @else
                                            <span class="gamenameeach">{{ $result['title'] }}</span>
                                            <br>
                                        @endif

                                        <span class="time">{{ $result['time'] }}</span><br>

                                        @if(!empty($slugUrl))
                                            <a style="font-size:12px;color:#000000;"
                                               target="_blank"
                                               href="{{ route('game.record', ['slug' => $slugUrl]) }}">
                                                Record Chart
                                            </a>
                                        @endif
                                    </td>

                                    <td>
                                        @if(isset($result['lastDayResult']) && $result['lastDayResult'] !== null && $result['lastDayResult'] !== '' && !in_array(strtolower((string) $result['lastDayResult']), ['na', 'n/a']))
                                            @if($result['lastDayResult'] <= 9)
                                                {{ str_pad($result['lastDayResult'], 2, '0', STR_PAD_LEFT) }}
                                            @else
                                                {{ $result['lastDayResult'] }}
                                            @endif
                                        @endif
                                    </td>

                                    <td>
                                        @if(isset($result['todayResult']) && $result['todayResult'] !== null && $result['todayResult'] !== '' && !in_array(strtolower((string) $result['todayResult']), ['na', 'n/a']))
                                            @if($result['todayResult'] <= 9)
                                                {{ str_pad($result['todayResult'], 2, '0', STR_PAD_LEFT) }}
                                            @else
                                                {{ $result['todayResult'] }}
                                            @endif
                                        @else
                                            @if(now()->lte(\Carbon\Carbon::parse($result['time'])))
                                                <p>
                                                    <strong class="waitimg">
                                                        <img class="lazy" alt="waiting" src="{{ asset('m/d.gif') }}">
                                                    </strong>
                                                </p>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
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
    </section>
    <!-- =====GAME TABLE END=====-->

    @if(!empty($topData) && $topData['top_advotisement'] != '<p>test</p>')
        <section class="callbox">
            <div class="">
                <div class="text-center">
                    <div>
                        <div class="card top_card">
                            <div class="card-body">
                                <div>
                                    {!! $topData['top_advotisement'] !!}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="octoberresultchart">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center">
                    <h2 id="date"></h2>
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
                            @foreach($data as $key => $result)
                                @if($key === 0)
                                    <thead class="p-0">
                                    <tr>
                                        @foreach($result as $col)
                                            <th class="table_chart_section_01 col-md-2 text-center forfirtcolor">
                                                <strong class="fon">{{ $col }}</strong>
                                            </th>
                                        @endforeach
                                    </tr>
                                    </thead>
                                @else
                                    <tbody class="colorchange">
                                    <tr>
                                        @foreach($result as $col)
                                            @if($loop->first)
                                                <td class="text-center forfirtcolor">
                                                    @if(!empty($col))
                                                        {{ $col }}
                                                    @else
                                                        <span>-</span>
                                                    @endif
                                                </td>
                                            @else
                                                <td class="text-center">
                                                    @if(!empty($col))
                                                        {{ $col }}
                                                    @else
                                                        <span>-</span>
                                                    @endif
                                                </td>
                                            @endif
                                        @endforeach
                                    </tr>
                                    </tbody>
                                @endif
                            @endforeach
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section("custom-styles")
    <style>
        .advo p {
            line-height: 40px;
        }
    </style>
@endsection






@section("custom-script")
    <script type="text/javascript">
        function MYDate() {
            var mydate = new Date();
            var month = mydate.getMonth();
            var year = mydate.getYear();

            if (year < 1000) {
                year += 1900;
            }

            var marr = new Array(
                "JANUARY", "FEBRUARY", "MARCH", "APRIL", "MAY", "JUNE",
                "JULY", "AUGUST", "SEPTEMBER", "OCTOBER", "NOVERMBER", "DECEMBER"
            );

            document.getElementById('date').innerText = marr[month] + " RESULT CHART " + year;
        }

        MYDate();
    </script>
@endsection

{{-- @section("custom-script")
    <script type="text/javascript">
        function MYDate() {
            var mydate = new Date();
            var day = mydate.getDay();
            var month = mydate.getMonth();
            var year = mydate.getYear();
            var d = mydate.getDate();
            if (year < 1000)
                year += 1900;
            if (d < 10)
                d = "0" + d;
            var darr = new Array("sunday", "sunday", "sunday", "sunday", "sunday", "sunday", "sunday",);
            var marr = new Array("JANUARY", "FEBRUARY", "MARCH", "APRIL", "MAY", "JUNE", "JULY", "AUGUST", "SEPTEMBER", "OCTOBER", "NOVERMBER", "DECEMBER");
            document.getElementById('date').innerText = marr[month] + " " + "RESULT CHART " + year;
        }

        MYDate();
    </script>
@endsection --}}





