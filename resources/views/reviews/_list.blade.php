@if($reviews->isEmpty())
    <p class="muted">No reviews yet. Be the first to review.</p>
@else
    <div class="reviews-list">
        @foreach($reviews as $r)
            <article class="review-card">
                <div class="review-head">
                    <strong>{{ $r->author_name }}</strong>
                    <span class="muted">— {{ $r->rating }} ★ • {{ $r->created_at->diffForHumans() }}</span>
                </div>
                @if($r->title)<h4 class="review-title">{{ $r->title }}</h4>@endif
                <p class="review-body">{{ $r->body }}</p>
            </article>
        @endforeach
    </div>
@endif
