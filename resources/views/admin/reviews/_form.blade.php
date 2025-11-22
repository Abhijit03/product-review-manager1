<form id="review-form" method="POST" action="{{ route('reviews.store') }}">
    @csrf
    <input type="hidden" name="product_id" value="{{ $product->id }}">

    <div class="form-row">
        <label>Name
            <input name="author_name" required />
        </label>

        <label>Email
            <input name="author_email" type="email" required />
        </label>
    </div>

    <div class="form-row align-center">
        <label class="label-inline">Rating
            <div class="star-picker" data-input-name="rating"></div>
            <input type="hidden" name="rating" value="5">
        </label>
        <label class="flex-1">Title
            <input name="title" placeholder="Short title (optional)" />
        </label>
    </div>

    <label>Review
        <textarea name="body" rows="5" required></textarea>
    </label>

    <div class="form-actions">
        <button class="btn" type="submit">Submit review</button>
        <div id="review-feedback" class="muted small"></div>
    </div>
</form>
