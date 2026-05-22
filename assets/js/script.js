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

const carsData = [
  {
    id: 1,
    brand: "Renault",
    name: "Clio 5",
    category: "economy",
    price_per_day: 80,
    seats: 5,
    transmission: "manuelle",
    fuel: "essence",
    image: "clio5.jpg",
    available: true,
    rating: 4.5,
  },
  {
    id: 2,
    brand: "Volkswagen",
    name: "Golf 8",
    category: "compact",
    price_per_day: 120,
    seats: 5,
    transmission: "automatique",
    fuel: "diesel",
    image: "golf8.jpg",
    available: true,
    rating: 4.7,
  },
  {
    id: 3,
    brand: "Mercedes",
    name: "Classe C",
    category: "luxury",
    price_per_day: 250,
    seats: 5,
    transmission: "automatique",
    fuel: "essence",
    image: "classe_c.jpg",
    available: false,
    rating: 4.9,
  },
  {
    id: 4,
    brand: "Dacia",
    name: "Sandero",
    category: "economy",
    price_per_day: 60,
    seats: 5,
    transmission: "manuelle",
    fuel: "essence",
    image: "sandero.jpg",
    available: true,
    rating: 4.2,
  },
  {
    id: 5,
    brand: "Toyota",
    name: "RAV4",
    category: "suv",
    price_per_day: 200,
    seats: 5,
    transmission: "automatique",
    fuel: "hybride",
    image: "rav4.jpg",
    available: true,
    rating: 4.8,
  },
  {
    id: 6,
    brand: "Peugeot",
    name: "208",
    category: "economy",
    price_per_day: 75,
    seats: 5,
    transmission: "manuelle",
    fuel: "essence",
    image: "208.jpg",
    available: true,
    rating: 4.3,
  },
  {
    id: 7,
    brand: "BMW",
    name: "Série 5",
    category: "luxury",
    price_per_day: 300,
    seats: 5,
    transmission: "automatique",
    fuel: "diesel",
    image: "serie5.jpg",
    available: true,
    rating: 4.9,
  },
  {
    id: 8,
    brand: "Hyundai",
    name: "Tucson",
    category: "suv",
    price_per_day: 170,
    seats: 5,
    transmission: "automatique",
    fuel: "diesel",
    image: "tucson.jpg",
    available: false,
    rating: 4.6,
  },
];

const availableCars = carsData.filter((car) => car.available === true);

const carsSortedByPrice = [...carsData].sort(
  (a, b) => a.price_per_day - b.price_per_day,
);

const findCarById = (id) => carsData.find((car) => car.id === id);

const avgPrice =
  carsData.reduce((sum, car) => sum + car.price_per_day, 0) / carsData.length;

async function fetchCarsFromAPI() {
  try {
    const response = await fetch(
      "https://jsonplaceholder.typicode.com/posts?_limit=5",
    );

    if (!response.ok) {
      throw new Error(`Erreur HTTP : ${response.status}`);
    }

    const data = await response.json();

    console.log("Données reçues depuis l'API :", data);
    return data;
  } catch (error) {
    console.error("Erreur lors de l'appel API :", error.message);
    return null;
  }
}
async function postReservationToAPI(reservationData) {
  try {
    const response = await fetch("https://jsonplaceholder.typicode.com/posts", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify(reservationData),
    });

    if (!response.ok) {
      throw new Error(`Erreur HTTP : ${response.status}`);
    }

    const result = await response.json();
    console.log("Réservation envoyée avec succès :", result);
    return result;
  } catch (error) {
    console.error("Erreur lors de l'envoi de la réservation :", error.message);
    return null;
  }
}
fetchCarsFromAPI();

postReservationToAPI({
  car_id: carsData[0].id,
  car_name: carsData[0].name,
  brand: carsData[0].brand,
  price_per_day: carsData[0].price_per_day,
  start_date: "2025-06-01",
  end_date: "2025-06-05",
  total_price: carsData[0].price_per_day * 4,
  user_id: 1,
});
