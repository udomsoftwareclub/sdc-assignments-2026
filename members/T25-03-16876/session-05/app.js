'use strict';

/* ---------- A1: form validation ---------- */
const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

function fieldError(input) {
  const value = input.value.trim();
  if (value === '') return input.required ? 'This field is required.' : '';
  if (input.type === 'email' && !EMAIL_RE.test(value)) return 'Enter a valid email address.';
  if (input.type === 'password' && value.length < 6) return 'Password must be at least 6 characters.';
  return '';
}

function showFieldError(input, message) {
  const box = input.closest('.field').querySelector('.error');
  box.textContent = message;
  box.hidden = message === '';
  input.classList.toggle('invalid', message !== '');
}

function setupForm(form) {
  const inputs = [...form.querySelectorAll('input, select')];

  // Hide the error as soon as the user fixes the field.
  inputs.forEach((input) => {
    const recheck = () => {
      if (input.classList.contains('invalid')) showFieldError(input, fieldError(input));
    };
    input.addEventListener('input', recheck);
    input.addEventListener('change', recheck);
  });

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    let firstBad = null;
    inputs.forEach((input) => {
      const message = fieldError(input);
      showFieldError(input, message);
      if (message && !firstBad) firstBad = input;
    });
    if (firstBad) {
      firstBad.focus();
      return;
    }
    window.location.href = form.dataset.next;
  });
}

/* ---------- A2 + A3: fetch data, render cards, live search ---------- */
let spaces = [];

function setStatus(message, withRetry) {
  const status = document.getElementById('status');
  status.replaceChildren();
  if (!message) return;
  const box = document.createElement('div');
  box.className = withRetry ? 'notice bad' : 'notice';
  const text = document.createElement('p');
  text.textContent = message;
  box.append(text);
  if (withRetry) {
    const button = document.createElement('button');
    button.type = 'button';
    button.className = 'btn';
    button.textContent = 'Try again';
    button.addEventListener('click', loadSpaces);
    box.append(button);
  }
  status.append(box);
}

function renderCards(list) {
  const cards = document.getElementById('cards');
  cards.replaceChildren();
  if (list.length === 0) {
    setStatus('No study spaces found.', false);
    return;
  }
  setStatus('', false);
  list.forEach((item) => {
    const card = document.createElement('article');
    card.className = 'card';
    const title = document.createElement('h2');
    title.textContent = item.title;
    const place = document.createElement('p');
    place.className = 'meta';
    place.textContent = 'Location: ' + item.location;
    const info = document.createElement('p');
    info.className = 'meta';
    info.textContent = item.noise + ' · ' + item.seats + ' seats';
    card.append(title, place, info);
    cards.append(card);
  });
}

async function loadSpaces() {
  setStatus('Loading study spaces...', false);
  try {
    const response = await fetch('data.json');
    if (!response.ok) throw new Error('HTTP ' + response.status);
    spaces = await response.json();
    renderCards(spaces);
  } catch (error) {
    document.getElementById('cards').replaceChildren();
    setStatus('Could not load the study spaces. Please check your connection and try again.', true);
  }
}

function setupDashboard() {
  const search = document.getElementById('search');
  search.addEventListener('input', () => {
    const term = search.value.trim().toLowerCase();
    const filtered = spaces.filter((item) =>
      item.title.toLowerCase().includes(term) || item.location.toLowerCase().includes(term));
    renderCards(filtered); // filters the array already loaded, no new fetch
  });
  loadSpaces();
}

/* ---------- start ---------- */
const loginForm = document.getElementById('login-form');
const actionForm = document.getElementById('action-form');
if (loginForm) setupForm(loginForm);
if (actionForm) setupForm(actionForm);
if (document.getElementById('cards')) setupDashboard();
