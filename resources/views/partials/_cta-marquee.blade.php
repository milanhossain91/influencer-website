<section class="cta-marquee-section">
    <a href="{{ route('contact') }}" style="display: block;">
        <div class="cta-marquee">
            @for($i = 0; $i < 8; $i++)
            <span class="cta-marquee-text">{{ $settings['cta_marquee_text'] ?? "Let's work together" }} <span class="dot"></span></span>
            @endfor
        </div>
    </a>
</section>
