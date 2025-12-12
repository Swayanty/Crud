<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <name>Hello</name>
    <style>
        .is-invalid{
            border: 1px solid red;
        }
    </style>
  </head>
  <body>
    
    <div class="container mt-5">
    <h1>Update User</h1>

        <form action="{{ route('products.update',$product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
             @method('PUT')
            <div class="form-group">
                <label for="exampleInputEmail1">name</label>
                <input type="text" class="form-control {{$errors->first('name') ? 'is-invalid' : ''}}" name="name" value="{{$product->name}}">
                @error('name')
                 <div>{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Price</label>
                <input type="text" class="form-control {{$errors->has('price') ? 'is-invalid' : ''}}" name="price">
                @error('price')
                 <div>{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Size</label>

                <div class="form-control {{$errors->has('sizes') ? 'is-invalid' : ''}}" style="padding: 10px;">
                    <label><input type="checkbox" name="sizes[]" value="S"> S</label>
                    <label><input type="checkbox" name="sizes[]" value="M"> M</label>
                    <label><input type="checkbox" name="sizes[]" value="L"> L</label>
                    <label><input type="checkbox" name="sizes[]" value="XL"> XL</label>
                </div>

                @error('sizes')
                    <div>{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="exampleInputPassword1">Image</label>
                <input type="file" class="form-control {{$errors->has('image') ? 'is-invalid' : ''}}" name="image">
                @error('image')
                 <div>{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group">
                <label for="exampleInputPassword1">Description</label>
                <input type="text" class="form-control {{$errors->has('description') ? 'is-invalid' : ''}}" name="description">
                @error('description')
                 <div>{{ $message }}</div>
                @enderror
            </div>
            
                  
            <button type="submit" class="btn btn-warning">Submit</button>
        </form>
   </div>

    

    <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
  </body>
</html>