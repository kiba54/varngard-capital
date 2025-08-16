<?php

namespace App\Http\Controllers;

use App\Models\Settings;
use App\Models\Blog;
use App\Models\Logo;
use App\Models\Currency;
use App\Models\Social;
use App\Models\Faq;
use App\Models\Category;
use App\Models\Page;
use App\Models\Design;
use App\Models\About;
use App\Models\Review;
use App\Models\User;
use App\Models\Plans;
use App\Models\Withdraw;
use App\Models\Deposits;
use App\Models\Profits;
use App\Models\Alerts;
use App\Models\Save;
use App\Models\Subscriber;
use App\Models\Contact;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Auth;

class FrontendController extends Controller
{

    public function __construct()
    {

    }

    public function cron(){
        $profit=Profits::orderBy('id', 'DESC')->get();

                foreach($profit as $xpro){

                    $user=User::find($xpro->user_id);
                    $currency=Currency::whereStatus(1)->first();

                    $profits=Profits::whereId($xpro->id)->first();
                    $date1=date_create(Carbon::now());
                    $date2=date_create($xpro->date);
                    $date_diff=date_diff($date2, $date1);
                    $start_date=date_create($xpro->date);
                    date_add($start_date, date_interval_create_from_date_string($xpro->plan->duration.' '.$xpro->plan->period));
                    $ndate=date_format($start_date, "Y-m-d H:i:s");
                    $profits->end_date=$ndate;
                    $profits->save();

                    //check if a day has passed
                    $date12 = new \DateTime($profits->last_day);
                	$date22 = new \DateTime(date('Y-m-d H:i:s'));
                	$interval12 = $date12->diff($date22);

                // 	 dd($interval12->format('%a') , $xpro->status==1);
                	if ($interval12->format('%a')>0 && $xpro->status==1 ){
                	    //a day has passed
                	     $user->profit=$user->profit+ $profits->daily_profit;
                	     $user->save();

                	     $profits->last_day = $date22;
                	     $profits->profit= $profits->profit +$profits->daily_profit;
                	     $profits->save();

                	     send_email(
                            $user->email,
                            $user->username,
                            'Daily Profit Topup',
                            "You just received a balance topup of $$profits->daily_profit on your plan purchase. Your total balance is $$user->profit"
                        );
                	}


                    if (Carbon::now() < Carbon::parse($profits->end_date)){

                        $fdate=($xpro->plan->percent*$xpro->amount)/100 * $date_diff->format('%R%a');
                        // $profits->profit=$fdate;
                        $profits->status=1;
                        $profits->save();
                    }else{

                        $fdate=($xpro->plan->percent*$xpro->amount)/100 * castrotime($xpro->plan->duration.' '.$xpro->plan->period);
                        // $profits->profit=$fdate;
                        $profits->save();
                        if($xpro->status==1){
                            // $val1=$user->profit+$fdate;
                            // $user->profit=$val1;
                            // $user->save();
                             $user->profit=$user->profit+ $xpro->amount;
                            //  $user->balance = $xpro->amount;
                             $user->save();

                             $profits->profit= $profits->profit +$xpro->amount;
                            //  $profits->profit= $profits->profit;
                            $profits->status=2;
                            $profits->save();
                        }
                    }


                }

                dd('finished');
    }


    public function index()
    {
        $data['title'] = "Home";
        $data['deposits'] = Deposits::where('status', 1)->orderBy('id', 'desc')->take(8)->get();
        $data['withdraw'] = Withdraw::where('status', 1)->orderBy('id', 'desc')->take(8)->get();
        return view('front.index', $data);
    }


    public function about()
    {
        $data['title'] = "About Us";
        $data['review'] = Review::whereStatus(1)->get();
        return view('front.about', $data);
    }

    public function faq()
    {
        $data['title'] = "Faq";
        return view('front.faq', $data);
    }

    public function terms()
    {
        $data['title'] = "Terms & conditions";
        return view('front.terms', $data);
    }

    public function privacy()
    {
        $data['title'] = "Privacy policy";
        return view('front.privacy', $data);
    }


    public function contact()
    {
        $data['title'] = "Contact Us";
        return view('front.contact', $data);
    }

    public function plans()
    {
        $data['title'] = "Investment plans";
        return view('front.plans', $data);
    }


    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'mobile' => 'required',
            'message' => 'required'
        ]);
        $sav['full_name']=$request->name;
        $sav['email']=$request->email;
        $sav['mobile']=$request->mobile;
        $sav['message']=$request->message;
        $sav['seen'] = 0;
        Contact::create($sav);
        return back()->with('success', ' Message was successfully sent!');
    }


    public function blog()
    {
        $data['title'] = "Blog Feed";
        $data['posts'] = Blog::latest()->paginate(3);
        return view('front.blog', $data);
    }

    public function article($id)
    {
        $post = $data['post'] = Blog::find($id);
        $xcat = $data['xcat'] = Category::find($post->cat_id);
        $post->views += 1;
        $post->save();
        $data['title'] = $data['post']->title;
        return view('front.single', $data);
    }

    public function category($id)
    {
        $cat = Category::find($id);
        $data['title'] = $cat->categories;
        $data['posts'] = Blog::where('cat_id', $id)->latest()->paginate(3);
        return view('front.cat', $data);
    }

    public function page($id)
    {
        $page = $data['page']=Page::find($id);
        $data['title'] = $page->title;
        return view('front.pages', $data);
    }


    public function subscribe(Request $request)
    {
        $macCount = Subscriber::where('email', $request->email)->count();
        if ($macCount > 0) {
            return back()->with('alert', 'This Email Already Exist !!');
        }else{
            Subscriber::create($request->all());
            return back()->with('success', ' Subscription was Successfully!');
        }
    }

}
