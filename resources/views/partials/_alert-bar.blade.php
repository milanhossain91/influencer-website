@if(($settings['alert_bar_active'] ?? '0') === '1')
<div class="top-alert-bar">
    {{ $settings['alert_bar_text'] ?? 'Our team will only ever reach out from our official @influencer.com email or @influencer Instagram handle.' }}
</div>
@endif
