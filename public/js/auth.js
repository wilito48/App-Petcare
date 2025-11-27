// auth.js — Petcare Login UX++

(() => {
  // ---------- Helpers ----------
  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));

  const emailRe =
    /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/i; 

  const addClass = (el, c) => el && el.classList.add(c);
  const rmClass = (el, c) => el && el.classList.remove(c);
  const setInvalid = (input, msg) => {
    if (!input) return;
    input.classList.remove("is-valid");
    input.classList.add("is-invalid");
    setFieldHint(input, msg || "Campo inválido");
  };
  const setValid = (input, msg) => {
    if (!input) return;
    input.classList.remove("is-invalid");
    input.classList.add("is-valid");
    setFieldHint(input, msg || "");
  };
  const setNeutral = (input) => {
    if (!input) return;
    input.classList.remove("is-invalid", "is-valid");
    setFieldHint(input, "");
  };
  const setFieldHint = (input, msg) => {
    // Usa aria-describedby si existe algún hint asociado
    const hintId = input?.getAttribute("aria-describedby");
    if (!hintId) return;
    const hint = document.getElementById(hintId);
    if (hint) hint.textContent = msg || "";
  };

  // Fuerza simple de contraseña (0-4)
  const passwordStrength = (pwd = "") => {
    let score = 0;
    if (pwd.length >= 8) score++;
    if (/[A-Z]/.test(pwd)) score++;
    if (/[a-z]/.test(pwd)) score++;
    if (/\d/.test(pwd)) score++;
    if (/[^A-Za-z0-9]/.test(pwd)) score++; // símbolos
    // Normalizamos a 0..4
    return Math.min(score, 4);
  };
  const strengthLabel = (n) =>
    ["Muy débil", "Débil", "Regular", "Buena", "Fuerte"][n] || "Muy débil";

  // Debounce para no recalcular en cada tecla
  const debounce = (fn, ms = 180) => {
    let t;
    return (...args) => {
      clearTimeout(t);
      t = setTimeout(() => fn(...args), ms);
    };
  };

  // ---------- Init ----------
  document.addEventListener("DOMContentLoaded", () => {
    const form = $(".auth-form");
    if (!form) return;

    const email = $("#email");
    const password = $("#password");
    const remember = $("#remember_me");
    const togglePassword = $("#togglePassword");
    const submitBtn = $("#loginBtn");

    // Relacionamos el botón ojo con el input para accesibilidad
    if (togglePassword && password) {
      togglePassword.setAttribute("aria-controls", "password");
      togglePassword.setAttribute("aria-pressed", "false");
      togglePassword.setAttribute(
        "title",
        "Mostrar u ocultar contraseña (mantén presionado para ver)"
      );
    }

    // ---------- Recordarme: solo email ----------
    try {
      const savedEmail = localStorage.getItem("petcare:email");
      if (savedEmail && email && !email.value) {
        email.value = savedEmail;
        addClass(email, "is-valid");
      }
      if (remember && savedEmail) {
        remember.checked = true;
      }
    } catch (_) {
      // localStorage puede estar bloqueado (modo privado); ignoramos
    }

    const persistEmail = () => {
      try {
        if (remember?.checked && emailRe.test(email?.value || "")) {
          localStorage.setItem("petcare:email", email.value.trim());
        } else {
          localStorage.removeItem("petcare:email");
        }
      } catch (_) {}
    };

    // ---------- Validaciones ----------
    const validateEmail = () => {
      if (!email) return true;
      const val = (email.value || "").trim();
      if (!val) {
        setInvalid(email, "Ingresa tu correo.");
        return false;
      }
      if (!emailRe.test(val)) {
        setInvalid(email, "Formato de correo inválido.");
        return false;
      }
      setValid(email);
      return true;
    };

    const pwdHintId = password?.getAttribute("aria-describedby");
    const pwdHint = pwdHintId ? document.getElementById(pwdHintId) : null;

    const updatePwdHint = () => {
      if (!password) return;
      const val = password.value || "";

      // CapsLock
      const caps = window.__capsOn === true;
      const capsMsg = caps ? " (Caps Lock activado)" : "";

      if (!val) {
        setNeutral(password);
        if (pwdHint) pwdHint.textContent = caps ? "Caps Lock activado" : "";
        return;
      }

      const s = passwordStrength(val);
      // Mensaje combinado
      const msg = `Fortaleza: ${strengthLabel(s)}${capsMsg}`;
      // UX: si es muy débil o débil => inválido; regular/buena/fuerte => válido
      if (s <= 1) setInvalid(password, msg);
      else setValid(password, msg);
    };

    const debouncedPwdHint = debounce(updatePwdHint, 120);

    // Eventos de validación
    email?.addEventListener("blur", validateEmail);
    email?.addEventListener(
      "input",
      debounce(() => {
        // validar mientras escribe, pero no molestamos demasiado
        const val = (email.value || "").trim();
        if (val.length === 0) setNeutral(email);
        else if (emailRe.test(val)) setValid(email);
        else setInvalid(email, "Formato de correo inválido.");
      }, 160)
    );

    password?.addEventListener("input", debouncedPwdHint);
    password?.addEventListener("blur", updatePwdHint);

    // Caps Lock detection para password
    const capsHandler = (ev) => {
      if (!password) return;
      window.__capsOn = ev.getModifierState && ev.getModifierState("CapsLock");
      debouncedPwdHint();
    };
    password?.addEventListener("keyup", capsHandler);
    password?.addEventListener("keydown", capsHandler);

    // ---------- Botón ojo: toggle click + “peek” al mantener ----------
    if (togglePassword && password) {
      const setType = (type) => {
        password.setAttribute("type", type);
        const active = type === "text";
        togglePassword.classList.toggle("active", active);
        togglePassword.setAttribute("aria-pressed", String(active));
      };

      // Click alterna
      togglePassword.addEventListener("click", (e) => {
        e.preventDefault();
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        setType(type);
        // Mantener foco en el input para no romper el flujo de teclado
        password.focus({ preventScroll: true });
      });

      // Mantener presionado para peek
      const peekStart = () => setType("text");
      const peekEnd = () => setType("password");

      togglePassword.addEventListener("mousedown", peekStart);
      togglePassword.addEventListener("touchstart", peekStart, { passive: true });
      document.addEventListener("mouseup", peekEnd);
      document.addEventListener("touchend", peekEnd);
      document.addEventListener("touchcancel", peekEnd);
    }

    // ---------- Envío seguro ----------
    form.addEventListener("submit", (ev) => {
      // Evita doble submit accidental
      if (form.dataset.submitted === "true") {
        ev.preventDefault();
        return;
      }

      const okEmail = validateEmail();
      updatePwdHint();
      const okPwd = !password || password.value.length > 0;

      if (!okEmail || !okPwd) {
        ev.preventDefault();
        // Enfocar el primer inválido
        const firstInvalid = $(".is-invalid", form) || email || password;
        firstInvalid?.focus({ preventScroll: true });
        return;
      }

      // Persistir email si corresponde
      persistEmail();

      // Estado de cargando
      submitBtn?.classList.add("is-loading");
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.setAttribute("aria-busy", "true");
      }
      form.dataset.submitted = "true";
    });

    // Si el usuario corrige datos, permitimos enviar de nuevo (por si el backend devuelve errores)
    // *Cuando Laravel re-renderiza la vista con errores, este JS se ejecuta otra vez y el dataset se reinicia.
    [email, password].forEach((el) =>
      el?.addEventListener("input", () => {
        form.dataset.submitted = "false";
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.removeAttribute("aria-busy");
          submitBtn.classList.remove("is-loading");
        }
      })
    );

    // ---------- Accesibilidad extra ----------
    // Enter en password envía el form (comportamiento nativo, pero garantizamos focus/validación)
    password?.addEventListener("keydown", (e) => {
      if (e.key === "Enter") {
        // disparamos submit, el handler controla estados
        form.requestSubmit ? form.requestSubmit() : form.submit();
      }
    });

    // Si el backend envía errores, aseguramos foco en el primer .is-invalid al cargar
    const firstInvalidOnLoad = $(".is-invalid", form);
    firstInvalidOnLoad?.focus({ preventScroll: true });
  });
})();
