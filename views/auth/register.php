<?php

declare(strict_types=1);

require __DIR__ . '/../layouts/header.php';
?>
<div
  class="fixed inset-0 hero-grid-bg pointer-events-none z-0"
  aria-hidden="true">
</div>

<header
  class="relative z-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5 pb-3">
  <div class="flex items-center justify-between">
    <a
      href="/index.php"
      class="inline-flex items-center gap-2.5 group focus:outline-none">
      <div
        class="w-9 h-9 rounded-xl bg-forest flex items-center justify-center shadow-xs group-hover:bg-forest-hover transition-colors">
        <svg
          class="w-5 h-5 text-lime-accent"
          viewBox="0 0 24 24"
          fill="currentColor"
          aria-hidden="true">
          <path
            d="M17.657 4.343a1 1 0 0 1 .282.905c-.445 3.116-1.89 5.792-4.293 7.826a11.95 11.95 0 0 1-4.889 2.464l-1.343 1.343a1 1 0 1 1-1.414-1.414l1.39-1.39C6.122 10.618 7.51 6.72 10.757 4.62c1.995-1.29 4.44-1.577 6.9-.277ZM11.83 6.302c-2.31 1.494-3.368 4.19-2.592 6.817a9.957 9.957 0 0 0 3.12-1.768c1.9-1.608 3.105-3.733 3.553-6.212-1.454-.216-2.856.37-4.08 1.163Z" />
          <path
            d="M13.5 18.75a.75.75 0 0 0 0-1.5H9.75a.75.75 0 0 0 0 1.5h3.75Z" />
        </svg>
      </div>
      <span class="text-xl font-extrabold tracking-tight text-ink">Terranova</span>
    </a>

    <a
      href="/index.php"
      class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-surface/80 backdrop-blur-xs border border-black/8 text-xs sm:text-sm font-semibold text-ink/80 hover:text-forest hover:bg-surface transition-all shadow-2xs">
      <svg
        class="w-4 h-4 text-muted"
        fill="none"
        viewBox="0 0 24 24"
        stroke-width="2"
        stroke="currentColor"
        aria-hidden="true">
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
      </svg>
      <span>Kembali ke Beranda</span>
    </a>
  </div>
</header>

<div
  class="relative z-10 flex-1 flex items-center justify-center w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
  <div
    class="w-full grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-stretch">
    <div class="lg:col-span-7 flex">
      <div
        class="w-full bg-surface rounded-3xl p-6 sm:p-10 lg:p-11 border border-black/6 shadow-xs flex flex-col justify-between">
        <div>
          <div
            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-bento border border-black/10 mb-6">
            <svg
              class="w-3.5 h-3.5 text-forest"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="2.2"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
            <span
              class="text-[11px] font-bold tracking-widest uppercase text-forest">REGISTRASI TANPA PASSWORD</span>
          </div>

          <h1
            class="text-2xl sm:text-3xl md:text-[34px] font-extrabold tracking-tight text-ink leading-[1.2]">
            Buat akun baru di
            <span class="relative inline-block z-10">
              Terranova
              <span
                class="absolute left-0 right-0 bottom-1 h-3 bg-lime-accent -z-10 rounded-xs"
                aria-hidden="true"></span>
            </span>
          </h1>

          <p class="mt-3 text-xs sm:text-sm text-muted leading-relaxed">
            Cukup gunakan alamat email aktif. Kami akan mengirimkan kode OTP
            untuk verifikasi instan tanpa perlu mengingat kata sandi.
          </p>

          <?php
          $isStep1         = ((int) ($step ?? 1)) === 1;
          $isVolunteer     = ($selectedRoleChoice ?? 'volunteer') === 'volunteer';
          $tabActiveClass  = 'flex items-center justify-center px-2.5 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all bg-surface text-ink shadow-2xs border border-black/6 text-center';
          $tabPassiveClass = 'flex items-center justify-center px-2.5 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all text-muted text-center';
          ?>

          <div
            class="mt-7 p-1.5 rounded-2xl bg-bento border border-black/5 grid grid-cols-2 gap-1.5"
            role="tablist"
            aria-label="Tahap Registrasi">
            <div
              id="tab-btn-step1"
              role="tab"
              aria-selected="<?= $isStep1 ? 'true' : 'false' ?>"
              aria-controls="panel-step1"
              class="<?= $isStep1 ? $tabActiveClass : $tabPassiveClass ?>">
              <span>1. Email &amp; Peran</span>
            </div>

            <div
              id="tab-btn-step2"
              role="tab"
              aria-selected="<?= !$isStep1 ? 'true' : 'false' ?>"
              aria-controls="panel-step2"
              class="<?= !$isStep1 ? $tabActiveClass : $tabPassiveClass ?>">
              <span>2. Verifikasi OTP</span>
            </div>
          </div>

          <?php if (!empty($flashError)): ?>
            <div
              role="alert"
              class="mt-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs sm:text-sm font-medium flex items-start gap-2.5">
              <svg class="w-4 h-4 text-red-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
              </svg>
              <span><?= e($flashError) ?></span>
            </div>
          <?php endif; ?>

          <?php if (!empty($flashSuccess)): ?>
            <div
              role="status"
              class="mt-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-medium flex items-start gap-2.5">
              <svg class="w-4 h-4 text-forest shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
              </svg>
              <span><?= e($flashSuccess) ?></span>
            </div>
          <?php endif; ?>

          <!-- TAHAP 1 VIEW: PILIHAN PERAN & ALAMAT EMAIL -->
          <form
            id="panel-step1"
            action="/register.php"
            method="POST"
            role="tabpanel"
            aria-labelledby="tab-btn-step1"
            class="<?= $isStep1 ? '' : 'hidden ' ?>mt-7 space-y-6">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="send_otp">
            <input type="hidden" name="role_choice" id="role-choice-input" value="<?= e($selectedRoleChoice ?? 'volunteer') ?>">

            <div>
              <div class="flex items-center justify-between mb-3">
                <label class="block text-xs sm:text-sm font-bold text-ink">
                  Pilih Peran / Jenis Akun
                </label>
                <span class="text-[11px] font-medium text-muted">Langkah 1 dari 2</span>
              </div>

              <div
                class="grid grid-cols-1 sm:grid-cols-2 gap-3.5"
                role="radiogroup"
                aria-label="Pilihan Peran Akun">
                <!-- Role Card 1: Volunteer -->
                <div
                  data-role-card="volunteer"
                  role="radio"
                  aria-checked="<?= $isVolunteer ? 'true' : 'false' ?>"
                  tabindex="0"
                  class="role-card group relative rounded-2xl p-4 border-2 <?= $isVolunteer ? 'border-forest bg-bento/60' : 'border-black/8 bg-canvas hover:border-forest/40' ?> transition-all cursor-pointer select-none flex flex-col justify-between">
                  <div>
                    <div
                      class="flex items-start justify-between gap-2 mb-3">
                      <div
                        class="w-10 h-10 rounded-xl <?= $isVolunteer ? 'bg-forest text-lime-accent' : 'bg-surface border border-black/6 text-forest' ?> flex items-center justify-center shadow-2xs role-icon-box transition-colors">
                        <svg
                          class="w-5 h-5"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke-width="2"
                          stroke="currentColor"
                          aria-hidden="true">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                      </div>

                      <div
                        class="role-check w-5 h-5 rounded-full <?= $isVolunteer ? 'bg-forest text-lime-accent' : 'border-2 border-sage-bar bg-surface' ?> flex items-center justify-center">
                        <svg
                          class="w-3.5 h-3.5 <?= $isVolunteer ? '' : 'hidden' ?>"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke-width="3"
                          stroke="currentColor">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                      </div>
                    </div>

                    <div class="flex items-center gap-2">
                      <h2 class="text-sm font-bold text-ink">Volunteer</h2>
                      <span
                        class="px-2 py-0.5 rounded-md bg-lime-accent/60 text-forest text-[10px] font-extrabold">
                        Masyarakat
                      </span>
                    </div>

                    <p class="mt-1.5 text-xs text-muted leading-relaxed">
                      Ikuti aksi lingkungan, raih poin, naik Level 1+, &amp;
                      tukar reward.
                    </p>
                  </div>
                </div>

                <!-- Role Card 2: Partner / Mitra Bisnis -->
                <div
                  data-role-card="partner"
                  role="radio"
                  aria-checked="<?= !$isVolunteer ? 'true' : 'false' ?>"
                  tabindex="0"
                  class="role-card group relative rounded-2xl p-4 border-2 <?= !$isVolunteer ? 'border-forest bg-bento/60' : 'border-black/8 bg-canvas hover:border-forest/40' ?> transition-all cursor-pointer select-none flex flex-col justify-between">
                  <div>
                    <div
                      class="flex items-start justify-between gap-2 mb-3">
                      <div
                        class="w-10 h-10 rounded-xl <?= !$isVolunteer ? 'bg-forest text-lime-accent' : 'bg-surface border border-black/6 text-forest' ?> flex items-center justify-center shadow-2xs role-icon-box transition-colors">
                        <svg
                          class="w-5 h-5"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke-width="2"
                          stroke="currentColor"
                          aria-hidden="true">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72" />
                        </svg>
                      </div>

                      <div
                        class="role-check w-5 h-5 rounded-full <?= !$isVolunteer ? 'bg-forest text-lime-accent' : 'border-2 border-sage-bar bg-surface' ?> flex items-center justify-center">
                        <svg
                          class="w-3.5 h-3.5 <?= !$isVolunteer ? '' : 'hidden' ?>"
                          fill="none"
                          viewBox="0 0 24 24"
                          stroke-width="3"
                          stroke="currentColor">
                          <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                      </div>
                    </div>

                    <div class="flex items-center gap-2">
                      <h2 class="text-sm font-bold text-ink">Partner</h2>
                      <span
                        class="px-2 py-0.5 rounded-md bg-bento border border-black/10 text-muted text-[10px] font-bold">
                        Mitra Bisnis
                      </span>
                    </div>

                    <p class="mt-1.5 text-xs text-muted leading-relaxed">
                      Ajukan kegiatan hijau &amp; katalog reward mitra
                      (verifikasi Admin).
                    </p>
                  </div>
                </div>
              </div>
            </div>

            <div>
              <label
                for="email-input"
                class="block text-xs sm:text-sm font-bold text-ink mb-2">
                Alamat Email
              </label>
              <div class="relative">
                <div
                  class="inset-y-0 left-0 pl-4 flex items-center pointer-events-none absolute text-muted">
                  <svg
                    class="w-5 h-5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                  </svg>
                </div>
                <input
                  id="email-input"
                  name="email"
                  type="email"
                  required
                  autocomplete="email"
                  placeholder="nama@email.com"
                  value="<?= e($oldEmail ?? '') ?>"
                  class="w-full pl-11 pr-4 py-3.5 rounded-xl bg-canvas border border-black/10 text-sm font-medium text-ink placeholder:text-muted/60 focus:outline-none focus:bg-surface focus:border-forest focus:ring-3 focus:ring-forest/10 transition-all" />
              </div>
              <p
                class="mt-2 text-[11px] text-muted flex items-center gap-1.5">
                <svg
                  class="w-3.5 h-3.5 text-forest shrink-0"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="2.2"
                  stroke="currentColor"
                  aria-hidden="true">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                <span>Kode OTP 6-digit akan dikirimkan ke alamat email ini
                  untuk verifikasi instan.</span>
              </p>
            </div>

            <!-- Primary CTA Button: Kirim Kode OTP -->
            <div class="pt-1">
              <button
                id="btn-to-step2"
                type="submit"
                class="w-full py-3.5 px-6 rounded-xl bg-forest text-white text-sm font-semibold shadow-sm hover:bg-forest-hover transition-all flex items-center justify-center gap-2 cursor-pointer">
                <span>Kirim Kode OTP</span>
                <svg
                  class="w-4 h-4 text-lime-accent"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="2.2"
                  stroke="currentColor"
                  aria-hidden="true">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
              </button>
            </div>
          </form>

          <!-- TAHAP 2 VIEW: VERIFIKASI KODE OTP 6-DIGIT -->
          <div
            id="panel-step2"
            role="tabpanel"
            aria-labelledby="tab-btn-step2"
            class="<?= !$isStep1 ? '' : 'hidden ' ?>mt-7 space-y-6">
            <div
              class="p-4 rounded-2xl bg-bento/80 border border-black/6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div class="flex items-start sm:items-center gap-3">
                <div
                  class="w-9 h-9 rounded-xl bg-surface border border-black/6 text-forest flex items-center justify-center shrink-0 shadow-2xs">
                  <svg
                    class="w-4.5 h-4.5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M21.75 9v.906a2.25 2.25 0 0 1-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 0 0 1.183 1.981l6.478 3.488m8.839 2.51-4.66-2.51m0 0-1.023-.55a2.25 2.25 0 0 0-2.134 0l-1.022.55m0 0-4.661 2.51m16.5 1.615a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V8.844a2.25 2.25 0 0 1 1.183-1.981l7.5-4.039a2.25 2.25 0 0 1 2.134 0l7.5 4.039a2.25 2.25 0 0 1 1.183 1.98V19.5Z" />
                  </svg>
                </div>
                <div class="text-xs leading-relaxed">
                  <span class="text-muted block">Kode OTP 6-digit telah dikirim ke</span>
                  <strong id="display-email" class="font-bold text-ink"><?= e($email ?? '') ?></strong>
                </div>
              </div>

              <form action="/register.php" method="POST" class="self-start sm:self-auto shrink-0">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="reset">
                <button
                  id="btn-change-email"
                  type="submit"
                  class="inline-flex items-center gap-1 text-xs font-bold text-forest underline underline-offset-4 hover:text-forest-hover cursor-pointer">
                  <svg
                    class="w-3.5 h-3.5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                  </svg>
                  <span>Ubah email</span>
                </button>
              </form>
            </div>

            <form id="form-resend-otp" action="/register.php" method="POST" class="hidden">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="send_otp">
              <input type="hidden" name="resend" value="1">
            </form>

            <form id="form-verify-otp" action="/register.php" method="POST" class="space-y-6">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="verify_otp">
              <input type="hidden" name="otp" id="otp-combined-input" value="">

              <div>
                <div class="flex items-center justify-between mb-3">
                  <label
                    for="otp-1"
                    class="block text-xs sm:text-sm font-bold text-ink">
                    Masukkan Kode Verifikasi OTP
                  </label>
                  <span
                    class="text-[11px] font-semibold text-forest bg-lime-accent/50 px-2 py-0.5 rounded-md">
                    6 Digit Angka
                  </span>
                </div>

                <div class="grid grid-cols-6 gap-2 sm:gap-3">
                  <input
                    id="otp-1"
                    type="text"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    maxlength="1"
                    placeholder="•"
                    aria-label="Digit OTP 1"
                    class="otp-box w-full h-12 sm:h-14 text-center text-lg sm:text-xl font-extrabold text-ink placeholder:text-muted/40 rounded-xl bg-canvas border border-black/15 focus:outline-none focus:bg-surface focus:border-forest focus:ring-3 focus:ring-forest/15 transition-all" />
                  <input
                    id="otp-2"
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    placeholder="•"
                    aria-label="Digit OTP 2"
                    class="otp-box w-full h-12 sm:h-14 text-center text-lg sm:text-xl font-extrabold text-ink placeholder:text-muted/40 rounded-xl bg-canvas border border-black/15 focus:outline-none focus:bg-surface focus:border-forest focus:ring-3 focus:ring-forest/15 transition-all" />
                  <input
                    id="otp-3"
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    placeholder="•"
                    aria-label="Digit OTP 3"
                    class="otp-box w-full h-12 sm:h-14 text-center text-lg sm:text-xl font-extrabold text-ink placeholder:text-muted/40 rounded-xl bg-canvas border border-black/15 focus:outline-none focus:bg-surface focus:border-forest focus:ring-3 focus:ring-forest/15 transition-all" />
                  <input
                    id="otp-4"
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    placeholder="•"
                    aria-label="Digit OTP 4"
                    class="otp-box w-full h-12 sm:h-14 text-center text-lg sm:text-xl font-extrabold text-ink placeholder:text-muted/40 rounded-xl bg-canvas border border-black/15 focus:outline-none focus:bg-surface focus:border-forest focus:ring-3 focus:ring-forest/15 transition-all" />
                  <input
                    id="otp-5"
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    placeholder="•"
                    aria-label="Digit OTP 5"
                    class="otp-box w-full h-12 sm:h-14 text-center text-lg sm:text-xl font-extrabold text-ink placeholder:text-muted/40 rounded-xl bg-canvas border border-black/15 focus:outline-none focus:bg-surface focus:border-forest focus:ring-3 focus:ring-forest/15 transition-all" />
                  <input
                    id="otp-6"
                    type="text"
                    inputmode="numeric"
                    maxlength="1"
                    placeholder="•"
                    aria-label="Digit OTP 6"
                    class="otp-box w-full h-12 sm:h-14 text-center text-lg sm:text-xl font-extrabold text-ink placeholder:text-muted/40 rounded-xl bg-canvas border border-black/15 focus:outline-none focus:bg-surface focus:border-forest focus:ring-3 focus:ring-forest/15 transition-all" />
                </div>

                <?php
                $expiresTimestamp = (int) ($otpExpiresAt ?? 0);
                $remainingSeconds = max(0, $expiresTimestamp - time());
                $initialCountdown = sprintf('%02d:%02d', intdiv($remainingSeconds, 60), $remainingSeconds % 60);
                ?>
                <div
                  class="mt-3.5 flex flex-wrap items-center justify-between gap-2 text-xs">
                  <div
                    class="inline-flex items-center gap-1.5 text-muted font-medium">
                    <svg
                      class="w-4 h-4 text-forest"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke-width="2"
                      stroke="currentColor"
                      aria-hidden="true">
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>Kode berlaku selama
                      <strong
                        id="otp-countdown"
                        data-expires-at="<?= e((string) $expiresTimestamp) ?>"
                        class="font-bold text-ink font-mono"><?= e($initialCountdown) ?></strong></span>
                  </div>

                  <button
                    id="btn-resend-otp"
                    type="submit"
                    form="form-resend-otp"
                    data-expires-at="<?= e((string) $expiresTimestamp) ?>"
                    <?= $remainingSeconds > 0 ? 'disabled' : '' ?>
                    class="font-bold text-forest hover:text-forest-hover underline underline-offset-4 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none">
                    <?= $remainingSeconds > 0 ? e("Kirim ulang kode ({$initialCountdown})") : 'Kirim ulang kode' ?>
                  </button>
                </div>
              </div>

              <div
                class="p-3.5 rounded-xl bg-canvas border border-black/6 flex items-center gap-3">
                <div
                  class="w-8 h-8 rounded-lg bg-lime-accent/60 text-forest flex items-center justify-center shrink-0">
                  <svg
                    class="w-4.5 h-4.5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                  </svg>
                </div>
                <p class="text-xs font-medium text-ink leading-snug">
                  Akun otomatis aktif di
                  <strong class="font-bold text-forest">Level 1</strong>
                  setelah verifikasi berhasil.
                </p>
              </div>

              <div class="pt-1">
                <button
                  type="submit"
                  class="w-full py-3.5 px-6 rounded-xl bg-forest text-white text-sm font-semibold shadow-sm hover:bg-forest-hover transition-all flex items-center justify-center gap-2 cursor-pointer">
                  <svg
                    class="w-4.5 h-4.5 text-lime-accent"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2.2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                  </svg>
                  <span>Verifikasi &amp; Buat Akun</span>
                </button>
              </div>
            </form>
          </div>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-100 text-center">
          <p class="text-xs sm:text-sm text-muted">
            Sudah memiliki akun Terranova?
            <a
              href="/login.php"
              class="font-bold text-forest hover:text-forest-hover underline underline-offset-4 ml-1">
              Masuk sekarang
            </a>
          </p>
        </div>
      </div>
    </div>

    <div class="hidden sm:flex lg:col-span-5">
      <div
        class="relative w-full rounded-3xl bg-showcase text-white p-8 lg:p-10 overflow-hidden shadow-xl flex flex-col justify-between border border-white/5">
        <div
          class="absolute inset-0 dark-grid-bg pointer-events-none"
          aria-hidden="true"></div>

        <div class="relative z-10">
          <div
            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 mb-6">
            <svg
              class="w-3.5 h-3.5 text-lime-accent"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="2"
              stroke="currentColor"
              aria-hidden="true">
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
            </svg>
            <span
              class="text-[11px] font-bold tracking-widest uppercase text-white/90">MULAI PERJALANAN HIJAUMU</span>
          </div>

          <h2
            class="text-2xl lg:text-[28px] font-extrabold tracking-tight text-white leading-tight">
            Setiap aksi nyata untuk lingkungan layak mendapatkan apresiasi.
          </h2>
          <p class="mt-3 text-xs sm:text-sm text-white/70 leading-relaxed">
            Sistem gamifikasi transparan yang mencatat kontribusi lapanganmu
            menjadi level permanen, koleksi badge, dan reward mitra.
          </p>
        </div>

        <div class="relative z-10 mt-8 space-y-4">
          <div
            class="bg-surface text-ink rounded-2xl p-5 shadow-md border border-black/6">
            <div
              class="flex items-center justify-between pb-3.5 border-b border-gray-100">
              <span
                class="text-xs font-bold uppercase tracking-wider text-muted">Status Registrasi</span>
              <span
                class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-forest/10 text-forest text-[11px] font-bold">
                <svg
                  class="w-3.5 h-3.5 text-forest"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="2.5"
                  stroke="currentColor"
                  aria-hidden="true">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="m4.5 12.75 6 6 9-13.5" />
                </svg>
                Akses Instan
              </span>
            </div>

            <div class="mt-3.5 flex items-start gap-3.5">
              <div
                class="w-11 h-11 rounded-xl bg-forest text-lime-accent flex items-center justify-center shrink-0 shadow-2xs mt-0.5">
                <svg
                  class="w-6 h-6"
                  fill="none"
                  viewBox="0 0 24 24"
                  stroke-width="1.8"
                  stroke="currentColor"
                  aria-hidden="true">
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
              </div>
              <div>
                <div class="text-sm font-extrabold text-ink">
                  Akun Terverifikasi OTP
                </div>
                <p class="mt-1 text-xs text-muted leading-relaxed">
                  Pilih peran sebagai
                  <strong class="font-semibold text-ink">Volunteer</strong>
                  (mulai di Level 1) atau
                  <strong class="font-semibold text-ink">Mitra Bisnis Partner</strong>
                  (ditinjau Admin).
                </p>
              </div>
            </div>
          </div>

          <div
            class="bg-white/[0.07] backdrop-blur-xs rounded-2xl p-5 border border-white/12">
            <div class="flex items-center justify-between mb-3.5">
              <span
                class="text-xs font-bold uppercase tracking-wider text-lime-accent">Keunggulan Ekosistem</span>
              <span class="text-[11px] font-medium text-white/60">Volunteer &amp; Partner</span>
            </div>

            <div class="space-y-3">
              <!-- Highlight 1: Tanpa Kata Sandi (Passwordless) -->
              <div
                class="flex items-start gap-3 p-3 rounded-xl bg-white/6 border border-white/10">
                <div
                  class="w-8 h-8 rounded-lg bg-lime-accent text-ink flex items-center justify-center shrink-0 mt-0.5">
                  <svg
                    class="w-4.5 h-4.5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1 1 21.75 8.25Z" />
                  </svg>
                </div>
                <div>
                  <div class="text-xs font-bold text-white">
                    Tanpa Kata Sandi (Passwordless)
                  </div>
                  <p
                    class="mt-0.5 text-[11px] text-white/75 leading-relaxed">
                    Login dan registrasi cepat menggunakan kode OTP 6-digit
                    sekali pakai ke email.
                  </p>
                </div>
              </div>

              <div
                class="flex items-start gap-3 p-3 rounded-xl bg-white/6 border border-white/10">
                <div
                  class="w-8 h-8 rounded-lg bg-white/15 text-lime-accent flex items-center justify-center shrink-0 mt-0.5">
                  <svg
                    class="w-4.5 h-4.5"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="2"
                    stroke="currentColor"
                    aria-hidden="true">
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                  </svg>
                </div>
                <div>
                  <div class="text-xs font-bold text-white">
                    Ekosistem Hijau Terintegrasi
                  </div>
                  <p
                    class="mt-0.5 text-[11px] text-white/75 leading-relaxed">
                    Menghubungkan aksi volunteer nyata, verifikasi
                    transparan, dan reward mitra dalam satu platform.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div
          class="relative z-10 mt-8 pt-5 border-t border-white/10 flex items-center justify-between text-xs text-white/65">
          <span>Keamanan autentikasi tanpa sandi</span>
          <span class="font-bold text-lime-accent">Terranova 2026</span>
        </div>
      </div>
    </div>
  </div>
</div>
<?php
require __DIR__ . '/../layouts/footer.php';
