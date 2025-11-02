<div class="footerarea__inner footerarea__about__us">
    <div class="footerarea__heading">
        <h3>About us</h3>
    </div>
    <div class="footerarea__content">
        <p>{{ $basicInfo?->about_text ?? 'No information available.' }}</p>
    </div>
    <div class="foter__bottom__text">
        <div class="footer__bottom__icon">
            <i class="icofont-clock-time"></i>
        </div>
        @if($basicInfo?->opening_hours_text)
        <div class="footer__bottom__content">
            <h6>Opening Hours</h6>
            <span>{{ $basicInfo?->opening_hours_text }}</span>
        </div>
        @endif
    </div>
</div>

<div class="copyright__logo">
    <a href="https://danpite.tech/">
        <img loading="lazy" src="{{ asset($basicInfo?->light_logo ?? 'frontend/img/logo/logo_1.png') }}" width="187px"
            height="48px" alt="logo">
    </a>
</div>

<p style="font-size: 14px">
    All Rights Reserved by <a href="{{ route('home') }}">{{ $basicInfo?->site_name ?? 'Your Site Name' }}</a>,
    Designed and Developed by <a href="https://danpite.tech/">Danpite Tech</a>
</p>

<ul>
    <li><a href="{{ $basicInfo?->fb_link ?? '#' }}"><i class="icofont-facebook"></i></a></li>
    <li><a href="{{ $basicInfo?->twitter_link ?? '#' }}"><i class="icofont-twitter"></i></a></li>
    <li><a href="{{ $basicInfo?->vimeo_link ?? '#' }}"><i class="icofont-vimeo"></i></a></li>
    <li><a href="{{ $basicInfo?->linkedin_link ?? '#' }}"><i class="icofont-linkedin"></i></a></li>
    <li><a href="{{ $basicInfo?->skype_link ?? '#' }}"><i class="icofont-skype"></i></a></li>
</ul>