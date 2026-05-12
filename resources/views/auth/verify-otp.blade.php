@extends('layouts.app')
@section('title','Verify OTP')

@section('content')

    <div class="container login">

        <div class="row justify-content-center">

            <div class="col-xl-6 col-lg-8 col-md-9">

                <div class="card shadow-lg my-5 otp-login">

                    <div class="card-body p-5">

                        <div class="text-center mb-4">
                            <h4 class="text-gray-900">Email OTP Verification</h4>
                            <p class="text-muted">Enter the OTP sent to your email</p>
                        </div>

                        @if(Session::has('error'))
                            <div class="alert alert-danger">
                                {{ Session::get('error') }}
                            </div>
                        @endif

                        @if(Session::has('success'))
                            <div class="alert alert-success">
                                {{ Session::get('success') }}
                            </div>
                        @endif


                        <form method="POST" action="/verify-otp">

                            @csrf

                            <div class="form-group text-center">

                                <input type="text"
                                       name="otp"
                                       maxlength="6"
                                       class="form-control form-control-lg text-center"
                                       placeholder="Enter 6 digit OTP"
                                       required
                                       style="letter-spacing:5px;font-size:15px;">

                            </div>


                            <div class="form-group mt-4">

                                <button type="submit"
                                        class="btn btn-primary btn-block">

                                    Verify OTP

                                </button>

                            </div>

                        </form>


                        <div class="text-center mt-3">

                            <a href="/login" class="small back-login">
                                Back to Login
                            </a>

                        </div>

                        <hr>

                        <div class="text-center">

                            <button id="resendBtn" class="btn btn-link" disabled type="button">

                                Resend OTP (<span id="timer">30</span>s)

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <script>

        let time = 30;

        let timer = setInterval(function(){

            time--;

            document.getElementById('timer').innerText = time;

            if(time <= 0){

                clearInterval(timer);

                document.getElementById('resendBtn').disabled = false;

                document.getElementById('resendBtn').innerText = "Resend OTP";

            }

        },1000);



        /*
        |--------------------------------------------------------------------------
        | Resend OTP
        |--------------------------------------------------------------------------
        */

        document.getElementById('resendBtn').addEventListener('click',function(){

            let btn = this;

            btn.disabled = true;

            fetch("{{ route('resend.otp') }}",{
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':'{{ csrf_token() }}'
                }
            })
                .then(res => res.json())
                .then(data => {

                    if(data.status){

                        alert("OTP Sent Successfully");

                        let time = 30;

                        btn.innerHTML = 'Resend OTP (<span id="timer">30</span>s)';

                        let timer = setInterval(function(){

                            time--;

                            document.getElementById('timer').innerText = time;

                            if(time <= 0){

                                clearInterval(timer);

                                btn.disabled = false;

                                btn.innerText = "Resend OTP";

                            }

                        },1000);

                    }else{

                        alert(data.message);

                        btn.disabled = false;

                    }

                });

        });

    </script>

@endsection
