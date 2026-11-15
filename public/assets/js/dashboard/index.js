// Buka-tutup sidebar dasbor di layar mobile
const sidebar = document.getElementById("sidebar");
const backdrop = document.getElementById("sidebar-backdrop");
const openBtn = document.getElementById("sidebar-open-btn");
const closeBtn = document.getElementById("sidebar-close-btn");

function toggleSidebar(show) {
  if (!sidebar || !backdrop) return;
  sidebar.classList.toggle("-translate-x-full", !show);
  backdrop.classList.toggle("hidden", !show);
  if (openBtn) openBtn.setAttribute("aria-expanded", String(show));
}

if (openBtn) openBtn.addEventListener("click", () => toggleSidebar(true));
if (closeBtn) closeBtn.addEventListener("click", () => toggleSidebar(false));
if (backdrop) backdrop.addEventListener("click", () => toggleSidebar(false));
