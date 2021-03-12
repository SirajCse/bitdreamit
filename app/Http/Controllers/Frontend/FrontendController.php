<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Ddoctor;
use App\Models\Tag;
use App\Models\BlogCategory;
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
use Illuminate\Support\Facades\Auth;
use Svg\Tag\Image;
use App\Http\Controllers\Controller;

class FrontendController extends Controller
{

    public function index()
    {
        if (!empty(get_static_option('site_maintenance_mode')) && !Auth::guard('admin')->check()) {
            return view('frontend.maintain');
        }
        $all_header_slider = HeaderSlider::get();

        $all_key_features = KeyFeatures::get();

        //$all_service = Services::where([ 'status' => 'publish'])->orderBy('order', 'ASC')->take(get_static_option('home_page_01_service_area_items'))->get();
        $feature_service = Services::with('category')->where(['status' => 'publish'])->where(['feature'=>'on'])->orderBy('order', 'ASC')->get();
        $news_blog = Blog::where(['status' => 'publish'])
            ->orderBy('id', 'ASC')
            ->take(10)
            ->get();

        $additional_services = Services::with('category')->where(['status' => 'publish'])
            ->orderBy('order', 'ASC')
            ->get()
            ->groupBy(function ($data){
                return $data->category->name;
            })->take(4);

        /*foreach ($additional_services as $k=>$v){
            dd($v[0]->category->description);
        }*/
        $all_counterup = Counterup::get();

/*
        $all_testimonial = Testimonial::where([ 'status' => 'publish'])->orderBy('id', 'desc')->get();
        $all_price_plan = PricePlan::where(['status' => 'publish'])->orderBy('id', 'desc')->take(get_static_option('home_page_01_price_plan_section_items'))->get();;
        $all_team_members = TeamMember::orderBy('id', 'desc')->take(get_static_option('home_page_01_team_member_items'))->get();;
        $all_brand_logo = Brand::all();
        $all_work = Works::where(['status' => 'publish'])->orderBy('id', 'desc')->take(get_static_option('home_page_01_case_study_items'))->get();
        $all_blog = Blog::where(['status' => 'publish'])->orderBy('id', 'desc')->take(6)->get();
        $all_service_category = ServiceCategory::where(['status' => 'publish'])->orderBy('id', 'desc')->take(get_static_option('home_page_01_service_area_items'))->get();;
        $all_contain_cat = [];
        foreach ($all_work as $work) {
            array_push($all_contain_cat, $work->categories_id);
        }
        $all_work_category = WorksCategory::find($all_contain_cat);*/
        return view('frontend.home')->with([
            'all_header_slider' => $all_header_slider,
            'feature_service' => $feature_service,
            'additional_services' => $additional_services,
            'all_counterup' => $all_counterup,
            'all_key_features' => $all_key_features,
            'news_blog' => $news_blog,
            /*'all_testimonial' => $all_testimonial,
            'all_blog' => $all_blog,
            'all_price_plan' => $all_price_plan,
            'all_team_members' => $all_team_members,
            'all_brand_logo' => $all_brand_logo,
            'all_work_category' => $all_work_category,
            'all_work' => $all_work,
            'all_service_category' => $all_service_category,*/
        ]);
    }

    public function about(){
        return view('frontend.staticPage.about');
    }
    public function contact(){
        return view('frontend.staticPage.contact');
    }

    public function prices(){
        $all_price_plan = PricePlan::where(['status'=>'on'])
            ->get()
            ->groupBy(function($data){
                return $data->category->name;
        });
        /*foreach ($all_price_plan as $plan)
                print_r($plan->toJson());
        die();*/

        return view('frontend.staticPage.prices')->with(['all_price_plan'=>$all_price_plan]);
    }
    public function gallery(){

        $gallery=ImageGallery::where('status','on')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->groupBy(function ($data){
                return $data->category->title;
            });
        return view('frontend.staticPage.gallery')->with(['gallery'=>$gallery]);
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
