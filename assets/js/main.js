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

    // 1. Dapatkan elemen DOM
    const carouselWrapper = document.getElementById('carouselWrapper');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    
    // Total staff didapat dari PHP.
    // Jika tidak ada data staff, totalStaff akan 0.
    // Kita harus menentukan berapa item yang terlihat (slides per view)
    
    let itemsPerSlide = 3; 
    let currentSlide = 0;
    
    // Fungsi untuk menghitung item per slide berdasarkan CSS media queries (ini penting!)
    function updateItemsPerSlide() {
        if (window.innerWidth <= 768) {
            itemsPerSlide = 1; // max-width: 768px (Mobile)
        } else if (window.innerWidth <= 992) {
            itemsPerSlide = 2; // max-width: 992px (Tablet)
        } else {
            itemsPerSlide = 3; // Default (Desktop)
        }
    }
    
    // Fungsi untuk memperbarui tampilan slider
    function updateCarousel() {
        updateItemsPerSlide(); // Hitung ulang setiap kali geser/resize
        
        // Cek jika totalStaff belum didefinisikan (error PHP)
        if (typeof totalStaff === 'undefined' || totalStaff === 0) {
            prevBtn.disabled = true;
            nextBtn.disabled = true;
            return;
        }

        // Hitung total jumlah "slide" yang dapat digeser
        const totalSlides = Math.ceil(totalStaff / itemsPerSlide); 
        
        // Pastikan currentSlide tidak melebihi batas
        if (currentSlide >= totalSlides) {
            currentSlide = totalSlides - 1;
        }
        if (currentSlide < 0) {
            currentSlide = 0;
        }

        // Hitung persentase pergeseran. Misalnya, untuk 3 item: 0%, -33.333%, -66.666%
        // Karena CSS .carousel-item sudah 33.333% (100% / 3), kita hanya perlu menggeser sesuai index slide
        const translateX = -currentSlide * (100 / itemsPerSlide);
        carouselWrapper.style.transform = `translateX(${translateX}%)`;

        // Update status tombol navigasi
        prevBtn.disabled = (currentSlide === 0);
        nextBtn.disabled = (currentSlide >= totalSlides - 1);
    }
    
    // Navigasi
    window.previousSlide = function() {
        if (currentSlide > 0) {
            currentSlide--;
            updateCarousel();
        }
    };

    window.nextSlide = function() {
        // Cek jika totalStaff belum didefinisikan
        if (typeof totalStaff === 'undefined' || totalStaff === 0) return;
        
        updateItemsPerSlide();
        const totalSlides = Math.ceil(totalStaff / itemsPerSlide);

        if (currentSlide < totalSlides - 1) {
            currentSlide++;
            updateCarousel();
        }
    };

    // Panggil saat load dan resize
    window.addEventListener('load', updateCarousel);
    window.addEventListener('resize', updateCarousel);