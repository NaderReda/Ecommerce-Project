<section class="product_section layout_padding">
         <div class="container">
            <div class="heading_container heading_center">
               <h2>
                  Our <span>products</span>
               </h2>
               <br>
               <div>
                <form action="{{ url('product_search') }}" method="GET">
                    @csrf
                    <input style="width: 500px;" type="text" name="search" placeholder="Search for Something">
                    <input type="submit" value="search">
                </form>
               </div>
            </div>
               @if(session()->has('message'))
               <div class="alert alert-success alert-dismissible fade show" role="alert" style="margin: 20px 0; text-align: center; font-size: 16px; font-weight: bold; border: 2px solid #28a745; background-color: #d4edda; color: #155724; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close" style="font-size: 20px;">
                    <span aria-hidden="true">&times;</span>
                </button>
                <i class="fa fa-check-circle" style="margin-right: 10px;"></i>{{ session()->get('message') }}
                </div>
               @endif

            <div class="row">
                @foreach($product as $products)
               <div class="col-sm-6 col-md-4 col-lg-4">
                  <div class="box">
                     <div class="option_container">
                        <div class="options">
                           <a href="{{ url('product_details',$products->id) }}" class="option1">
                           Product Details
                           </a>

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
                     <div class="img-box">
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

                     </div>
                  </div>
               </div>
                @endforeach

                <span style="padding-top: 20px; ">
                {!! $product->withQueryString()->links('pagination::bootstrap-5') !!}
                </span>


         </div>
      </section>
