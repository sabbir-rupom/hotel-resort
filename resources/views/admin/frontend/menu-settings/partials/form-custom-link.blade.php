<form id="form--newMenu" class="form-control p-3">
    <div class="row mb-4">
        <label class="col-sm-4 col-form-label">Route Path / URL</label>
        <div class="col-sm-8">
            <input type="text" class="form-control" name="menu_url" />
        </div>
    </div>
    <div class="row mb-4">
        <label class="col-sm-4 col-form-label">Link Text</label>
        <div class="col-sm-8">
            <input type="text" class="form-control" name="menu_text">
        </div>
    </div>
    <div class="row mb-4">
        <label class="col-sm-4 col-form-label">Target</label>
        <div class="col-sm-8">
            <select class="form-select" name="menu_target">
                <option value="self" selected>Self</option>
                <option value="blank">Blank</option>
                <option value="top">Top</option>
            </select>
        </div>
    </div>
    <div class="d-flex justify-content-end">
        <button type="button" class="btn btn-outline-primary waves-effect waves-light">
            Add Menu
        </button>
    </div>
</form>
