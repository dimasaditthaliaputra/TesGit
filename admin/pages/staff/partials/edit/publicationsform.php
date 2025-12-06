<?php
$publications = $staffData['publications'] ?? [];

function renderPublicationItem($publication, $index, $isFirst = false) {
    $title = htmlspecialchars($publication['title'] ?? '');
    $year = htmlspecialchars($publication['year'] ?? '');
    $citations = htmlspecialchars($publication['citations'] ?? '');
    $url = htmlspecialchars($publication['url'] ?? '');

    // Tombol delete disembunyikan jika hanya ada 1 item
    $dNone = $isFirst && count($GLOBALS['publications']) === 1 ? 'd-none' : '';

    return '
        <div class="publications-item card border p-3 mb-3">
            <div class="row">
                <div class="col-6">
                    <h5 class="card-title">Publications ' . ($index + 1) . '</h5>
                </div>
                <div class="col-6 d-flex justify-content-end mb-2">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-publications ' . $dNone . '" aria-label="Hapus Publikasi ' . ($index + 1) . '">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
            <div class="mb-3">
                <input type="text"
                    class="form-control"
                    name="publications[' . $index . '][title]"
                    value="' . $title . '"
                    required
                    placeholder="Enter title of publications">
            </div>
            <div class="row mb-3 justify-content-between">
                <div class="col-6">
                    <input type="text"
                        class="form-control"
                        name="publications[' . $index . '][year]"
                        value="' . $year . '"
                        required
                        placeholder="Enter year (e.g., 2023)"
                        pattern="[0-9]*"
                        inputmode="numeric"
                        maxlength="4">
                </div>
                <div class="col-6">
                    <input type="number"
                        class="form-control"
                        name="publications[' . $index . '][citations]"
                        value="' . $citations . '"
                        required
                        placeholder="Enter citations">
                </div>
            </div>
            <div class="mb-3">
                <input type="text"
                    class="form-control"
                    name="publications[' . $index . '][url]"
                    value="' . $url . '"
                    required
                    placeholder="Enter url">
            </div>
        </div>
    ';
}

?>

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
            <?php
            if (empty($publications)) {
                // Render template kosong jika tidak ada data
                echo renderPublicationItem(['title' => '', 'year' => '', 'citations' => '', 'url' => ''], 0, true);
            } else {
                // Loop untuk semua data publikasi
                foreach ($publications as $index => $publication) {
                    echo renderPublicationItem($publication, $index, $index === 0);
                }
            }
            ?>
        </div>
    </div>
</div>