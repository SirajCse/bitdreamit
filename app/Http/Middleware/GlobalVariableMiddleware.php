<?php

namespace App\Http\Middleware;

use App\Models\Blog;
use App\Models\Department;
use App\Models\Menu;
//use App\SocialIcons;
//use App\SupportInfo;
use App\Models\PricePlan;
use App\Models\SocialIcons;
use App\Models\Widgets;
use Closure;
use Illuminate\Http\Request;

class GlobalVariableMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        view()->composer('*', function ($view) {
           $all_social_item = SocialIcons::all();
           $all_feature_price = PricePlan::where('feature','on')->get()->take(10);
            $all_usefull_links = Menu::find(get_static_option('useful_link_widget_menu_id'));
            $all_important_links = Menu::find(get_static_option('important_link_widget_menu_id'));
            $all_recent_post = Blog::orderBy('id', 'DESC')->take(3)->get();
            $all_department = Department::where('status', 'on')->get();

            $primary_menu = Menu::where(['status' => 'default'])->first();
            $footer_widgets = Widgets::orderBy('widget_order','ASC')->get();
            $view->with('all_feature_price', $all_feature_price);
            $view->with('all_usefull_links', $all_usefull_links);
            $view->with('all_department', $all_department);
            $view->with('all_important_links', $all_important_links);
            $view->with('all_recent_post', $all_recent_post);
            $view->with('all_social_item', $all_social_item);
            $view->with('primary_menu', $primary_menu->id);
            $view->with('footer_widgets', $footer_widgets);
        });

        return $next($request);
    }
}
