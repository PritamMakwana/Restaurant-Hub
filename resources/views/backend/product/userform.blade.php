<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
</head>
<body>


<div class="container">
  <div class="row justify-content-md-center">
    
  </div>
  <div class="row">
        <div class="col col-lg-2">
            1 of 3
        </div>
    <div class="col col-lg-8">
     


<h1> User Login</h1>
<form action="users" method="POST"> 
@csrf

<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Enter Name</label>
  <input type="text" class="form-control" id="exampleFormControlInput1" name="name" placeholder="Enter the name">
</div>


<div class="mb-3">
  <label for="exampleFormControlInput1" class="form-label">Email address</label>
  <input type="email" class="form-control" id="exampleFormControlInput1" name="email" placeholder="Enter Email">
</div>



<div class="mb-3">
  <label for="exampleFormControlTextarea1" class="form-label">Example textarea</label>
  <textarea class="form-control" name="description" id="exampleFormControlTextarea1" rows="4"></textarea>
</div>

<div>
    <h3>Select the Grade</h3>
<select class="form-select" name="grade" aria-label="Default select example">
  <option selected>Select Grade</option>
  <option value="1">One</option>
  <option value="2">Two</option>
  <option value="3">Three</option>
</select>
</div>


<div>
    <row>
        <label><h3>Tick the shift</h3></label>
<div class="form-check">
  <input class="form-check-input" type="checkbox" name="shift[]" value="fulltime" id="fulltime">
      <label class="form-check-label" for="fulltime">
       Full Time
      </label>

</div>
<div class="form-check">
  <input class="form-check-input" type="checkbox" name="shift[]" value="parttime" id="partitime" >
  <label class="form-check-label" for="parttime">
    Part Time
  </label>
</div>
</row>
</div>



<div>
<row>
    <label><h3>Select the gender</h3></label>
<div class="col">
            <div class="form-check">
            <input class="form-check-input" type="radio" name="gender" id="flexRadioDefault1" value="male">
            <label class="form-check-label" for="flexRadioDefault1">
                Male
            </label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="radio" name="gender" id="flexRadioDefault2" value="female" checked>
            <label class="form-check-label" for="flexRadioDefault2">
                Female
            </label>
        </div>
</div>
</row>
</div>




<button type="submit" >Login</button>



</form>



</div>
    <div class="col col-lg-2">
      3 of 3
    </div>

</div>
</div>






<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
    
</body>
</html>