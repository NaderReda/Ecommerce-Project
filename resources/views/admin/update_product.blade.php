<!DOCTYPE html>
<html lang="en">
  <head>
    
    @include('admin.css')
    <style type="text/css">
        .div-center
        {
            text-align: center;
            padding-top: 40px;
        }
        .font_size
        {
            font-size: 40px;
            padding-bottom: 40px;
        }
        .text_color
        {
            color: black;
            padding-buttom: 20px;
        }
        label
        {
            display: inline-block;
            width: 200px;
        }
        .div_design
        {
            padding-bottom: 15px;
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
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                        {{ session()->get('message') }}
                    </div>
                @endif
                <div class="div-center">
                    <h1 class="font_size">Update Product</h1>
                    <form action="{{ url('/update_product_confirm/'.$product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                    <div class="div_design">
                    <label>Product Title: </label>
                    <input class="text_color" type="text" name="title" value="{{$product->title}}" required>
                    </div>

                     <div class="div_design">
                    <label>Product Description: </label>
                    <input class="text_color" type="text" name="description" value="{{$product->description}}" required>
                </div>
                 <div class="div_design">
                    <label>Product Price: </label>
                    <input class="text_color" type="number" name="price" value="{{$product->price}}" required>
                </div>
                 <div class="div_design">
                    <label>Discount Price: </label>
                    <input class="text_color" type="number" name="discount_price" value="{{$product->discount_price}}" required>
                </div>
                 <div class="div_design">
                    <label>Product Quantity: </label>
                    <input class="text_color" type="number" min="0" name="quantity" value="{{$product->quantity}}" required>
                </div>

                 <div class="div_design">
                    <label>Product Category: </label>
                    <select class="text_color" name="category" required>
                        <option value="{{ $product->category }}" selected>{{ $product->category }}</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->category_name }}">{{ $category->category_name }}</option>
                        @endforeach

                    </select>

                </div>
                <div class="div_design">
                    <label>Current product Image: </label>
                    <img style="margin: auto;" height="100" width="100" src="/product/{{$product->image}}">
                </div>

                 <div class="div_design">
                    <label>Change product Image: </label>
                    <input type="file" name="image">
                </div>
                <div>
                    <input type="submit" value="Update Product" class="btn btn-primary">
                </div>
                </form>
            </div>
          </div>

    <!-- container-scroller -->
    <!-- plugins:js -->
    @include('admin.script')
  <!-- End custom js for this page -->
  </body>
</html>



