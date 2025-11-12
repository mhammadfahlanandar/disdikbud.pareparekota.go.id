document.querySelectorAll('.dropdown-submenu').forEach(function (element) {
    element.addEventListener('mouseenter', function () {
        let submenu = element.querySelector('.dropdown-menu');
        submenu.classList.add('show');
    });

    element.addEventListener('mouseleave', function () {
        let submenu = element.querySelector('.dropdown-menu');
        submenu.classList.remove('show');
    });

    // Support click mobile
    element.querySelector('a').addEventListener('click', function (e) {
        e.preventDefault();
        e.stopPropagation();
        element.querySelector('.dropdown-menu').classList.toggle('show');
    });
});

function toggleDescription(card) {
    const desc = card.querySelector('.cagar-description');
    const allDesc = document.querySelectorAll('.cagar-description');
    allDesc.forEach(d => { if(d !== desc) d.style.display = 'none'; });
    desc.style.display = (desc.style.display === 'block') ? 'none' : 'block';
}
