/**
 * Anagata Villa Tanah Lot — Client-Side Logic
 *
 * Uses Temporal.PlainDate (with conditional polyfill and integer fallback) for
 * location-agnostic YYYY-MM-DD calendar arithmetic, native <dialog> modals with
 * closedby fallback, post-interaction :user-invalid ARIA sync, live availability
 * calendar, and authoritative backend display_price preview updates.
 */
(function () {
  'use strict';

  // -------------------------------------------------------------------------
  // 1. Location-Agnostic Calendar Date Helper (Temporal.PlainDate + fallback)
  // -------------------------------------------------------------------------
  const DateCal = {
    pad(n) {
      return String(n).padStart(2, '0');
    },

    parseParts(iso) {
      if (typeof iso !== 'string') return null;
      const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(iso.trim());
      if (!m) return null;
      const year = Number(m[1]);
      const month = Number(m[2]);
      const day = Number(m[3]);
      if (month < 1 || month > 12 || day < 1 || day > 31) return null;
      return { year, month, day };
    },

    toIso(year, month, day) {
      return `${String(year).padStart(4, '0')}-${this.pad(month)}-${this.pad(day)}`;
    },

    daysInMonth(year, month) {
      if (typeof Temporal !== 'undefined') {
        return Temporal.PlainYearMonth.from({ year, month, calendar: 'iso8601' }).daysInMonth;
      }
      return new Date(Date.UTC(year, month, 0)).getUTCDate();
    },

    dayOfWeek(year, month, day) {
      // Returns 0 = Sun .. 6 = Sat
      if (typeof Temporal !== 'undefined') {
        const dow = Temporal.PlainDate.from({ year, month, day, calendar: 'iso8601' }).dayOfWeek;
        return dow % 7;
      }
      return new Date(Date.UTC(year, month - 1, day)).getUTCDay();
    },

    compare(aIso, bIso) {
      if (typeof Temporal !== 'undefined') {
        return Temporal.PlainDate.compare(
          Temporal.PlainDate.from(aIso),
          Temporal.PlainDate.from(bIso)
        );
      }
      return aIso < bIso ? -1 : (aIso > bIso ? 1 : 0);
    },

    addDays(iso, days) {
      if (typeof Temporal !== 'undefined') {
        return Temporal.PlainDate.from(iso).add({ days }).toString();
      }
      const p = this.parseParts(iso);
      if (!p) return iso;
      const dt = new Date(Date.UTC(p.year, p.month - 1, p.day + days));
      return this.toIso(dt.getUTCFullYear(), dt.getUTCMonth() + 1, dt.getUTCDate());
    },

    diffDays(startIso, endIso) {
      if (typeof Temporal !== 'undefined') {
        return Temporal.PlainDate.from(startIso).until(Temporal.PlainDate.from(endIso), {
          largestUnit: 'days',
        }).days;
      }
      const a = this.parseParts(startIso);
      const b = this.parseParts(endIso);
      if (!a || !b) return 0;
      const msA = Date.UTC(a.year, a.month - 1, a.day);
      const msB = Date.UTC(b.year, b.month - 1, b.day);
      return Math.round((msB - msA) / 86400000);
    },

    formatReadable(iso) {
      const p = this.parseParts(iso);
      if (!p) return iso || '-';
      const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
      return `${this.pad(p.day)} ${months[p.month - 1]} ${p.year}`;
    },

    monthLabel(year, month) {
      const months = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December',
      ];
      return `${months[month - 1]} ${year}`;
    },

    rangeHasLocked(startIso, endIso, lockedSet) {
      if (!startIso || !endIso || this.compare(endIso, startIso) <= 0) return [];
      const conflicts = [];
      let cursor = startIso;
      let guard = 0;
      while (this.compare(cursor, endIso) < 0 && guard < 366) {
        if (lockedSet.has(cursor)) {
          conflicts.push(cursor);
        }
        cursor = this.addDays(cursor, 1);
        guard++;
      }
      return conflicts;
    },
  };

  function formatRupiah(amount) {
    const val = Number(amount) || 0;
    return 'Rp\u00A0' + Math.round(val).toLocaleString('id-ID');
  }

  // -------------------------------------------------------------------------
  // 2. Native <dialog> Manager (showModal + closedby="any" fallback)
  // -------------------------------------------------------------------------
  function initDialogs() {
    // Open buttons using data-villa-dialog-open="<dialogId>"
    document.querySelectorAll('[data-villa-dialog-open]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const dialogId = btn.getAttribute('data-villa-dialog-open');
        const dialog = dialogId ? document.getElementById(dialogId) : null;
        if (dialog && typeof dialog.showModal === 'function' && !dialog.open) {
          dialog.showModal();
        }
      });
    });

    // Close buttons using data-villa-dialog-close
    document.querySelectorAll('[data-villa-dialog-close]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const dialog = btn.closest('dialog');
        if (dialog && dialog.open) {
          dialog.close('');
        }
      });
    });

    // Fallback for closedby="any" in browsers lacking HTMLDialogElement.prototype.closedBy
    if (typeof HTMLDialogElement !== 'undefined' && !('closedBy' in HTMLDialogElement.prototype)) {
      const isOutside = (e, dialog) => {
        const r = dialog.getBoundingClientRect();
        return e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom;
      };

      document.querySelectorAll('dialog[closedby="any"]').forEach((dialog) => {
        let pressedOutside = false;
        dialog.addEventListener('pointerdown', (e) => {
          pressedOutside = isOutside(e, dialog);
        });
        dialog.addEventListener('pointerup', (e) => {
          if (pressedOutside && isOutside(e, dialog) && dialog.open) {
            dialog.close('');
          }
          pressedOutside = false;
        });
      });
    }
  }

  // -------------------------------------------------------------------------
  // 3. Post-Interaction Form Validation & ARIA Sync (:user-invalid + fallback)
  // -------------------------------------------------------------------------
  function initFormValidationAria(root) {
    const scope = root || document;
    const forms = scope.querySelectorAll('form[data-villa-validated]');
    if (!forms.length) return;

    const supportsUserInvalid = typeof CSS !== 'undefined' && CSS.supports && CSS.supports('selector(:user-invalid)');
    const dirtyState = new WeakMap();
    const flagged = new WeakSet();
    const announced = new WeakSet();

    const announcer = document.createElement('div');
    announcer.setAttribute('aria-live', 'polite');
    announcer.classList.add('villa-sr-only');
    document.body.appendChild(announcer);
    let announceTimer = null;
    let announcedField = null;

    const linkError = (el, shown) => {
      const errorId = el.dataset.error;
      if (!errorId) return;
      const ids = (el.getAttribute('aria-describedby') || '')
        .split(/\s+/)
        .filter((id) => id && id !== errorId);
      if (shown) ids.push(errorId);
      if (ids.length) el.setAttribute('aria-describedby', ids.join(' '));
      else el.removeAttribute('aria-describedby');
    };

    const spokenText = (node) => {
      const copy = node.cloneNode(true);
      copy.querySelectorAll('[aria-hidden="true"]').forEach((n) => n.remove());
      copy.querySelectorAll('[role="img"][aria-label]').forEach((n) => {
        n.replaceWith(`${n.getAttribute('aria-label')}: `);
      });
      return copy.textContent.replace(/\s+/g, ' ').trim();
    };

    const announceError = (el) => {
      const errEl = el.dataset.error ? document.getElementById(el.dataset.error) : null;
      if (!errEl) return;
      const labelText = el.labels && el.labels[0] ? `${spokenText(el.labels[0])}: ` : '';
      clearTimeout(announceTimer);
      announcer.textContent = '';
      announcedField = el;
      announceTimer = setTimeout(() => {
        announcer.textContent = labelText + spokenText(errEl);
      }, 500);
    };

    const syncField = (el, announce) => {
      if (!el || !el.matches || !el.matches('input, select, textarea')) return;
      if (el.disabled || el.type === 'hidden') return;

      let isInvalid = false;
      if (supportsUserInvalid) {
        isInvalid = el.matches(':user-invalid');
      } else {
        const st = dirtyState.get(el);
        const interacted = Boolean(st && st.hasInteracted && st.hasBlurred);
        isInvalid = interacted && !el.validity.valid;
        el.classList.toggle('user-invalid-fallback', isInvalid);
        el.classList.toggle('user-valid-fallback', interacted && el.validity.valid);
      }

      if (isInvalid) {
        if (announce && !announced.has(el)) {
          announceError(el);
          announced.add(el);
        }
        el.setAttribute('aria-invalid', 'true');
        linkError(el, true);
        flagged.add(el);
      } else if (flagged.has(el) || el.getAttribute('aria-invalid') !== 'true') {
        el.setAttribute('aria-invalid', 'false');
        linkError(el, false);
        flagged.delete(el);
        announced.delete(el);
        if (announcedField === el) {
          clearTimeout(announceTimer);
          announcer.textContent = '';
        }
      }
    };

    forms.forEach((form) => {
      form.querySelectorAll('input, select, textarea').forEach((el) => {
        if (el.type !== 'hidden' && !el.hasAttribute('aria-invalid')) {
          el.setAttribute('aria-invalid', 'false');
        }
      });

      form.addEventListener('blur', (e) => {
        const el = e.target;
        if (!supportsUserInvalid && el.checkValidity) {
          const st = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
          st.hasBlurred = true;
          dirtyState.set(el, st);
        }
        syncField(el, true);
      }, true);

      form.addEventListener('input', (e) => {
        const el = e.target;
        if (!supportsUserInvalid && el.checkValidity) {
          const st = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
          st.hasInteracted = true;
          dirtyState.set(el, st);
        }
        if (el.hasAttribute && el.hasAttribute('aria-invalid')) {
          syncField(el, false);
        }
      });

      form.addEventListener('change', (e) => {
        const el = e.target;
        if (!supportsUserInvalid && el.checkValidity) {
          const st = dirtyState.get(el) || { hasInteracted: false, hasBlurred: false };
          st.hasInteracted = true;
          st.hasBlurred = true;
          dirtyState.set(el, st);
        }
        syncField(el, true);
      }, true);

      form.addEventListener('invalid', (e) => {
        const el = e.target;
        if (!supportsUserInvalid) {
          dirtyState.set(el, { hasInteracted: true, hasBlurred: true });
        }
        announced.add(el);
        syncField(el, false);
      }, true);
    });
  }

  // -------------------------------------------------------------------------
  // 4. Accessible Steppers (.villa-stepper)
  // -------------------------------------------------------------------------
  function initSteppers(onChangeCallback) {
    const syncStepperButtons = (stepper) => {
      const input = stepper.querySelector('input');
      const decBtn = stepper.querySelector('[data-step="-1"]');
      const incBtn = stepper.querySelector('[data-step="1"]');
      if (!input) return;
      const min = input.min !== '' ? Number(input.min) : 0;
      const max = input.max !== '' ? Number(input.max) : 99;
      const val = Number(input.value) || 0;
      if (decBtn) decBtn.disabled = val <= min;
      if (incBtn) incBtn.disabled = val >= max;
    };

    document.querySelectorAll('.villa-stepper').forEach((stepper) => {
      const input = stepper.querySelector('input');
      if (!input) return;

      syncStepperButtons(stepper);

      stepper.querySelectorAll('.villa-stepper-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          const step = Number(btn.getAttribute('data-step')) || 0;
          const min = input.min !== '' ? Number(input.min) : 0;
          const max = input.max !== '' ? Number(input.max) : 99;
          const current = Number(input.value) || 0;
          const next = Math.max(min, Math.min(max, current + step));
          if (next !== current) {
            input.value = String(next);
            syncStepperButtons(stepper);
            input.dispatchEvent(new Event('change', { bubbles: true }));
            if (typeof onChangeCallback === 'function') {
              onChangeCallback(input);
            }
          }
        });
      });

      input.addEventListener('change', () => {
        const min = input.min !== '' ? Number(input.min) : 0;
        const max = input.max !== '' ? Number(input.max) : 99;
        let val = Number(input.value);
        if (Number.isNaN(val)) val = min;
        val = Math.max(min, Math.min(max, Math.round(val)));
        input.value = String(val);
        syncStepperButtons(stepper);
        if (typeof onChangeCallback === 'function') {
          onChangeCallback(input);
        }
      });
    });
  }

  // -------------------------------------------------------------------------
  // 5. Villa Search Form & Interactive Availability Calendar
  // -------------------------------------------------------------------------
  function initVillaSearchAndCalendar() {
    const configEl = document.getElementById('villaSearchConfig');
    if (!configEl) return;

    let lockedDates = [];
    try {
      lockedDates = JSON.parse(configEl.dataset.lockedDates || '[]');
    } catch (_) {
      lockedDates = [];
    }
    const lockedSet = new Set(Array.isArray(lockedDates) ? lockedDates : []);
    const minCheckin = configEl.dataset.minCheckin || '';
    const baseAdultCapacity = Number(configEl.dataset.baseAdultCapacity || 7);

    const form = document.getElementById('villaSearchForm');
    const startInput = document.getElementById('villaStartDate');
    const endInput = document.getElementById('villaEndDate');
    const adultInput = document.getElementById('villaAdultInput');
    const surchargeNotice = document.getElementById('villaAdultSurchargeNotice');
    const dateErrorEl = document.getElementById('villaDateError');
    const nightBadgeEl = document.getElementById('villaNightSummary');

    const showDateError = (msg) => {
      if (!dateErrorEl) return;
      if (msg) {
        dateErrorEl.textContent = msg;
        dateErrorEl.classList.remove('d-none');
      } else {
        dateErrorEl.textContent = '';
        dateErrorEl.classList.add('d-none');
      }
    };

    const updateAdultSurcharge = () => {
      if (!adultInput || !surchargeNotice) return;
      const adults = Number(adultInput.value) || 0;
      const extra = Math.max(0, adults - baseAdultCapacity);
      if (extra > 0) {
        surchargeNotice.innerHTML =
          `<i class="bi bi-info-circle-fill mt-1" aria-hidden="true"></i>` +
          `<span><strong>Extra Guest Surcharge:</strong> ${extra} adult(s) above ${baseAdultCapacity} ` +
          `incur an additional <strong>Rp 100.000 / adult / night</strong>.</span>`;
        surchargeNotice.classList.remove('d-none');
      } else {
        surchargeNotice.classList.add('d-none');
      }
    };

    const updateNightSummary = () => {
      if (!nightBadgeEl || !startInput || !endInput) return;
      if (DateCal.parseParts(startInput.value) && DateCal.parseParts(endInput.value)) {
        const nights = DateCal.diffDays(startInput.value, endInput.value);
        if (nights > 0) {
          nightBadgeEl.textContent = `${nights} night${nights > 1 ? 's' : ''} (${DateCal.formatReadable(startInput.value)} – ${DateCal.formatReadable(endInput.value)})`;
          return;
        }
      }
      nightBadgeEl.textContent = 'Select check-in & check-out dates';
    };

    const validateDates = () => {
      if (!startInput || !endInput) return true;
      const start = startInput.value.trim();
      const end = endInput.value.trim();

      if (!DateCal.parseParts(start) || !DateCal.parseParts(end)) {
        showDateError('Please select both check-in and check-out dates.');
        return false;
      }
      if (minCheckin && DateCal.compare(start, minCheckin) < 0) {
        showDateError(`Earliest check-in date is ${DateCal.formatReadable(minCheckin)} (minimum 3 days in advance).`);
        return false;
      }
      if (DateCal.compare(end, start) <= 0) {
        showDateError('Check-out date must be after the check-in date (minimum 1 night).');
        return false;
      }
      const conflicts = DateCal.rangeHasLocked(start, end, lockedSet);
      if (conflicts.length > 0) {
        showDateError(`Selected stay includes unavailable/booked date(s): ${conflicts.map((d) => DateCal.formatReadable(d)).join(', ')}.`);
        return false;
      }
      showDateError('');
      return true;
    };

    // Interactive Month Calendar (present on villa/index.php)
    const calContainer = document.getElementById('villaInteractiveCalendar');
    let viewYear = 2026;
    let viewMonth = 12;
    let pickingStage = 'start'; // 'start' | 'end'

    const seedParts = DateCal.parseParts((startInput && startInput.value) || minCheckin);
    if (seedParts) {
      viewYear = seedParts.year;
      viewMonth = seedParts.month;
    }

    const renderCalendar = () => {
      if (!calContainer) return;
      const titleEl = calContainer.querySelector('#villaCalMonthTitle');
      const gridEl = calContainer.querySelector('#villaCalGrid');
      if (!titleEl || !gridEl) return;

      titleEl.textContent = DateCal.monthLabel(viewYear, viewMonth);
      gridEl.innerHTML = '';

      const firstDow = DateCal.dayOfWeek(viewYear, viewMonth, 1);
      const totalDays = DateCal.daysInMonth(viewYear, viewMonth);
      const curStart = startInput ? startInput.value : '';
      const curEnd = endInput ? endInput.value : '';

      for (let i = 0; i < firstDow; i++) {
        const blank = document.createElement('span');
        blank.className = 'villa-cal-day is-empty';
        blank.setAttribute('aria-hidden', 'true');
        gridEl.appendChild(blank);
      }

      for (let day = 1; day <= totalDays; day++) {
        const iso = DateCal.toIso(viewYear, viewMonth, day);
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'villa-cal-day';
        btn.textContent = String(day);
        btn.dataset.date = iso;

        const isBeforeMin = Boolean(minCheckin && DateCal.compare(iso, minCheckin) < 0);
        const isLocked = lockedSet.has(iso);

        if (isLocked) {
          btn.classList.add('is-locked');
          btn.disabled = true;
          btn.title = `${DateCal.formatReadable(iso)} — Booked / Unavailable`;
          btn.setAttribute('aria-label', `${DateCal.formatReadable(iso)}, booked and unavailable`);
        } else if (isBeforeMin) {
          btn.classList.add('is-past');
          btn.disabled = true;
          btn.title = `${DateCal.formatReadable(iso)} — Minimum 3 days advance booking`;
          btn.setAttribute('aria-label', `${DateCal.formatReadable(iso)}, unavailable due to 3-day advance booking rule`);
        } else {
          btn.title = `${DateCal.formatReadable(iso)} — Available`;
          btn.setAttribute('aria-label', `${DateCal.formatReadable(iso)}, available`);
        }

        if (!isLocked && !isBeforeMin && curStart && curEnd) {
          if (iso === curStart || iso === curEnd) {
            btn.classList.add('is-selected');
            btn.setAttribute('aria-pressed', 'true');
          } else if (DateCal.compare(iso, curStart) > 0 && DateCal.compare(iso, curEnd) < 0) {
            btn.classList.add('is-in-range');
          }
        } else if (!isLocked && !isBeforeMin && curStart && iso === curStart) {
          btn.classList.add('is-selected');
          btn.setAttribute('aria-pressed', 'true');
        }

        btn.addEventListener('click', () => {
          if (!startInput || !endInput) return;
          if (pickingStage === 'start' || DateCal.compare(iso, startInput.value) <= 0) {
            startInput.value = iso;
            endInput.value = DateCal.addDays(iso, 1);
            pickingStage = 'end';
          } else {
            const conflicts = DateCal.rangeHasLocked(startInput.value, iso, lockedSet);
            if (conflicts.length > 0) {
              showDateError(`Cannot select checkout ${DateCal.formatReadable(iso)} because ${conflicts.map((d) => DateCal.formatReadable(d)).join(', ')} is already booked.`);
              return;
            }
            endInput.value = iso;
            pickingStage = 'start';
          }
          if (window.jQuery && window.jQuery.fn && window.jQuery.fn.datepicker) {
            window.jQuery(startInput).datepicker('update', startInput.value);
            window.jQuery(endInput).datepicker('update', endInput.value);
          }
          validateDates();
          updateNightSummary();
          renderCalendar();
        });

        gridEl.appendChild(btn);
      }
    };

    if (calContainer) {
      const prevBtn = calContainer.querySelector('#villaCalPrev');
      const nextBtn = calContainer.querySelector('#villaCalNext');
      if (prevBtn) {
        prevBtn.addEventListener('click', () => {
          viewMonth -= 1;
          if (viewMonth < 1) {
            viewMonth = 12;
            viewYear -= 1;
          }
          renderCalendar();
        });
      }
      if (nextBtn) {
        nextBtn.addEventListener('click', () => {
          viewMonth += 1;
          if (viewMonth > 12) {
            viewMonth = 1;
            viewYear += 1;
          }
          renderCalendar();
        });
      }
      renderCalendar();
    }

    // Also attach jQuery bootstrap-datepicker if loaded (with beforeShowDay blocking locked dates)
    if (window.jQuery && window.jQuery.fn && window.jQuery.fn.datepicker && startInput && endInput) {
      const minParts = DateCal.parseParts(minCheckin);
      const minLocalDate = minParts ? new Date(minParts.year, minParts.month - 1, minParts.day) : new Date();
      const checkoutMinDate = minParts ? new Date(minParts.year, minParts.month - 1, minParts.day + 1) : new Date();

      const formatJsDateIso = (d) =>
        DateCal.toIso(d.getFullYear(), d.getMonth() + 1, d.getDate());

      window.jQuery(startInput).datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        startDate: minLocalDate,
        beforeShowDay: function (date) {
          const iso = formatJsDateIso(date);
          if (lockedSet.has(iso)) {
            return { enabled: false, classes: 'villa-locked-date', tooltip: 'Booked / Unavailable' };
          }
          return true;
        },
      }).on('changeDate', function () {
        if (DateCal.parseParts(startInput.value) && DateCal.compare(endInput.value, startInput.value) <= 0) {
          endInput.value = DateCal.addDays(startInput.value, 1);
          window.jQuery(endInput).datepicker('update', endInput.value);
        }
        const sp = DateCal.parseParts(startInput.value);
        if (sp) {
          viewYear = sp.year;
          viewMonth = sp.month;
        }
        validateDates();
        updateNightSummary();
        renderCalendar();
      });

      window.jQuery(endInput).datepicker({
        format: 'yyyy-mm-dd',
        autoclose: true,
        startDate: checkoutMinDate,
        beforeShowDay: function (date) {
          const iso = formatJsDateIso(date);
          if (startInput.value && DateCal.compare(iso, startInput.value) <= 0) {
            return { enabled: false, tooltip: 'Check-out must be after check-in' };
          }
          if (lockedSet.has(iso)) {
            return { enabled: false, classes: 'villa-locked-date', tooltip: 'Booked / Unavailable' };
          }
          return true;
        },
      }).on('changeDate', function () {
        validateDates();
        updateNightSummary();
        renderCalendar();
      });
    }

    if (startInput) {
      startInput.addEventListener('change', () => {
        if (DateCal.parseParts(startInput.value) && endInput && DateCal.compare(endInput.value, startInput.value) <= 0) {
          endInput.value = DateCal.addDays(startInput.value, 1);
        }
        validateDates();
        updateNightSummary();
        renderCalendar();
      });
    }

    if (endInput) {
      endInput.addEventListener('change', () => {
        validateDates();
        updateNightSummary();
        renderCalendar();
      });
    }

    initSteppers((changedInput) => {
      if (changedInput === adultInput) {
        updateAdultSurcharge();
      }
    });

    updateAdultSurcharge();
    updateNightSummary();

    if (form) {
      const submitBtn = form.querySelector('button[type="submit"]');
      form.addEventListener('submit', (e) => {
        if (!validateDates()) {
          e.preventDefault();
          if (startInput) startInput.focus();
          return;
        }
        if (submitBtn) {
          submitBtn.disabled = true;
          submitBtn.dataset.origText = submitBtn.textContent;
          submitBtn.textContent = 'Checking Availability...';
        }
      });

      window.addEventListener('pageshow', () => {
        if (submitBtn) {
          submitBtn.disabled = false;
          if (submitBtn.dataset.origText) {
            submitBtn.textContent = submitBtn.dataset.origText;
          }
        }
      });
    }
  }

  // -------------------------------------------------------------------------
  // 6. Step 1 Checkout Form (Guest Toggle, Transfer Panel, Live Price Preview, Free Night Dialog)
  // -------------------------------------------------------------------------
  function initVillaCheckoutForm() {
    const form = document.getElementById('villaCheckoutForm');
    if (!form) return;

    const previewUrl = form.dataset.pricePreviewUrl || '';
    const startDate = form.dataset.startDate || '';
    const endDate = form.dataset.endDate || '';
    const adultCount = form.dataset.adult || '4';

    // Guest self vs another person toggle
    const selfRadio = document.getElementById('villaBookSelf');
    const otherRadio = document.getElementById('villaBookOther');
    const otherPanel = document.getElementById('villaOtherGuestPanel');
    const otherRequiredInputs = otherPanel
      ? Array.from(otherPanel.querySelectorAll('[data-other-required]'))
      : [];

    const syncGuestMode = () => {
      const isOther = Boolean(otherRadio && otherRadio.checked);
      if (otherPanel) {
        otherPanel.hidden = !isOther;
      }
      otherRequiredInputs.forEach((inp) => {
        inp.required = isOther;
        if (!isOther) {
          inp.setAttribute('aria-invalid', 'false');
        }
      });
    };

    if (selfRadio) selfRadio.addEventListener('change', syncGuestMode);
    if (otherRadio) otherRadio.addEventListener('change', syncGuestMode);
    syncGuestMode();

    // Conditional Airport Transfer Flight / Pickup section
    const avanzaInput = document.getElementById('addon_airport_transfer_avanza');
    const hiaceInput = document.getElementById('addon_airport_transfer_hiace');
    const transferPanel = document.getElementById('villaTransferDetailsPanel');
    const transferInputs = transferPanel
      ? Array.from(transferPanel.querySelectorAll('[data-transfer-required]'))
      : [];

    const syncTransferPanel = () => {
      const hasTransfer =
        (avanzaInput && Number(avanzaInput.value) > 0) ||
        (hiaceInput && Number(hiaceInput.value) > 0);
      if (transferPanel) {
        transferPanel.hidden = !hasTransfer;
      }
      transferInputs.forEach((inp) => {
        inp.required = hasTransfer;
        if (!hasTransfer) {
          inp.setAttribute('aria-invalid', 'false');
        }
      });
    };

    // Highlight add-on cards that have qty > 0
    const syncAddonCardHighlights = () => {
      form.querySelectorAll('.villa-addon-card').forEach((card) => {
        const inp = card.querySelector('input[type="number"]');
        if (inp) {
          card.classList.toggle('has-qty', Number(inp.value) > 0);
        }
      });
    };

    // Free night amenities callout
    const freeNightInput = document.getElementById('villaFreeNightInput');
    const freeNightNotice = document.getElementById('villaFreeNightAmenitiesNotice');
    const syncFreeNightNotice = () => {
      if (!freeNightInput || !freeNightNotice) return;
      const qty = Number(freeNightInput.value) || 0;
      freeNightNotice.hidden = qty <= 0;
    };

    // Live Backend display_price refresh (authoritative pricing)
    const priceBreakdownEl = document.getElementById('villaLivePriceBreakdown');
    const priceStatusEl = document.getElementById('villaPriceRefreshStatus');
    let previewTimer = null;
    let activeController = null;

    const renderPriceBreakdown = (priceData) => {
      if (!priceBreakdownEl || !priceData) return;

      const rows = [];
      rows.push(
        `<div class="villa-price-row">` +
          `<span>Anagata Villa (${Number(priceData.night) || 1} night${Number(priceData.night) > 1 ? 's' : ''})</span>` +
          `<span class="text-nowrap fw-semibold">${formatRupiah(priceData.price)}</span>` +
        `</div>`
      );

      if (Number(priceData.high_season_price) > 0) {
        rows.push(
          `<div class="villa-price-row">` +
            `<span>Peak Season Charge</span>` +
            `<span class="text-nowrap">${formatRupiah(priceData.high_season_price)}</span>` +
          `</div>`
        );
      }

      if (Number(priceData.extra_guest_charge) > 0) {
        rows.push(
          `<div class="villa-price-row">` +
            `<span>Extra Guest Surcharge (&gt;7 adults)</span>` +
            `<span class="text-nowrap">${formatRupiah(priceData.extra_guest_charge)}</span>` +
          `</div>`
        );
      }

      if (Number(priceData.deposit_charge) > 0) {
        rows.push(
          `<div class="villa-price-row">` +
            `<span>Deposit Charge <small class="text-muted">(refundable)</small></span>` +
            `<span class="text-nowrap">${formatRupiah(priceData.deposit_charge)}</span>` +
          `</div>`
        );
      }

      if (Number(priceData.amenities_charge) > 0) {
        rows.push(
          `<div class="villa-price-row">` +
            `<span>Amenities Charge</span>` +
            `<span class="text-nowrap">${formatRupiah(priceData.amenities_charge)}</span>` +
          `</div>`
        );
      }

      if (Array.isArray(priceData.additional_charge)) {
        priceData.additional_charge.forEach((item) => {
          if (item && Number(item.price) > 0) {
            const label = String(item.display || 'Add-on').replace(/_/g, ' ');
            const escapedLabel = label.replace(/[&<>"']/g, (c) => ({
              '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
            }[c]));
            rows.push(
              `<div class="villa-price-row">` +
                `<span>${escapedLabel}</span>` +
                `<span class="text-nowrap">${formatRupiah(item.price)}</span>` +
              `</div>`
            );
          }
        });
      }

      if (Number(priceData.service_charge) > 0) {
        rows.push(
          `<div class="villa-price-row">` +
            `<span>Platform Fee</span>` +
            `<span class="text-nowrap">${formatRupiah(priceData.service_charge)}</span>` +
          `</div>`
        );
      }

      rows.push(
        `<div class="villa-price-row villa-price-total">` +
          `<span>Estimated Total</span>` +
          `<span class="villa-total-amount text-nowrap">${formatRupiah(priceData.total)}</span>` +
        `</div>`
      );

      priceBreakdownEl.innerHTML = rows.join('');
    };

    const fetchLivePrice = () => {
      if (!previewUrl) return;
      clearTimeout(previewTimer);
      previewTimer = setTimeout(async () => {
        if (activeController) {
          activeController.abort();
        }
        activeController = new AbortController();

        const qs = new URLSearchParams({
          start_date: startDate,
          end_date: endDate,
          adult: adultCount,
          free_night: String(freeNightInput ? Number(freeNightInput.value) || 0 : 0),
          breakfast: String(Number((document.getElementById('addon_breakfast') || {}).value) || 0),
          extra_bed: String(Number((document.getElementById('addon_extra_bed') || {}).value) || 0),
          airport_transfer_avanza: String(Number((avanzaInput || {}).value) || 0),
          airport_transfer_hiace: String(Number((hiaceInput || {}).value) || 0),
        });

        if (priceStatusEl) {
          priceStatusEl.textContent = 'Updating price from server...';
          priceStatusEl.classList.remove('d-none');
        }

        try {
          const resp = await fetch(`${previewUrl}?${qs.toString()}`, {
            headers: { Accept: 'application/json' },
            signal: activeController.signal,
          });
          const payload = await resp.json();
          if (payload && payload.status && payload.data) {
            renderPriceBreakdown(payload.data);
            if (priceStatusEl) {
              priceStatusEl.textContent = 'Price synced with server';
              setTimeout(() => priceStatusEl.classList.add('d-none'), 1600);
            }
          } else if (priceStatusEl) {
            priceStatusEl.textContent = (payload && payload.message) || 'Could not refresh live price.';
          }
        } catch (err) {
          if (err && err.name !== 'AbortError' && priceStatusEl) {
            priceStatusEl.textContent = 'Price will be finalized on the Review step.';
          }
        }
      }, 220);
    };

    initSteppers(() => {
      syncTransferPanel();
      syncAddonCardHighlights();
      syncFreeNightNotice();
      fetchLivePrice();
    });

    syncTransferPanel();
    syncAddonCardHighlights();
    syncFreeNightNotice();

    // Native <dialog> confirmation when free_night > 0
    const freeNightDialog = document.getElementById('villaFreeNightConfirmDialog');
    const freeNightDialogCount = document.getElementById('villaDialogFreeNightCount');
    const submitBtn = document.getElementById('villaCheckoutSubmitBtn');
    let confirmedFreeNight = false;

    if (freeNightDialog) {
      freeNightDialog.addEventListener('close', () => {
        const chosen = freeNightDialog.returnValue;
        // Mandatory reset so stale returnValue never leaks on subsequent Esc dismissals
        freeNightDialog.returnValue = '';
        if (chosen === 'confirm') {
          confirmedFreeNight = true;
          if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Preparing Review...';
          }
          form.submit();
        }
      });
    }

    form.addEventListener('submit', (e) => {
      if (!form.checkValidity()) {
        e.preventDefault();
        const firstInvalid = form.querySelector(':invalid');
        if (firstInvalid) firstInvalid.focus();
        return;
      }

      const freeQty = freeNightInput ? Number(freeNightInput.value) || 0 : 0;
      if (freeQty > 0 && !confirmedFreeNight && freeNightDialog && typeof freeNightDialog.showModal === 'function') {
        e.preventDefault();
        if (freeNightDialogCount) freeNightDialogCount.textContent = String(freeQty);
        freeNightDialog.showModal();
        return;
      }

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.dataset.origText = submitBtn.textContent;
        submitBtn.textContent = 'Preparing Review...';
      }
    });

    window.addEventListener('pageshow', () => {
      confirmedFreeNight = false;
      if (submitBtn) {
        submitBtn.disabled = false;
        if (submitBtn.dataset.origText) {
          submitBtn.textContent = submitBtn.dataset.origText;
        }
      }
    });
  }

  // -------------------------------------------------------------------------
  // 7. Bootstrap Entrypoint (Feature-detect Temporal, load polyfill if absent)
  // -------------------------------------------------------------------------
  async function boot() {
    if (typeof Temporal === 'undefined') {
      try {
        const mod = await import('https://esm.sh/temporal-polyfill');
        if (mod && mod.Temporal) {
          globalThis.Temporal = mod.Temporal;
        }
      } catch (_) {
        // Offline or blocked CDN: DateCal transparently falls back to UTC calendar arithmetic
      }
    }

    initDialogs();
    initFormValidationAria(document);
    initVillaSearchAndCalendar();
    initVillaCheckoutForm();

    // Sync active thumbnail styling on landing gallery carousel
    const landingCarousel = document.getElementById('villaLandingCarousel');
    if (landingCarousel) {
      const thumbBtns = Array.from(document.querySelectorAll('.villa-thumb-btn'));
      landingCarousel.addEventListener('slid.bs.carousel', (ev) => {
        thumbBtns.forEach((btn, idx) => {
          btn.classList.toggle('is-active', idx === ev.to);
        });
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
