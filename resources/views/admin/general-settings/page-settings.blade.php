@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Static Page Setting')
@section('content')
    <!-- Basic Vertical form layout section start -->
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Static Page Setting</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form action="{{route('admin.general.page.settings')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">About Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="about_page_slug" name="about_page_slug" type="text" value="{{get_static_option('about_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="about_page_name"  name="about_page_name" type="text" value="{{get_static_option('about_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="about_page_meta_tags" rows="2" name="about_page_meta_tags" placeholder="Please enter meta tags data"></textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="about_page_meta_description" rows="2" name="about_page_meta_description" placeholder="Write about page this page"></textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Prices Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="prices_page_slug" name="prices_page_slug" type="text" value="{{get_static_option('prices_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="prices_page_name" name="prices_page_name" type="text" value="{{get_static_option('prices_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="prices_page_meta_tags" rows="2" name="prices_page_meta_tags" placeholder="Please enter meta tags data"></textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="prices_page_meta_description" rows="2" name="prices_page_meta_description" placeholder="Write about page this page"></textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Contact Us Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="contact_page_slug" name="contact_page_slug" type="text" value="{{get_static_option('contact_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="contact_page_name" name="contact_page_name" type="text" value="{{get_static_option('contact_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="contact_page_meta_tags" rows="2" name="contact_page_meta_tags" placeholder="Please enter meta tags data"></textarea>
                                                    {{get_static_option('contact_page_meta_tags')}}
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="contact_page_meta_description" rows="2" name="contact_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('contact_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Our Specialist Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="our_specialist_page_slug" name="our_specialist_page_slug" type="text" value="{{get_static_option('our_specialist_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="our_specialist_page_name" name="our_specialist_page_name" type="text" value="{{get_static_option('our_specialist_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="our_specialist_page_meta_tags" rows="2" name="our_specialist_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('our_specialist_page_meta_tags')}}</textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="our_specialist_page_meta_description" rows="2" name="our_specialist_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('our_specialist_page_meta_description')}}</textarea>
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Doctor Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="doctor_page_slug" name="doctor_page_slug" type="text" value="{{get_static_option('doctor_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="doctor_page_name" name="doctor_page_name" type="text" value="{{get_static_option('doctor_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="doctor_page_meta_tags" rows="2" name="doctor_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('doctor_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="doctor_page_meta_description" rows="2" name="doctor_page_meta_description" placeholder="Write about page this page">
                                                         {{get_static_option('doctor_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Schedule Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="schedule_page_slug" name="schedule_page_slug" type="text" value="{{get_static_option('schedule_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="schedule_page_name" name="schedule_page_name" type="text" value="{{get_static_option('schedule_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="schedule_page_meta_tags" rows="2" name="schedule_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('schedule_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="schedule_page_meta_description" rows="2" name="schedule_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('schedule_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Services Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="services_page_slug" name="services_page_slug" type="text" value="{{get_static_option('services_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="services_page_name" name="services_page_name" type="text" value="{{get_static_option('services_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="services_page_meta_tags" rows="2" name="services_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('services_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="services_page_meta_description" rows="2" name="services_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('services_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Service Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="service_page_slug" name="service_page_slug" type="text" value="{{get_static_option('service_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="service_page_name" name="service_page_name" type="text" value="{{get_static_option('service_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="service_page_meta_tags" rows="2" name="service_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('service_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="service_page_meta_description" rows="2" name="service_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('service_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Gallery Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="gallery_page_slug" name="gallery_page_slug" type="text" value="{{get_static_option('gallery_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="gallery_page_name" name="gallery_page_name" type="text" value="{{get_static_option('gallery_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="gallery_page_meta_tags" rows="2" name="gallery_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('gallery_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="gallery_page_meta_description" rows="2" name="gallery_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('gallery_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Gallery Simple Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="gallery_simple_page_slug" name="gallery_simple_page_slug" type="text" value="{{get_static_option('gallery_simple_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="gallery_simple_page_name" name="gallery_simple_page_name" type="text" value="{{get_static_option('gallery_simple_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="gallery_simple_page_meta_tags" rows="2" name="gallery_simple_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('gallery_simple_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="gallery_simple_page_meta_description" rows="2" name="gallery_simple_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('gallery_simple_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Shop Listing Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="shop_listing_page_slug" name="shop_listing_page_slug" type="text" value="{{get_static_option('shop_listing_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="shop_listing_page_name" name="shop_listing_page_name" type="text" value="{{get_static_option('shop_listing_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="shop_listing_page_meta_tags" rows="2" name="shop_listing_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('shop_listing_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="shop_listing_page_meta_description" rows="2" name="shop_listing_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('shop_listing_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Shop Product Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="shop_product_page_slug" name="shop_product_page_slug" type="text" value="{{get_static_option('shop_product_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="shop_product_page_name" name="shop_product_page_name" type="text" value="{{get_static_option('shop_product_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="shop_product_page_meta_tags" rows="2" name="shop_product_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('shop_product_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="shop_product_page_meta_description" rows="2" name="shop_product_page_meta_description" placeholder="Write about page this page">
                                                         {{get_static_option('shop_product_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Testimonials Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="testimonials_page_slug" name="testimonials_page_slug" type="text" value="{{get_static_option('testimonials_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="testimonials_page_name" name="testimonials_page_name" type="text" value="{{get_static_option('testimonials_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="testimonials_page_meta_tags" rows="2" name="testimonials_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('testimonials_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="testimonials_page_meta_description" rows="2" name="testimonials_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('testimonials_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Blog Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="blog_page_slug" name="blog_page_slug" type="text" value="{{get_static_option('blog_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="blog_page_name" name="blog_page_name" type="text" value="{{get_static_option('blog_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="blog_page_meta_tags" rows="2" name="blog_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('blog_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="blog_page_meta_description" rows="2" name="blog_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('blog_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Blog Grid Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="blog_grid_page_slug" name="blog_grid_page_slug" type="text" value="{{get_static_option('blog_grid_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="blog_grid_page_name" name="blog_grid_page_name" type="text" value="{{get_static_option('blog_grid_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="blog_grid_page_meta_tags" rows="2" name="blog_grid_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('blog_grid_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="blog_grid_page_meta_description" rows="2" name="blog_grid_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('blog_grid_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>

                                        <div class="col-12 row">
                                            <div class="col-12">
                                                <p class="badge">Blog Post Page</p>
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Slug</h6>
                                                <input class="form-control form-control-sm" id="blog_post_page_slug" name="blog_post_page_slug" type="text" value="{{get_static_option('blog_post_page_slug')}}"  placeholder="{{__('Slug')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Name</h6>
                                                <input class="form-control form-control-sm" id="blog_post_page_name" name="blog_post_page_name" type="text" value="{{get_static_option('blog_post_page_name')}}"  placeholder="{{__('Name')}}">
                                            </div>
                                            <div class="col-sm-4">
                                                <label for="textarea-counter">Meta Tags</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea class="form-control " id="blog_post_page_meta_tags" rows="2" name="blog_post_page_meta_tags" placeholder="Please enter meta tags data">
                                                        {{get_static_option('blog_post_page_meta_tags')}}
                                                    </textarea>
                                                </fieldset>
                                            </div>
                                            <div class="col-sm-8">
                                                <label for="textarea-counter">Meta Description</label>
                                                <fieldset class="form-label-group mb-0">
                                                    <textarea data-length=256 class="form-control char-textarea" id="blog_post_page_meta_description" rows="2" name="blog_post_page_meta_description" placeholder="Write about page this page">
                                                        {{get_static_option('blog_post_page_meta_description')}}
                                                    </textarea>
                                                </fieldset>
                                                <small class="counter-value float-right">
                                                    <span class="char-count">0</span> / 256 </small>
                                            </div>
                                        </div>

                                        <div class="col-12 d-flex justify-content-center">
                                            <button type="submit" class="btn btn-primary mr-1 mb-1">Save</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- // Basic Vertical form layout section end -->

@endsection
