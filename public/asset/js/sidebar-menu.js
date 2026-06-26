var slc = document.querySelector('button[data-drawer-toggle]'), sidebar = document.getElementById('logo-sidebar');

slc.addEventListener("click", () => {
    if(sidebar) {
        sidebar.classList.toggle('-translate-x-full')
    }
})
