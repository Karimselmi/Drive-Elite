const navbar = document.getElementById("navbar");
if (navbar) {
  window.addEventListener("scroll", () => {
    if (window.scrollY > 50) navbar.classList.add("scrolled");
    else navbar.classList.remove("scrolled");
  });
}

const hamburger = document.getElementById("hamburger");
const mobileMenu = document.getElementById("mobileMenu");
if (hamburger && mobileMenu) {
  hamburger.addEventListener("click", () => {
    mobileMenu.classList.toggle("open");
  });
}

const flash = document.getElementById("flashMsg");
if (flash) setTimeout(() => flash.remove(), 5000);

const startDateInput = document.getElementById("start_date");
const endDateInput = document.getElementById("end_date");
const pricePerDay = parseFloat(
  document.getElementById("price_per_day")?.value || 0,
);
const totalDisplay = document.getElementById("totalDisplay");
const daysDisplay = document.getElementById("daysDisplay");
const totalInput = document.getElementById("total_price_input");

function calcBooking() {
  if (!startDateInput || !endDateInput || !pricePerDay) return;
  const start = new Date(startDateInput.value);
  const end = new Date(endDateInput.value);
  if (isNaN(start) || isNaN(end) || end <= start) {
    if (totalDisplay) totalDisplay.textContent = "—";
    if (daysDisplay) daysDisplay.textContent = "0";
    return;
  }
  const days = Math.ceil((end - start) / 86400000);
  const total = days * pricePerDay;
  if (daysDisplay) daysDisplay.textContent = days;
  if (totalDisplay) totalDisplay.textContent = total.toFixed(2) + " DT";
  if (totalInput) totalInput.value = total.toFixed(2);
}

if (startDateInput) {
  const today = new Date().toISOString().split("T")[0];
  startDateInput.min = today;
  startDateInput.addEventListener("change", () => {
    endDateInput.min = startDateInput.value;
    calcBooking();
  });
  endDateInput.addEventListener("change", calcBooking);
}

const filterBtns = document.querySelectorAll(".filter-btn[data-filter]");
const carCards = document.querySelectorAll(".car-card[data-category]");

filterBtns.forEach((btn) => {
  btn.addEventListener("click", () => {
    filterBtns.forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");
    const filter = btn.dataset.filter;
    carCards.forEach((card) => {
      if (filter === "all" || card.dataset.category === filter) {
        card.style.display = "";
      } else {
        card.style.display = "none";
      }
    });
  });
});

const carSearch = document.getElementById("carSearch");
if (carSearch) {
  carSearch.addEventListener("input", () => {
    const q = carSearch.value.toLowerCase();
    carCards.forEach((card) => {
      const name =
        card.querySelector(".car-name")?.textContent.toLowerCase() || "";
      const brand =
        card.querySelector(".car-brand")?.textContent.toLowerCase() || "";
      card.style.display = name.includes(q) || brand.includes(q) ? "" : "none";
    });
  });
}

const profileNavLinks = document.querySelectorAll(
  ".profile-nav-link[data-tab]",
);
const profileSections = document.querySelectorAll(".profile-section[data-tab]");

profileNavLinks.forEach((link) => {
  link.addEventListener("click", () => {
    const tab = link.dataset.tab;
    profileNavLinks.forEach((l) => l.classList.remove("active"));
    profileSections.forEach((s) => s.classList.remove("active"));
    link.classList.add("active");
    document
      .querySelector(`.profile-section[data-tab="${tab}"]`)
      ?.classList.add("active");
  });
});

function confirmDelete(msg) {
  return confirm(msg || "Are you sure? This cannot be undone.");
}

const ratingInputs = document.querySelectorAll(".star-input");
ratingInputs.forEach((input) => {
  input.addEventListener("mouseenter", () => {
    const val = parseInt(input.dataset.val);
    ratingInputs.forEach((r, i) => {
      r.style.color = i < val ? "#e8c84a" : "";
    });
  });
  input.addEventListener("click", () => {
    const val = parseInt(input.dataset.val);
    document.getElementById("ratingValue").value = val;
    ratingInputs.forEach((r, i) => {
      r.classList.toggle("selected", i < val);
    });
  });
});

const imgInput = document.getElementById("carImgUpload");
const imgPreview = document.getElementById("carImgPreview");
if (imgInput && imgPreview) {
  imgInput.addEventListener("change", () => {
    const file = imgInput.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = (e) => {
        imgPreview.src = e.target.result;
        imgPreview.style.display = "block";
      };
      reader.readAsDataURL(file);
    }
  });
}

const revealEls = document.querySelectorAll(
  ".car-card, .feature-card, .stat-card, .testimonial-card",
);
const observer = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = "1";
        entry.target.style.transform = "translateY(0)";
        observer.unobserve(entry.target);
      }
    });
  },
  { threshold: 0.1 },
);

revealEls.forEach((el, i) => {
  el.style.opacity = "0";
  el.style.transform = "translateY(20px)";
  el.style.transition = `opacity 0.5s ease ${i * 0.05}s, transform 0.5s ease ${i * 0.05}s`;
  observer.observe(el);
});
