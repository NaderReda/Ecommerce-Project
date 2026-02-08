<!DOCTYPE html>
<html lang="en">
  <head>
    @include('admin.css')

    <style type="text/css">
      .title_deg{
        text-align: center;
        font-size: 30px;
        font-weight: bold;
        padding-bottom: 40px;
      }
        .table_deg{
            border: 2px solid white;
            width: 100%;
            margin: auto;
            text-align: center;
        }
        .th_deg{
            background: skyblue;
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
        <div class="main-panel">
          <div class="content-wrapper">
            <h1 class="title_deg">All Orders</h1>
            <div style="padding-left: 400px; padding-bottom: 30px;">
                <form action="{{ url('search') }}" method="GET">
                    @csrf
                    <input type="text" name="search" placeholder="Search for something" style="color: black;">
                    <input type="submit" value="Search" class="btn btn-outline-primary">
                </form>
            </div>

            <table class="table_deg">
                <tr class="th_deg">
                    <th style="padding: 10px;">Name</th>
                    <th style="padding: 10px;">Email</th>
                    <th style="padding: 10px;">Address</th>
                    <th style="padding: 10px;">Phone</th>
                    <th style="padding: 10px;">Product Title</th>
                    <th style="padding: 10px;">Quantity</th>
                    <th style="padding: 10px;">Price</th>
                    <th style="padding: 10px;">Payment Status</th>
                    <th style="padding: 10px;">Delivery Status</th>
                    <th style="padding: 10px;">Image</th>
                    <th style="padding: 10px;">Delivered</th>
                    <th style="padding: 10px;">Print PDF</th>
                    <th style="padding: 10px;">Send Email</th>
                </tr>
                @forelse($order as $order)
                <tr>
                <td>{{$order->name}}</td>
                <td>{{$order->email}}</td>
                <td>{{$order->address}}</td>
                <td>{{$order->phone}}</td>
                <td>{{$order->product_title}}</td>
                <td>{{$order->quantity}}</td>
                <td>{{$order->price}}</td>
                <td>{{$order->payment_status}}</td>
                <td>{{$order->delivery_status}}</td>
                <td><img src="/product/{{$order->image}}" alt="" width="100" height="100"></td>

                <td>
                    <!--only show delivered button if the order is still processing-->
                    @if($order->delivery_status=='processing')
                    <a href="{{ url('delivered',$order->id) }}" onclick="return confirm('Are you Sure this product is delivered !!!')" class="btn btn-primary">Delivered</a>
                    @else
                    <p style="color:green;">Delivered</p>
                    @endif
                </td>

                <td>
                    <a href="{{ url('print_pdf',$order->id) }}" class="btn btn-secondary">Print PDF</a>
                </td>
                <td>
                    <a href="{{ url('send_email',$order->id) }}" class="btn btn-info">Send Email</a>
                </td>
                </tr>

                @empty
                <tr>
                    <td colspan="13">
                        No Data Found
                    </td>
                </tr>
                @endforelse
            </table>

        </div>
        </div>

          <!-- content-wrapper ends -->

          <!-- partial -->

    <!-- container-scroller -->
    <!-- plugins:js -->
    @include('admin.script')
  <!-- End custom js for this page -->
  </body>
</html>

