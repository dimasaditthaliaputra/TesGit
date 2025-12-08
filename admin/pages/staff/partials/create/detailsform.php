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
            <div class="certification-item card border p-3 mb-3">
                <div class="row">
                    <div class="col-6">
                        <h5 class="card-title">Certification 1</h5>
                    </div>
                    <div class="col-6 d-flex justify-content-end mb-2">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-certification d-none">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <input type="text"
                        class="form-control"
                        name="certifications[0][name]"
                        required
                        placeholder="Enter certification name">
                </div>
                <div class="mb-3">
                    <input type="number"
                        class="form-control"
                        name="certifications[0][issuer]"
                        required
                        placeholder="Enter issuer">
                </div>
                <div class="mb-3">
                    <input type="text"
                        class="form-control"
                        name="certifications[0][year]"
                        required
                        placeholder="Enter year (e.g., 2023)">
                </div>
            </div>
        </div>
    </div>

    <hr class="border-bottom border-1 border-dark">

    <div class="pt-3">
        <div class="row mb-3 align-items-center">
            <div class="col-6">
                <label for="educations-container" class="form-label mb-0">Add Educations</label>
            </div>
            <div class="col-6 text-end">
                <button type="button" class="btn btn-primary btn-md" id="add-education">
                    <i class="fas fa-plus"></i> Add More Educations
                </button>
            </div>
        </div>

        <div id="educations-container">
            <div class="education-item card border p-3 mb-3" data-level="0">
                <div class="row">
                    <div class="col-6">
                        <h5 class="card-title">S1</h5>
                    </div>
                    <div class="col-6 d-flex justify-content-end mb-2">
                        <button type="button" class="btn btn-sm btn-outline-danger remove-education d-none" aria-label="Hapus Pendidikan">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>

                <input type="hidden"
                    class="form-control"
                    name="educations[0][degree]"
                    id="education_degree_0"
                    value="S1"
                    required
                    placeholder="S1">

                <div class="mb-3">
                    <label for="education_major_0" class="form-label">Major</label>
                    <input type="text"
                        class="form-control"
                        name="educations[0][major]"
                        id="education_major_0"
                        required
                        placeholder="Enter major">
                </div>

                <div class="mb-3">
                    <label for="education_institution_0" class="form-label">Institution</label>
                    <input type="text"
                        class="form-control"
                        name="educations[0][institution]"
                        id="education_institution_0"
                        required
                        placeholder="Enter institution name">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="education_year_start_0" class="form-label">Start Year</label>
                        <input type="text"
                            class="form-control"
                            name="educations[0][year_start]"
                            id="education_year_start_0"
                            required
                            placeholder="Enter year (e.g., 2023)"
                            pattern="[0-9]*"
                            inputmode="numeric"
                            maxlength="4">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="education_year_end_0" class="form-label">End Year</label>
                        <input type="text"
                            class="form-control"
                            name="educations[0][year_end]"
                            id="education_year_end_0"
                            required
                            placeholder="Enter year (e.g., 2025)"
                            pattern="[0-9]*"
                            inputmode="numeric"
                            maxlength="4">
                    </div>
                </div>
            </div>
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
                        <div class="course-item mb-3 row align-items-center" data-index="0">
                            <div class="col-10">
                                <input type="text"
                                    class="form-control course-name-input"
                                    name="courses[odd][0][name]"
                                    placeholder="Course Name">
                                <input type="hidden" name="courses[odd][0][semester]" value="Ganjil">
                            </div>
                            <div class="col-2 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-course d-none">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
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
                        <div class="course-item mb-3 row align-items-center" data-index="0">
                            <div class="col-10">
                                <input type="text"
                                    class="form-control course-name-input"
                                    name="courses[even][0][name]"
                                    placeholder="Course Name">
                                <input type="hidden" name="courses[even][0][semester]" value="Genap">
                            </div>
                            <div class="col-2 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-course d-none">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-primary btn-sm mt-3" id="add-course-even">
                        <i class="fas fa-plus"></i> Add Course
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>