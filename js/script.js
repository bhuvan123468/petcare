const toggle = document.querySelector('.js-nav-toggler');
const nav = document.querySelector('.js-nav');

function showMenu(open) {
  nav.classList.toggle('active', open);
  toggle.classList.toggle('active', open);
  toggle.setAttribute('aria-expanded', String(open));
}

toggle.addEventListener('click', () => showMenu(!nav.classList.contains('active')));
document.addEventListener('click', event => {
  if (!toggle.contains(event.target)) showMenu(false);
});
document.addEventListener('keydown', event => {
  if (event.key === 'Escape') showMenu(false);
});
