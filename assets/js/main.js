// EduSphere AI — Main JavaScript

document.addEventListener("DOMContentLoaded", () => {
  // ── Navbar scroll effect ─────────────────────────────────
  const nav = document.getElementById("mainNav");
  if (nav) {
    window.addEventListener(
      "scroll",
      () => {
        nav.classList.toggle("scrolled", window.scrollY > 40);
      },
      { passive: true },
    );
  }

  // ── Counter animation ────────────────────────────────────
  const counters = document.querySelectorAll("[data-count]");
  const countObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const target = parseFloat(el.dataset.count);
        const suffix = el.dataset.suffix || "";
        const decimals = el.dataset.decimals
          ? parseInt(el.dataset.decimals)
          : 0;
        const duration = 1800;
        const start = performance.now();
        const animate = (now) => {
          const elapsed = Math.min((now - start) / duration, 1);
          const ease = 1 - Math.pow(1 - elapsed, 3);
          el.textContent = (target * ease).toFixed(decimals) + suffix;
          if (elapsed < 1) requestAnimationFrame(animate);
          else el.textContent = target.toFixed(decimals) + suffix;
        };
        requestAnimationFrame(animate);
        countObserver.unobserve(el);
      });
    },
    { threshold: 0.5 },
  );
  counters.forEach((c) => countObserver.observe(c));

  // ── Password visibility toggle ───────────────────────────
  document.querySelectorAll("[data-toggle-password]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const target = document.getElementById(btn.dataset.togglePassword);
      if (!target) return;
      const isText = target.type === "text";
      target.type = isText ? "password" : "text";
      btn.querySelector("i").className = isText
        ? "fas fa-eye"
        : "fas fa-eye-slash";
    });
  });

  // ── Password strength meter ──────────────────────────────
  const pwdInput = document.getElementById("password");
  const strengthBar = document.getElementById("passwordStrength");
  const strengthText = document.getElementById("strengthText");
  if (pwdInput && strengthBar) {
    pwdInput.addEventListener("input", () => {
      const val = pwdInput.value;
      let score = 0;
      if (val.length >= 8) score++;
      if (/[A-Z]/.test(val)) score++;
      if (/[0-9]/.test(val)) score++;
      if (/[^A-Za-z0-9]/.test(val)) score++;

      strengthBar.className = `password-strength strength-${score}`;
      if (strengthText) {
        const labels = ["", "Weak", "Fair", "Good", "Strong"];
        const colors = ["", "#FF6B6B", "#FFBE0B", "#4ECDC4", "#00D4AA"];
        strengthText.textContent = labels[score] || "";
        strengthText.style.color = colors[score] || "";
      }
    });
  }

  // ── Dashboard sidebar active tab ─────────────────────────
  const urlParams = new URLSearchParams(window.location.search);
  const activeTab = urlParams.get("tab") || "overview";
  document.querySelectorAll(".sidebar-nav-item[data-tab]").forEach((item) => {
    item.classList.toggle("active", item.dataset.tab === activeTab);
  });
  document.querySelectorAll(".tab-content-section").forEach((section) => {
    section.classList.toggle("d-none", section.dataset.tab !== activeTab);
  });
  document.querySelectorAll(".sidebar-nav-item[data-tab]").forEach((item) => {
    item.addEventListener("click", () => {
      const tab = item.dataset.tab;
      document
        .querySelectorAll(".sidebar-nav-item[data-tab]")
        .forEach((i) => i.classList.remove("active"));
      item.classList.add("active");
      document.querySelectorAll(".tab-content-section").forEach((s) => {
        s.classList.toggle("d-none", s.dataset.tab !== tab);
      });
      const url = new URL(window.location);
      url.searchParams.set("tab", tab);
      window.history.replaceState({}, "", url);
    });
  });

  // ── Category filter on courses page ─────────────────────
  document.querySelectorAll(".category-pill[data-filter]").forEach((pill) => {
    pill.addEventListener("click", (e) => {
      e.preventDefault();
      document
        .querySelectorAll(".category-pill[data-filter]")
        .forEach((p) => p.classList.remove("active"));
      pill.classList.add("active");
      const filter = pill.dataset.filter;
      document.querySelectorAll(".course-item").forEach((card) => {
        if (filter === "all" || card.dataset.category === filter) {
          card.style.display = "";
        } else {
          card.style.display = "none";
        }
      });
    });
  });

  // ── Toast notifications ──────────────────────────────────
  window.showToast = (message, type = "success") => {
    const container =
      document.getElementById("toastContainer") ||
      (() => {
        const c = document.createElement("div");
        c.id = "toastContainer";
        c.style.cssText =
          "position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;display:flex;flex-direction:column;gap:.5rem;";
        document.body.appendChild(c);
        return c;
      })();
    const icons = {
      success: "check-circle",
      danger: "exclamation-circle",
      info: "info-circle",
      warning: "exclamation-triangle",
    };
    const toast = document.createElement("div");
    toast.className = `alert alert-${type} d-flex align-items-center gap-2 shadow-lg mb-0`;
    toast.style.cssText =
      "min-width:280px;max-width:380px;animation:slideIn .3s ease;";
    toast.innerHTML = `<i class="fas fa-${icons[type] || "info-circle"}"></i>${message}`;
    container.appendChild(toast);
    setTimeout(() => {
      toast.style.opacity = "0";
      toast.style.transition = "opacity .3s";
      setTimeout(() => toast.remove(), 300);
    }, 3500);
  };

  // ── Animate on scroll ────────────────────────────────────
  const animObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("animated");
          animObserver.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.12 },
  );
  document.querySelectorAll(".animate-on-scroll").forEach((el) => {
    el.style.opacity = "0";
    el.style.transform = "translateY(24px)";
    el.style.transition = "opacity .5s ease, transform .5s ease";
    animObserver.observe(el);
  });
  document.addEventListener("animationend", (e) => {
    if (e.target.classList.contains("animate-on-scroll")) {
      e.target.style.opacity = "1";
      e.target.style.transform = "none";
    }
  });
  // Trigger immediately visible elements
  document.querySelectorAll(".animate-on-scroll.animated").forEach((el) => {
    el.style.opacity = "1";
    el.style.transform = "none";
  });
});

// Slide-in keyframe (injected once)
const style = document.createElement("style");
style.textContent =
  "@keyframes slideIn{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:none}}";
document.head.appendChild(style);
