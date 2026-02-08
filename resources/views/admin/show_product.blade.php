<!DOCTYPE html>
<html lang="en">
  <head>
    @include('admin.css')

    <style type="text/css">
        .font_size
        {
            text-align: center;
            font-size: 40px;
            padding-top: 20px;
        }
        .center
        {
            margin: auto;
            width: 70%;
            text-align: center;
            margin-top: 40px;
            border: 2px solid white;
        }

        .th_color
        {
            background: skyblue;
        }


        .th_deg
        {
            padding: 20px;
        }
    </style>

  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_sidebar.html -->
        @include('admin.sidebar')
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_navbar.html -->
        @include('admin.header')
        <!-- partial -->

          <!-- content-wrapper ends -->

          <!-- partial -->
          <div class="main-panel">
            <div class="content-wrapper">
                @if(session()->has('message'))
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                    {{session()->get('message')}}
                </div>
                @endif
                <h2 class="font_size">All Products</h2>
                <table class="center">
                    <tr class="th_color">
                        <th class="th_deg">Product title</th>
                        <th class="th_deg">Product Description</th>
                        <th class="th_deg">Quantity</th>
                        <th class="th_deg">Category</th>
                        <th class="th_deg">Price</th>
                        <th class="th_deg">Discount Price</th>
                        <th class="th_deg">Product image</th>
                        <th class="th_deg">Edit</th>
                        <th class="th_deg">Delete</th>
                    </tr>
                    @foreach($products as $product)
                    <tr>
                        <td>{{$product->title}}</td>
                        <td>{{$product->description}}</td>
                        <td>{{$product->quantity}}</td>
                        <td>{{$product->category}}</td>
                        <td>{{$product->price}}</td>
                        <td>{{$product->discount_price}}</td>
                        <td><img src="/product/{{$product->image}}" width="100" height="100"></td>
                        <td>
                            <a class="btn btn-primary" href="{{url('update_product',$product->id)}}">Edit</a>
                        </td>
                        <td>
                            <a class="btn btn-danger" href="{{url('delete_product',$product->id)}}" onclick="return confirm('Are you sure to delete this')">Delete</a>
                        </td>
                    </tr>
                    @endforeach

                </table>


    <!-- container-scroller -->
    <!-- plugins:js -->
    @include('admin.script')
  <!-- End custom js for this page -->
  </body>
</html>


