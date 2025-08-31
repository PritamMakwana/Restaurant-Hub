<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<div class="header__location-panel">
               
<form action="#" name="deliveryareaform" id="ideliveryareaform" method="POST" class="formstyle">
    <input type="hidden" name="searchstring" id="isearchstring" value="2660">
<input type="hidden" name="type" value="postcode">    
    <div class="deliveryareapanel clear">
        <div class="lp">
            <div class="lp__container inputs">
                <label for="imysearchstring">
                  <span class="wai_screenreader">
                      Fill out your street or postcode:                  </span>
                </label>
                <input autocomplete="off" class="lp__input active autocompletesearch nofocus outer location-panel-search-input" id="imysearchstring" maxlength="100" name="mysearchstring" placeholder="Address, i.e. Meir 1" type="text" value="">
                <div id="geolocationnotice"></div>
                <div class="deliveryareaerror" id="ideliveryareaerror"></div>
                <div id="mapdummy"></div>
                <div class="lp__input-close" onclick="app.components.locationPanel.UI.deleteValAndClosePopup()">
                    <i class="icon-ta-close-v2"></i>
                </div>
            </div>
            <a class="lp__search-button extralargebutton" href="#" id="submit_deliveryarea" title="Show restaurants">
                Show            </a>
            <div class="lp__places-container autoCompleteDropDown">
                <div class="suggestions">
                    Did you mean?                </div>
                                    <div class="lp__warning">
                        Please enter your street and house number                    </div>
                                <div class="auto-complete-drop-down-content" id="iautoCompleteDropDownContent"></div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
      var locationPanelSettings = {
active: "true"
 ,country: "be"
 ,countrycode: 3
 ,specific: false
 ,language: "en"
 ,pcMatch: /^([0-9]{4})$/
 ,findGeoLocation: true
 ,redirectGeoLocation: false
 ,userAddresses: []
 ,userAddressesLabel: "My addresses"
 ,myCountry: {nl:'België', fr:'Belgique', en:'Belgium', de:'Belgien', pt:'Bélgica', pl:'Belgia', ro:'Belgia', bg:'Белгия', it:'Belgio', da:'Belgien', no:'Belgia'}
 ,invalidLocation: "<a href=\"#\" id=\"notificationclose\" class=\"close closebtnicon\" onclick=\"$(this).parent().hide();return false;\"><span class=\"fa-stack\"><i class=\"fa fa-circle fa-stack-2x\"><\/i><i class=\"fa fa-times fa-stack-1x fa-inverse\"><\/i><\/span><\/a> <div class=\"marker\"><\/div>There was no location found with the given town and street. Please check the town&#039;s name and the streetname and try again. If that also fails try to input a postcode to let us determine your location."
 ,invalidGeoLocation: "<a href=\"#\" id=\"notificationclose\" class=\"close closebtnicon\" onclick=\"$(this).parent().hide();return false;\"><span class=\"fa-stack\"><i class=\"fa fa-circle fa-stack-2x\"><\/i><i class=\"fa fa-times fa-stack-1x fa-inverse\"><\/i><\/span><\/a> <div class=\"marker\"><\/div>Unfortunately we were unable to find your location with our automatic location feature. Fill in your address or postcode in the blank to order a takeaway."
 ,specifyLocation: "No delivery area found. Please try a complete address including house number."
 ,searchfield: ""
 ,isMobileDevice: "false"
 ,popupmode: "false"
 ,specifyCustomerLocation: true
 ,geocoder: false
 ,translations: {"HEADER_RECENT":"Recent","HEADER_SUGGESTIONS":"Suggestions","PLACE_ADDRESS":"Saved address","PLACE_ADDRESS_GEO":"My location"}}
        $(document).ready(function () {
          AutoComplete = new $.autoComplete($('#ideliveryareaform'), locationPanelSettings)
          app.components.locationPanel = new _app.LocationPanel({
            i18n: locationPanelSettings.translations,
            messageService: new _app.MessageService(),
            userService: app.services.user
          })
        })
    </script>
</form>
            </div>

</body>
</html>