@extends('front.layouts.app')

@section('content')
    @include('utlis.errors')
    @include('utlis.message')
    <section class="callbox">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <p class="loginhead text-center">Login</p>
                    <form action="{{route('login')}}" name="frm_user" id="frm_user" method="post">
                        @csrf
                        <input type="hidden" name="mode" value="login">
                        <p class="sattname text-center">Sign in to Real-Satta</p>
                        <div class="row">
                            <div class="col-md-4"></div>
                            <div class="col-md-4">
                                <div class="form-wrapper">
                                    <input type="email" name="email" id="email" placeholder="Enter Your Email" class="form-control" required="">
                                    <i class="fa fa-user fa-2x" aria-hidden="true"></i>
                                </div>
                                <div class="form-wrapper">
                                    <input type="password" name="password" id="user_pass" placeholder="password" class="form-control" required="">
                                    <i class="fa fa-lock fa-2x" aria-hidden="true"></i>
                                </div>
                                <div class="form-wrapper text-center">
                                     <button class="formbut btn btn-primary ">
                                        Login
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4"></div>
                        </div>
                    </form>
                    <div class="clearfix"></div>
                    <!--<div class="text">
                        <a href="satta-king-forgot-password.php">Forget password</a>
                        <a href="satta-king-register.php">Register Here</a>
                    </div>-->
                </div>
            </div>
        </div>
    </section>
@endsection
