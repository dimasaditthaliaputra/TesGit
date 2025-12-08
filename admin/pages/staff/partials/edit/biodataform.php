<?php
$name = htmlspecialchars($staffData['name'] ?? '');
$position = htmlspecialchars($staffData['position'] ?? '');
$nip = htmlspecialchars($staffData['nip'] ?? '');
$nidn = htmlspecialchars($staffData['nidn'] ?? '');
$email = htmlspecialchars($staffData['email'] ?? '');
$bio = htmlspecialchars($staffData['bio'] ?? '');
$profileImage = $staffData['profile_image'] ?? '';
$imageUrl = $profileImage ? UPLOAD_URL . 'staff/' . $profileImage : '';
?>

<div class="row pt-3">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="name" class="form-label">Staff Name <span class="text-danger">*</span></label>
            <input type="text"
                class="form-control"
                id="name"
                name="name"
                required
                placeholder="Enter staff name"
                value="<?php echo $name; ?>">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="position" class="form-label">Position <span class="text-danger">*</span></label>
            <input type="text"
                class="form-control"
                id="position"
                name="position"
                required
                placeholder="Example: Lab Head, Lecturer, Researcher"
                value="<?php echo $position; ?>">
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="nip" class="form-label">NIP <span class="text-danger">*</span></label>
            <input type="text"
                class="form-control"
                id="nip"
                name="nip" required
                placeholder="Enter NIP staff"
                pattern="[0-9]*"
                inputmode="numeric"
                maxlength="18"
                value="<?php echo $nip; ?>">
        </div>
    </div>

    <div class="col-md-6">
        <div class="mb-3">
            <label for="nidn" class="form-label">NIDN <span class="text-danger">*</span></label>
            <input type="text"
                class="form-control"
                id="nidn"
                name="nidn"
                required
                placeholder="Enter NIDN staff"
                pattern="[0-9]*"
                inputmode="numeric"
                maxlength="10"
                value="<?php echo $nidn; ?>">
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
    <input type="email" class="form-control"
        id="email"
        name="email"
        required
        placeholder="Enter Email staff"
        value="<?php echo $email; ?>">
</div>

<div class="mb-3">
    <label for="profile_image" class="form-label">Staff Photo</label>
    <input type="file"
        class="form-control"
        id="profile_image"
        name="profile_image"
        accept="image/jpeg,image/png,image/jpg">
    <small class="text-muted">Format: JPG, JPEG, PNG. Max: 500KB</small>

    <div id="image-preview-container" class="mb-2" style="<?php echo $profileImage ? 'display: block;' : 'display: none;'; ?>">
        <img src="<?php echo $imageUrl; ?>"
            alt="Staff Photo"
            class="img-thumbnail"
            id="img-preview"
            style="max-width: 200px;">
        <p class="text-muted small mt-1" id="img-caption"><?php echo $profileImage ? 'Current Staff Photo: ' . $profileImage : 'Staff Photo'; ?></p>
    </div>
</div>

<div class="mb-3">
    <label for="bio" class="form-label">Bio <span class="text-danger">*</span></label>
    <textarea class="form-control"
        id="bio"
        name="bio"
        rows="5"
        required
        placeholder="Short bio of staff"><?php echo $bio; ?></textarea>
</div>