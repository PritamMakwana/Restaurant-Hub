<div class="container margin_60_40">
    <div class="main_title">
        <span><em></em></span>
        <h2>{{ __('msg.banner') }}</h2>
    </div>

    <div class="banner lazy">
        <img src="{{ asset('frontend/assets/img/banner_bg_desktop.jpg') }}" alt="" width="1400" height="700"
            class="lazy">
        <div class="wrapper d-flex align-items-center opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.2)">
            <div>
                <small>Restaurant Hub</small>
                <h3>{{ __('msg.ban_txt1') }}</h3>
                <p>{{ __('msg.ban_txt2') }}</p>
                <a href="{{ route('grid.restaurant.page') }}" class="btn_1">{{ __('msg.view_all') }}</a>
            </div>
        </div>
        <!-- /wrapper -->
    </div>
</div>
