<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">

    <title>ProductPage</title>
  </head>
  <body>
    
    
    <div class="container">
      @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
      @endif
        <h1>All Products </h1>

        <a href="{{route('products.addview')}}" class="btn btn-warning">Add-Products</a>
        <table class="table table-dark">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">Name</th>
      <th scope="col">Price</th>
      <th scope="col">Size</th>
      <th scope="col">Image</th>
      <th scope="col">Description</th>
      <th colspan="2">Action</th>
    </tr>
  </thead>
  <tbody>
    @php
      $index=1;
    @endphp
    @foreach ($products as $product)
       <tr>
      <th scope="row">{{$index++}}</th>
      <td>{{ $product->name }}</td>
      <td>{{ $product->price }}</td>
      <td>
          @php
              $sizes = json_decode($product->sizes); 
          @endphp
          @if ($sizes)
              {{ implode(', ', $sizes) }} 
          @else
              N/A
          @endif
      </td>
      
        <td><img src="{{ asset('uploads/'.$product->image)}}" alt="" width="100px" height="100px"></td>
        <td>{{ $product->description }}</td>
      <td><a href="{{ route('products.editview', $product->id) }}" class="btn btn-warning">Update</a></td>

            <td><td><form action="{{ route('products.delete', $product->id) }}"  method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
      </td>
      </td>
    </tr>
    @endforeach
   
    
  </tbody>
</table>
    </div>

    







  