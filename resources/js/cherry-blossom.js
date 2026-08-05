// 🌸 Cherry Blossom Falling Petals Engine
export function initCherryBlossom() {
  const container = document.getElementById('petal-container');
  if (!container) return;

  const petalCount = window.innerWidth < 768 ? 14 : 24;

  for (let i = 0; i < petalCount; i++) {
    createPetal(container);
  }
}

function createPetal(container) {
  const petal = document.createElement('div');
  petal.classList.add('petal');

  const size = Math.random() * 12 + 10; // 10px to 22px
  petal.style.width = `${size}px`;
  petal.style.height = `${size * 1.3}px`;
  petal.style.left = `${Math.random() * 100}%`;

  const duration = Math.random() * 6 + 7; // 7s to 13s
  const delay = Math.random() * 8;
  petal.style.animationDuration = `${duration}s`;
  petal.style.animationDelay = `${delay}s`;

  container.appendChild(petal);
}
