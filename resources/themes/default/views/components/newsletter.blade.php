@if (\Xentixar\FilamentContent\Facades\FilamentContent::modules()->enabled('newsletter'))
    <section id="newsletter" class="newsletter">
        <div class="container container--wide newsletter__inner">
            <div class="newsletter__content">
                <h2 class="newsletter__title">Sign up to our Newsletter</h2>
                <p class="newsletter__text">Get the latest articles and updates delivered straight to your inbox.</p>

                @if (session('newsletter_status') === 'subscribed')
                    <p class="newsletter__note">Thanks for subscribing!</p>
                @elseif (session('newsletter_status') === 'already_subscribed')
                    <p class="newsletter__note">You are already subscribed.</p>
                @elseif (session('newsletter_status') === 'unsubscribed')
                    <p class="newsletter__note">You have been unsubscribed.</p>
                @else
                    <form method="post" action="{{ route('filament-content.newsletter.subscribe') }}" class="newsletter__form">
                        @csrf
                        <label class="sr-only" for="newsletter-email">Email address</label>
                        <input
                            id="newsletter-email"
                            class="newsletter__input @error('email') is-invalid @enderror"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email"
                            required
                        >
                        <button type="submit" class="btn btn--dark">Subscribe</button>
                    </form>

                    @error('email')
                        <p class="newsletter__error">{{ $message }}</p>
                    @enderror
                @endif
            </div>
        </div>
    </section>
@endif
