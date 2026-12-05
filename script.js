var swiper = new Swiper(".mySwiper", {
  loop: true,

  spaceBetween: 30,

  effect: "fade",

  speed: 1200,

  autoplay: {
    delay: 2000,
    disableOnInteraction: false,
  },

  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
});

//services

const servicesSwiper = new Swiper(".Services_mySwiper", {
  loop: true,

  spaceBetween: 20,

  slidesPerView: 1,

  pagination: {
    el: ".Services_mySwiper .swiper-pagination",
    clickable: true,
  },

  navigation: {
    nextEl: ".Services_mySwiper .next_btn",
    prevEl: ".Services_mySwiper .prev_btn",
  },

  breakpoints: {
    768: {
      slidesPerView: 2,
    },

    992: {
      slidesPerView: 3,
    },
  },
});

// sidebar toggle

const sidebar = document.querySelector(".admin-sidebar");

const toggleBtn = document.getElementById("sidebarToggle");
const closeBtn = document.getElementById("sidebarClose");
const overlay = document.getElementById("sidebarOverlay");

function openSidebar() {
  sidebar.classList.add("show");
  overlay.classList.add("show");
}

function closeSidebar() {
  sidebar.classList.remove("show");
  overlay.classList.remove("show");
}

toggleBtn.addEventListener("click", openSidebar);

closeBtn.addEventListener("click", closeSidebar);

overlay.addEventListener("click", closeSidebar);

// Close sidebar after clicking a navigation link
document.querySelectorAll(".sidebar-link").forEach((link) => {
  link.addEventListener("click", closeSidebar);
});

const sidebarLinks = document.querySelectorAll(".sidebar-link");

const currentPage = window.location.pathname.split("/").pop();

sidebarLinks.forEach((link) => {
  const linkPage = link.getAttribute("href");

  if (linkPage === currentPage) {
    link.classList.add("active");
  } else {
    link.classList.remove("active");
  }
});
