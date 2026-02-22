<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <a href="{{ route('home') }}" class="navbar-brand d-block mb-3">{{ $settings['site_name'] ?? 'INFLUENCER' }}<span>.</span></a>
                <p style="font-size: 0.88rem;">{{ $settings['footer_description'] ?? 'The world\'s largest independent creator marketing specialist.' }}</p>
                <div class="d-flex gap-3 mt-3">
                    @if(!empty($settings['social_instagram_url']) && $settings['social_instagram_url'] !== '#')
                    <a href="{{ $settings['social_instagram_url'] }}" target="_blank" class="footer-social"><i class="bi bi-instagram"></i></a>
                    @endif
                    @if(!empty($settings['social_youtube_url']) && $settings['social_youtube_url'] !== '#')
                    <a href="{{ $settings['social_youtube_url'] }}" target="_blank" class="footer-social"><i class="bi bi-youtube"></i></a>
                    @endif
                    @if(!empty($settings['social_twitter_url']) && $settings['social_twitter_url'] !== '#')
                    <a href="{{ $settings['social_twitter_url'] }}" target="_blank" class="footer-social"><i class="bi bi-twitter-x"></i></a>
                    @endif
                    @if(!empty($settings['social_tiktok_url']) && $settings['social_tiktok_url'] !== '#')
                    <a href="{{ $settings['social_tiktok_url'] }}" target="_blank" class="footer-social"><i class="bi bi-tiktok"></i></a>
                    @endif
                    @if(!empty($settings['social_linkedin_url']) && $settings['social_linkedin_url'] !== '#')
                    <a href="{{ $settings['social_linkedin_url'] }}" target="_blank" class="footer-social"><i class="bi bi-linkedin"></i></a>
                    @endif
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading">Company</h6>
                <a href="{{ route('home') }}" class="footer-link">Home</a>
                <a href="{{ route('about') }}" class="footer-link">About</a>
                <a href="{{ route('careers') }}" class="footer-link">Careers</a>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading">Work</h6>
                <a href="{{ route('services') }}" class="footer-link">Services</a>
                <a href="{{ route('technology') }}" class="footer-link">Technology</a>
                <a href="{{ route('work') }}" class="footer-link">Case Studies</a>
                <a href="{{ route('resources') }}" class="footer-link">Resources</a>
            </div>
            <div class="col-lg-2 col-md-6">
                <h6 class="footer-heading">Legal</h6>
                <a href="#" class="footer-link">Platform Terms</a>
                <a href="#" class="footer-link">Creator Terms</a>
                <a href="#" class="footer-link">Privacy Policy</a>
                <a href="#" class="footer-link">Modern Slavery Act</a>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading">General</h6>
                <a href="{{ route('contact') }}" class="footer-link">Contact</a>
                @guest
                    <a href="{{ route('login') }}" class="footer-link">Sign In</a>
                @endguest
                <a href="{{ route('videos') }}" class="footer-link">Videos</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} {{ $settings['copyright_text'] ?? 'Influencer. All rights reserved.' }}</p>
        </div>
    </div>
</footer>
