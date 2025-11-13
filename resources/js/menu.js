export function setupMenu(menuItems) {
    for (let i = 0; i < menuItems.length; i++) {
        const element = document.querySelector(menuItems[i].dataset.target);
        if (element) {
            menuItems[i].addEventListener('click', (e) => {
                const currentPage = document.querySelector('.current-page')
                const parent = e.target.parentNode;
                if (parent) {
                    const activeMenu = document.querySelector('.active')
                    if (activeMenu) {
                        activeMenu.classList.remove('active')
                    }
                    parent.classList.add('active')

                }
                currentPage.classList.remove('current-page', 'fade-in-left', 'fade-in');
                currentPage.classList.add('fade-out-right');

                setTimeout(() => {
                    currentPage.classList.remove('flex');
                    currentPage.classList.add('hidden');
                    element.classList.remove('hidden', 'fade-out-right')
                    element.classList.add('current-page', 'flex', 'fade-in-left')
                }, 300)


            })
        }

    }
}
