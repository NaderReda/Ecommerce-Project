<!DOCTYPE html>
<html>
   <head>

      <!-- Basic -->
      <meta charset="utf-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <!-- Mobile Metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
      <!-- Site Metas -->
      <meta name="keywords" content="" />
      <meta name="description" content="" />
      <meta name="author" content="" />
      <link rel="shortcut icon" href="images/favicon.png" type="">
      <title>Famms - Fashion HTML Template</title>
      <!-- bootstrap core css -->
      <link rel="stylesheet" type="text/css" href="{{asset('home/css/bootstrap.css')}}" />
      <!-- font awesome style -->
      <link href="{{asset('home/css/font-awesome.min.css')}}" rel="stylesheet" />
      <!-- Custom styles for this template -->
      <link href="{{asset('home/css/style.css')}}" rel="stylesheet" />
      <!-- responsive style -->
      <link href="{{asset('home/css/responsive.css')}}" rel="stylesheet" />
   </head>
   <body>
    @include('sweetalert::alert')

      <div class="hero_area">
         <!-- header section -->
         @include('home.header')
        <!-- end header section -->

        <!-- product details section -->
        <div class="container" style="padding: 30px;">
               @if(session()->has('message'))
               <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin: 20px 0; text-align: center; font-size: 16px; font-weight: bold; border: 2px solid #28a745; background-color: #d4edda; color: #155724; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="font-size: 20px;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <i class="fa fa-check-circle" style="margin-right: 10px;"></i>{{ session()->get('message') }}
                </div>
               @endif
        </div>

        <div class="col-sm-6 col-md-4 col-lg-4" style="margin: auto; width:50%; padding:30px;">

                     <div class="img-box" style="padding: 20px;">
                        <img src="/product/{{ $products->image }}" alt="{{ $products->title }}">
                     </div>
                     <div class="detail-box">
                        <h5>
                           {{ $products->title }}
                        </h5>
                        <!--لو كان في خصم اعرضه-->
                        @if($products->discount_price!=null)
                        <h6 style="color: red;">
                            Discount Price:
                            <br>
                            ${{ $products->discount_price }}
                        </h6>
                        <h6 style="text-decoration: line-through; color:blue;">
                            Price:
                            <br>
                            ${{ $products->price }}
                        </h6>
                        @else
                        <h6 style="color: blue;">
                            Price:
                            <br>
                            ${{ $products->price }}
                        </h6>
                        @endif

                        <h6>Product Category: {{ $products->category }}</h6>
                        <h6>Product Description: {{ $products->description }}</h6>
                        <h6>Available Quantity: {{ $products->quantity }}</h6>

                         <form action="{{ url('add_cart',$products->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                  <input type="number" name="quantity" value="1" min="1" style="width: 100px">
                                </div>
                                <div class="col-md-4">
                                   <input type="submit" value="Add to Cart">
                                </div>


                            </div>
                           </form>
                     </div>
                  </div>
               </div>





      <!-- footer start -->
      @include('home.footer')
      <!-- footer end -->
      <div class="cpy_">
         <p class="mx-auto">© 2021 All Rights Reserved By <a href="https://html.design/">Free Html Templates</a><br>

            Distributed By <a href="https://themewagon.com/" target="_blank">ThemeWagon</a>

         </p>
      </div>
      <!-- jQery -->
      <script src="home/js/jquery-3.4.1.min.js"></script>
      <!-- popper js -->
      <script src="home/js/popper.min.js"></script>
      <!-- bootstrap js -->
      <script src="home/js/bootstrap.js"></script>
      <!-- custom js -->
      <script src="home/js/custom.js"></script>

      <!-- Auto hide success messages -->
      <script>
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert-success').fadeOut('slow');
            }, 5000); // Hide after 5 seconds
        });
      </script>
   </body>
</html>
