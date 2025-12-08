
<!-- Contact Section -->
<section id="contact" class="contact-section py-5 mb-5 bg-light">
    <div class="container">
        <!-- Toast Notification -->
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 9999;">
            <div id="copyToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true" style="background: var(--primary-color);">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="bi bi-check-circle me-2"></i>
                        <span id="toastMessage">Copied to clipboard!</span>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <div class="row align-items-stretch">
            <div class="col-lg-7 mb-4 mb-lg-0 d-flex flex-column">
                <h1 class="contact-title-main">Reach Out to Us</h1>
                <h1 class="contact-title-accent">With Any Questions</h1>

                <form class="contact-form flex-grow-1 d-flex flex-column" method="POST" action="process-contact.php">
                    <div class="mb-3">
                        <input type="text" class="contact-input" name="name" placeholder="Full Name" required>
                    </div>
                    <div class="mb-3">
                        <input type="text" class="contact-input" name="institution" placeholder="Institution/Organization" required>
                    </div>
                    <div class="mb-3">
                        <input type="email" class="contact-input" name="email" placeholder="Email Address" required>
                    </div>
                    <div class="mb-3">
                        <input type="tel" class="contact-input" name="phone_number" placeholder="Phone Number" required>
                    </div>
                    <div class="mb-3 flex-grow-1 d-flex flex-column">
                        <textarea class="contact-textarea flex-grow-1" name="message" placeholder="Message" style="min-height: 120px;" required></textarea>
                    </div>
                    <button type="submit" class="contact-btn-submit mt-auto">Send Message</button>
                </form>
            </div>

            <div class="col-lg-5 d-flex">
                <div class="contact-info-card w-100 d-flex flex-column">
                    <?php
                    try {
                        $sql = "SELECT lab_name, address_street, address_city, address_postal_code, phone_number, email_contact, operating_hours FROM institution_profile WHERE id_profile = 1";
                        $stmt = $db->prepare($sql);
                        $stmt->execute();
                        $institution = $stmt->fetch(PDO::FETCH_ASSOC);

                        if ($institution) {
                            echo '<div class="mb-4 pb-3" style="border-bottom: 1px solid var(--border-color2);">
                                <div class="d-flex align-items-center justify-content-between">
                                    <h5 class="contact-phone mb-0" style="font-size: 20px;">' . htmlspecialchars($institution['phone_number']) . '</h5>
                                    <button type="button" onclick="copyToClipboard(\'' . htmlspecialchars($institution['phone_number']) . '\', \'Phone number\', event)" class="btn btn-sm copy-btn" title="Copy phone number">
                                        <i class="bi bi-files me-2"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="d-flex align-items-center justify-content-between">
                                    <a href="mailto:' . htmlspecialchars($institution['email_contact']) . '" class="contact-email" style="font-size: 16px;">' . htmlspecialchars($institution['email_contact']) . '</a>
                                    <button type="button" onclick="copyToClipboard(\'' . htmlspecialchars($institution['email_contact']) . '\', \'Email\', event)" class="btn btn-sm copy-btn" title="Copy email">
                                        <i class="bi bi-files me-2"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <div class="contact-map-container" style="height: 180px;">
                                    <iframe 
                                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3951.3872!2d112.6130!3d-7.9463!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd629e6b8e6b881%3A0x8de2d7618a7b0b8!2sPoliteknik%20Negeri%20Malang%20-%20Gedung%20Teknik%20Sipil!5e0!3m2!1sen!2sid!4v1234567890"
                                        width="100%" 
                                        height="180" 
                                        style="border:0;" 
                                        allowfullscreen="" 
                                        loading="lazy">
                                    </iframe>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <p class="contact-address mb-2" style="font-size: 16px;">Indonesia, ' . htmlspecialchars($institution['address_postal_code']) . '</p>
                                <p class="contact-address mb-2" style="font-size: 16px;">' . htmlspecialchars($institution['address_city']) . '</p>
                                <p class="contact-address mb-0" style="font-size: 16px;">' . htmlspecialchars($institution['address_street']) . '</p>
                            </div>
                            
                            <div class="contact-hours-wrapper mb-4 pb-4">
                                <p class="contact-hours mb-0" style="font-size: 14px;">' . htmlspecialchars($institution['operating_hours']) . '</p>
                            </div>
                            
                            <div class="contact-footer mt-auto d-flex align-items-center justify-content-between">
                                <div>
                                    <p class="contact-footer-text mb-2" style="font-size: 14px;">Please feel free to contact us regarding any</p>
                                    <p class="contact-footer-text mb-0" style="font-size: 14px;">questions or proposals you\'d like to discuss</p>
                                </div>
                                
                                <div class="contact-icon">
                                    <svg width="48" height="48" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M20 36C28.8366 36 36 28.8366 36 20C36 11.1634 28.8366 4 20 4C11.1634 4 4 11.1634 4 20C4 28.8366 11.1634 36 20 36Z" fill="#E8E8E8"/>
                                        <path d="M14.5 20.5C14.5 20.5 16.5 24 20 24C23.5 24 25.5 20.5 25.5 20.5M15.5 15H15.51M24.5 15H24.51M20 34C27.732 34 34 27.732 34 20C34 12.268 27.732 6 20 6C12.268 6 6 12.268 6 20C6 27.732 12.268 34 20 34Z" class="contact-icon-stroke" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>';
                        }
                    } catch (PDOException $e) {
                        echo '<div class="alert alert-danger">Error loading institution info: ' . htmlspecialchars($e->getMessage()) . '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>