document.addEventListener('DOMContentLoaded', function() {
    eventListeners();

    darkMode();
})

function darkMode(){
    const prefiereDarkMode = window.matchMedia('(prefers-color-scheme: dark)');
    
    // Verificar si hay preferencia guardada en localStorage
    const darkModeGuardado = localStorage.getItem('darkMode');
    
    if(darkModeGuardado !== null) {
        // Usar la preferencia guardada del usuario
        if(darkModeGuardado === 'true') {
            document.body.classList.add('dark-mode');
        } else {
            document.body.classList.remove('dark-mode');
        }
    } else {
        // Si no hay preferencia guardada, usar la del sistema
        if(prefiereDarkMode.matches) {
            document.body.classList.add('dark-mode');
        } else {
            document.body.classList.remove('dark-mode');
        }
    }

    // Escuchar cambios en preferencia del sistema (solo si no hay preferencia guardada)
    prefiereDarkMode.addEventListener('change', function(){
        if(localStorage.getItem('darkMode') === null) {
            if(prefiereDarkMode.matches) {
                document.body.classList.add('dark-mode');
            } else {
                document.body.classList.remove('dark-mode');
            }
        }
    })

    const botonDarkMode = document.querySelector('.dark-mode-boton');

    botonDarkMode.addEventListener('click', function() {
        document.body.classList.toggle('dark-mode');
        // Guardar la preferencia del usuario
        const isDarkMode = document.body.classList.contains('dark-mode');
        localStorage.setItem('darkMode', isDarkMode);
    })
}

function eventListeners() {
    const mobileMenu = document.querySelector('.mobile-menu');

    mobileMenu.addEventListener('click', navegacionResponsive);
}

function navegacionResponsive() {
    const navegacion = document.querySelector('.navegacion');

    if(navegacion.classList.contains('mostrar')) {
        navegacion.classList.remove('mostrar');
    } else {
        navegacion.classList.add('mostrar');
    }
}