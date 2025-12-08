// Wait for DOM to be fully loaded
document.addEventListener("DOMContentLoaded", function () {
  // Smooth scrolling for navigation links with offset for fixed navbar
  document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();

      const targetId = this.getAttribute("href").substring(1);
      const targetElement = document.getElementById(targetId);

      if (targetElement) {
        targetElement.scrollIntoView({
          behavior: "smooth",
        });
      }
    });
  });

  // Contact form submission via AJAX
  const contactForm = document.querySelector(".contact-form");
  if (contactForm) {
    contactForm.addEventListener("submit", async function (e) {
      e.preventDefault();

      // Get submit button
      const submitBtn = this.querySelector('button[type="submit"]');
      const originalBtnText = submitBtn.innerHTML;

      // Disable button and show loading
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sending...';

      try {
        // Get form data
        const formData = new FormData(this);

        // Send AJAX request
        const response = await fetch("process-contact.php", {
          method: "POST",
          body: formData,
        });

        const result = await response.json();

        if (result.success) {
          // Show success message
          showNotification("success", result.message);
          // Reset form
          this.reset();
        } else {
          // Show error message
          showNotification("danger", result.message || "Failed to send message. Please try again.");
        }
      } catch (error) {
        console.error("Error:", error);
        showNotification("danger", "An error occurred. Please try again later.");
      } finally {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalBtnText;
      }
    });
  }

  // Function to show notification
  function showNotification(type, message) {
    // Remove existing notifications
    const existingNotif = document.querySelector(".custom-notification");
    if (existingNotif) existingNotif.remove();

    // Create notification
    const notification = document.createElement("div");
    notification.className = `alert alert-${type} alert-dismissible fade show custom-notification position-fixed top-0 start-50 translate-middle-x mt-5 shadow-lg`;
    notification.style.zIndex = "9999";
    notification.style.minWidth = "300px";
    notification.innerHTML = `
      <strong>${type === "success" ? "Success!" : "Error!"}</strong> ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
      notification.remove();
    }, 5000);
  }

  // Add scroll animation
  const observerOptions = {
    threshold: 0.1,
    rootMargin: "0px 0px -100px 0px",
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("fade-in-up");
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);

  // Observe elements that exist in your HTML
  document.querySelectorAll(".card, .team-card, .news-card, .collaboration-card").forEach((el) => {
    observer.observe(el);
  });

  // Mobile menu close on link click
  document.querySelectorAll(".navbar-nav a").forEach((link) => {
    link.addEventListener("click", () => {
      const navbar = document.querySelector(".navbar-collapse");
      const toggler = document.querySelector(".navbar-toggler");
      if (navbar && toggler && navbar.classList.contains("show")) {
        toggler.click();
      }
    });
  });

  // Navbar background on scroll
  const navbar = document.querySelector(".navbar");
  if (navbar) {
    window.addEventListener("scroll", function () {
      if (window.scrollY > 50) {
        navbar.classList.add("scrolled");
      } else {
        navbar.classList.remove("scrolled");
      }
    });
  }
});

function copyToClipboard(text, label, event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    navigator.clipboard.writeText(text).then(function() {
        // Update toast message
        document.getElementById('toastMessage').textContent = label + ' copied!';
        
        // Show toast
        var toastEl = document.getElementById('copyToast');
        var toast = new bootstrap.Toast(toastEl, {
            animation: true,
            autohide: true,
            delay: 3000
        });
        toast.show();
    }).catch(function(err) {
        console.error('Failed to copy: ', err);
        alert('Failed to copy to clipboard');
    });
}

// main.js - Bagian Slider

document.addEventListener("DOMContentLoaded", function () {
    const wrapper = document.getElementById('carouselWrapper');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');

    if (wrapper && prevBtn && nextBtn) {

        function getScrollAmount() {
            const item = wrapper.querySelector('.slider-item');
            return item ? item.offsetWidth : 0;
        }

        function updateButtonState() {
            // Toleransi jarak (buffer) agar perhitungan tidak harus presisi pixel-perfect
            const tolerance = 10; 

            // Cek tombol Prev
            if (wrapper.scrollLeft <= tolerance) {
                prevBtn.style.opacity = "0.5";
                prevBtn.style.cursor = "not-allowed";
                prevBtn.disabled = true;
            } else {
                prevBtn.style.opacity = "1";
                prevBtn.style.cursor = "pointer";
                prevBtn.disabled = false;
            }

            // Cek tombol Next
            // Math.ceil digunakan untuk membulatkan angka desimal pada layar resolusi tinggi
            const maxScroll = Math.ceil(wrapper.scrollWidth);
            const currentPosition = Math.ceil(wrapper.scrollLeft + wrapper.clientWidth);

            if (currentPosition >= maxScroll - tolerance) {
                nextBtn.style.opacity = "0.5";
                nextBtn.style.cursor = "not-allowed";
                nextBtn.disabled = true;
            } else {
                nextBtn.style.opacity = "1";
                nextBtn.style.cursor = "pointer";
                nextBtn.disabled = false;
            }
        }

        // --- PERBAIKAN LOGIKA KLIK ---
        
        nextBtn.addEventListener('click', function() {
            const amount = getScrollAmount();
            wrapper.scrollBy({ left: amount, behavior: 'smooth' });
            // Cek tombol SETELAH animasi scroll selesai (tunggu 500ms)
            setTimeout(updateButtonState, 500); 
        });

        prevBtn.addEventListener('click', function() {
            const amount = getScrollAmount();
            wrapper.scrollBy({ left: -amount, behavior: 'smooth' });
            // Cek tombol SETELAH animasi scroll selesai (tunggu 500ms)
            setTimeout(updateButtonState, 500);
        });

        wrapper.addEventListener('scroll', updateButtonState);
        window.addEventListener('resize', updateButtonState);

        // Inisialisasi awal
        updateButtonState();
    }

    // Tangani perubahan teks pada tombol Show/Hide Details
    const wipSection = document.getElementById('work-in-progress');
    if (wipSection) {
        wipSection.addEventListener('shown.bs.collapse', function (event) {
            const button = document.querySelector(`[data-bs-target="#${event.target.id}"]`);
            if (button) {
                button.innerHTML = `Hide details <span class="arrow">&rarr;</span>`;
            }
        });

        wipSection.addEventListener('hidden.bs.collapse', function (event) {
            const button = document.querySelector(`[data-bs-target="#${event.target.id}"]`);
            if (button) {
                button.innerHTML = `Show details <span class="arrow">&rarr;</span>`;
            }
        });
    }
});