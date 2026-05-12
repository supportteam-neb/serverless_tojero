@extends('layouts.app')
@section('title', 'Login')

@section('content')

    <style>
        i:hover{
            cursor:pointer;
        }
    </style>

    <div class="container login">

        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5 login login-home">
                    <div class="card-body p-3">

                        <div class="row">

                            <div class="col-lg-12">

                                <div class="p-5">

                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Login (OTP Verification)</h1>
                                    </div>

                                    <form method="POST" action="/send-otp" class="user">

                                        @csrf

                                        @if(Session::has('error'))
                                            <div class="alert alert-danger">
                                                {!! Session::get('error') !!}
                                            </div>
                                        @endif


                                        <div class="form-group">

                                            <input type="text"
                                                   class="form-control form-control-user login-text login-text-r1 login-text-r2"
                                                   name="organization_key"
                                                   placeholder="Organization Key"
                                                   required>

                                        </div>


                                        <div class="form-group">

                                            <input type="email"
                                                   class="form-control form-control-user login-text login-text-r1 login-text-r2"
                                                   name="email"
                                                   placeholder="Email"
                                                   required>

                                        </div>


                                        <div class="form-label-group input-group">

                                            <input type="password"
                                                   class="form-control form-control-user login-text login-text-r1 login-text-r2"
                                                   id="password"
                                                   name="password"
                                                   placeholder="Password"
                                                   required>

                                            <div class="input-group-append">

<span class="input-group-text">

<i id="eye" class="far fa-eye-slash"></i>

</span>

                                            </div>

                                        </div>


                                        <div class="form-group mt-4">

                                            <button type="submit" class="btn btn-primary login-btn btn-block">
                                                Send OTP
                                            </button>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>

        document.getElementById('eye').addEventListener('click',function(){

            let password=document.getElementById('password');

            if(password.type==='password'){
                password.type='text';
                this.classList.remove('fa-eye-slash');
                this.classList.add('fa-eye');
            }else{
                password.type='password';
                this.classList.remove('fa-eye');
                this.classList.add('fa-eye-slash');
            }

        });

    </script>

@endsection
