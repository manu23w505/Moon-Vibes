// Efecto simple de bienvenida en consola
console.log("Moon Vibes - Cargado correctamente.");

// Ejemplo de interacción con el botón de Login
const loginBtn = document.getElementById('loginBtn');

loginBtn.addEventListener('click', () => {
    const user = prompt("Ingresa tu nombre de melómano:");
    if (user) {
        alert("¡Bienvenido a la órbita de Moon Vibes, " + user + "!");
    }
});
