// Pengatur modal konfirmasi hapus: tahan submit form dulu sampai user klik "Ya, Hapus"
(() => {
  const modal = document.getElementById("delete-confirm-modal");
  const titleEl = document.getElementById("delete-confirm-title");
  const messageEl = document.getElementById("delete-confirm-message");
  const closeX = document.getElementById("delete-confirm-close-x");
  const cancelBtn = document.getElementById("delete-confirm-cancel");
  const submitBtn = document.getElementById("delete-confirm-submit");

  if (!modal || !titleEl || !messageEl || !submitBtn) return;

  const DEFAULT_TITLE = "Konfirmasi Penghapusan";
  const DEFAULT_MESSAGE = "Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.";
  const DEFAULT_BUTTON = "Ya, Hapus";

  let pendingForm = null;
  let lastTriggerEl = null;

  function openModal(form, triggerEl) {
    pendingForm = form;
    lastTriggerEl = triggerEl || null;

    const customTitle = (triggerEl && triggerEl.getAttribute("data-confirm-title"))
      || form.getAttribute("data-confirm-title")
      || DEFAULT_TITLE;
    const customMessage = (triggerEl && triggerEl.getAttribute("data-confirm-message"))
      || form.getAttribute("data-confirm-message")
      || DEFAULT_MESSAGE;
    const customButton = (triggerEl && triggerEl.getAttribute("data-confirm-button"))
      || form.getAttribute("data-confirm-button")
      || DEFAULT_BUTTON;

    titleEl.textContent = customTitle;
    messageEl.textContent = customMessage;
    submitBtn.textContent = customButton;

    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.body.classList.add("overflow-hidden");

    if (cancelBtn) {
      cancelBtn.focus();
    }
  }

  function closeModal() {
    pendingForm = null;
    modal.classList.add("hidden");
    modal.classList.remove("flex");
    document.body.classList.remove("overflow-hidden");

    if (lastTriggerEl && typeof lastTriggerEl.focus === "function") {
      lastTriggerEl.focus();
    }
    lastTriggerEl = null;
  }

  document.addEventListener("submit", (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement)) return;

    const submitter = event.submitter instanceof HTMLElement ? event.submitter : null;
    const requiresConfirm = form.hasAttribute("data-delete-confirm")
      || (submitter !== null && submitter.hasAttribute("data-delete-confirm"));

    if (!requiresConfirm) return;

    event.preventDefault();
    openModal(form, submitter);
  });

  submitBtn.addEventListener("click", () => {
    if (!pendingForm) return;
    const formToSubmit = pendingForm;
    pendingForm = null;
    lastTriggerEl = null;
    modal.classList.add("hidden");
    modal.classList.remove("flex");
    document.body.classList.remove("overflow-hidden");
    HTMLFormElement.prototype.submit.call(formToSubmit);
  });

  if (closeX) closeX.addEventListener("click", closeModal);
  if (cancelBtn) cancelBtn.addEventListener("click", closeModal);

  modal.addEventListener("click", (event) => {
    if (event.target === modal) {
      closeModal();
    }
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !modal.classList.contains("hidden")) {
      closeModal();
    }
  });
})();
