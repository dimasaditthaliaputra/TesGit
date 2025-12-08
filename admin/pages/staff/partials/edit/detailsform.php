<?php
$certifications = $staffData['certifications'] ?? [];
$educations = $staffData['educations'] ?? [];
$coursesOdd = $staffData['courses']['Ganjil'] ?? [];
$coursesEven = $staffData['courses']['Genap'] ?? [];

// Mulai Perbaikan Urutan Array Education untuk Tampilan
$degree_order = array_flip(['S1', 'S2', 'S3']);

usort($educations, function ($a, $b) use ($degree_order) {
    $orderA = $degree_order[$a['degree']] ?? 99;
    $orderB = $degree_order[$b['degree']] ?? 99;
    return $orderA <=> $orderB;
});
// Akhir Perbaikan Urutan Array Education

function renderCertificationItem($certification, $index, $isFirst = false) {
    $name = htmlspecialchars($certification['name'] ?? '');
    $issuer = htmlspecialchars($certification['issuer'] ?? '');
    $year = htmlspecialchars($certification['year'] ?? '');
    $dNone = $isFirst && count($GLOBALS['certifications']) === 1 ? 'd-none' : ''; 

    return '
        <div class="certification-item card border p-3 mb-3">
            <div class="row">
                <div class="col-6">
                    <h5 class="card-title">Certification ' . ($index + 1) . '</h5>
                </div>
                <div class="col-6 d-flex justify-content-end mb-2">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-certification ' . $dNone . '" aria-label="Hapus Certification ' . ($index + 1) . '">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>
            <div class="mb-3">
                <input type="text"
                    class="form-control"
                    name="certifications[' . $index . '][name]"
                    value="' . $name . '"
                    required
                    placeholder="Enter certification name">
            </div>
            <div class="mb-3">
                <input type="number"
                    class="form-control"
                    name="certifications[' . $index . '][issuer]"
                    value="' . $issuer . '"
                    required
                    placeholder="Enter issuer">
            </div>
            <div class="mb-3">
                <input type="text"
                    class="form-control"
                    name="certifications[' . $index . '][year]"
                    value="' . $year . '"
                    required
                    placeholder="Enter year (e.g., 2023)">
            </div>
        </div>
    ';
}

function renderEducationItem($education, $index) {
    $degree = htmlspecialchars($education['degree'] ?? ($index == 0 ? 'S1' : ($index == 1 ? 'S2' : 'S3')));
    $major = htmlspecialchars($education['major'] ?? '');
    $institution = htmlspecialchars($education['institution'] ?? '');
    $yearStart = htmlspecialchars($education['year_start'] ?? '');
    $yearEnd = htmlspecialchars($education['year_end'] ?? '');

    $removeButtonClass = $index > 0 ? '' : 'd-none';

    return '
        <div class="education-item card border p-3 mb-3" data-level="' . $index . '">
            <div class="row">
                <div class="col-6">
                    <h5 class="card-title">' . $degree . '</h5>
                </div>
                <div class="col-6 d-flex justify-content-end mb-2">
                    <button type="button" class="btn btn-sm btn-outline-danger remove-education ' . $removeButtonClass . '" aria-label="Hapus Pendidikan ' . $degree . '">
                        <i class="fas fa-trash"></i> Delete
                    </button>
                </div>
            </div>

            <input type="hidden"
                class="form-control"
                name="educations[' . $index . '][degree]"
                id="education_degree_' . $index . '"
                value="' . $degree . '"
                required
                placeholder="' . $degree . '">

            <div class="mb-3">
                <label for="education_major_' . $index . '" class="form-label">Major</label>
                <input type="text"
                    class="form-control"
                    name="educations[' . $index . '][major]"
                    id="education_major_' . $index . '"
                    value="' . $major . '"
                    required
                    placeholder="Enter major">
            </div>

            <div class="mb-3">
                <label for="education_institution_' . $index . '" class="form-label">Institution</label>
                <input type="text"
                    class="form-control"
                    name="educations[' . $index . '][institution]"
                    id="education_institution_' . $index . '"
                    value="' . $institution . '"
                    required
                    placeholder="Enter institution name">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="education_year_start_' . $index . '" class="form-label">Start Year</label>
                    <input type="text"
                        class="form-control"
                        name="educations[' . $index . '][year_start]"
                        id="education_year_start_' . $index . '"
                        value="' . $yearStart . '"
                        required
                        placeholder="Enter year (e.g., 2023)"
                        pattern="[0-9]*"
                        inputmode="numeric"
                        maxlength="4">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="education_year_end_' . $index . '" class="form-label">End Year</label>
                    <input type="text"
                        class="form-control"
                        name="educations[' . $index . '][year_end]"
                        id="education_year_end_' . $index . '"
                        value="' . $yearEnd . '"
                        required
                        placeholder="Enter year (e.g., 2025)"
                        pattern="[0-9]*"
                        inputmode="numeric"
                        maxlength="4">
                </div>
            </div>
        </div>
    ';
}

function renderCourseItem($course, $index, $semesterType) {
    $name = htmlspecialchars($course['name'] ?? '');
    $dNone = $index > 0 ? '' : 'd-none';

    return '
        <div class="course-item mb-3 row align-items-center" data-index="' . $index . '">
            <div class="col-10">
                <input type="text"
                    class="form-control course-name-input"
                    name="courses[' . $semesterType . '][' . $index . '][name]"
                    value="' . $name . '"
                    placeholder="Course Name">
                <input type="hidden" name="courses[' . $semesterType . '][' . $index . '][semester]" value="' . ($semesterType == 'odd' ? 'Ganjil' : 'Genap') . '">
            </div>
            <div class="col-2 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger remove-course ' . $dNone . '">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    ';
}

?>

<div class="pt-3">
    <div class="col-md-12">
        <div class="row mb-3 align-items-center">
            <div class="col-6">
                <label for="certifications-container" class="form-label mb-0">Add Certifications</label>
            </div>
            <div class="col-6 text-end">
                <button type="button" class="btn btn-primary btn-md" id="add-certification">
                    <i class="fas fa-plus"></i> Add More Certifications
                </button>
            </div>
        </div>

        <div id="certifications-container">
            <?php
            if (empty($certifications)) {
                echo renderCertificationItem(['name' => '', 'issuer' => '', 'year' => ''], 0, true);
            } else {
                foreach ($certifications as $index => $certification) {
                    echo renderCertificationItem($certification, $index, $index === 0);
                }
            }
            ?>
        </div>
    </div>

    <hr class="border-bottom border-1 border-dark">

    <div class="pt-3">
        <div class="row mb-3 align-items-center">
            <div class="col-6">
                <label for="educations-container" class="form-label mb-0">Add Educations</label>
            </div>
            <div class="col-6 text-end">
                <button type="button" class="btn btn-primary btn-md" id="add-education" 
                    <?php echo count($educations) >= 3 ? 'disabled' : ''; ?>>
                    <i class="fas fa-plus"></i> Add More Educations
                </button>
            </div>
        </div>

        <div id="educations-container">
            <?php
            if (empty($educations)) {
                echo renderEducationItem(['degree' => 'S1'], 0);
            } else {
                foreach ($educations as $index => $education) {
                    echo renderEducationItem($education, $index);
                }
            }
            ?>
        </div>
    </div>

    <hr class="border-bottom border-1 border-dark">

    <div class="pt-3">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card border p-3">
                    <h5 class="card-title text-center">Semester Ganjil</h5>
                    <hr>

                    <div id="courses-odd-container">
                        <?php
                        if (empty($coursesOdd)) {
                            echo renderCourseItem(['name' => '', 'semester' => 'odd'], 0, 'odd');
                        } else {
                            foreach ($coursesOdd as $index => $course) {
                                echo renderCourseItem($course, $index, 'odd');
                            }
                        }
                        ?>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm mt-3" id="add-course-odd">
                        <i class="fas fa-plus"></i> Add Course
                    </button>
                </div>
            </div>

            <div class="col-md-6 mb-4">
                <div class="card border p-3">
                    <h5 class="card-title text-center">Semester Genap</h5>
                    <hr>

                    <div id="courses-even-container">
                        <?php
                        if (empty($coursesEven)) {
                            echo renderCourseItem(['name' => '', 'semester' => 'even'], 0, 'even');
                        } else {
                            foreach ($coursesEven as $index => $course) {
                                echo renderCourseItem($course, $index, 'even');
                            }
                        }
                        ?>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm mt-3" id="add-course-even">
                        <i class="fas fa-plus"></i> Add Course
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>