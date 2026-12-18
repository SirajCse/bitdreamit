<div class="bd-faq" id="{{ $id }}">
    @foreach ($faqs as $faq)
        <div class="bd-faq-item">
            <button class="bd-faq-q" type="button" aria-expanded="false">{{ $faq->question }}<span>+</span></button>
            <div class="bd-faq-a"><p>{{ $faq->answer }}</p></div>
        </div>
    @endforeach
</div>
