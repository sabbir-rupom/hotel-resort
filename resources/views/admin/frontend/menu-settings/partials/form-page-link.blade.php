@if (count($pages) > 0)
    <form id="form--menuSelectbox">

        <div class="border p-3 page-list">
            @foreach ($pages as $i => $item)
                <div class="form-check form-check-primary {{ isset($pages[$i + 1]) ? 'mb-3' : '' }}">
                    <input class="form-check-input" type="checkbox" data-link="{{ url($item->slug) }}"
                        data-page_id="{{ $item['id'] }}" data-page_title="{{ $item->name }}">
                    <label class="form-check-label">{{ $item->name }}</label>
                </div>
            @endforeach
        </div>
        <div class="mt-3 d-flex justify-content-between">
            <div class="form-check form-check-primary">
                <input class="form-check-input" type="checkbox" id="select--allPage">
                <label class="form-check-label">Select All</label>
            </div>
            <button type="button" class="btn btn-outline-primary waves-effect waves-light">
                Add Menu
            </button>
        </div>
    </form>
@else
    <p>No pages found</p>
@endif
