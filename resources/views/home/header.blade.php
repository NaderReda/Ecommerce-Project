 <!-- header section strats -->
         <header class="header_section">
            <div class="container">
               <nav class="navbar navbar-expand-lg custom_nav-container ">
                  <a class="navbar-brand" href="{{ url('/') }}"><img width="250" src="{{ asset('images/logo.png') }}" alt="#" /></a>
                  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                  <span class=""> </span>
                  </button>
                  <div class="collapse navbar-collapse" id="navbarSupportedContent">
                     <ul class="navbar-nav">
                        <li class="nav-item active">
                           <a class="nav-link" href="{{ url('/') }}">Home <span class="sr-only">(current)</span></a>
                        </li>

                        <li class="nav-item">
                           <a class="nav-link" href="{{ url('products') }}">Products</a>
                        </li>

                        <li class="nav-item">
                           <a class="nav-link" href="{{ url('/contact') }}">Contact</a>
                        </li>
                         <li class="nav-item">
                           <a class="nav-link" href="{{ url('show_cart') }}">Cart
                               <span id="cart-count" class="badge bg-danger">{{ $cartcount }}</span>
                           </a>
                        </li>
                          <li class="nav-item">
                           <a class="nav-link" href="{{ url('/show_order') }}">Order
                            <span id="order-count" class="badge bg-danger">{{ $ordercount }}</span>
                           </a>
                        </li>
                        <li class="nav-item">
                           <form class="form-inline" action="{{ url('/') }}" method="get">
                              <button class="btn my-2 my-sm-0 nav_search-btn" type="submit">
                                 <i class="fa fa-search" aria-hidden="true"></i>
                              </button>
                           </form>

                           @if(Route::has('login'))
                           @auth
                        </li>
                        <li class="nav-item">
                           <x-app-layout>

                           </x-app-layout>
                        </li>
                        @else
                        <li class="nav-item">
                           <a class="btn btn-primary" id="logincss" href="{{ route('login') }}">Login</a>
                        </li>

                         <li class="nav-item">
                           <a class="btn btn-success" href="{{ route('register') }}">Register</a>
                        </li>
                        @endauth
                        @endif
                     </ul>
                  </div>
               </nav>
            </div>
         </header>
         <!-- end header section -->
