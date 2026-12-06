// Buka-tutup sidebar dasbor Volunteer di layar HP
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

// Salin kode reward ke clipboard dan kasih efek warna sebentar biar kelihatan berhasil disalin
document.querySelectorAll(".copy-code-btn").forEach((btn) => {
  btn.addEventListener("click", () => {
    const code = btn.getAttribute("data-copy");
    if (navigator.clipboard && code) {
      navigator.clipboard.writeText(code).catch(() => {});
    }
    btn.classList.add("text-forest", "bg-lime-accent/60");
    setTimeout(() => {
      btn.classList.remove("text-forest", "bg-lime-accent/60");
    }, 1200);
  });
});
