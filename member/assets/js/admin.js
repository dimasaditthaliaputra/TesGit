/**
 * FILE: admin/assets/js/admin.js
 * FUNGSI: JavaScript untuk admin panel
 */

// Sidebar Toggle
// document.addEventListener("DOMContentLoaded", function () {
//   const burgerBtn = document.querySelector(".burger-btn");
//   const sidebar = document.getElementById("sidebar");
//   const sidebarHide = document.querySelector(".sidebar-hide");

//   if (burgerBtn) {
//     burgerBtn.addEventListener("click", function (e) {
//       e.preventDefault();
//       sidebar.classList.toggle("active");
//     });
//   }

//   if (sidebarHide) {
//     sidebarHide.addEventListener("click", function (e) {
//       e.preventDefault();
//       sidebar.classList.remove("active");
//     });
//   }

//   // Close sidebar when clicking outside on mobile
//   document.addEventListener("click", function (event) {
//     const isClickInsideSidebar = sidebar.contains(event.target);
//     const isClickOnBurger = burgerBtn && burgerBtn.contains(event.target);

//     if (!isClickInsideSidebar && !isClickOnBurger && window.innerWidth < 1200) {
//       sidebar.classList.remove("active");
//     }
//   });
// });

// Auto dismiss alerts after 5 seconds
document.addEventListener("DOMContentLoaded", function () {
  const alerts = document.querySelectorAll(".alert");

  alerts.forEach(function (alert) {
    setTimeout(function () {
      const bsAlert = new bootstrap.Alert(alert);
      bsAlert.close();
    }, 5000);
  });
});

// Confirm delete
function confirmDelete(message) {
  return confirm(message || "Apakah Anda yakin ingin menghapus data ini?");
}

// Form validation helper
function validateForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return true;

  const requiredFields = form.querySelectorAll("[required]");
  let isValid = true;

  requiredFields.forEach(function (field) {
    if (!field.value.trim()) {
      field.classList.add("is-invalid");
      isValid = false;
    } else {
      field.classList.remove("is-invalid");
    }
  });

  return isValid;
}

// File upload preview
function previewImage(input, previewId) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();

    reader.onload = function (e) {
      const preview = document.getElementById(previewId);
      if (preview) {
        preview.src = e.target.result;
        preview.style.display = "block";
      }
    };

    reader.readAsDataURL(input.files[0]);
  }
}

// Format currency
function formatCurrency(amount) {
  return new Intl.NumberFormat("id-ID", {
    style: "currency",
    currency: "IDR",
    minimumFractionDigits: 0,
  }).format(amount);
}

// Format date
function formatDate(dateString, format = "id-ID") {
  const date = new Date(dateString);
  return date.toLocaleDateString(format, {
    year: "numeric",
    month: "long",
    day: "numeric",
  });
}

// Show loading overlay
function showLoading() {
  const overlay = document.createElement("div");
  overlay.id = "loading-overlay";
  overlay.innerHTML = `
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    `;
  overlay.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    `;
  document.body.appendChild(overlay);
}

function hideLoading() {
  const overlay = document.getElementById("loading-overlay");
  if (overlay) {
    overlay.remove();
  }
}

// Initialize tooltips
document.addEventListener("DOMContentLoaded", function () {
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
});

// Table search functionality
function searchTable(inputId, tableId) {
  const input = document.getElementById(inputId);
  const table = document.getElementById(tableId);

  if (!input || !table) return;

  input.addEventListener("keyup", function () {
    const filter = this.value.toUpperCase();
    const rows = table.querySelectorAll("tbody tr");

    rows.forEach(function (row) {
      const text = row.textContent || row.innerText;
      if (text.toUpperCase().indexOf(filter) > -1) {
        row.style.display = "";
      } else {
        row.style.display = "none";
      }
    });
  });
}

(function () {
  var burger = document.getElementById("burgerToggle") || document.getElementById("navbarBurger");
  if (burger) {
    burger.addEventListener("click", function (e) {
      e.preventDefault();
      var sidebar = document.getElementById("sidebar");
      if (sidebar) {
        sidebar.classList.toggle("active");
      }
    });
  }
})();
