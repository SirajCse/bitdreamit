<?php

namespace App\Http\Controllers\Frontend;

use App\Mail\ContactUs;
use App\Models\EmailSubscriber;
use App\Models\Ddoctor;
use App\Models\News;
use App\Models\Tag;
use App\Models\BlogCategory;
use App\Models\Team;
use App\Models\User;
use App\Models\ContactInfoItem;
use App\Models\Donation;
use App\Models\DonationLogs;
use App\Models\EventAttendance;
use App\Models\EventPaymentLogs;
use App\Models\Events;
use App\Models\EventsCategory;
use App\Models\Faq;
use App\Models\Feedback;
use App\Models\ImageGallery;
use App\Models\ImageGalleryCategory;
use App\Models\JobApplicant;
use App\Models\Jobs;
use App\Models\JobsCategory;
use App\Models\Knowledgebase;
use App\Models\KnowledgebaseTopic;
use App\Mail\AdminResetEmail;
use App\Mail\CallBack;
use App\Mail\ContactMessage;
use App\Mail\PlaceOrder;
use App\Mail\RequestQuote;
use App\Models\ServiceCategory;
use App\Models\Services;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\HeaderSlider;
use App\Models\KeyFeatures;
use App\Models\PricePlan;
use App\Models\TeamMember;
use App\Models\Counterup;
use App\Utilities\Overrider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Svg\Tag\Image;
use App\Http\Controllers\Controller;
use function PHPUnit\Framework\isEmpty;

class FrontendController extends Controller
{

    public function index()
    {
       /* if (!empty(get_static_option('site_maintenance_mode')) && !Auth::guard('admin')->check()) {
            return view('theme.maintenance');
        }*/
        /*$all_header_slider = HeaderSlider::get();
        $all_key_features = KeyFeatures::get();*/

        //$all_service = Services::where([ 'status' => 'publish'])->orderBy('order', 'ASC')->take(get_static_option('home_page_01_service_area_items'))->get();
        $feature_service = Services::where(['feature'=>'on','status' => 'publish'])
            ->orderBy('order', 'ASC')
            ->get();

        $feature_news = News::where(['feature'=>'on','status' => 'publish'])
            ->orderBy('created_at', 'ASC')
            ->get();

        /*$news_blog = Blog::where(['status' => 'publish'])
            ->orderBy('id', 'ASC')
            ->take(10)
            ->get();*/

        /*$additional_services = Services::with('category')->where(['status' => 'publish'])
            ->orderBy('order', 'ASC')
            ->get()
            ->groupBy(function ($data){
                return $data->category->name;
            })->take(4);*/

        /*$all_counterup = Counterup::get();*/

        return view('theme.index')->with([
            'header_data'=>json_decode(get_static_option('homepage_header_setting_data')),
            'creative_data'=>json_decode(get_static_option('homepage_creative_setting_data')),
            'services_data'=>json_decode(get_static_option('homepage_services_setting_data')),
            'testimonial_data'=>json_decode(get_static_option('homepage_testimonial_setting_data')),
            'counter_data'=>json_decode(get_static_option('homepage_counter_setting_data')),
            'client_data'=>json_decode(get_static_option('homepage_client_setting_data')),
            'feature_service' => $feature_service,
            'feature_news' => $feature_news,
            /*'additional_services' => $additional_services,*/
            /*'all_counterup' => $all_counterup,
            'all_key_features' => $all_key_features,
            'news_blog' => $news_blog,*/
        ]);
    }

    /**
     * Show the website frontpage.
     *
     * @return \Illuminate\Http\Response
     */
   /* public function site($page = '')
    {
        $theme = get_option('active_theme','default');
        if( file_exists( resource_path() . "/views/theme/$theme/template/$page.blade.php") ){
            return view("theme.$theme.template.$page");
        }else{
            abort(404);
        }
    }*/


    public function emaiL_subscribed(Request $request){

        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:cm_email_subscribers|max:191',
        ],[
            'email.unique' => _lang('Sorry, You have already subscribed !')
        ]);

        if ($validator->fails()) {
            if($request->ajax()){
                return response()->json(['result'=>'error','message'=>$validator->errors()->all()]);
            }else{
                return back()->withErrors($validator)->withInput();
            }
        }

        $email_subscriber = new EmailSubscriber();
        $email_subscriber->email = $request->email;
        $email_subscriber->ip_address = request()->ip();
        $email_subscriber->save();

        if(! $request->ajax()){
            return back()->with('success', _lang('Thank you for subscription'));
        }else{
            return response()->json(['result'=>'success', 'action'=>'store', 'message'=>_lang('Thank you for subscription'),'data'=>$emaiL_subscriber]);
        }

    }

    public function send_message(Request $request)
    {
        @ini_set('max_execution_time', 0);
        @set_time_limit(0);
        Overrider::load("Settings");

        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        //Send Email
        $name = $request->input("name");
        $email = $request->input("email");
        $subject = $request->input("subject");
        $message = $request->input("message");

        $mail  = new \stdClass();
        $mail->name = $name;
        $mail->email = $email;
        $mail->subject = $subject;
        $mail->message = $message;
        $receiver=get_static_option('contact_email');
        if($receiver){
            try{
                if (Mail::to($receiver)->send(new ContactUs($mail))) {
                    dd('Moony');
                }
                dd('siraj');

                return redirect()->back()->with('success', 'Your Message send sucessfully.');

            }catch (\Exception $e) {
                return redirect()->back()->with('fail', 'Error Occured, Please try again !');
            }
            dd(get_static_option('contact_email'));
        }


    }



    public function about(){
        return view('theme.about-us')->with([
            'header'=>json_decode(get_static_option('about_page_header_info')),
            'footer'=>json_decode(get_static_option('about_page_footer_info')),
            'teams'=>Team::where('status','publish')->get(),
            'client'=>json_decode(get_static_option('homepage_client_setting_data')),
        ]);
    }

    public function contact(){
        return view('theme.contact-us');
    }
    public function careers(){
        return view('theme.careers');
    }

    public function counters(){
        return view('theme.counters');
    }

    public function faq(){
        return view('theme.faq')->with([
            'data_faqs'=>json_decode(get_static_option('faqs_page_setting_data')),
            'counter_data'=>json_decode(get_static_option('homepage_counter_setting_data')),
        ]);
    }
    public function gallery(){
        return view('theme.gallery')
            ->with(['gallery'=>ImageGallery::with('category')
                ->where('status','on')
                ->orderBy('created_at', 'DESC')
                ->get()]);
    }
    public function help_center(){
        return view('theme.help-center');
    }

    public function news(){
        //$all_blogs = Blog::filter(request()->only(['term', 'year', 'month']))->get();
        return view('theme.news')
            ->with(['all_news' => News::with('user')
                ->where('status','publish')
                ->filter(request()->only(['term', 'year', 'month']))
                ->get()]);
    }
    public function news_single($slug){
        $news=News::where('slug',$slug)->firstOrFail();
        //$all_blogs = News::filter(request()->only(['term', 'year', 'month']))->get();
        return view('theme.news-single')
            ->with([
                    'news'=>News::where('slug',$slug)
                        ->firstOrFail(),
                    'recent' => News::with('user')
                        ->where('status','publish')
                        ->where('slug','!=',$slug)
                        ->get()->take(10),
                    'archives'=>News::archives()
                ]);
    }
    public function our_history(){
        return view('theme.our-history')->with([
            'data_history'=>json_decode(get_static_option('history_page_setting_data'))
        ]);
    }
    public function our_team(){
        return view('theme.our-team')->with([
            'teams'=>Team::where('status','publish')->get(),
        ]);
    }
    public function pricing_plans(){
        $all_price_plan = PricePlan::where('status','on')->get();
        return view('theme.pricing-plans')->with(['all_price_plan' => $all_price_plan]);
    }
    public function progress_bar(){
        return view('theme.progress-bar');
    }
    public function service_single($slug){
        return view('theme.service-single')
            ->with(['service'=>Services::where('slug',$slug)
                ->firstOrFail()]);
    }
    public function feature(){
        return view('theme.feature')
            ->with([
                'services'=>Services::where('status','publish')->get(),
                'counter_data'=>json_decode(get_static_option('homepage_counter_setting_data'))
            ]);
    }

    public function intro(){
        return view('theme.intro')
            ->with([
                'services'=>Services::where('status','publish')->get(),
                'counter_data'=>json_decode(get_static_option('homepage_counter_setting_data'))
            ]);
    }

    public function service_icon_boxed(){
        return view('theme.services-icon-boxed');
    }
    public function service_icon(){
        return view('theme.services-icon');
    }
    public function service_image(){
        return view('theme.services-image')
            ->with(['services'=>Services::where('status','publish')->get()]);
    }
    public function tabs(){
        return view('theme.tabs');
    }
    public function timeline(){
        return view('theme.timeline')->with([
            'data_timeline'=>json_decode(get_static_option('timeline_page_setting_data'))
        ]);
    }

    public function prices(){
        $all_price_plan = PricePlan::where(['status'=>'on'])
            ->get()
            ->groupBy(function($data){
                return $data->category->name;
        });

        return view('frontend.staticPage.prices')->with(['all_price_plan'=>$all_price_plan]);
    }

    public function gallery_simple(){
        return view('frontend.staticPage.gallery-simple');
    }
    public function shop_listing(){
        return view('frontend.staticPage.shop-listing');
    }
    public function shop_product(){
        return view('frontend.staticPage.shop-product');
    }
    public function services(){
        $services = Services::with('category')->where(['status' => 'publish'])
            ->orderBy('order', 'ASC')
            ->get()
            ->groupBy(function ($data){
                return $data->category->name.'$%?$'.$data->category->slug.'$%?$'.$data->category->description.'$%?$'.url('/').$data->category->image;
            });
        return view('frontend.staticPage.services')->with(['services'=>$services]);
    }
    public function service($slug){
        $service = Services::where(['slug' =>$slug])->firstOrFail();
        $serviceCategory=ServiceCategory::with('services')
        ->get();
        return view('frontend.staticPage.service-page')->with(['service'=>$service,'serviceCategory'=>$serviceCategory]);
    }
    public function specialist(){
        $doctors=Ddoctor::where('status','publish')
            ->get()
            ->groupBy(function ($data){
                return $data->department->name;
            });

        //dd($doctors);
        return view('frontend.staticPage.our-specialist')->with(['doctors'=>$doctors]);
    }
    public function doctor($slug){
        $doctor=Ddoctor::where('slug',$slug)->firstOrFail();
        $all_doctor=Ddoctor::where('status','publish')
            ->where('slug','!=',$slug)
            ->get();
        return view('frontend.staticPage.doctor-page')->with(['doctor'=>$doctor,'all_doctor'=>$all_doctor]);
    }
    public function testimonials(){
        return view('frontend.staticPage.testimonials');
    }
    public function schedule(){
        return view('frontend.staticPage.schedule');
    }

    // Front Blog
    public function blog(){
        $all_blogs = Blog::filter(request()->only(['term', 'year', 'month']))->get();
        $blog_category = BlogCategory::where(['status' => 'on'])->get();
        $blog_tags = Tag::all();
        $archives = Blog::archives();
        return view('frontend.staticPage.blog')->with(['all_blogs' => $all_blogs, 'blog_category' => $blog_category,'archives' => $archives, 'blog_tags' => $blog_tags]);
    }

    public function category($category)
    {
        $category=BlogCategory::where('slug',$category)->firstOrFail();
        $all_blogs = $category->blogs()->get();
           /* ->latestFirst()
            ->published()
            ->paginate($this->limit);*/
        $blog_category = BlogCategory::where(['status' => 'on'])->get();
        $blog_tags = Tag::all();
        $archives = Blog::archives();
        return view("frontend.staticPage.blog")->with(['all_blogs' => $all_blogs, 'blog_category' => $blog_category, 'blog_tags' => $blog_tags, 'archives' => $archives,'categoryName' => $category->name]);
    }

    public function tag($tag)
    {

        $tag=Tag::where('slug',$tag)->firstOrFail();

        $all_blogs = $tag->blogs()->get();
        /*dd($tag);*/
            /*->latestFirst()
            ->published()
            ->paginate($this->limit);*/

        $blog_category = BlogCategory::where(['status' => 'on'])->get();
        $blog_tags = Tag::all();
        $archives = Blog::archives();
        return view("frontend.staticPage.blog")->with(['all_blogs' => $all_blogs, 'blog_category' => $blog_category, 'blog_tags' => $blog_tags, 'archives' => $archives,'tagName' => $tag]);
    }

    public function author($name)
    {
        $user=User::where('username',$name)->firstOrFail();

        $all_blogs = $user->blogs()->get();
           /* ->latestFirst()
            ->published()
            ->paginate($this->limit);*/
        //dd($all_blogs);

        $blog_category = BlogCategory::where(['status' => 'on'])->get();
        $blog_tags = Tag::all();
        $archives = Blog::archives();
        return view("frontend.staticPage.blog")->with(['all_blogs' => $all_blogs, 'blog_category' => $blog_category, 'blog_tags' => $blog_tags, 'archives' => $archives,'authorName' => $name]);

    }



    public function blog_grid(){
        return view('frontend.staticPage.blog-grid');
    }
    public function blog_post_page($post){
        $all_blogs = Blog::get();
        $blog_post=Blog::where('slug',$post)->firstOrFail();
        $blog_category = BlogCategory::where(['status' => 'on'])->get();
        $blog_tags = Tag::all();
        $archives = Blog::archives();
       // dd($blog_post->tags->pluck('name','slug'));
        return view('frontend.staticPage.blog-post-page')->with(['all_blogs' => $all_blogs,'blog_post' => $blog_post,'blog_category' => $blog_category, 'blog_tags' => $blog_tags, 'archives' => $archives]);
    }

/*==================================*/

}//end class
