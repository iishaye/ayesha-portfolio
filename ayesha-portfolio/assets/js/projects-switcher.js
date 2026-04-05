document.addEventListener("DOMContentLoaded", () => {
  const items = Array.from(document.querySelectorAll(".project-feature"));
  const pagerNumbers = document.getElementById("projectsPagerNumbers");
  const pagerNext = document.getElementById("projectsPagerNext");

  if (!items.length || !pagerNumbers || !pagerNext) return;

  const MAX_VISIBLE_NUMBERS = 9;
  let currentIndex = 0;

  function showProject(index) {
    items.forEach((item, i) => {
      item.classList.toggle("is-active", i === index);
    });
    renderPager();
  }

  function renderPager() {
    const batchStart = Math.floor(currentIndex / MAX_VISIBLE_NUMBERS) * MAX_VISIBLE_NUMBERS;
    const remaining = items.length - batchStart;
    const visibleCount = Math.min(MAX_VISIBLE_NUMBERS, remaining);

    pagerNumbers.innerHTML = "";

    for (let i = 0; i < visibleCount; i++) {
      const actualIndex = batchStart + i;
      const button = document.createElement("button");

      button.type = "button";
      button.className = "projects-page-num";
      button.textContent = i + 1;

      if (actualIndex === currentIndex) {
        button.classList.add("is-active");
      }

      button.addEventListener("click", () => {
        currentIndex = actualIndex;
        showProject(currentIndex);
      });

      pagerNumbers.appendChild(button);
    }
  }

  pagerNext.addEventListener("click", () => {
    currentIndex = (currentIndex + 1) % items.length;
    showProject(currentIndex);
  });

  showProject(currentIndex);
});
