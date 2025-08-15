function showMenu() {
  document.querySelector('.hero').style.display = 'none';
  document.getElementById('menu').classList.remove('hidden');
}

function showSection(id) {
  document.getElementById('menu').classList.add('hidden');
  document.querySelectorAll('.section').forEach(sec => sec.classList.add('hidden'));
  document.getElementById(id).classList.remove('hidden');
}

function goBack() {
  document.querySelectorAll('.section').forEach(sec => sec.classList.add('hidden'));
  document.getElementById('menu').classList.remove('hidden');
}


 const counters = document.querySelectorAll('.count');

  counters.forEach(counter => {
    counter.innerText = '0';

    const updateCount = () => {
      const target = +counter.getAttribute('data-target');
      const current = +counter.innerText;
      const increment = Math.ceil(target / 100); // Speed control

      if (current < target) {
        counter.innerText = `${current + increment}`;
        setTimeout(updateCount, 20); // Delay for smoothness
      } else {
        counter.innerText = target;
      }
    };

    updateCount();
  });

document.addEventListener("DOMContentLoaded", () => {
  const cards = document.querySelectorAll(".teaching-card");

  cards.forEach((card) => {
    const desc = card.querySelector(".teaching-desc");
    const closeBtn = card.querySelector(".close-btn");

    card.addEventListener("click", () => {
      cards.forEach((c) => c.classList.remove("active")); // remove from others
      card.classList.add("active"); // show current
    });

    if (closeBtn) {
      closeBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        card.classList.remove("active");
      });
    }
  });
});
