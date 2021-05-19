@extends('layouts.contentLayoutMaster')
{{-- title --}}
@section('title','Home Page Setting')
@section('content')
    <!-- Basic Vertical form layout section start -->
    <section id="basic-vertical-layouts">
        <div class="row match-height">
            <div class="col-md-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Home Page Setting</h4>
                    </div>
                    <div class="card-content">
                        <div class="card-body">
                            <form action="{{route('admin.homepage.setting.update')}}" method="POST"
                                  enctype="multipart/form-data">
                                @csrf
                                <div class="form-body">
                                    <div class="row">

                                        <div class="col-12">
                                            <p class="btn btn-light-primary">Home Page Section On/Off</p>
                                            <div class="clearfix"></div>
                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Creative</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_creative_section"
                                                       @if (get_static_option('home_creative_section')=='on') checked
                                                       @endif id="home_creative_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_creative_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Services Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_services_section"
                                                       @if (get_static_option('home_services_section')=='on') checked
                                                       @endif id="home_services_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_services_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Data Security Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_data_security_section"
                                                       @if (get_static_option('home_data_security_section')=='on') checked
                                                       @endif id="home_data_security_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_data_security_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Mission & Vision Statement Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_mission_vision_section"
                                                       @if (get_static_option('home_mission_vision_section')=='on') checked
                                                       @endif id="home_mission_vision_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_mission_vision_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>


                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Testimonial Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_testimonial_section"
                                                       @if (get_static_option('home_testimonial_section')=='on') checked
                                                       @endif id="home_testimonial_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_testimonial_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div
                                                class="custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Counter Section</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_counter_section"
                                                       @if (get_static_option('home_counter_section')=='on') checked
                                                       @endif id="home_counter_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_counter_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                        </div>

                                        {{-- Header Section start--}}

                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Header Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-6 p-2">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_header_title"
                                                       name="home_header_title" type="text"
                                                       value="{{$header_data->title}}"
                                                       placeholder="{{__('Header Title')}}">
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <label for="list">Subtitle </label>
                                                <div class="form repeater-default">
                                                    <div data-repeater-list="subtitle">
                                                        @if (is_null($header_data->title))
                                                            <div data-repeater-item>
                                                                <div class="row justify-content-between">

                                                                    <div class="col-md-9 col-sm-12 form-group">
                                                                        <input type="text"
                                                                               class="form-control form-control-sm"
                                                                               id="value" name="value"
                                                                               required
                                                                               placeholder="Typed able short title">
                                                                    </div>
                                                                    <div class="col-md-3 col-sm-12 form-group d-flex">
                                                                        <button
                                                                            class="btn btn-danger btn-sm text-nowrap"
                                                                            data-repeater-delete type="button">
                                                                            Delete
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            @foreach ($header_data->subtitle as $value)
                                                                <div data-repeater-item>
                                                                    <div class="row justify-content-between">
                                                                        <div class="col-md-9 col-sm-12 form-group">
                                                                            <input type="text"
                                                                                   class="form-control form-control-sm"
                                                                                   id="value" name="value"
                                                                                   value="{{$value->value}}"
                                                                                   placeholder="Subtitle">
                                                                        </div>
                                                                        <div
                                                                            class="col-md-3 col-sm-12 form-group d-flex">
                                                                            <button
                                                                                class="btn btn-danger btn-sm text-nowrap"
                                                                                data-repeater-delete type="button">
                                                                                Delete
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="col p-0">
                                                            <button class="btn btn-primary btn-sm" data-repeater-create
                                                                    type="button">
                                                                Add
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-sm-6">
                                                <h6>Image <small><span>height=(600px) width(960px)</span></small></h6>
                                                <div class="position-relative">
                                                    <div id="header_holder" class="text-center p-1">
                                                        @foreach(explode(',',$header_data->image) as $image)
                                                            @if ($image!='')
                                                                <img src="{{url('/').$image}}" alt="office image"
                                                                     height="120px" width="130px">
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                    <div class="text-center">
                                                        <span class="input-group-btn text-center">
                                                         <a id="header_lfm" data-input="header_thumbnail"
                                                            data-preview="header_holder" class="btn btn-light-info">
                                                            Remove previous & Add New
                                                         </a>
                                                       <a id="header_add_lfm" data-input="header_add_thumbnail"
                                                          data-preview="header_holder" class="btn-light-secondary btn">
                                                         Add with Previous
                                                     </a>
                                                   </span>
                                                        <input id="header_thumbnail" hidden type="text" name="image"
                                                               value="{{$header_data->image}}">
                                                        <input id="header_add_thumbnail" hidden type="text"
                                                               name="image1">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="position-relative ">
                                                    <label for="textarea-counter">Short Description</label>
                                                    <fieldset class="form-label-group mb-0">
                                                <textarea class="form-control " id="header_short_description" rows="4"
                                                          required name="header_short_description"
                                                          placeholder="Please short description">{{$header_data->description}}</textarea>
                                                    </fieldset>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Header Section end--}}


                                        {{-- Creative Section start--}}

                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Creative Section</p>
                                        </div>
                                        <div class="col-12 row">

                                            <div class="col-sm-3 p-2 custom-control custom-switch  mr-2 mb-1 pl-2">
                                                <h6>Creative Section On/Off</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_creative_section"
                                                       @if (get_static_option('home_creative_section')=='on') checked
                                                       @endif id="home_creative_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_creative_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div class="col-sm-8 p-2">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_creative_title"
                                                       name="home_creative_title" type="text"
                                                       value="{{$creative_data->title}}"
                                                       placeholder="{{__('Header Title')}}">
                                            </div>

                                            <div class="col-sm-6">
                                                <h6>Image
                                                    <small><span>Sub Image Not more then three. (HxW=600x960px)</span></small>
                                                </h6>
                                                <div class="position-relative">

                                                    <div id="creative_main_holder" class="text-center p-1">
                                                        <img src="{{url('/').$creative_data->main_image}}"
                                                             alt="office image" title="Main Image"
                                                             height="120px" width="130px">
                                                    </div>

                                                    <div id="creative_holder" class="text-center p-1">
                                                        @foreach(explode(',',$creative_data->sub_image) as $image)
                                                            @if ($image!='')
                                                                <img src="{{url('/').$image}}" alt="Sub image"
                                                                     title="Sub Image" height="120px" width="130px">
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                    <div class="text-center">
                                               <span class="input-group-btn text-center">
                                                     <a id="creative_main_lfm" data-input="creative_main_thumbnail"
                                                        data-preview="creative_main_holder" class="btn btn-light-info">
                                                        Main Image
                                                     </a>
                                                   <a id="creative_lfm" data-input="creative_thumbnail"
                                                      data-preview="creative_holder" class="btn btn-light-info">
                                                        Sub image change
                                                     </a>
                                                       <a id="creative_add_lfm" data-input="creative_add_thumbnail"
                                                          data-preview="creative_holder"
                                                          class="btn-light-secondary btn">
                                                         Add Sub Image
                                                     </a>
                                                   </span>
                                                        <input id="creative_main_thumbnail" hidden type="text"
                                                               name="creative_main_image"
                                                               value="{{$creative_data->main_image}}">
                                                        <input id="creative_thumbnail" hidden type="text"
                                                               name="creative_image"
                                                               value="{{$creative_data->sub_image}}">
                                                        <input id="creative_add_thumbnail" hidden type="text"
                                                               name="creative_image1">

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="position-relative ">
                                                    <label for="textarea-counter">Short Description</label>
                                                    <fieldset class="form-label-group mb-0">
                                                <textarea class="form-control " id="creative_short_description" rows="4"
                                                          required name="creative_short_description"
                                                          placeholder="Please short description">{{$creative_data->description}}</textarea>
                                                    </fieldset>
                                                </div>
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Button Title</h6>
                                                <input class="form-control " id="home_creative_btn_link"
                                                       name="home_creative_btn_title" type="text"
                                                       value="{{$creative_data->btn}}"
                                                       placeholder="{{__('Button Title')}}">
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Button Link</h6>
                                                <input class="form-control " id="home_creative_btn_link"
                                                       name="home_creative_btn_link" type="text"
                                                       value="{{$creative_data->link}}"
                                                       placeholder="{{__('Link URL')}}">
                                            </div>


                                        </div>

                                        {{-- Creative Section end--}}


                                        {{-- Creative Section start--}}
                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Services Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-3 custom-control custom-switch  mr-2 mb-1 pl-2">
                                                <h6>Services Section On/Off</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_services_section"
                                                       @if (get_static_option('home_services_section')=='on') checked
                                                       @endif id="home_services_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_services_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>
                                            <div class="col-sm-2 ">
                                                <h6>How Many Show</h6>
                                                <input class="form-control " id="home_services_show_number"
                                                       name="home_services_show_number" type="number"
                                                       value="{{$services_data->title}}"
                                                       placeholder="{{__('Show')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_creative_title"
                                                       name="home_services_title" type="text"
                                                       value="{{$services_data->title}}"
                                                       placeholder="{{__('Services Title')}}">
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Subtitle</h6>
                                                <input class="form-control " id="home_services_subtitle"
                                                       name="home_services_subtitle" type="text"
                                                       value="{{$services_data->subtitle}}"
                                                       placeholder="{{__('Sub Title')}}">
                                            </div>

                                            <div class="col-sm-6">
                                                <div class="position-relative ">
                                                    <label for="textarea-counter">Short Description</label>
                                                    <fieldset class="form-label-group mb-0">
                                                <textarea class="form-control " id="services_short_description" rows="4"
                                                          required name="services_short_description"
                                                          placeholder="Please short description">{{$services_data->description}}</textarea>
                                                    </fieldset>
                                                </div>
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Button Title</h6>
                                                <input class="form-control " id="home_services_btn_title"
                                                       name="home_services_btn_title" type="text"
                                                       value="{{$services_data->btn}}"
                                                       placeholder="{{__('Button Title')}}">
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Button Link</h6>
                                                <input class="form-control " id="home_services_btn_link"
                                                       name="home_services_btn_link" type="text"
                                                       value="{{$services_data->link}}"
                                                       placeholder="{{__('Link URL')}}">
                                            </div>
                                        </div>
                                        {{-- Servicess Section end--}}


                                        {{-- News Section start--}}
                                        {{--<div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">News Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-3 custom-control custom-switch  mr-2 mb-1 pl-2">
                                                <h6>Services Section On/Off</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_services_section"
                                                       @if (get_static_option('home_services_section')=='on') checked
                                                       @endif id="home_services_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_services_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>
                                            <div class="col-sm-2 ">
                                                <h6>How Many Show</h6>
                                                <input class="form-control " id="home_services_show_number"
                                                       name="home_services_show_number" type="number"
                                                       value="{{$services_data->title}}"
                                                       placeholder="{{__('Show')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_creative_title"
                                                       name="home_services_title" type="text"
                                                       value="{{$services_data->title}}"
                                                       placeholder="{{__('Services Title')}}">
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Subtitle</h6>
                                                <input class="form-control " id="home_services_subtitle"
                                                       name="home_services_subtitle" type="text"
                                                       value="{{$services_data->subtitle}}"
                                                       placeholder="{{__('Sub Title')}}">
                                            </div>

                                            <div class="col-sm-6">
                                                <div class="position-relative ">
                                                    <label for="textarea-counter">Short Description</label>
                                                    <fieldset class="form-label-group mb-0">
                                                <textarea class="form-control " id="services_short_description" rows="4" required name="services_short_description"
                                                          placeholder="Please short description">{{$services_data->description}}</textarea>
                                                    </fieldset>
                                                </div>
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Button Title</h6>
                                                <input class="form-control " id="home_services_btn_title"
                                                       name="home_services_btn_title" type="text"
                                                       value="{{$services_data->btn}}"
                                                       placeholder="{{__('Button Title')}}">
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Button Link</h6>
                                                <input class="form-control " id="home_services_btn_link"
                                                       name="home_services_btn_link" type="text"
                                                       value="{{$services_data->link}}"
                                                       placeholder="{{__('Link URL')}}">
                                            </div>
                                        </div>--}}
                                        {{-- News Section end--}}


                                        {{-- Testimonial Section start--}}
                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Testimonial Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-3 custom-control custom-switch  mr-2 mb-1 pl-2">
                                                <h6>Testimonial Section On/Off</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_testimonial_section"
                                                       @if (get_static_option('home_testimonial_section')=='on') checked
                                                       @endif id="home_testimonial_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_testimonial_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>
                                            <div class="col-sm-2 ">
                                                <h6>How Many Show</h6>
                                                <input class="form-control " id="home_testimonial_show_number"
                                                       name="home_testimonial_show_number" type="number"
                                                       value="{{$services_data->title}}"
                                                       placeholder="{{__('Show')}}">
                                            </div>
                                            <div class="col-sm-6">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_testimonial_title"
                                                       name="home_testimonial_title" type="text"
                                                       value="{{$testimonial_data->title}}"
                                                       placeholder="{{__('Testimonial Title')}}">
                                            </div>

                                            <div class="col-sm-6 p-2">
                                                <h6>Subtitle</h6>
                                                <input class="form-control " id="home_testimonial_subtitle"
                                                       name="home_testimonial_subtitle" type="text"
                                                       value="{{$testimonial_data->subtitle}}"
                                                       placeholder="{{__('Sub Title')}}">
                                            </div>

                                        </div>
                                        {{-- Testimonial Section end--}}

                                        {{-- Client Section start--}}
                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Client Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div class="col-sm-5 custom-control custom-switch  mr-2 mb-1 pl-2">
                                                <h6>Client Show On/Off</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_client_section"
                                                       @if (get_static_option('home_client_section')=='on') checked
                                                       @endif id="home_client_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_client_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div class="col-sm-6">
                                                <h6>Title</h6>
                                                <input class="form-control " id="home_client_title"
                                                       name="home_client_title" type="text"
                                                       value="{{$client_data->title}}"
                                                       placeholder="{{__('Testimonial Title')}}">
                                            </div>

                                            <div class="col-sm-12">
                                                <h6>Image <small><span>height=(600px) width(960px)</span></small></h6>
                                                <div class="position-relative">
                                                    <div id="client_holder" class="text-center p-1">
                                                        @foreach(explode(',',$client_data->image) as $image)
                                                            @if ($image!='')
                                                                <img src="{{url('/').$image}}" alt="office image" height="120px" width="130px">
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                    <div class="text-center">
                                                        <span class="input-group-btn text-center">
                                                            <a id="client_lfm" data-input="client_thumbnail" data-preview="client_holder" class="btn btn-light-info">Remove & New</a>
                                                            <a id="client_add_lfm" data-input="client_add_thumbnail" data-preview="client_holder" class="btn-light-secondary btn">Add with Previous</a>
                                                        </span>
                                                        <input id="client_thumbnail" hidden type="text" name="client_image" value="{{$header_data->image}}">
                                                        <input id="client_add_thumbnail" hidden type="text" name="client_image1">
                                                    </div>
                                                </div>
                                            </div>
                                        {{-- Client Section end--}}


                                        {{-- Counter Section start--}}
                                        <div class="col-12 pt-2">
                                            <p class="btn btn-light-primary">Counter Section</p>
                                        </div>
                                        <div class="col-12 row">
                                            <div
                                                class="col-sm-6 custom-control custom-switch custom-control-inline mr-2 mb-1 pl-2">
                                                <h6>Counter Section On/Off</h6>
                                                <input type="checkbox" class="custom-control-input"
                                                       name="home_counter_section"
                                                       @if (get_static_option('home_counter_section')=='on') checked
                                                       @endif id="home_counter_section">
                                                <label class="custom-control-label pl-2 pr-2"
                                                       for="home_counter_section">
                                                    <span class="switch-icon-left"><i class="bx bx-show"></i></span>
                                                    <span class="switch-icon-right"><i class="bx bx-hide"></i></span>
                                                </label>
                                            </div>

                                            <div class="col-sm-12">
                                                <label for="list">Counter <small>(Nb:Need 4)</small> </label>
                                                <div class="form repeater-default">
                                                    <div data-repeater-list="counter">
                                                        @if (is_null($counter_data))
                                                            <div data-repeater-item>
                                                                <div class="row justify-content-between">
                                                                    <div class="col-md-5 col-sm-12">
                                                                        <div class="input-group input-group-sm">
                                                                            <div class="input-group-prepend">
                                                                                <span
                                                                                    class="input-group-text">Title</span>
                                                                            </div>
                                                                            <input type="text" class="form-control"
                                                                                   name="title" placeholder="Title">
                                                                        </div>

                                                                    </div>
                                                                    <div class="col-md-5 col-sm-12">
                                                                        <div class="input-group input-group-sm">
                                                                            <div class="input-group-prepend">
                                                                                <span
                                                                                    class="input-group-text ">Number</span>
                                                                            </div>
                                                                            <input type="number" class="form-control"
                                                                                   name="value"
                                                                                   placeholder="Count Number">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2 col-sm-12 form-group d-flex">
                                                                        <button
                                                                            class="btn btn-danger btn-sm text-nowrap"
                                                                            data-repeater-delete type="button">
                                                                            Delete
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        @else
                                                            @foreach ($counter_data as $counter)
                                                                <div data-repeater-item>
                                                                    <div class="row justify-content-between">
                                                                        <div class="col-md-5 col-sm-12">
                                                                            <div class="input-group input-group-sm">
                                                                                <div class="input-group-prepend">
                                                                                    <span
                                                                                        class="input-group-text">Title</span>
                                                                                </div>
                                                                                <input type="text" class="form-control"
                                                                                       name="title"
                                                                                       value="{{$counter->title}}"
                                                                                       placeholder="Title">
                                                                            </div>

                                                                        </div>
                                                                        <div class="col-md-5 col-sm-12">
                                                                            <div class="input-group input-group-sm">
                                                                                <div class="input-group-prepend">
                                                                                    <span class="input-group-text ">Number</span>
                                                                                </div>
                                                                                <input type="number"
                                                                                       class="form-control" name="value"
                                                                                       value="{{$counter->value}}"
                                                                                       placeholder="Count Number">
                                                                            </div>
                                                                        </div>
                                                                        <div
                                                                            class="col-md-2 col-sm-12 form-group d-flex">
                                                                            <button
                                                                                class="btn btn-danger btn-sm text-nowrap"
                                                                                data-repeater-delete type="button">
                                                                                Delete
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach
                                                        @endif
                                                    </div>
                                                    <div class="form-group">
                                                        <div class="col p-0">
                                                            <button class="btn btn-primary btn-sm" data-repeater-create
                                                                    type="button">
                                                                Add
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- Counter Section end--}}
                                    </div>

                                    <div class="col-12 d-flex justify-content-center mt-1">
                                        <button type="submit" class="btn btn-primary mr-1 mb-1 mt-1">Save</button>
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


<!-- BEGIN: Page JS-->
@section('page-scripts')
    <script src="{{asset('backend/js/scripts/navs/navs.js')}}"></script>
    <script src="{{asset('backend/vendors/js/forms/repeater/jquery.repeater.min.js')}}"></script>
    <script src="{{asset('vendor/laravel-filemanager/js/stand-alone-button.js')}}"></script>

    <script>
        $('.lfm').filemanager('image');
        $('#appointment_lfm').filemanager('image');
        $('#faq_lfm').filemanager('image');
        $('#call_lfm').filemanager('image');
        var options = {
            filebrowserImageBrowseUrl: '/filemanager?type=Images',
            filebrowserImageUploadUrl: '/filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/filemanager?type=Files',
            filebrowserUploadUrl: '/filemanager/upload?type=Files&_token='
        };

        $('.repeater-default').repeater({
            show: function () {
                $(this).slideDown();
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

        $('#header_lfm').filemanager('image');
        $('#header_add_lfm').filemanager('image');
        $('#client_lfm').filemanager('image');
        $('#client_add_lfm').filemanager('image');
        $('#creative_main_lfm').filemanager('image');
        $('#creative_lfm').filemanager('image');
        $('#creative_add_lfm').filemanager('image');
    </script>
@endsection
<!-- END: Page JS-->
