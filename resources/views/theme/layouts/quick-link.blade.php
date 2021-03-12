<div class="quickLinks-wrap js-quickLinks-wrap-d d-none d-lg-flex">
    <div class="quickLinks js-quickLinks">
        <div class="container">
            <div class="row no-gutters">
                <div class="col">
                    <a href="#" class="link">
                        <i class="icon-emergency-call"></i><span>Emergency Case</span></a>
                    <div class="link-drop">
                        <h5 class="link-drop-title">
                            <i class="icon-emergency-call"></i>
                            Emergency Case
                        </h5>
                        <p>Emergency case or serial a doctor may be needed. </p>
                        <ul class="icn-list">
                            <li>
                                <i class="icon-smartphone"></i>
                                <span class="phone">{{get_static_option('contact_mobile_1')}}<br>{{get_static_option('contact_mobile_2')}}</span>
                            </li>
                            <li>
                                <i class="icon-telephone"></i>
                                <span class="phone">{{get_static_option('contact_phone')}}</span>
                            </li>

                            <li><i class="icon-black-envelope"></i><a href="mailto:{{get_static_option('contact_email')}}">{{get_static_option('contact_email')}}</a></li>

                        </ul>
                        <p class="text-right mt-2">
                            <a href="{{route('contact')}}" class="btn btn-sm btn-hover-fill">Our Contacts</a>
                        </p>
                    </div>
                </div>
                <div class="col">
                    <a href="#" class="link">
                        <i class="icon-clock"></i><span>Working Time</span>
                    </a>
                    <div class="link-drop">
                        <h5 class="link-drop-title">
                            <i class="icon-clock"></i>
                            Working Time
                        </h5>
                        <table class="row-table">
                            <tr>
                                <td><i>Sat-Fri (Everyday)</i></td>
                                <td>08:00 AM - 10:00 PM</td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="col">
                    <a href="#" class="link">
                        <i class="icon-pencil-writing"></i><span>Request Form</span>
                    </a>
                    <div class="link-drop">
                        <h5 class="link-drop-title"><i class="icon-pencil-writing"></i>Request Form</h5>
                        <form id="requestForm" method="post" novalidate>
                            <div class="successform">
                                <p>Your message was sent successfully!</p>
                            </div>
                            <div class="errorform">
                                <p>Something went wrong, try refreshing and submitting the form again.</p>
                            </div>
                            <div class="input-group">
								<span>
									<i class="icon-user"></i>
								</span>
                                <input name="requestname" type="text" class="form-control"
                                       placeholder="Your Name"/>
                            </div>
                            <div class="row row-sm-space mt-1">
                                <div class="col">
                                    <div class="input-group">
										 <span> <i class="icon-email2"></i> </span>
                                        <input name="requestemail" type="text" class="form-control"
                                               placeholder="Your Email"/>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="input-group">
													<span>
													<i class="icon-smartphone"></i>
												</span>
                                        <input name="requestphone" type="text" class="form-control"
                                               placeholder="Your Phone"/>
                                    </div>
                                </div>
                            </div>
                            <div class="selectWrapper input-group mt-1">
											<span>
											<i class="icon-tooth"></i>
										</span>
                                <select name="requestservice" class="form-control">
                                    <option selected="selected" disabled="disabled">Select Service</option>
                                    @foreach($all_department as $depart)
                                    <option value="{{$depart->slug}}">{{$depart->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="row row-sm-space mt-1">
                                <div class="col-sm-6">
                                    <div class="input-group flex-nowrap">
													<span>
														<i class="icon-calendar2"></i>
													</span>
                                        <div class="datepicker-wrap">
                                            <input name="requestdate" type="text"
                                                   class="form-control datetimepicker" placeholder="Date"
                                                   readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6 mt-1 mt-sm-0">
                                    <div class="input-group flex-nowrap">
													<span>
															<i class="icon-clock"></i>
													</span>
                                        <div class="datepicker-wrap">
                                            <input name="requesttime" type="text"
                                                   class="form-control timepicker" placeholder="Time"
                                                   readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="text-right mt-2">
                                <button type="submit" class="btn btn-sm btn-hover-fill">Request</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col">
                    <a href="#" class="link">
                        <i class="icon-calendar"></i><span>Doctors Timetable</span>
                    </a>
                    <div class="link-drop">
                        <h5 class="link-drop-title"><i class="icon-calendar"></i>Doctors Timetable</h5>
                        <p>This simply works as a guide and helps you to connect with dentists of your
                            choice. Please confirm the doctor’s availability before leaving your
                            premises.</p>
                        <p class="text-right"><a href="{{route('schedule')}}"
                                                 class="btn btn-sm btn-hover-fill">Details</a>
                        </p>
                    </div>
                </div>
                <div class="col">
                    <a href="#" class="link">
                        <i class="icon-price-tag"></i><span>Calculator</span>
                    </a>
                    <div class="link-drop">
                        <h5 class="link-drop-title"><i class="icon-price-tag"></i>Quick Pricing</h5>
                        <table class="row-table">
                            @foreach ($all_feature_price as $item)
                                <tr>
                                    <td>{{$item->title}}</td>
                                    <td>৳{{$item->price}}</td>
                                </tr>
                            @endforeach
                        </table>
                        <p class="text-right mt-15">
                            <a href="{{route('prices')}}" class="btn btn-sm btn-hover-fill">Calculator</a><a
                                href="{{route('prices')}}" class="btn btn-sm btn-hover-fill">Details</a></p>
                    </div>
                </div>
                <div class="col">
                    <a href="#" class="link">
                        <i class="icon-placeholder"></i><span>Location</span></a>
                    <div class="link-drop p-0">
                        <div {{--id="googleMapDrop"--}} class="google-map">
                            {!! get_static_option('google_map_location') !!}
                        </div>
                    </div>
                </div>
                <div class="col col-close"><a href="#" class="js-quickLinks-close"><i class="icon-top"
                                                                                      data-toggle="tooltip"
                                                                                      data-placement="top"
                                                                                      title="Close panel"></i></a>
                </div>
            </div>
        </div>
        <div class="quickLinks-open js-quickLinks-open"><span data-toggle="tooltip" data-placement="left"
                                                              title="Open panel">+</span></div>
    </div>
</div>
