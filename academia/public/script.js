const menuToggle = document.querySelector(".menu-toggle");
const navLinks = document.querySelector("#navLinks");
const planButtons = document.querySelectorAll(".plan-button");
const planFeedback = document.querySelector(".plan-feedback");
const tabs = document.querySelectorAll(".tab");
const schedulePanel = document.querySelector("#schedulePanel");
const bookingForm = document.querySelector("#bookingForm");

const schedules = {
  manha: [
    ["06:30", "Funcional express"],
    ["08:00", "Pilates"],
    ["10:00", "Cardio training"]
  ],
  tarde: [
    ["14:00", "Musculação orientada"],
    ["16:00", "Personal em pequenos grupos"],
    ["17:30", "Treino de mobilidade"]
  ],
  noite: [
    ["18:30", "Aulas coletivas"],
    ["20:00", "Funcional avançado"],
    ["21:00", "Cardio performance"]
  ]
};

function closeMenu() {
  menuToggle.classList.remove("active");
  navLinks.classList.remove("open");
  menuToggle.setAttribute("aria-expanded", "false");
  document.body.classList.remove("menu-open");
}

menuToggle.addEventListener("click", () => {
  const isOpen = navLinks.classList.toggle("open");
  menuToggle.classList.toggle("active", isOpen);
  menuToggle.setAttribute("aria-expanded", String(isOpen));
  document.body.classList.toggle("menu-open", isOpen);
});

navLinks.querySelectorAll("a").forEach((link) => {
  link.addEventListener("click", closeMenu);
});

planButtons.forEach((button) => {
  button.addEventListener("click", () => {
    document.querySelectorAll(".plan").forEach((plan) => plan.classList.remove("selected"));
    button.closest(".plan").classList.add("selected");
    planFeedback.textContent = `Plano ${button.dataset.plan} selecionado. Agende uma aula experimental para conversar com a equipe.`;
    document.querySelector("#contato").scrollIntoView({ behavior: "smooth", block: "start" });
  });
});

tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    tabs.forEach((item) => {
      item.classList.remove("active");
      item.setAttribute("aria-selected", "false");
    });

    tab.classList.add("active");
    tab.setAttribute("aria-selected", "true");

    schedulePanel.innerHTML = schedules[tab.dataset.tab]
      .map(([time, title]) => `<p><strong>${time}</strong> ${title}</p>`)
      .join("");
  });
});

const bookingDate = bookingForm.elements.namedItem("data");
const today = new Date();
bookingDate.min = [
  today.getFullYear(),
  String(today.getMonth() + 1).padStart(2, "0"),
  String(today.getDate()).padStart(2, "0")
].join("-");
