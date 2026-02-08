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
      <link rel="stylesheet" type="text/css" href="home/css/bootstrap.css" />
      <!-- font awesome style -->
      <link href="{{asset('home/css/font-awesome.min.css')}}" rel="stylesheet" />
      <!-- Custom styles for this template -->
      <link href="{{asset('home/css/style.css')}}" rel="stylesheet" />
      <!-- responsive style -->
      <link href="{{asset('home/css/responsive.css')}}" rel="stylesheet" />

      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
   </head>
   <body>
    @include('sweetalert::alert')

      <div class="hero_area">
         <!-- header section -->
         @include('home.header')
        <!-- end header section -->

         <!-- slider section -->
         @include('home.slider')
         <!-- end slider section -->
      </div>
      <!-- why section -->
      @include('home.why')
      <!-- end why section -->

      <!-- arrival section -->
      @include('home.new_arrival')
      <!-- end arrival section -->

      <!-- product section -->
        @include('home.product')
      <!-- end product section -->

      <!-- Comment and reply system starts here -->
      <div style="padding-bottom: 30px;">

      <h1 style="font-size: 30px; text-align: center; padding-top: 20px; padding-bottom: 20px;">
       Comments
       </h1>

  <!-- Comment Form -->
  <div style="max-width: 600px; margin: 0 auto; text-align: center;">
    <form action="{{ url('add_comment') }}" method="POST">
        @csrf
      <textarea style="height: 150px; width: 100%;" placeholder="Comment something here" name="comment"></textarea>
      <br>
      <input type="submit" value="Comment" class="btn btn-primary">
    </form>
  </div>

  <!-- All Comments -->
  <div style="max-width: 600px; margin: 30px auto 0; text-align: left;">

    <h1 style="font-size: 20px; padding-bottom: 20px;">All Comments</h1>

    @foreach($comment as $comment)
    <div style="margin-bottom: 15px;">
      <b>{{ $comment->name }}</b>
      <p>{{ $comment->comment }}</p>
      <a style="color: black;" href="javascript:void(0)" class="btn btn-secondary btn-sm" onclick="reply(this)" data-Commentid="{{ $comment->id }}">Reply</a>

        <!-- Replies -->
        @foreach($reply as $rep)
        @if($rep->comment_id == $comment->id)

      <div style="padding-left: 3%; padding-bottom: 10px;">
        <b>{{ $rep->name }}</b>
        <p>{{ $rep->reply }}</p>
        <a style="color: black;" href="javascript:void(0)" class="btn btn-secondary btn-sm" onclick="reply(this)" data-Commentid="{{ $comment->id }}">Reply</a>


      </div>
      @endif
      @endforeach
    </div>
    @endforeach

     <!-- Reply text form -->
    <div style="margin-top: 15px; display: none;" class="replyDiv">
      <form action="{{ url('add_reply') }}" method="POST">
        @csrf
      <input type="text" id="commentId" name="commentId" hidden="">
      <textarea class="form-control" placeholder="Write Something here" name="reply"></textarea>
      <br>
      <button type="submit" class="btn btn-primary btn-sm">Reply</button>
      <a href="javascript:void(0)" class="btn" onclick="reply_close(this)">Close</a>
    </div>
    </form>

  </div>

</div>
<!-- Comment and reply system ends here -->



      <!-- subscribe section -->
        @include('home.subscribe')
      <!-- end subscribe section -->

      <!-- client section -->
        @include('home.client')
         <!-- end client section -->

      <!-- footer start -->
      @include('home.footer')
      <!-- footer end -->
      <div class="cpy_">
         <p class="mx-auto">© 2021 All Rights Reserved By <a href="https://html.design/">Free Html Templates</a><br>

            Distributed By <a href="https://themewagon.com/" target="_blank">ThemeWagon</a>

         </p>
      </div>
      <!-- دي بتشتغل لما المستخدم يضغط على زرار Reply -->
      <script type="text/javascript">
        function reply(caller) {
            document.getElementById('commentId').value = $(caller).attr('data-Commentid');
            $('.replyDiv').insertAfter($(caller));
            $('.replyDiv').show();
        }

         function reply_close(caller) {
            $('.replyDiv').hide();
        }
      </script>
      <!-- Refresh page and keep scroll position -->
      <script>
        document.addEventListener("DOMContentLoaded", function(event) {
            var scrollpos = localStorage.getItem('scrollpos');
            if (scrollpos) window.scrollTo(0, scrollpos);
        });

        window.onbeforeunload = function(e) {
            localStorage.setItem('scrollpos', window.scrollY);
        };
      </script>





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
      <!--عداد الكارت-->
     <script>
          document.addEventListener('DOMContentLoaded', function () {

        function updatecartcount(){
        fetch('/cart/count')
        .then(res => res.json())
        .then(data => {
            console.log('Cart Count:', data); // Debug
            let el = document.getElementById('cart-count');
            if(el){
                el.innerText = data.count;
            } else {
                console.error('cart-count not found');
            }
        })
        .catch(err => console.error(err));
        }

       updatecartcount();

       });
      </script>

      <!-- عداد الاوردر -->
       <script>
          document.addEventListener('DOMContentLoaded', function () {

        function updateordercount(){
        fetch('/order/count')
        .then(res => res.json())
        .then(data => {
            console.log('Order Count:', data); // Debug
            let el = document.getElementById('order-count');
            if(el){
                el.innerText = data.count;
            } else {
                console.error('order-count not found');
            }
        })
        .catch(err => console.error(err));
        }

       updatecartcount();

       });
      </script>


   </body>
</html>
