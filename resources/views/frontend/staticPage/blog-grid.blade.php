@extends('frontend.layouts.layoutMaster')
{{-- page title --}}
@section('title','Blog-grid')

{{-- vendor styles --}}
@section('vendor-styles')

@endsection

{{-- page styles --}}
@section('page-styles')

@endsection

<div class="page-content">

         <!--quick links-->
            @include('frontend.header.quick-link')
        <!--//quick links-->
		<!--section-->
		<div class="section mt-0">
			<div class="breadcrumbs-wrap">
				<div class="container">
					<div class="breadcrumbs">
						<a href="{{route('home')}}">Home</a>
						<span>Blog Posts</span>
					</div>
				</div>
			</div>
		</div>
		<!--//section-->
		<!--section-->
		<div class="section page-content-first">
			<div class="container">
				<div class="text-center mb-2  mb-md-3 mb-lg-4">
					<h1>Blog Post Isotop</h1>
					<div class="h-decor"></div>
				</div>
			</div>
			<div class="container">
				<div class="blog-isotope">
					<div class="blog-post">
						<div class="post-image">
							<a href="{{route('blog.post.page')}}"><img src="{{asset('frontend/images/blog/blog-post-img-1.jpg')}}" alt=""></a>
						</div>
						<div class="blog-post-info">
							<div class="post-date">17<span>JAN</span></div>
							<div>
								<h2 class="post-title"><a href="{{route('blog.post.page')}}">How to Choose the Best Toothbrush</a></h2>
								<div class="post-meta">
									<div class="post-meta-author">by <a href="#"><i>admin</i></a></div>
									<div class="post-meta-social">
										<a href="#"><i class="icon-facebook-logo"></i></a>
										<a href="#"><i class="icon-twitter-logo"></i></a>
										<a href="#"><i class="icon-google-logo"></i></a>
										<a href="#"><i class="icon-instagram"></i></a>
									</div>
								</div>
							</div>
						</div>
						<div class="post-teaser">Oral hygiene is essential for your overall wellbeing, not just your oral health. In fact, gum disease is a major risk factor for developing certain dangerous health conditions, such as diabetes and heart disease […]</div>
						<div class="mt-2"><a href="{{route('blog.post.page')}}" class="btn btn-sm btn-hover-fill"><i class="icon-right-arrow"></i><span>Read more</span><i class="icon-right-arrow"></i></a></div>
					</div>
					<div class="blog-post bg-grey">
						<div class="post-image">
							<div class="post-video">
								<iframe src="https://player.vimeo.com/video/1710363?title=0&byline=0&portrait=0" allowfullscreen></iframe>
							</div>
						</div>
						<div class="blog-post-info">
							<div class="post-date">17<span>JAN</span></div>
							<div>
								<h2 class="post-title"><a href="{{route('blog.post.page')}}">FREE Dental Screening & X-Rays</a></h2>
								<div class="post-meta">
									<div class="post-meta-author">by <a href="#"><i>admin</i></a></div>
									<div class="post-meta-social">
										<a href="#"><i class="icon-facebook-logo"></i></a>
										<a href="#"><i class="icon-twitter-logo"></i></a>
										<a href="#"><i class="icon-google-logo"></i></a>
										<a href="#"><i class="icon-instagram"></i></a>
									</div>
								</div>
							</div>
						</div>
						<div class="post-teaser">It’s okay to not brush my teeth tonight. A thought that has crossed almost everyone’s minds at least once or twice. Well, it’s time to stop […]</div>
						<div class="mt-2"><a href="{{route('blog.post.page')}}" class="btn btn-sm btn-hover-fill"><i class="icon-right-arrow"></i><span>Read more</span><i class="icon-right-arrow"></i></a></div>
					</div>
					<div class="blog-post">
						<div class="post-image">
							<div class="slider-gallery post-carousel js-post-carousel">
								<a href="#"><img src="{{asset('frontend/images/blog/blog-post-img-2.jpg')}}" alt=""></a>
								<a href="#"><img src="{{asset('frontend/images/blog/blog-post-img-2-1.jpg')}}" alt=""></a>
								<a href="#"><img src="{{asset('frontend/images/blog/blog-post-img-2-2.jpg')}}" alt=""></a>
							</div>
						</div>
						<div class="blog-post-info">
							<div class="post-date">17<span>JAN</span></div>
							<div>
								<h2 class="post-title"><a href="{{route('blog.post.page')}}">How to Choose the Best Toothbrush</a></h2>
								<div class="post-meta">
									<div class="post-meta-author">by <a href="#"><i>admin</i></a></div>
									<div class="post-meta-social">
										<a href="#"><i class="icon-facebook-logo"></i></a>
										<a href="#"><i class="icon-twitter-logo"></i></a>
										<a href="#"><i class="icon-google-logo"></i></a>
										<a href="#"><i class="icon-instagram"></i></a>
									</div>
								</div>
							</div>
						</div>
						<div class="post-teaser">Oral hygiene is essential for your overall wellbeing, not just your oral health. In fact, gum disease is a major risk factor for developing certain dangerous health conditions, such as diabetes and heart disease […]</div>
						<div class="mt-2"><a href="{{route('blog.post.page')}}" class="btn btn-sm btn-hover-fill"><i class="icon-right-arrow"></i><span>Read more</span><i class="icon-right-arrow"></i></a></div>
					</div>
					<div class="blog-post bg-grey">
						<div class="blog-post-info">
							<div class="post-date">17<span>JAN</span></div>
							<div>
								<h2 class="post-title"><a href="{{route('blog.post.page')}}">Are you brushing your teeth correctly?</a></h2>
								<div class="post-meta">
									<div class="post-meta-author">by <a href="#"><i>admin</i></a></div>
									<div class="post-meta-social">
										<a href="#"><i class="icon-facebook-logo"></i></a>
										<a href="#"><i class="icon-twitter-logo"></i></a>
										<a href="#"><i class="icon-google-logo"></i></a>
										<a href="#"><i class="icon-instagram"></i></a>
									</div>
								</div>
							</div>
						</div>
						<div class="post-teaser">
							<p>Becoming a dentist can result in an abundance of professional possibilities. Besides private practice options, dental school graduates can teach future dentists, travel with international.</p>
							<div class="quote">
								<p>There are over 65 dental schools in the United States accredited by the ADA’s Commission on Dental Accreditation. Each program is meticulously assessed to ensure compliance with quality and content standards. Typically, DMD and DDS programs take four years to complete. Additional years are necessary for dental specialties such as Pediatric Dentistry and Oral and Maxillofacial Surgery.</p>
							</div>
						</div>
						<div class="mt-2"><a href="{{route('blog.post.page')}}" class="btn btn-sm btn-hover-fill"><i class="icon-right-arrow"></i><span>Read more</span><i class="icon-right-arrow"></i></a></div>
					</div>
					<div class="blog-post">
						<div class="post-image">
							<a href="{{route('blog.post.page')}}"><img src="{{asset('frontend/images/blog/blog-post-img-3.jpg')}}" alt=""></a>
							<div class="post-link-wrapper">
								<div class="vert-wrap">
									<div class="vert"> <a href="#" class="post-link"><i class="icon-link-symbol"></i>www.dentalcliniclink.com</a> </div>
								</div>
							</div>
						</div>
						<div class="blog-post-info">
							<div class="post-date">17<span>JAN</span></div>
							<div>
								<div>
									<h2 class="post-title"><a href="{{route('blog.post.page')}}">The Benefits of Using a Tongue Scraper</a></h2>
									<div class="post-meta">
										<div class="post-meta-author">by <a href="#"><i>admin</i></a></div>
										<div class="post-meta-social">
											<a href="#"><i class="icon-facebook-logo"></i></a>
											<a href="#"><i class="icon-twitter-logo"></i></a>
											<a href="#"><i class="icon-google-logo"></i></a>
											<a href="#"><i class="icon-instagram"></i></a>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="post-teaser">You probably think that as long as you brush and floss every day your oral health should be fine. While brushing and flossing is critical for […]</div>
						<div class="mt-2"><a href="{{route('blog.post.page')}}" class="btn btn-sm btn-hover-fill"><i class="icon-right-arrow"></i><span>Read more</span><i class="icon-right-arrow"></i></a></div>
					</div>
					<div class="blog-post bg-grey">
						<div class="post-image">
							<div class="post-music">
								<iframe src="https://w.soundcloud.com/player/?url=https%3A//api.soundcloud.com/tracks/9913211&amp;color=ff5500&amp;auto_play=false&amp;hide_related=false&amp;show_comments=true&amp;show_user=true&amp;show_reposts=false"></iframe>
							</div>
						</div>
						<div class="blog-post-info">
							<div class="post-date">17<span>JAN</span></div>
							<div>
								<h2 class="post-title"><a href="{{route('blog.post.page')}}">How to Choose the Best Toothbrush</a></h2>
								<div class="post-meta">
									<div class="post-meta-author">by <a href="#"><i>admin</i></a></div>
									<div class="post-meta-social">
										<a href="#"><i class="icon-facebook-logo"></i></a>
										<a href="#"><i class="icon-twitter-logo"></i></a>
										<a href="#"><i class="icon-google-logo"></i></a>
										<a href="#"><i class="icon-instagram"></i></a>
									</div>
								</div>
							</div>
						</div>
						<div class="post-teaser">Oral hygiene is essential for your overall wellbeing, not just your oral health. In fact, gum disease is a major risk factor for developing certain dangerous health conditions, such as diabetes and heart disease […]</div>
						<div class="mt-2"><a href="{{route('blog.post.page')}}" class="btn btn-sm btn-hover-fill"><i class="icon-right-arrow"></i><span>Read more</span><i class="icon-right-arrow"></i></a></div>
					</div>
				</div>
				<div class="clearfix"></div>
				<ul class="pagination justify-content-center">
					<li class="page-item active"><a class="page-link" href="#">1</a></li>
					<li class="page-item"><a class="page-link" href="#">2</a></li>
					<li class="page-item"><a class="page-link" href="#">3</a></li>
					<li class="page-item"><span class="page-link">...</span></li>
					<li class="page-item"><a class="page-link" href="#">15</a></li>
				</ul>
			</div>
		</div>
	</div>


<!-- BEGIN: Page Vendor JS-->
@section('vendor-scripts')

@endsection
<!-- END: Page Vendor JS-->

<!-- BEGIN: Page JS-->
@section('page-scripts')

@endsection
<!-- END: Page JS-->


