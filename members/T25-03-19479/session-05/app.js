//My re-usable ,helper functions

function showError(input, message) {
  const errorEl = document.getElementById(`${input.id}-error`);
  input.classList.add('input-error');
  if (errorEl) {
    errorEl.textContent = message;
  }
}

function clearError(input) {
  const errorEl = document.getElementById(`${input.id}-error`);
  input.classList.remove('input-error');
  if (errorEl) {
    errorEl.textContent = '';
  }
}

//regular expression
function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim());
}

// 1. LOGIN FORM VALIDATION (index.html)
const loginForm = document.getElementById('login-form');

if (loginForm) {
  const emailInput = document.getElementById('email');
  const passwordInput = document.getElementById('password');
  const dormSelect = document.getElementById('dormitory');

  [emailInput, passwordInput, dormSelect].forEach((field) => {
    if (field) {
      field.addEventListener('input', () => clearError(field));
    }
  });

  loginForm.addEventListener('submit', (event) => {
    event.preventDefault();
    let isValid = true;

    if (!emailInput.value.trim()) {
      showError(emailInput, 'Email address is required.');
      isValid = false;
    } else if (!isValidEmail(emailInput.value)) {
      showError(emailInput, 'Please enter a valid email address (e.g., name@udom.ac.tz).');
      isValid = false;
    }

    if (!passwordInput.value) {
      showError(passwordInput, 'Password is required.');
      isValid = false;
    } else if (passwordInput.value.length < 6) {
      showError(passwordInput, 'Password must be at least 6 characters long.');
      isValid = false;
    }

    if (!dormSelect.value) {
      showError(dormSelect, 'Please select your dormitory block.');
      isValid = false;
    }

    if (isValid) {
      window.location.href = 'dashboard.html';
    }
  });
}

// 2. ACTION FORM VALIDATION (action.html)
const actionForm = document.getElementById('action-form');

if (actionForm) {
  const routerInput = document.getElementById('router-name');
  const packageSelect = document.getElementById('package');
  const phoneInput = document.getElementById('pay-phone');

  const params = new URLSearchParams(window.location.search);
  if (params.get('router') && routerInput) {
    routerInput.value = params.get('router');
  }

  [routerInput, packageSelect, phoneInput].forEach((field) => {
    if (field) {
      field.addEventListener('input', () => clearError(field));
    }
  });

  actionForm.addEventListener('submit', (event) => {
    event.preventDefault();
    let isValid = true;

    if (!routerInput.value.trim()) {
      showError(routerInput, 'Router name is required.');
      isValid = false;
    }

    if (!packageSelect.value) {
      showError(packageSelect, 'Please choose an internet bundle.');
      isValid = false;
    }

    const cleanPhone = phoneInput.value.replace(/\s+/g, '');
    if (!cleanPhone) {
      showError(phoneInput, 'Mobile money number is required.');
      isValid = false;
    } else if (!/^\d{10}$/.test(cleanPhone)) {
      showError(phoneInput, 'Enter a valid 10-digit phone number (e.g., 0712345678).');
      isValid = false;
    }

    if (isValid) {
      window.location.href = 'dashboard.html';
    }
  });
}

// 3. FETCH DATA + LIVE SEARCH (dashboard.html)
const routersGrid = document.getElementById('routers-grid');

if (routersGrid) {
  const searchInput = document.getElementById('search-input');
  const statusBox = document.getElementById('status-box');
  const statusText = document.getElementById('status-text');
  const retryBtn = document.getElementById('retry-btn');

  let allRouters = [];

  function setState(message, showRetry = false) {
    routersGrid.replaceChildren();
    statusText.textContent = message;
    retryBtn.hidden = !showRetry;
    statusBox.hidden = false;
  }

  function hideState() {
    statusBox.hidden = true;
    retryBtn.hidden = true;
  }

  function renderRouters(routers) {
    routersGrid.replaceChildren();

    if (routers.length === 0) {
      setState('No Wi-Fi routers match your search.', false);
      return;
    }

    hideState();

    routers.forEach((router) => {
      const card = document.createElement('article');
      card.className = 'card router-card';

      const header = document.createElement('div');
      header.className = 'card-header';

      const title = document.createElement('h3');
      title.textContent = router.title;

      const signal = document.createElement('span');
      signal.className = router.signal.toLowerCase().includes('strong')
        ? 'signal strong'
        : 'signal medium';
      signal.textContent = router.signal;

      header.append(title, signal);

      const meta = document.createElement('p');
      meta.className = 'router-meta';
      meta.textContent = `${router.block} · ${router.speed}`;

      const price = document.createElement('p');
      price.className = 'price-tag';
      price.textContent = `From ${router.price}`;

      const link = document.createElement('a');
      link.className = 'buy-button';
      link.href = `action.html?router=${encodeURIComponent(router.title)}`;
      link.textContent = 'Buy Bundle';

      card.append(header, meta, price, link);
      routersGrid.appendChild(card);
    });
  }

  async function loadRouters() {
    setState('Loading nearby dorm routers...', false);

    try {
      const response = await fetch('data.json');
      if (!response.ok) {
        throw new Error(`HTTP error ${response.status}`);
      }
      allRouters = await response.json();
      renderRouters(allRouters);
    } catch (error) {
      setState('Could not load routers. Please check your connection and try again.', true);
    }
  }

  searchInput.addEventListener('input', () => {
    const query = searchInput.value.trim().toLowerCase();
    const filtered = allRouters.filter((router) =>
      router.title.toLowerCase().includes(query) ||
      router.block.toLowerCase().includes(query) ||
      router.price.toLowerCase().includes(query)
    );
    renderRouters(filtered);
  });

  retryBtn.addEventListener('click', loadRouters);

  loadRouters();
}
