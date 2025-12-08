<div class="pt-3">
    <div class="col-md-12">
        <div class="row mb-3 align-items-center">
            <div class="col-6">
                <label for="publications-container" class="form-label mb-0">Add Publications</label>
            </div>
            <div class="col-6 text-end">
                <button type="button" class="btn btn-primary btn-md" id="add-publications">
                    <i class="fas fa-plus"></i> Add More Publications
                </button>
            </div>
        </div>

        <div id="publications-container">
            <div class="publications-item card border p-3 mb-3">
                <div class="row">
                    <div class="col-6">
                        <h5 class="card-title">Publications 1</h5>
                    </div>
                    <div class="col-6 d-flex justify-content-end mb-2">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-publications d-none">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="text"
                        class="form-control"
                        name="publications[0][title]"
                        required
                        placeholder="Enter title of publications">
                </div>
                <div class="row mb-3 justify-content-between">
                    <div class="col-6">
                        <input type="text"
                            class="form-control"
                            name="publications[0][year]"
                            required
                            placeholder="Enter year (e.g., 2023)"
                            pattern="[0-9]*"
                            inputmode="numeric"
                            maxlength="4">
                    </div>
                    <div class="col-6">
                        <input type="number"
                            class="form-control"
                            name="publications[0][citations]"
                            required
                            placeholder="Enter citations">
                    </div>
                </div>
                <div class="mb-3">
                    <input type="text"
                        class="form-control"
                        name="publications[0][url]"
                        required
                        placeholder="Enter url">
                </div>
            </div>
        </div>
    </div>
</div>