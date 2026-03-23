document.addEventListener("DOMContentLoaded", function () {
  // Day tab switching
  const dayTabs = document.querySelectorAll(".day-tab");
  const scheduleCovers = document.querySelectorAll(".schedule-cover");

  dayTabs.forEach((tab) => {
    tab.addEventListener("click", function () {
      const targetDay = this.getAttribute("data-day");

      // Update active tab
      dayTabs.forEach((t) => t.classList.remove("active"));
      this.classList.add("active");

      // Show corresponding schedule
      scheduleCovers.forEach((schedule) => {
        schedule.classList.remove("active-day");
        if (schedule.id === targetDay) {
          schedule.classList.add("active-day");
        }
      });
    });
  });

  // Schedule item accordion functionality
  const scheduleItems = document.querySelectorAll(".schedule-cover li");

  scheduleItems.forEach((item) => {
    const header = item.querySelector(".schedule-header");

    header.addEventListener("click", function () {
      // Close all other items
      scheduleItems.forEach((otherItem) => {
        if (otherItem !== item) {
          otherItem.classList.remove("active");
        }
      });

      // Toggle current item
      item.classList.toggle("active");
    });
  });
});
