@php
    $footerdetail = App\Models\FooterDetails::find(1);
    $openingshours = App\Models\Openingshour::find(1);

@endphp

<footer>
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <h3 data-target="#collapse_1">Quick Links</h3>
                <div class="collapse dont-collapse-sm links" id="collapse_1">
                    <ul>
                        <li><a href="submit-rider.html">Become a Rider</a></li>
                        <li><a href="submit-restaurant.html">Add your restaurant</a></li>
                        <li><a href="">Help</a></li>
                        <li><a href="{{ route('login') }}">My account</a></li>
                        <li><a href="">Blog</a></li>
                        <li><a href="contacts.html">Contacts</a></li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <h3 data-bs-target="#collapse_2">Categories</h3>
                <div class="collapse dont-collapse-sm links" id="collapse_2">
                    <ul>
                        <li><a href="">Top Categories</a></li>
                        <li><a href="">Best Rated</a></li>
                        <li><a href="">Best Price</a></li>
                        <li><a href="">Latest Submissions</a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3 data-bs-target="#collapse_3">Contacts</h3>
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
                <h3 data-bs-target="#collapse_4">Keep in touch</h3>
                <div class="collapse dont-collapse-sm" id="collapse_4">
                    <div id="newsletter">
                        <div id="message-newsletter"></div>
                        <form method="post" action="assets/newsletter.php" name="newsletter_form" id="newsletter_form">
                            <div class="form-group">
                                <input type="email" name="email_newsletter" id="email_newsletter" class="form-control"
                                    placeholder="Your email">
                                <button type="submit" id="submit-newsletter"><i
                                        class="arrow_carrot-right"></i></button>
                            </div>
                        </form>
                    </div>
                    <div class="follow_us">
                        <h5>Follow Us</h5>
                        <ul>
                            <li><a href="#0"><img
                                        src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw=="
                                        data-src="img/twitter_icon.svg" alt="" class="lazy"></a></li>
                            <li><a href="#0"><img
                                        src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw=="
                                        data-src="img/facebook_icon.svg" alt="" class="lazy"></a></li>
                            <li><a href="#0"><img
                                        src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw=="
                                        data-src="img/instagram_icon.svg" alt="" class="lazy"></a></li>
                            <li><a href="#0"><img
                                        src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw=="
                                        data-src="img/youtube_icon.svg" alt="" class="lazy"></a></li>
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

                            </select>
                        </div>
                    </li>
                    <li>
                        <div class="styled-select currency-selector">
                            <select>
                                <option value="Euro" selected>Euro</option>
                                <option value="US Dollars">US Dollars</option>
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
                    <li><a href="#0">Company Register Nr.:{{ $footerdetail->company_registernr }}</a></li>
                    <li><a href="#0">VAT Nr. : {{ $footerdetail->vat_nr }}</a></li>
                    <li><a href="{{ route('termsconditions.page') }}">Terms and conditions</a></li>
                    <li><a href="{{ route('privacypolicy.page') }}">Privacy Policy</a></li>
                    <li><a href="{{ route('takeawaydeliveryinfo.page') }}">Take Away & Delivery Info</a></li>
                    <li><span>{{ $footerdetail->edition_year }}</span></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
