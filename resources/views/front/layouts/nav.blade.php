
<section class="topboxnew">
    <p style="text-align: center">
        <img src="{{asset('Logo3.png')}}" style="width:130px;text-align:text-center" alt="Real Satta King" >
        </p>
    <div class="container-fluid">
        <div class="col-md-12 nopadding">
            <div class="newnav">
                <ul>
                    <li>
                        <a href="{{route('home')}}"@class([
                                    'active'=> request()->routeIs('home')
                                ])>
                            HOME</a>
                    </li>
                    <li>
                        <a href="{{route('chart')}}" @class([
                                    'active'=> request()->routeIs('chart')
                                ])>
                            CHART</a>
                    </li>
                    <li>
                        <a href="{{route('contact-us')}}"@class([
                                    'active'=> request()->routeIs('contact-us')
                                ])>
                            CONTACT</a>
                    </li>
                    <li>
                        @auth
                            <a href="{{route('admin.dashboard')}}">MY ACCOUNT</a>
                            @else
                            <a href="{{route('index')}}"@class([
                                    'active'=> request()->routeIs('index')
                                ])>
                                LOGIN
                            </a>
                        @endauth
                    </li>
                </ul>
                <div class="clearfix"></div>
            </div>

            <div class="text_slide">
                <marquee style="color:#fff;" onmouseover="this.stop();" onmouseout="this.start();"><b>satta king 786, gali satta , disawar satta, satta king gali disawar ,
                online satta king, satta king gali disawar,Real Satta, Satta King live result, Real Satta chart, Real Satta online result, Real Satta online, Real Satta
                        result today, Gali result, Desawar result, Faridabad result, Gaziyabad result, Satta matka king,
                        Real Satta up, Real Satta desawar, Real Satta gali, Real Satta 2020 chart, Satta baba king, Gali
                        live result, Disawar live result, Satta Number, Matka Number, Satta.com, Satta Game, Gali
                        Number, Delhi Real Satta, Satta Bazar, Real Satta 2021, Real Satta 2022, Gali Leak Number, Gali
                        Single Jodi, Black Satta Result, Black Real Satta, Real Satta India </b></marquee>
            </div>
        </div>
    </div>
</section>
<section class="sattalogo">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <span style="font-size: 36px;"><a href="{{route('home')}}" class="blink">REAL SATTA</a></span>
            </div>
        </div>
    </div>
</section>
