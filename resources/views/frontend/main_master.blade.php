<!DOCTYPE html>
<html lang="en">
@php
    $footerdetail = App\Models\FooterDetails::find(1);
    $openingshours = App\Models\Openingshour::find(1);

@endphp

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="{{ $footerdetail->title }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="Tej Nepali">


    <title>@yield('title') </title>
    {{-- {{ $footerdetail->title }} --}}

    <!-- Favicons-->
    <link rel="shortcut icon" href="{{ asset('frontend/assets/img/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon"
        href="{{ asset('frontend/assets/img/apple-touch-icon-57x57-precomposed.png') }}">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72"
        href="{{ asset('frontend/assets/img/apple-touch-icon-72x72-precomposed.png') }}">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114"
        href="{{ asset('frontend/assets/img/apple-touch-icon-114x114-precomposed.png') }}">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144"
        href="{{ asset('frontend/assets/img/apple-touch-icon-144x144-precomposed.png') }}">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.16/css/bootstrap-multiselect.min.css">

    {{-- sweet alert --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <!-- GOOGLE WEB FONT -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous">
    <link rel="preload" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap"
        as="fetch" crossorigin="anonymous">

    @laravelPWA

    <script type="text/javascript">
        ! function(e, n, t) {
            "use strict";
            var o = "https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700&display=swap",
                r = "__3perf_googleFonts_c2536";

            function c(e) {
                (n.head || n.body).appendChild(e)
            }

            function a() {
                var e = n.createElement("link");
                e.href = o, e.rel = "stylesheet", c(e)
            }

            function f(e) {
                if (!n.getElementById(r)) {
                    var t = n.createElement("style");
                    t.id = r, c(t)
                }
                n.getElementById(r).innerHTML = e
            }
            e.FontFace && e.FontFace.prototype.hasOwnProperty("display") ? (t[r] && f(t[r]), fetch(o).then(function(e) {
                return e.text()
            }).then(function(e) {
                return e.replace(/@font-face {/g, "@font-face{font-display:swap;")
            }).then(function(e) {
                return t[r] = e
            }).then(f).catch(a)) : a()
        }(window, document, localStorage);
    </script>
    <script src="https://www.gstatic.com/firebasejs/9.x.x/firebase-app.js"></script>
    <!-- BASE CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel=" stylesheet">
    <link href="{{ asset('frontend/assets/css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
        integrity="sha512-MV7K8+y+gLIBoVD59lQIYicR65iaqukzvf/nwasF0nqhPay5w/9lJmVM2hMDcnK1OnMGCdVK+iQrJ7lzPJQd1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- SPECIFIC CSS -->
    @stack('styles')
    <style>
        .cart-button {
            background-color: #e9820c;
            color: white;
            border-style: none;
            padding: 10px 35px 10px 35px;
            font-size: 15px;
            border-radius: 5px;
        }

        .cart-button:hover {
            background-color: #e9820c;
            color: white;
            border-style: none;
            padding: 10px 35px 10px 35px;
            font-size: 15px;
            border-radius: 5px;
        }

        .multiselect-container {
            position: absolute;
            transform: translate3d(-20px, -250px, 0px) !important;
            top: 100% !important;
            left: 0;
            z-index: 1000 !important;
            max-height: calc(100vh - 10rem) !important;
            overflow-y: auto !important;

        }

        @media(max-width:600px) {
            .multiselect-container {
                transform: translate3d(-24px, -250px, 0px) !important;
                font-size: 13px;
            }
        }
    </style>
</head>

<body>
    @include('frontend.body.header')
    <main style="margin-top:80px;">
        @yield('content')
    </main>
    @include('frontend.body.footer')
    <div id="toTop"></div>
    <div class="layer"></div>
    @include('frontend.frontend_signin_modal')
    @include('frontend.body.guestUserModal')
    <!-- Begin Add to CART Product Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel"><span id="pname"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card" style="width: 18rem;">
                                    <img src="{{ url('upload/products/thambnail/none.png') }}" class="card-img-top"
                                        alt="..." style="height: 120px; width: 140px;" id="pimages">
                                </div>
                                <div>
                                    <tr>
                                        <td>
                                            <h6><em>{{ __('msg.kitchen_type') }} :</em></h6>
                                        </td>
                                    </tr>
                                </div>
                                <div>
                                    <tr>
                                        <td>
                                            <h6><strong id="pcode"></strong> </h6>
                                        </td>
                                    </tr>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group">
                                    <label for="size">
                                        <h6>{{ __('msg.size') }}</h6>
                                    </label>
                                    <select class="form-control" id="size" name="size"></select>
                                </div>
                                <div class="form-group" id="sausArea">
                                    <label for="saus">
                                        <h6>{{ __('msg.saus') }}</h6>
                                    </label>
                                    <select class="form-control" id="saus" name="saus"></select>
                                </div>
                                <div class="form-group" id="">
                                    <label for="saus">
                                        <h6>{{ __('msg.stock') }}</h6>
                                    </label>
                                    <span class="badge badge-pill badge-success" id="available"
                                        style="background: green; color: white;"></span>
                                    <span class="badge badge-pill badge-success" id="stockout"
                                        style="background: red; color: white;"></span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="row">
                                    <div>
                                        <tr>
                                            <td>
                                                <h6 class="selling-price">{{ __('msg.selling_price') }} : €<strong
                                                        id="pprice">123</strong></h6>
                                            </td>
                                            <td>
                                                <h6 class="spl-price" style="display: none;">
                                                    {{ __('msg.spc_price') }} : €<strong id="sprice">123</strong>
                                                </h6>
                                            </td>
                                        </tr>
                                    </div>
                                    <div class="col-md-12 col-last-left">
                                        <div class="form-group">
                                            <label for="qty">
                                                <h6>{{ __('msg.qty') }}</h6>
                                            </label>
                                            <input type="number" class="form-control" id="qty" value="1"
                                                min="1">
                                        </div>
                                    </div>
                                    <div>
                                        <input type="hidden" id="product_id">
                                        <button type="submit" class="btn_1 small"
                                            onclick="addToCart()">{{ __('msg.add_tocart') }}</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (Session::has('success'))
        <script>
            swal({
                title: "Success!",
                text: "{{ Session::get('success') }}",
                icon: "success",
                button: "OK",
            });
        </script>
    @endif

    @php
        if (Auth::user()) {
            $cartAlreadyExistsTokenUser = App\Models\Carts::where('userable_type', 'App\Models\User')
                ->where('userable_id', Auth::user()->id)
                ->first();
            if ($cartAlreadyExistsTokenUser) {
                Session::put('cart_token', $cartAlreadyExistsTokenUser->cart_token);
            }
        }
    @endphp
    <!-- End Add to Cart Modal -->
    <!-- ///////////////////////////// script begins ////////////////////////// -->
    <!-- COMMON SCRIPTS -->
    <script src="{{ asset('frontend/assets/js/common_scripts.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/common_func.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/sticky_sidebar.js') }}"></script>
    <script src="{{ asset('frontend/assets/assets/validate.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/add_to_cart.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/assets/js/sweetalert2.all.min.js') }}"></script>
    <!-- SPECIFIC SCRIPTS -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-multiselect/0.9.16/js/bootstrap-multiselect.min.js">
    </script>
    <script>
        (function() {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })()
    </script>
    @stack('scripts')
    <script>
        @if (Session::has('cart_token'))
            localStorage.setItem('cart_token', "{{ Session::get('cart_token') }}");
            var cartToken = localStorage.getItem('cart_token');
        @endif
        @if (Session::has('message'))
            var type = "{{ Session::get('alert-type', 'info') }}"
            switch (type) {
                case 'info':
                    toastr.info(" {{ Session::get('message') }} ");
                    break;

                case 'success':
                    toastr.success(" {{ Session::get('message') }} ");
                    break;

                case 'warning':
                    toastr.warning(" {{ Session::get('message') }} ");
                    break;


                case 'error':
                    toastr.error(" {{ Session::get('message') }} ");
                    break;
            }
        @endif
    </script>


    <script>
        const firebaseConfig = {
            apiKey: "YOUR_API_KEY",
            authDomain: "YOUR_AUTH_DOMAIN",
            projectId: "YOUR_PROJECT_ID",
            storageBucket: "YOUR_STORAGE_BUCKET",
            messagingSenderId: "YOUR_MESSAGING_SENDER_ID",
            appId: "YOUR_APP_ID",
            measurementId: "YOUR_MEASUREMENT_ID"
        };
        const app = firebase.initializeApp(firebaseConfig);
    </script>


    <!-- END Add to CART Product Modal -->

    @if (Session::has('gift-card-success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Gift card purchased successfully!',
                text: "{{ Session::get('gift-card-success') }}"
            });
        </script>
    @endif

</body>

</html>
