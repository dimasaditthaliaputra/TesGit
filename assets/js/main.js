// Smooth scrolling for navigation links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
  anchor.addEventListener("click", function (e) {
    const href = this.getAttribute("href")
    if (href !== "#") {
      e.preventDefault()
      const target = document.querySelector(href)
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start",
        })
      }
    }
  })
})

// Contact form submission
document.querySelector(".contact-form")?.addEventListener("submit", function (e) {
  e.preventDefault()
  alert("Thank you for your message! We will get back to you soon.")
  this.reset()
})

// Add scroll animation
const observerOptions = {
  threshold: 0.1,
  rootMargin: "0px 0px -100px 0px",
}

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add("fade-in-up")
      observer.unobserve(entry.target)
    }
  })
}, observerOptions)

// Observe elements
document.querySelectorAll(".card, .team-card, .news-card, .pilar-card").forEach((el) => {
  observer.observe(el)
})

// Mobile menu close on link click
document.querySelectorAll(".navbar-nav a").forEach((link) => {
  link.addEventListener("click", () => {
    const navbar = document.querySelector(".navbar-collapse")
    if (navbar.classList.contains("show")) {
      document.querySelector(".navbar-toggler").click()
    }
  })
})