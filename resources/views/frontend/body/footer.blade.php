@php
    $footerdetail = App\Models\FooterDetails::find(1);
    $openingshours = App\Models\Openingshour::find(1);

@endphp

{{-- computer footer  --}}
<footer class="d-md-block">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <h3 data-target="#collapse_1">{{ __('msg.q_link') }}</h3>
                <div class="collapse dont-collapse-sm links" id="collapse_1">
                    <ul>
                        <li><a href="{{ route('become.rider') }}">{{ __('msg.become_rider') }}</a></li>
                        <li><a href="{{ route('submit.seller') }}">{{ __('msg.add_res') }}</a></li>
                        <li><a href="">{{ __('msg.help') }}</a></li>
                        <li><a href="{{ route('login') }}">{{ __('msg.add_res') }}</a></li>
                        <li><a href="{{ route('request.account.delete') }}">{{ __('msg.req_deleteAcc') }}</a></li>
                        <li><a href="{{ route('contacts.details') }}">{{ __('msg.contact') }}</a></li>

                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h3 data-bs-target="#collapse_2">{{ __('msg.categories') }}</h3>
                <div class="collapse dont-collapse-sm links" id="collapse_2">
                    <ul>
                        <li><a href="">{{ __('msg.top_cat') }}</a></li>
                        <li><a href="">{{ __('msg.best_rated') }}</a></li>
                        <li><a href="">{{ __('msg.best_price') }}</a></li>
                        <li><a href="">{{ __('msg.latest_sub') }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3 data-bs-target="#collapse_3">{{ __('msg.contact') }}</h3>
                <div class="collapse dont-collapse-sm contacts" id="collapse_3">
                    <ul>
                        <li><i class="icon_house_alt"></i>{{ $footerdetail->company_name }}</li>
                        <li><i
                                class="icon_house_alt"></i>{{ $footerdetail->street_name }}<br>{{ $footerdetail->postcode_city }}
                        </li>
                        <li><i class="icon_mobile"></i>{{ $footerdetail->tel_number }}</li>
                        <li><i class="icon_mail_alt"></i><a href="#0">{{ $footerdetail->email }}</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3 data-bs-target="#collapse_4">{{ __('msg.keep_touch') }}</h3>
                <div class="collapse dont-collapse-sm" id="collapse_4">
                    <div id="newsletter">
                        <div id="message-newsletter"></div>
                        <form method="post" action="" name="newsletter_form" id="newsletter_form">
                            <div class="form-group">
                                <input type="email" name="email_newsletter" id="email_newsletter" class="form-control"
                                    placeholder="Your email">
                                <button type="submit" id="submit-newsletter"><i
                                        class="arrow_carrot-right"></i></button>
                            </div>
                        </form>
                    </div>
                    <div class="follow_us">
                        <h5>{{ __('msg.follow_us') }}</h5>
                        <ul>

                            <li><a href="{{ $footerdetail->facebook }}"><img
                                        src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw=="
                                        data-src="img/facebook_icon.svg" alt="" class="lazy"></a>
                            </li>

                            <li><a href="{{ $footerdetail->instagram }}"><img
                                        src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw=="
                                        data-src="img/instagram_icon.svg" alt="" class="lazy"></a>
                            </li>

                            <li><a href="{{ $footerdetail->youtube }}"><img
                                        src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw=="
                                        data-src="img/youtube_icon.svg" alt="" class="lazy"></a>
                            </li>

                            <li><a href="{{ $footerdetail->tiktok }}"><img
                                        src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw=="
                                        data-src="img/tiktok.png" alt="" class="lazy"></a>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- /row-->
        <hr>
        <div class="row add_bottom_25">
            <div class="col-lg-6">
                <ul class="footer-selector clearfix">
                    <li>
                        <div class="styled-select lang-selector">
                            <select>
                                <option value="English" selected>English</option>
                                <option value="French">Dutch</option>
                                <option value="French" selected>Français</option>
                                <option value="Russian">Французский</option>

                            </select>
                        </div>
                    </li>
                    <li>
                        <div class="styled-select currency-selector">
                            <select>
                                <option value="Euro" selected>EUR</option>
                                <option value="US Dollars">USD</option>
                                <option value="Russian Ruble">RUB</option>
                            </select>
                        </div>
                    </li>
                    <li><img src="{{ asset('frontend/assets/img/cards_all.png') }}" alt="" width="225"
                            height="27" class="lazy">></li>
                    <!-- <li><img src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" data-src="img/cards_all.svg" alt="" width="198" height="30" class="lazy"></li> -->
                </ul>
            </div>
            <div class="col-lg-12">
                <ul class="additional_links">
                    <li><a href="#0">{{ __('msg.company_reg') }}:{{ $footerdetail->company_registernr }}</a></li>
                    <li><a href="#0">{{ __('msg.vat') }}: {{ $footerdetail->vat_nr }}</a></li>
                    <li><a href="{{ route('termsconditions.page') }}">{{ __('msg.term_condition') }}</a></li>
                    <li><a href="{{ route('privacypolicy.page') }}">{{ __('msg.pri_policy') }}</a></li>
                    <li><a href="{{ route('takeawaydeliveryinfo.page') }}">{{ __('msg.take_awayinfo') }}</a></li>
                    <li><span>{{ $footerdetail->edition_year }}</span></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

{{-- mobile footer  --}}

<div class="d-md-none footer mobile-footer sticky">

    <div class="container">
        <div class="footer-box d-flex justify-content-between text-white text-center">

            <div class="footer-item">
                <a href="{{ url('/') }}">
                    <i class="fa fa-home"></i><br>
                    <span>{{ __('msg.home') }}</span>
                </a>

            </div>
            <div class="footer-item">
                <a href="{{ route('contacts.details') }}">
                    <i class="fa fa-search"></i><br>
                    <span>{{ __('msg.contact') }}</span>
                </a>
            </div>
            <div class="footer-item" data-content="0">
                @if (Auth::guard('web')->check())
                    <a href="{{ route('checkout') }}">
                        <i class="fa fa-shopping-cart" data-content="0"></i><br>
                        <span>{{ __('msg.cart') }}</span>
                    </a>
                @else
                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#userAccountModal">
                        <i class="fa fa-shopping-cart" data-content="0"></i><br>
                        <span>{{ __('msg.cart') }}</span>
                    </a>
                @endif
            </div>
            <div class="footer-item">
                @if (auth()->guard('web')->check())
                    <a href="{{ route('dashboard') }}">
                        <i class="fa fa-user"></i><br>
                        <span>{{ __('msg.profile') }}</span>
                    </a>
                @else
                    <a href="{{ route('login') }}">
                        <i class="fa fa-user"></i><br>
                        <span>{{ __('msg.profile') }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
