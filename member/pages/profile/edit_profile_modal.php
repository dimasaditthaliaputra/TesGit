<?php
// pages/member/profile/edit_profile_modal.php
// Pastikan $user dan $member sudah tersedia dari index.php
?>
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">Edit Detail Profil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?php echo MEMBER_URL; ?>pages/profile/index.php?action=update" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    
                    <input type="hidden" name="current_profile_image" value="<?php echo htmlspecialchars($member['profile_image'] ?? 'default.jpg'); ?>">

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($member['name'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="username">Username (Login)</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($member['email'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="phone">Nomor Telepon</label>
                        <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($member['phone'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="profile_image_file">Ubah Foto Profil</label>
                        <input type="file" class="form-control" id="profile_image_file" name="profile_image_file" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>