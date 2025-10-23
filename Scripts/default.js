// + | ------------------------------------------------------------------------
// + | BalafonWiki - Script principal
// + | 

"use strict";

document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la recherche
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.closest('form').submit();
            }
        });
    }
    
    // Smooth scroll pour les ancres
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Copie du code
    document.querySelectorAll('pre code').forEach(block => {
        const button = document.createElement('button');
        button.className = 'copy-code-btn';
        button.textContent = 'Copier';
        button.style.cssText = 'position: absolute; top: 5px; right: 5px; padding: 5px 10px; font-size: 12px; cursor: pointer;';
        
        const wrapper = document.createElement('div');
        wrapper.style.position = 'relative';
        block.parentElement.insertBefore(wrapper, block.parentElement.firstChild);
        wrapper.appendChild(block.parentElement);
        wrapper.insertBefore(button, wrapper.firstChild);
        
        button.addEventListener('click', function() {
            const code = block.textContent;
            navigator.clipboard.writeText(code).then(() => {
                button.textContent = 'Copié !';
                setTimeout(() => {
                    button.textContent = 'Copier';
                }, 2000);
            });
        });
    });
});
