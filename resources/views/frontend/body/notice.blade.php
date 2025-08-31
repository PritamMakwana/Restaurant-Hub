<div class="container margin_60_40">
    <div class="main_title">
        <span><em></em></span>
        <h2>{{ __('msg.info') }}</h2>

    </div>

    <div class="banner lazy">
        <img src="{{ asset('frontend/assets/img/banner_bg_desktop1.jpg') }}" alt="" width="1400" height="400"
            class="lazy">
        <div class="wrapper d-flex align-items-center opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0)">
            <div>
                <!--<small>Restaurant Hub</small>-->
                <h4>Beste Klant, </h4>
                U kunt vooraf bestellen via onze website vermeld bij opmerkingen de datum en tijd zodat we us
                bestelling zeken op tijd kunnen bezorgen. Alle bezorging is gratis, maar de minimale bestelprijs is
                anders qua postcode, dit vind u op de bestelpagina van de website : www.sushiwesterlo.be.
                <br>Afhaalbestelling krijgt u -10% Korting, bij verjaardagsfeesten -20% Korting als uw
                identiteitskaart
                meeneemt. Dank u wel.<br><br>


                <a href="{{ route('grid.restaurant.page') }}" class="btn_1">{{ __('msg.view_all') }}</a>
            </div>
        </div>
        <!-- /wrapper -->
    </div>
</div>
