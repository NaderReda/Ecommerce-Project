<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use App\Models\Order;
use Session;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use App\Models\Comment;
use App\Models\Reply;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\Contact;

class HomeController extends Controller
{

    public function index()
    {
        $product = Product::paginate(3);
        $comment=Comment::orderby('id','desc')->get();
        $reply=Reply::all();
        return view('home.userpage', compact('product','comment','reply'));
    }


    public function redirect()
    {

        $usertype = auth()->user()->usertype;

        if ($usertype == '1') {
            // البيانات اللي هتتعرض في صفحة الادمن
            $total_product = Product::all()->count();
            $total_order = Order::all()->count();
            $total_user = User::all()->count();
            //حساب اجمالي الارباح
            $order = Order::all();
            $total_revenue = 0;
            foreach ($order as $order) {
                $total_revenue += $order->price;
            }
            //حساب الطلبات اللي اتسلمت واللي لسه هتتسلم
            $total_delivered = Order::where('delivery_status', '=', 'delivered')->get()->count();
            $total_processing = Order::where('delivery_status', '=', 'processing')->get()->count();
            return view('admin.home', compact('total_product', 'total_order', 'total_user', 'total_revenue', 'total_delivered', 'total_processing'));

        } else {
            $product = Product::paginate(3);
            $comment=Comment::orderby('id','desc')->get();
            $reply=Reply::all();
            return view('home.userpage', compact('product','comment','reply'));
        }
    }


    public function product_details($id)
    {
        $products = Product::find($id);
        return view('home.product_details', compact('products'));
    }


    public function add_cart(Request $request, $id)
    {
        if(Auth::id())
        {

           $user=Auth::user();
           $userid=$user->id;
            $product=Product::find($id);
            // لو المنتج موجود بالفعل في الكارت زود الكوانتيتي ب 1
            $product_exist_id=Cart::where('product_id', $id)->where('user_id', $userid)->get('id')->first();
            if($product_exist_id){
                $cart=cart::find($product_exist_id)->first();
                $quantity=$cart->quantity;
                $cart->quantity=$quantity+$request->quantity;
                 if($product->discount_price!=null)
                {//لو في خصم حط السعر بعد الخصم
                    $cart->price=$product->discount_price * $cart->quantity;
                }
                else{//لو مفيش خصم حط السعر العادي
                $cart->price=$product->price * $cart->quantity;
                }
                $cart->save();
                Alert::success('Product Added Successfully','We have added product to the cart');
                return redirect()->back();
            }else{
            $cart=new Cart;
            $cart->name=$user->name;
            $cart->email=$user->email;
            $cart->phone=$user->phone;
            $cart->address=$user->address;
            $cart->user_id=$user->id;
            $cart->product_title=$product->title;
            if($product->discount_price!=null)
                {//لو في خصم حط السعر بعد الخصم
                    $cart->price=$product->discount_price * $request->quantity;
                }
                else{//لو مفيش خصم حط السعر العادي
                $cart->price=$product->price * $request->quantity;
                }
            $cart->image=$product->image;
            $cart->product_id=$product->id;
            $cart->quantity=$request->quantity;
            $cart->save();
            Alert::success('Product Added Successfully','We have added product to the cart');
            return redirect()->back();
            }
        }
        else
            {
            return redirect('login');
        }
    }


    public function show_cart()
    {
        if(Auth::id())
        {
          $id=Auth::user()->id;
          $cart=Cart::where('user_id',$id)->get();//لو اليوزر اي دي اللي في جدول الكارت بيساوي الاي دي بتاع اليوزر اللي عامل لوجن هات كل المنتجات اللي في الكارت بتاعه
          return view('home.showcart',compact('cart'));
        }
        else
        {
            return redirect('login');
        }
    }


    public function remove_cart($id)
    {
        $cart=Cart::find($id);
        $cart->delete();
        Alert::success('Deleted','Product removed from cart successfully!');
        return redirect()->back();
    }


    public function cash_order()
    {
        $user=Auth::user();
        $userid=$user->id;
        $data=Cart::where('user_id',$userid)->get();
        foreach($data as $data)
        {
            $order=new Order;
            $order->name=$data->name;
            $order->email=$data->email;
            $order->phone=$data->phone;
            $order->address=$data->address;
            $order->user_id=$data->user_id;
            $order->product_title=$data->product_title;
            $order->price=$data->price;
            $order->quantity=$data->quantity;
            $order->image=$data->image;
            $order->product_id=$data->product_id;
            $order->payment_status='cash on delivery'; //حالة الدفع واستخدمنا دي علشان الفانكشن بتاع الدفع عند الاستلام
            $order->delivery_status='processing';

            $order->save();

            //بعد ما الطلب اتعمل امسح المنتجات اللي في الكارت
            $cart_id=$data->id;
            $cart=Cart::find($cart_id);
            $cart->delete();
        }


        return redirect()->back()->with('message','We have received your order. We will contact you soon...');
    }

    public function stripe($totalprice)
    {
        return view('home.stripe',compact('totalprice'));
    }


    /*public function stripePost(Request $request, $totalprice)
    {

        Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        Stripe\Charge::create ([
                "amount" => $totalprice * 100,
                "currency" => "usd",
                "source" => $request->stripeToken,
                "description" => "Thanks for payment. "
        ]);
        Session::flash('success', 'Payment successful!');
        return back();

    }*/
    public function createPaymentIntent(Request $request)
    {
        $totalprice = $request->totalprice;
        Stripe::setApiKey(env('STRIPE_SECRET'));
        $paymentIntent = PaymentIntent::create([
            'amount' => $totalprice * 100, // Amount in cents
            'currency' => 'usd',
            'automatic_payment_methods' => [
                'enabled' => true,]

            ]);
            return response()->json(['clientSecret' => $paymentIntent->client_secret]);

    }

    //حفظ الطلب بعد نجاح الدفع
    public function paymentSuccess(Request $request)
    {

            $user=Auth::user();
            $userid=$user->id;
            $data=Cart::where('user_id',$userid)->get();
            foreach($data as $data)
            {
                $order=new Order;
                $order->name=$data->name;
                $order->email=$data->email;
                $order->phone=$data->phone;
                $order->address=$data->address;
                $order->user_id=$data->user_id;
                $order->product_title=$data->product_title;
                $order->price=$data->price;
                $order->quantity=$data->quantity;
                $order->image=$data->image;
                $order->product_id=$data->product_id;
                $order->payment_status='Paid'; //حالة الدفع واستخدمنا دي علشان الفانكشن بتاع الدفع عند الاستلام
                $order->delivery_status='processing';

                $order->save();

                //بعد ما الطلب اتعمل امسح المنتجات اللي في الكارت
                $cart_id=$data->id;
                $cart=Cart::find($cart_id);
                $cart->delete();
            }
             return redirect('/show_cart')->with('success', 'Payment successful!');


    }

    public function show_order()
    {
        if(Auth::id())
        {

          $user=Auth::user();
          $userid=$user->id;
          $order=Order::where('user_id',$userid)->get();//لو اليوزر اي دي اللي في جدول الاوردر بيساوي الاي دي بتاع اليوزر اللي عامل لوجن هات كل المنتجات اللي في الاوردر بتاعه
          return view('home.order',compact('order'));
        }
        else
        {
            return redirect('login');
        }
    }

    public function cancel_order($id)
    {
        $order=Order::find($id);
        $order->delivery_status='You canceled the order';
        $order->save();
        return redirect()->back();
    }

    public function add_comment(Request $request)
    {
        if(Auth::id())
        {
           $comment=new Comment;
           $comment->name=Auth::user()->name;
           $comment->user_id=Auth::user()->id;
           $comment->comment=$request->comment;
           $comment->save();
           return redirect()->back();
        }
        else
        {
            return redirect('login');
        }
    }

    public function add_reply(Request $request)
    {
        if(Auth::id())
        {
           $reply=new Reply;
           $reply->name=Auth::user()->name;
           $reply->user_id=Auth::user()->id;
           $reply->comment_id=$request->commentId;
           $reply->reply=$request->reply;
           $reply->save();
           return redirect()->back();
        }
        else
        {
            return redirect('login');
        }
    }

    public function product_search(Request $request){
        $comment=comment::orderby('id','desc')->get();
        $reply=reply::all();
        $search_text=$request->search;
        $product = product::where('title','LIKE',"%$search_text%")
        ->orwhere('category','LIKE',"$search_text")->paginate(10);
        return view('home.userpage',compact('product','comment','reply'));
    }

    public function product(){
        $product=product::paginate(10);
        $comment=comment::orderby('id','desc')->get();
        $reply=reply::all();
        return view('home.all_product',compact('product','comment','reply'));

    }

    public function search_product(Request $request){
        $comment=comment::orderby('id', 'desc')->get();
        $reply=reply::all();
        $search_text=$request->search;
        $product = product::where('title', 'LIKE', "%$search_text%")
        ->orwhere('category', 'LIKE', "$search_text")->paginate(10);
        return view('home.all_product',compact('product', 'comment', 'reply'));
    }

    public function cartCount(){
    $cartcount = 0;
    if (Auth::check()){
        $cartcount = Cart::where('user_id', Auth::id())->sum('quantity');

    }
    return  response()->json(['count' => $cartcount]);
    }

    public function orderCount(){
    $ordercount = 0;
    if (Auth::check()){
        $ordercount = Order::where('user_id', Auth::id())->count();

    }
    return  response()->json(['count' => $ordercount]);
    }

    //send contact
    public function sendContact(Request $request)
    {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'message' => 'required',
    ]);

    Contact::create([
        'name' => $request->name,
        'email' => $request->email,
        'message' => $request->message,
    ]);

    return back()->with('success', 'Your message has been sent successfully!');
    }




}
