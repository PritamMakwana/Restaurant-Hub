@extends('admin.admin_master')
@section('admin')




<div class="content-wrapper"> 
        <div class="container-fluid">  
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Add listing</li>
            </ol>


            <div class="col-12" >
	<p class="align-right">
        <button class="btn btn-success" ><a href="{{ route('add.restaurant') }}" class="text-white">Basic Info</a></button>
        <button class="btn btn-danger" ><a href="{{ route('add.open') }}" class="text-white">Opening Hours </a></button>  
        <button class="btn btn-danger" ><a href="{{ route('add.otherdetails') }}" class="text-white">Other Details </a></button>    
</p>


<style>
        .error {
            color: red;
            border-color: red;
        }
    </style>
    <div class="container">
        <br><br>
        <h3>Form Basic</h3>
        <span id="message_error"></span>
        <hr><br>
        <form id="validate" action="{{ route('form.save') }}" method="post">
            @csrf   
            <table id="emptbl" class="table table-bordered border-primar">
                <thead class="table-dark">
                    <tr>
                    <th>Restaurant Name</th>
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    <th>Postcode</th>
                        <th>City</th>
                        <th>Minimum Order</th> 
                    </tr>
                </thead>
                <tbody>
                    <tr> 
    

                    <td id="col0" class="form-control">
                   
                   
                 
                    
                                                    <select class="custom-select" name="restaurant_name">
                                                        <option value="" selected="" disabled="">Select Restaurant Name</option>
                                                        @php
			$restaurants = App\Models\Restaurant::orderBy('restaurantname', 'asc')
                ->get();
			@endphp
                                                        @foreach($restaurants as $restaurant)
                                                        <option value="{{ $restaurant->restaurant_name }}">{{ $restaurant->restaurantname }}</option>
                                                        @endforeach
                                                        </select>
                                                
                   
                                                        </td>     
                   
                    <td id="col0"><input type="text" class="form-control" name="postcode[]" placeholder="Enter Postcode" required></td> 
                        <td id="col1"><input type="tel" class="form-control" name="city[]" placeholder="Enter City" required></td> 
                        <td id="col1"><input type="tel" class="form-control" name="min_order[]" placeholder="Enter minimum order" required></td> 
                        
                    </tr>
                </tbody>  
            </table> 
            <table>
                <br>
                <tr> 
                    <td><button type="button" class="btn btn-sm btn-info" onclick="addRows()">Add</button></td>
                    <td><button type="button" class="btn btn-sm btn-danger" onclick="deleteRows()">Remore</button></td>
                    <td><button type="submit" class="btn btn-sm btn-success">Save</button></td> 
                </tr>  
            </table>
        </form>
        <br>
        <table class="table table-sm table-dark">
            <thead>
              <tr>
                <th scope="col">No</th>
                <th scope="col">Restaurant Name</th>
                <th scope="col">Postcode</th>
                <th scope="col">City</th>
                <th scope="col">Minimum Order</th>
              </tr>
            </thead>
            <tbody>
                @foreach($data as $key=>$items)
                
                                <tr>

                
                    <td scope="row">{{ ++$key }}</td>
                    <td>{{ $items->postcode }}</td>
                    <td>{{ $items->city }}</td>
                    <td>{{ $items->min_order }}</td>
                  </tr>
                  
                @endforeach
            </tbody>
          </table>
    </div>

    <script>
        function addRows()
        { 
            var table = document.getElementById('emptbl');
            var rowCount = table.rows.length;
            var cellCount = table.rows[0].cells.length; 
            var row = table.insertRow(rowCount);
            for(var i =0; i <= cellCount; i++)
            {
                var cell = 'cell'+i;
                cell = row.insertCell(i);
                var copycel = document.getElementById('col'+i).innerHTML;
                cell.innerHTML=copycel;
                if(i == 2)
                { 
                    var radioinput = document.getElementById('col2').getElementsByTagName('input'); 
                    for(var j = 0; j <= radioinput.length; j++)
                    { 
                        if(radioinput[j].type == 'radio')
                        { 
                            var rownum = rowCount;
                            radioinput[j].name = 'gender['+rownum+']';
                        }
                    }
                }
            }
        }

        function deleteRows()
        {
            var table = document.getElementById('emptbl');
            var rowCount = table.rows.length;
            if(rowCount > '2')
            {
                var row = table.deleteRow(rowCount-1);
                rowCount--;
            }else{
                alert('There should be atleast one row');
            }
        }
    </script>
    <!-- alert blink text -->
    <script>
        function blink_text()
        {
            $('#message_error').fadeOut(700);
            $('#message_error').fadeIn(700);
        }
        setInterval(blink_text,1000);
    </script>
    <!-- script validate form -->
    <script>
        $('#validate').validate({
            reles: {
                'postcode[]': {
                    required: true,
                },
                'city[]': {
                    required:true,
                },
                'min_order[]': {
                    required:true,
                },
            },
            messages: {
                'postcode[]' : "Please input file*",
                'city[]' : "Please input file*",
                'min_order[]' : "Please input file*",
            },
        });
    </script>






@endsection