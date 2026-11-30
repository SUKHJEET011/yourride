const navToggle = document.querySelector('.nav-toggle');
const nav = document.querySelector('#primary-nav');
if (navToggle && nav) {
  navToggle.addEventListener('click', () => {
    const expanded = navToggle.getAttribute('aria-expanded') === 'true';
    navToggle.setAttribute('aria-expanded', String(!expanded));
    nav.classList.toggle('is-open', !expanded);
  });
  nav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      navToggle.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
    });
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && navToggle.getAttribute('aria-expanded') === 'true') {
      navToggle.setAttribute('aria-expanded', 'false');
      nav.classList.remove('is-open');
      navToggle.focus();
    }
  });
}

document.querySelectorAll('[data-trip-type]').forEach((select) => {
  const returnWrap = document.querySelector('[data-return-wrap]');
  const returnDate = document.querySelector('[name="return_date"]');
  const updateReturn = () => {
    if (!returnWrap) return;
    const roundTrip = select.value === 'round_trip';
    returnWrap.hidden = !roundTrip;
    if (returnDate) returnDate.required = roundTrip;
  };
  select.addEventListener('change', updateReturn);
  updateReturn();
});

document.querySelectorAll('input[type="date"]').forEach((field) => {
  const now = new Date();
  const localToday = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  field.min = localToday;
});

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const revealTargets = document.querySelectorAll(
  '.section-head, .trust-item, .vehicle-card, .service-card, .destination-card, .destination-detail, .split-copy, .contact-panel, .steps-grid li'
);

if (!reducedMotion && 'IntersectionObserver' in window && revealTargets.length) {
  revealTargets.forEach((element, index) => {
    element.classList.add('motion-reveal');
    element.style.setProperty('--reveal-delay', `${Math.min(index % 4, 3) * 75}ms`);
  });

  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -28px 0px' });

  revealTargets.forEach((element) => revealObserver.observe(element));
}

const progressBar = document.querySelector('.scroll-progress > span');
if (progressBar) {
  let waitingForFrame = false;
  const updateProgress = () => {
    const scrollable = document.documentElement.scrollHeight - window.innerHeight;
    const progress = scrollable > 0 ? window.scrollY / scrollable : 0;
    progressBar.style.transform = `scaleX(${Math.max(0, Math.min(progress, 1))})`;
    waitingForFrame = false;
  };
  window.addEventListener('scroll', () => {
    if (!waitingForFrame) {
      window.requestAnimationFrame(updateProgress);
      waitingForFrame = true;
    }
  }, { passive: true });
  updateProgress();
}
