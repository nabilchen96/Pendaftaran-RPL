const toggle = document.querySelector('.sidebar-toggle');
const menu = document.getElementById('workspace-nav');
const compact = window.matchMedia('(max-width: 800px)');

function setExpanded(expanded) {
    toggle.setAttribute('aria-expanded', String(expanded));
    menu.hidden = !expanded;
}

function updateLayout() {
    toggle.hidden = !compact.matches;
    setExpanded(!compact.matches);
}

toggle.addEventListener('click', () => {
    setExpanded(toggle.getAttribute('aria-expanded') === 'false');
});

menu.addEventListener('click', (event) => {
    if (compact.matches && event.target.closest('a')) {
        setExpanded(false);
    }
});

compact.addEventListener('change', updateLayout);
updateLayout();
