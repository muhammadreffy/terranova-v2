// Pilih kartu peran (Volunteer atau Partner) lalu simpan pilihannya ke input hidden role_choice
const roleCards = document.querySelectorAll(".role-card");
const roleChoiceInput = document.getElementById("role-choice-input");

function selectRoleCard(selectedCard) {
  const roleValue = selectedCard.getAttribute("data-role-card") || "volunteer";
  if (roleChoiceInput) {
    roleChoiceInput.value = roleValue;
  }

  roleCards.forEach((card) => {
    const isSelected = card === selectedCard;
    card.setAttribute("aria-checked", String(isSelected));
    card.classList.toggle("border-forest", isSelected);
    card.classList.toggle("bg-bento/60", isSelected);
    card.classList.toggle("border-black/8", !isSelected);
    card.classList.toggle("bg-canvas", !isSelected);

    const iconBox = card.querySelector(".role-icon-box");
    const checkCircle = card.querySelector(".role-check");
    const checkSvg = checkCircle ? checkCircle.querySelector("svg") : null;

    if (iconBox) {
      iconBox.className = isSelected
        ? "w-10 h-10 rounded-xl bg-forest text-lime-accent flex items-center justify-center shadow-2xs role-icon-box transition-colors"
        : "w-10 h-10 rounded-xl bg-surface border border-black/6 text-forest flex items-center justify-center shadow-2xs role-icon-box transition-colors";
    }

    if (checkCircle && checkSvg) {
      checkCircle.className = isSelected
        ? "role-check w-5 h-5 rounded-full bg-forest text-lime-accent flex items-center justify-center"
        : "role-check w-5 h-5 rounded-full border-2 border-sage-bar bg-surface flex items-center justify-center";
      checkSvg.classList.toggle("hidden", !isSelected);
    }
  });
}

roleCards.forEach((card) => {
  card.addEventListener("click", () => selectRoleCard(card));
  card.addEventListener("keydown", (e) => {
    if (e.key === "Enter" || e.key === " ") {
      e.preventDefault();
      selectRoleCard(card);
    }
  });
});

// Atur kotak input OTP 6 digit: cuma boleh angka, auto pindah kotak, hapus mundur, tempel (paste), dan gabung saat kirim
const otpBoxes = Array.from(document.querySelectorAll(".otp-box"));
const otpCombinedInput = document.getElementById("otp-combined-input");
const verifyOtpForm = document.getElementById("form-verify-otp");

function syncOtpBoxStyle(box) {
  if (box.value.length === 1) {
    box.classList.add("border-2", "border-forest");
    box.classList.remove("border", "border-black/15");
  } else {
    box.classList.remove("border-2", "border-forest");
    box.classList.add("border", "border-black/15");
  }
}

function syncCombinedOtp() {
  if (otpCombinedInput) {
    otpCombinedInput.value = otpBoxes.map((box) => box.value).join("");
  }
}

otpBoxes.forEach((box, idx) => {
  box.addEventListener("input", (e) => {
    const digitsOnly = e.target.value.replace(/\D/g, "");
    e.target.value = digitsOnly.slice(-1);
    syncOtpBoxStyle(e.target);
    syncCombinedOtp();

    if (e.target.value.length === 1 && idx < otpBoxes.length - 1) {
      otpBoxes[idx + 1].focus();
    }
  });

  box.addEventListener("keydown", (e) => {
    if (e.key === "Backspace" && e.target.value === "" && idx > 0) {
      otpBoxes[idx - 1].focus();
    }
  });

  box.addEventListener("paste", (e) => {
    const pasted = (e.clipboardData || window.clipboardData).getData("text");
    const digits = pasted.replace(/\D/g, "").slice(0, otpBoxes.length);
    if (!digits) {
      return;
    }

    e.preventDefault();
    otpBoxes.forEach((targetBox, i) => {
      targetBox.value = digits[i] || "";
      syncOtpBoxStyle(targetBox);
    });
    syncCombinedOtp();

    const focusIdx = Math.min(digits.length, otpBoxes.length - 1);
    otpBoxes[focusIdx].focus();
  });
});

if (verifyOtpForm) {
  verifyOtpForm.addEventListener("submit", () => {
    syncCombinedOtp();
  });
}

// Hitung mundur masa berlaku OTP dan matikan tombol "Kirim ulang kode" selama waktunya masih jalan
const countdownEl = document.getElementById("otp-countdown");
const resendBtn = document.getElementById("btn-resend-otp");
const expiresAttr =
  (resendBtn && resendBtn.getAttribute("data-expires-at")) ||
  (countdownEl && countdownEl.getAttribute("data-expires-at")) ||
  "0";
const expiresAt = parseInt(expiresAttr, 10);

if (expiresAt > 0 && (countdownEl || resendBtn)) {
  let timerId = null;

  const updateCountdown = () => {
    const remaining = Math.max(0, expiresAt - Math.floor(Date.now() / 1000));
    const minutes = String(Math.floor(remaining / 60)).padStart(2, "0");
    const seconds = String(remaining % 60).padStart(2, "0");
    const formatted = `${minutes}:${seconds}`;

    if (countdownEl) {
      countdownEl.textContent = formatted;
      countdownEl.classList.toggle("text-red-600", remaining === 0);
    }

    if (resendBtn) {
      if (remaining > 0) {
        resendBtn.disabled = true;
        resendBtn.textContent = `Kirim ulang kode (${formatted})`;
      } else {
        resendBtn.disabled = false;
        resendBtn.textContent = "Kirim ulang kode";
      }
    }

    if (remaining === 0 && timerId !== null) {
      clearInterval(timerId);
    }
  };

  updateCountdown();
  timerId = setInterval(updateCountdown, 1000);
}
