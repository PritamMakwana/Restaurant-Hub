<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<form action="{{ route('post') }} " method="post">
    @csrf
<div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Categories</h2>
                </div>

                <div class="row">
                
                    <div class="col-md-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="category[]" id="inlineCheckbox1" value="Japanese Sushi">
                            <label class="form-check-label" for="inlineCheckbox1">Japanese Sushi</label>
                        </div>
                    </div>

                    <div class="col-md-1">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="category[]" id="inlineCheckbox1" value="Wok"> 
                            <label class="form-check-label" for="inlineCheckbox2">Wok</label>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="category[]" id="inlineCheckbox1" value="Indian & Nepali Food">
                            <label class="form-check-label" for="inlineCheckbox3">Indian & Nepali Food</label>
                        </div>
                    </div>

                    <div class="col-md-1">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="category[]" id="inlineCheckbox1" value="Pizza">
                            <label class="form-check-label" for="inlineCheckbox4">Pizza</label>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="category[]" id="inlineCheckbox1" value="Chinese Cuisine">
                            <label class="form-check-label" for="inlineCheckbox4">Chinese Cuisine</label>
                        </div>
                    </div>


                    <div class="col-md-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="category[]" id="inlineCheckbox1" value="Asian Cuisine">
                            <label class="form-check-label" for="inlineCheckbox4">Asian Cuisine</label>
                        </div>
                    </div>


                    <div class="col-md-2">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="category[]" id="inlineCheckbox1" value="African Cuisine">
                            <label class="form-check-label" for="inlineCheckbox4">African Cuisine</label>
                        </div>
                    </div>
                </div>

                
    </div>


                <div class="row">
                    


                <!-- /row-->
            </div>
            
    <!-- /box_general-->
    <div class="text-xs-right">
                <input type="submit" class="btn_1 medium" value="Save">
            </div>
            </form>
    </body>
</html>
</body>
</html>