<div class="container container--fixed">
    <div class="flex-container">
        <div class="flex-col flex-col__left">
            <div class="flex-col__content flex-col__sticky">
                <h5 class="link--nav link--nav-first"><a href="#section-menu" class="scroll">Menu</a></h5>
                <div class="nav nav--vertical nav--scrollable">
                    <ul class="js-menu-group">
                        <li class="" data-menu-group="406">
                            <a href="#menu-items-rest_406" class="scroll">
                                Warme Voorgerechten
                            </a>
                        </li>
                    </ul>
                </div>
                <h5 class="link--nav"><a href="#section--info" class="scroll">Overview</a></h5>
            </div>
        </div>

        <div class="flex-col flex-col__middle">
            <div class="container-middle">
                <div class="container-middle__head flex-col__sticky">
                    <div class="row">
                        <div class="col-lg-9 col-md-8 col-sm-8 col-xs-7">
                            <div class="form single-field-form">
                                <form>
                                    <input class="search-field" type="text" placeholder="Search For Dishes...">
                                </form>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-4 col-xs-5 -align-right">
                            <label class="switch-box">
                                <span class="toggle-switch">
                                    <input type="checkbox" id="veg_only" data-filter=".veg-green">
                                    <span class="toggle-slider"></span>
                                </span>
                                <span class="toggle-value">Veg Only</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="container-middle_body">
                    <div id="section--menu">
                        <div class="box js-menu-detail menu-items" id="423">
                            <div class="container-repeated" id="menu-items-rest_407">
                                <div class="container-repeated__head">
                                    <h6>Salade</h6>
                                    <span class="-style-small">5 Item(s)</span>
                                </div>
                                <div class="container-repeated__body isotop_selector"
                                    style="position: relative; height: 684px;">
                                    <div class="row-flex  avocado wakami salade"
                                        style="position: absolute; left: 0px; top: 0px;">
                                        <div class="row-flex__col-left">
                                            <div class="menu-row">
                                                <div class="menu-media">
                                                    <img alt="Avocado Wakami salade"
                                                        src="/cache/e5/c37fa0b3d2111ff27054d47766c435.jpg"
                                                        title="Avocado Wakami salade">
                                                </div>
                                                <div class="menu-content">
                                                    <h6>Avocado Wakami Salade <span class="tag tag--red"></span> </h6>
                                                    <p>Avocado Wakami salade</p>
                                                    <span class="menu-price">€10.50</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row-flex__col-right ">
                                            <div id="qty_2898" class="btn btn--white" onclick="showMenu(2898,407,35);">
                                                +add
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="container-repeated" id="menu-items-rest_423">
                                <div class="container-repeated__head">
                                    <h6>Sashimi (4 stuks)</h6>
                                    <span class="-style-small">7 Item(s)</span>
                                </div>
                                <div class="container-repeated__body isotop_selector"
                                    style="position: relative; height: 966px;">
                                    <div class="row-flex  sashimi ebi (scampi)"
                                        style="position: absolute; left: 0px; top: 0px;">
                                        <div class="row-flex__col-left">
                                            <div class="menu-row">
                                                <div class="menu-media">
                                                    <img alt="Sashimi Ebi (scampi)"
                                                        src="/cache/89/9019099030c2451de9a9beee4daefe.jpg"
                                                        title="Sashimi Ebi (scampi)">
                                                </div>
                                                <div class="menu-content">
                                                    <h6>Sashimi Ebi (scampi) <span class="tag tag--red"></span> </h6>
                                                    <p>Sashimi Ebi (scampi)</p>
                                                    <span class="menu-price">€5.00</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row-flex__col-right ">
                                            <div id="qty_3029" class="btn btn--white" onclick="showMenu(3029,423,35);">
                                                +add </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex-col flex-col__right" id="order-section">
        <div class="flex-col__cart flex-col__sticky">
            <div class="panel__fixed-inner">
                <div class="wrap--bordered-even">
                    <h6 class="space">Your Cart</h6>
                    <div class="block--empty -align-center">
                        <img alt="" src="/images/empty_cart.svg" class="block__img" width="80">
                        <p class="txt--small txt--light">Add Items In Basket</p>
                        <a href="/restaurants/lists" class="btn btn--primary btn--small">View Restaurants</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(window).scroll(function() {
            sticky_relocate($('#order-section'), $('.your-ordr'), 'stick-cart');
        });

        $(document).ready(function() {
            sticky_relocate($('#order-section'), $('.your-ordr'), 'stick-cart');
            $(".js-chk-valid-qty").on("keypress keyup blur", function(event) {
                //this.value = this.value.replace(/[^0-9\.]/g,'');
                $(this).val($(this).val().replace(/[^0-9\.]/g, ''));
                if ((event.which != 46 || $(this).val().indexOf('.') != -1) && (event.which < 48 || event
                        .which > 57)) {
                    event.preventDefault();
                }
            });
            $(".js-chk-valid-qty").on("keypress keyup blur", function(event) {
                $(this).val($(this).val().replace(/[^\d].+/, ""));
                if ((event.which < 48 || event.which > 57)) {
                    event.preventDefault();
                }
            });
        });
    </script>
</div>
</div>
</div>
