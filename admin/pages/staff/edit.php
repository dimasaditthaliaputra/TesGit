<?php

/**
 * FILE: admin/pages/staff/edit.php
 * FUNGSI: Halaman form untuk mengedit staff
 */

require_once __DIR__ . '/../../../includes/config.php';
require_once __DIR__ . '/../../../controllers/StaffController.php';

$page_title = 'Edit Staff';
$controller = new StaffController();
$staff_id = $_GET['id'] ?? null;

if (!$staff_id) {
    setFlashMessage('error', 'ID Staff tidak ditemukan.');
    header('Location: ' . ADMIN_URL . 'pages/staff/index.php');
}

$staffData = $controller->getById($staff_id);

if (!$staffData) {
    setFlashMessage('error', 'Data Staff tidak ditemukan.');
    header('Location: ' . ADMIN_URL . 'pages/staff/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->update($staff_id);
}


include __DIR__ . '/../../../includes/admin_header.php';
?>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Add Staff</h3>
                <p class="text-subtitle text-muted">Add new staff data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/dashboard/dashboard.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?php echo ADMIN_URL; ?>pages/staff/index.php">Staff</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card border">
            <div class="card-header">
                <h5 class="card-title">Form Add Staff</h5>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="biodata-tab" data-bs-toggle="tab" data-bs-target="#biodata" type="button" role="tab" aria-controls="biodata" aria-selected="true">Biodata</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pillars-tab" data-bs-toggle="tab" data-bs-target="#pillars" type="button" role="tab" aria-controls="pillars" aria-selected="false">Pillars</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="false">Details</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="publications-tab" data-bs-toggle="tab" data-bs-target="#publications" type="button" role="tab" aria-controls="publications" aria-selected="false">Publications</button>
                    </li>
                </ul>
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="biodata" role="tabpanel" aria-labelledby="biodata-tab">
                            <?php include __DIR__ . '/partials/edit/biodataform.php' ?>
                        </div>
                        <div class="tab-pane fade" id="pillars" role="tabpanel" aria-labelledby="pillars-tab">
                            <?php include __DIR__ . '/partials/edit/pilarform.php' ?>
                        </div>
                        <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="details-tab">
                            <?php include __DIR__ . '/partials/edit/detailsform.php' ?>
                        </div>
                        <div class="tab-pane fade" id="publications" role="tabpanel" aria-labelledby="publications-tab">
                            <?php include __DIR__ . '/partials/edit/publicationsform.php' ?>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="<?php echo ADMIN_URL; ?>pages/staff/index.php" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Submit Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php
ob_start();
?>

<script>
    $(document).ready(function() {
        const element = document.getElementById('id_pillars');

        if (element) {
            new Choices(element, {
                delimiter: ',',
                editItems: true,
                maxItemCount: -1,
                removeItemButton: true,
                allowHTML: true,
            });
            console.log("Choices.js Multiple Select for #id_pillars initialized.");
        }

        $('.social-checkbox').on('change', function() {
            const $checkbox = $(this);
            const socialId = $checkbox.data('social-id');
            const socialName = $checkbox.data('social-name');
            const inputContainerId = $checkbox.data('input-container-id');
            const $container = $('#' + inputContainerId);

            if ($checkbox.is(':checked')) {
                $container.empty();

                const inputHtml = `
                    <label for="social_url_${socialId}" class="form-label visually-hidden">${socialName} URL</label>
                    <input type="url" 
                           class="form-control" 
                           id="social_url_${socialId}" 
                           name="social_url[${socialId}]" 
                           placeholder="Masukkan URL ${socialName}">
                `;

                $container.html(inputHtml).removeClass('d-none').hide().slideDown(200);
            } else {
                $container.slideUp(200, function() {
                    $(this).empty().addClass('d-none');
                });
            }
        });

        let certificationIndex = 1;

        function updateCertificationIndices() {
            $('#certifications-container .certification-item').each(function(index) {
                const $item = $(this);

                $item.find('.card-title').text('Certification ' + (index + 1));

                $item.find('input').each(function() {
                    const $input = $(this);
                    const newName = $input.attr('name').replace(/\[\d+\]/, '[' + index + ']');
                    $input.attr('name', newName);
                });

                if (index > 0 || $('#certifications-container .certification-item').length > 1) {
                    $item.find('.remove-certification').removeClass('d-none');
                } else {
                    $item.find('.remove-certification').addClass('d-none');
                }
            });
            certificationIndex = $('#certifications-container .certification-item').length;
        }

        $('#add-certification').on('click', function() {
            const $originalItem = $('#certifications-container .certification-item:first');
            const $newItem = $originalItem.clone();

            $newItem.find('input').each(function() {
                const $input = $(this);
                const newName = $input.attr('name').replace(/\[\d+\]/, '[' + certificationIndex + ']');
                $input.attr('name', newName).val('');
            });

            $newItem.find('.card-title').text('Certification ' + (certificationIndex + 1));
            $newItem.find('.remove-certification').removeClass('d-none').attr('aria-label', 'Hapus Certification ' + (certificationIndex + 1));

            setupYearInputFiltering($newItem.find('input[name*="certifications"][name*="[year]"]'));

            $('#certifications-container').append($newItem);
            certificationIndex++;

            $('html, body').animate({
                scrollTop: $newItem.offset().top - 100
            }, 500);
        });

        $('#certifications-container').on('click', '.remove-certification', function() {
            if ($('#certifications-container .certification-item').length > 1) {
                $(this).closest('.certification-item').remove();
                updateCertificationIndices();
            }
        });

        const MAX_EDUCATION_LEVEL = 3;
        const DEGREE_LABELS = ['S1', 'S2', 'S3'];

        function updateEducationIndices() {
            const $items = $('#educations-container .education-item');
            const currentCount = $items.length;

            $items.each(function(index) {
                const $item = $(this);
                const degreeLabel = DEGREE_LABELS[index];

                $item.find('.card-title').text(degreeLabel);
                $item.find('input[name*="[degree]"]').val(degreeLabel);

                $item.find('input, label').each(function() {
                    const $el = $(this);
                    if ($el.is('input')) {
                        const newName = $el.attr('name').replace(/\[\d+\]/, '[' + index + ']');
                        $el.attr('name', newName);

                        if ($el.attr('id')) {
                            const newId = $el.attr('id').replace(/\d+$/, index);
                            $el.attr('id', newId);
                            $el.prev('label').attr('for', newId);
                        }
                    } else if ($el.is('label') && $el.attr('for')) {
                        const newFor = $el.attr('for').replace(/\d+$/, index);
                        $el.attr('for', newFor);
                    }
                });

                // LOGIKA BARU: Tombol Hapus hanya ditampilkan di item level tertinggi (indeks terakhir > 0)
                if (index === currentCount - 1 && index > 0) {
                    $item.find('.remove-education').removeClass('d-none');
                } else {
                    $item.find('.remove-education').addClass('d-none');
                }
            });

            if (currentCount >= MAX_EDUCATION_LEVEL) {
                $('#add-education').prop('disabled', true).text('Max Limits Reached (' + MAX_EDUCATION_LEVEL + ' Educations)');
            } else {
                $('#add-education').prop('disabled', false).html('<i class="fas fa-plus"></i> Add More Educations');
            }
        }

        function setupYearInputFiltering(selector) {
            $(selector).on('input', function() {
                let value = $(this).val();

                value = value.replace(/[^0-9]/g, '');

                if (value.length > 4) {
                    value = value.substring(0, 4);
                }

                $(this).val(value);
            });
        }

        function setupNumberInputFiltering(selector, maxLength) {
            $(selector).on('input', function() {
                let value = $(this).val();

                value = value.replace(/[^0-9]/g, '');

                if (value.length > maxLength) {
                    value = value.substring(0, maxLength);
                }

                $(this).val(value);
            })
        }

        setupYearInputFiltering('input[name*="publications"][name*="[year]"]');
        setupYearInputFiltering('input[name*="certifications"][name*="[year]"]');
        setupYearInputFiltering('input[name*="educations"][name*="[year_start]"], input[name*="educations"][name*="[year_end]"]');
        setupNumberInputFiltering('#nip', 18);
        setupNumberInputFiltering('#nidn', 10);

        $('#add-education').on('click', function() {
            const currentCount = $('#educations-container .education-item').length;

            if (currentCount >= MAX_EDUCATION_LEVEL) {
                return;
            }

            const $originalItem = $('#educations-container .education-item:first');
            const $newItem = $(`
                <div class="education-item card border p-3 mb-3" data-level="${currentCount}">
                    ${$originalItem.html()}
                </div>
            `);
            $newItem.find('input').val('');

            $('#educations-container').append($newItem);

            setupYearInputFiltering($newItem.find('input[name*="[year_start]"], input[name*="[year_end]"]'));
            updateEducationIndices();

            $('html, body').animate({
                scrollTop: $newItem.offset().top - 100
            }, 500);
        });

        // PERBAIKAN LOGIKA HAPUS: Hanya menghapus elemen terakhir (level tertinggi)
        $('#educations-container').on('click', '.remove-education', function() {
            const $items = $('#educations-container .education-item');
            const currentCount = $items.length;

            if (currentCount > 1) {
                $items.last().remove();
                updateEducationIndices();
            }
        });

        updateEducationIndices();

        function setupCourseManagement(containerId, buttonId, semesterType) {
            const $container = $('#' + containerId);
            const $addButton = $('#' + buttonId);

            const $templateItem = $container.find('.course-item:first');
            $templateItem.find('.remove-course').addClass('d-none');

            function updateCourseIndices() {
                $container.find('.course-item').each(function(index) {
                    const $item = $(this);
                    $item.attr('data-index', index);

                    $item.find('input').each(function() {
                        const $input = $(this);
                        const newName = $input.attr('name').replace(/\[\d+\]/, '[' + index + ']');
                        $input.attr('name', newName);

                        if ($input.attr('type') === 'hidden') {
                            $input.val(semesterType);
                        }
                    });

                    if (index > 0) {
                        $item.find('.remove-course').removeClass('d-none');
                    } else {
                        $item.find('.remove-course').addClass('d-none');
                    }
                });
            }

            $addButton.on('click', function() {
                let newIndex = $container.find('.course-item').length;
                const $newItem = $templateItem.clone();
                $newItem.find('input').val('');

                $newItem.find('input').each(function() {
                    const $input = $(this);
                    const newName = $input.attr('name').replace(/\[0\]/, '[' + newIndex + ']');
                    $input.attr('name', newName);

                    if ($input.attr('type') === 'hidden') {
                        $input.val(semesterType);
                    }
                });

                $newItem.find('.remove-course').removeClass('d-none');
                $container.append($newItem);
                $newItem.find('.course-name-input').focus();
            });

            $container.on('click', '.remove-course', function() {
                if ($container.find('.course-item').length > 1) {
                    $(this).closest('.course-item').remove();
                    updateCourseIndices();
                } else {
                    alert('Minimal harus ada satu Course input.');
                    $container.find('.course-item:first input').val('');
                }
            });

            updateCourseIndices();
        }

        setupCourseManagement('courses-odd-container', 'add-course-odd', 'odd');
        setupCourseManagement('courses-even-container', 'add-course-even', 'even');

        function updatePublicationIndices() {
            const $items = $('#publications-container .publications-item');

            $items.each(function(index) {
                const $item = $(this);
                const itemNumber = index + 1;

                $item.find('.card-title').text('Publications ' + itemNumber);

                $item.find('input').each(function() {
                    const $input = $(this);
                    const newName = $input.attr('name').replace(/\[\d+\]/, '[' + index + ']');
                    $input.attr('name', newName);
                });

                if (index > 0) {
                    $item.find('.remove-publications').removeClass('d-none');
                } else {
                    $item.find('.remove-publications').addClass('d-none');
                }
            });
        }

        $('#add-publications').on('click', function() {
            const $originalItem = $('#publications-container .publications-item:first');
            const $newItem = $originalItem.clone();
            const newIndex = $('#publications-container .publications-item').length;

            $newItem.find('input').each(function() {
                const $input = $(this);
                const newName = $input.attr('name').replace(/\[0\]/, '[' + newIndex + ']');
                $input.attr('name', newName).val('');
            });

            $newItem.find('.card-title').text('Publications ' + (newIndex + 1));
            $newItem.find('.remove-publications').removeClass('d-none');
            $('#publications-container').append($newItem);

            setupYearInputFiltering($newItem.find('input[name*="[year]"]'));

            $('html, body').animate({
                scrollTop: $newItem.offset().top - 100
            }, 500);
        });

        $('#publications-container').on('click', '.remove-publications', function() {
            if ($('#publications-container .publications-item').length > 1) {
                $(this).closest('.publications-item').remove();
                updatePublicationIndices();
            }
        });

        updatePublicationIndices();

        $('#profile_image').change(function(e) {
            const file = e.target.files[0];
            const container = $('#image-preview-container');
            let img = $('#img-preview');
            let caption = $('#img-caption');

            if (file) {
                if (file.size > 524288) {
                    alert("Ukuran file terlalu besar! Maksimal 500KB");
                    $(this).val('');
                    container.hide();
                    return;
                }

                const validTypes = ["image/jpeg", "image/jpg", "image/png"];
                if (!validTypes.includes(file.type)) {
                    alert("Format file tidak valid! Gunakan JPG, JPEG, atau PNG");
                    $(this).val('');
                    container.hide();
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    container.show();

                    if (!img.length) {
                        img = $('<img>')
                            .attr('id', 'img-preview')
                            .addClass('img-thumbnail')
                            .css('max-width', '200px');
                        container.append(img);

                        caption = $('<p>')
                            .attr('id', 'img-caption')
                            .addClass('text-muted small mt-1');
                        container.append(caption);
                    }

                    img.attr('src', e.target.result);
                    caption.text('Preview Gambar Baru');
                }
                reader.readAsDataURL(file);
            } else {
                container.hide();
                img.attr('src', '');
            }
        });

        const $form = $('form');
        const pillarsSelect = document.getElementById('id_pillars') ? new Choices(document.getElementById('id_pillars')) : null;

        $form.on('submit', function(e) {
            if (pillarsSelect) {
                const selectedValues = pillarsSelect.getValue(true);
                pillarsSelect.passedElement.element.value = Array.isArray(selectedValues) ? selectedValues.join(',') : selectedValues;
            }
        });
    });
</script>

<?php
$additional_js = ob_get_clean();

include __DIR__ . '/../../../includes/admin_footer.php';
?>