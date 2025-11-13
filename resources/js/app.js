import './bootstrap';
import {timer} from './time.js'
import {setupMenu} from './menu.js'

import.meta.glob([
    '../assets/**',
    '../fonts/**',
]);

document.addEventListener('DOMContentLoaded', () => {
    const time = document.querySelector('.time');
    if(time){
        timer(time);
    }


    const menuItems = document.getElementsByClassName("menu-item");
    const btnLearnMore = document.getElementById('btnLearnMore')


    if (btnLearnMore && menuItems) {
        setupMenu(menuItems);
        btnLearnMore.addEventListener('click', () => {
            menuItems[0].click()
        })
    }


    const contactForm = document.getElementById('contact-form');


    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = contactForm.querySelector('#email');
            const name = contactForm.querySelector('#name');
            const phone = contactForm.querySelector('#phone');
            const message = contactForm.querySelector('#message');
            const recaptcha_token = contactForm.querySelector('#recaptcha_token');

            const oldAlert = document.querySelector('.alert-contact');
            oldAlert?.remove();
            const alert = document.createElement('div')

            if (e.target.action) {
                await axios.post(e.target.action, {
                    email: email?.value,
                    name: name?.value,
                    phone: phone?.value,
                    message: message?.value,
                    recaptcha_token: recaptcha_token?.value,
                }).then(response => {
                    if (response.status === 200) {

                        alert.classList.add('bg-green-300', 'rounded', 'text-green-800', 'p-3', 'alert-contact')
                        alert.innerHTML = response.data?.message;
                        e.target.prepend(alert)

                    }
                }).catch(errors => {
                    alert.classList.add('bg-red-300', 'rounded', 'text-red-800', 'p-3', 'alert-contact')
                    alert.innerHTML = errors.response?.data?.error;
                    e.target.prepend(alert)
                });
            }
        })
    }


    const menuItemsContainer = document.getElementById('menu-items-container')
    const menuBtn = document.getElementById('menu-btn')

    if (menuBtn) {
        menuBtn.addEventListener('click', () => {
            menuItemsContainer.classList.toggle('slide-in-top')
            menuItemsContainer.classList.toggle('slide-out-top')
        })

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#menu')) {
                if (menuItemsContainer.classList.contains('slide-in-top')) {
                    menuItemsContainer.classList.remove('slide-in-top')
                    menuItemsContainer.classList.add('slide-out-top')
                }
            }
        })
    }

    document.addEventListener('keyup', (e) => {
        if (e.key === 'Escape') {
            if (menuItemsContainer.classList.contains('slide-in-top')) {
                menuItemsContainer.classList.remove('slide-in-top')
                menuItemsContainer.classList.add('slide-out-top')
            }
        }
    })


})
