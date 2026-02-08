<!DOCTYPE html>
<html>
<head>

    <base href="/public">
    <title></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/css/bootstrap.min.css" />
    <script src="https://js.stripe.com/v3/"></script>

     <link rel="shortcut icon" href="images/favicon.png" type="">
      <title>Famms - Fashion HTML Template</title>
      <!-- bootstrap core css -->
      <link rel="stylesheet" type="text/css" href="home/css/bootstrap.css" />
      <!-- font awesome style -->
      <link href="{{asset('home/css/font-awesome.min.css')}}" rel="stylesheet" />
      <!-- Custom styles for this template -->
      <link href="{{asset('home/css/style.css')}}" rel="stylesheet" />
      <!-- responsive style -->
      <link href="{{asset('home/css/responsive.css')}}" rel="stylesheet" />
    <style>
        #card-element {
            border: 1px solid #ced4da;
            padding: 10px;
            border-radius: 4px;
            background: #fff;
        }
    </style>
</head>

<body>
     <div class="hero_area">
         <!-- header section -->
         <span style="font-size: 15px;">@include('home.header')</span>


        <!-- end header section -->

<div class="container">
    <h1 style="text-align:center; font-size:24px; padding-bottom:20px;">Pay Using Your Card - Total Amount ${{ $totalprice }}</h1>
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel panel-default credit-card-box">
                <div class="panel-heading display-table" >
                        <h3 class="panel-title" >Payment Details</h3>
                </div>
                <div class="panel-body">
                    @if (session('success'))
                        <div class="alert alert-success text-center">
                            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
                            {{ session('success') }}
                        </div>
                    @endif

                    <form
                            id="payment-form">

                         <div class="form-group">
                             <label>Card Details</label>
                             <div id="card-element" class="form-control"></div>
                            </div>

                            <div id="card-errors" role="alert" class="text-danger"></div>

                             <button class="btn btn-primary btn-block mt-3">Pay Now</button>
                    </form>

                </div>

            </div>

        </div>

    </div>



</div>

<script>
    const stripe = Stripe("{{ env('STRIPE_KEY') }}");
    const elements = stripe.elements();

    const card = elements.create('card');
    card.mount('#card-element');

    const form = document.getElementById('payment-form');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const response = await fetch("{{ url('/create-payment-intent') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({totalprice: {{ $totalprice }}})
        });

        const data = await response.json();
        const clientSecret = data.clientSecret;

        // اكد الدفع باستخدام الكارت
        const result = await stripe.confirmCardPayment(clientSecret, {
            payment_method: {
                card: card,
            }
        });


        if (result.error) {
            document.getElementById('card-errors').textContent = result.error.message;
        } else {
            if(result.paymentIntent.status === 'succeeded') {
                alert('Payment succeeded!');
                window.location.href = "{{ url('/payment-success') }}?success=Payment Successful";

            }
        }

    });
</script>

</body>
</html>
