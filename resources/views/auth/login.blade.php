@extends('layouts.app')
@section('title', 'Login')
@section('content')
    <style type="text/css">
        i:hover {
            cursor: pointer;
        }
    </style>
    <div class="container login">

        <div class="row justify-content-center ">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5 login login-home">
                    <div class="card-body p-3">
                        <div class="row">
                            {{--                            <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>--}}
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Login</h1>
                                    </div>

                                    <form method="POST" action="{{ route('login') }}" class="user">
                                        @csrf

                                        @if (\Session::has('error'))
                                            <div class="alert alert-danger">
                                                <p>{!! \Session::get('error') !!}</p>
                                            </div>
                                        @endif


                                        <div class="form-group">
                                            <input type="text"
                                                   class="form-control form-control-user login-text login-text-r1 login-text-r2"
                                                   id="organization_key" aria-describedby="emailHelp"
                                                   placeholder="Organization Key" name="organization_key" required>
                                            @error('organization_key')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>

                                        <div class="form-group">
                                            <input type="email"
                                                   class="form-control form-control-user @error('email') is-invalid @enderror login-text login-text-r1 login-text-r2 "
                                                   id="email" aria-describedby="emailHelp"
                                                   placeholder="Email" name="email" required>
                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>

                                        <div class="form-label-group input-group">
                                            <input type="password"
                                                   class="form-control form-control-user @error('password') is-invalid @enderror form-control-user login-text login-text-r1 login-text-r2"
                                                   id="password" placeholder="Password" name="password" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i id="eye" class="far fa-eye-slash" onclick=""></i>
                                                </span>
                                            </div>
                                            @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div>

                                        {{--<div class="form-group">
                                            <div class="custom-control custom-checkbox small">
                                                <input type="checkbox" class="custom-control-input" id="remember"
                                                       name="remember">
                                                <label class="custom-control-label" for="customCheck">Remember
                                                    Me</label>
                                            </div>
                                        </div>--}}

                                        <div class="form-group mb-0">
                                            <div class="col-md-12">
                                                @if(Session::has('g-recaptcha-response'))
                                                    <p class="alert {{ Session::get('alert-class', 'alert-danger') }}">
                                                        {{ Session::get('g-recaptcha-response') }}
                                                    </p>
                                                @endif
                                                <div class="g-recaptcha"
                                                     data-sitekey="{{ config('services.recaptcha.key') }}"></div>
                                                <br/>
                                                <button type="submit" class="btn btn-primary login-btn">
                                                    {{ __('Login') }}
                                                </button>

                                            </div>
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
    @push('scripts')
        <script>
            $(document).ready(function () {

                var fullUrl = window.location.href;

                // If URL contains #files and DOES NOT contain library/treegrid/tree
                if (fullUrl.includes("#files") && !fullUrl.includes("library/treegrid/tree")) {

                    // Replace /home with /library/treegrid/tree
                    var correctedUrl = fullUrl.replace("/home", "/library/treegrid/tree");

                    // Save corrected URL
                    document.cookie = "beforeurl=" + encodeURIComponent(correctedUrl) + "; path=/";

                }
                else if (fullUrl.includes("library/treegrid/tree")) {

                    // Normal case: URL already correct
                    document.cookie = "beforeurl=" + encodeURIComponent(fullUrl) + "; path=/";
                }


                $('#eye').click(function () {
                    $('#password').attr('type', $('#password').is(':password') ? 'text' : 'password');
                    if ($('#password').attr('type') === 'password') {
                        $('#eye').removeClass('fa-eye').addClass('fa-eye-slash');
                    } else {
                        $('#eye').removeClass('fa-eye-slash').addClass('fa-eye');
                    }
                });
            });
        </script>
    @endpush
    {{--  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.7.1/jquery.min.js" type="text/javascript"></script>

      <script>

          $(function(){
              function rescaleCaptcha(){
                  var width = $('.g-recaptcha').parent().width();
                  var scale;
                  if (width < 302) {
                      scale = width / 302;
                  } else{
                      scale = 1.0;
                  }

                  $('.g-recaptcha').css('transform', 'scale(' + scale + ')');
                  $('.g-recaptcha').css('-webkit-transform', 'scale(' + scale + ')');
                  $('.g-recaptcha').css('transform-origin', '0 0');
                  $('.g-recaptcha').css('-webkit-transform-origin', '0 0');
              }

              rescaleCaptcha();
              $( window ).resize(function() { rescaleCaptcha(); });

          });

      </script>--}}
@endsection
