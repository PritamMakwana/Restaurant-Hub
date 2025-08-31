@if (!Auth::guard('web')->check())
    <!-- Modal -->
    <div class="modal fade" id="userAccountModal" tabindex="-1" aria-labelledby="userAccountModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="col">
                        <a href="{{ route('login') }}" class="btn_1 full-width mb_5">{{ __('msg.signin') }}</a>
                    </div>
                    <div class="col mt-3">
                        <a href="{{ route('register') }}" class="btn_1 full-width mb_5">{{ __('msg.signup') }}</a>
                    </div>
                    @if (getConfig('guest_checkout') && getConfig('guest_checkout') === 'enable')
                        <div class="col mt-3">
                            <button data-bs-toggle="modal" data-bs-target="#guestUserDetails" type="button"
                                class="btn_1 full-width mb_5">{{ __('msg.guest') }}</button>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn_1" data-bs-dismiss="modal">{{ __('msg.close') }}</button>
                </div>
            </div>
        </div>
    </div>
    @if (getConfig('guest_checkout') && getConfig('guest_checkout') === 'enable')
        <div class="modal fade" id="guestUserDetails" tabindex="-1" aria-labelledby="guestUserDetailsLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <div id="sign-in-dialog">
                            <div class=" container margin_60_40">
                                <div class="row justify-content-center">
                                    <form method="POST" action="{{ route('guest.create.account') }}">
                                        @csrf
                                        <div class="sign-in-wrapper">

                                            <div class="form-group">
                                                <label class="info-title"
                                                    for="name">{{ __('msg.reg_name') }}<span>*</span></label>
                                                <input type="text" class="form-control" name="name" id="name"
                                                    required="">
                                                <i class="icon-user_2"></i>
                                            </div>


                                            <div class="form-group">
                                                <label>{{ __('msg.email') }}<span>*</span></label>
                                                <input type="email" class="form-control" name="email" id="email"
                                                    required="">
                                                <i class="icon_mail_alt"></i>
                                            </div>
                                            <div class="form-group">
                                                <label>{{ __('msg.reg_phone') }}</label>
                                                <input type="text" class="form-control" name="phone" id="phone"
                                                    required="">
                                                <i class="icon_mobile"></i>
                                            </div>
                                            <div class="form-group">
                                                <label>{{ __('msg.reg_address') }}<span>*</span></label>
                                                <input type="text" class="form-control" name="address_register"
                                                    id="address_register" required="">
                                                <i class="icon_house_alt"></i>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12">

                                                </div>
                                            </div>
                                            <div class="row add_bottom_15">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('msg.reg_postcode') }}<span>*</span></label>
                                                        <input type="text" class="form-control"
                                                            name="postcode_register" id="postcode_register"
                                                            required="">
                                                        <i class="icon_house_alt"></i>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label>{{ __('msg.reg_city') }}<span>*</span></label>
                                                        <input type="text" class="form-control" name="city_register"
                                                            id="city_register" required="">
                                                        <i class="icon_building"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit"
                                                class="btn_1 full-width mb_5">{{ __('msg.guest_checkout') }}</button>
                                        </div>

                                    </form>
                                    <!--form -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn_1" data-bs-dismiss="modal">{{ __('msg.close') }}</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endif
