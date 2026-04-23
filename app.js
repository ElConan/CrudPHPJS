let usuarios = [];
let usuariosOriginal = [];

// 1. Consumir API
fetch("https://jsonplaceholder.typicode.com/users")
    .then(res => res.json())
    .then(data => {
        usuarios = data;
        usuariosOriginal = data;

        mostrarUsuarios(usuarios);
        cargarCiudades(usuarios);
    });

// 2. Mostrar en tabla
function mostrarUsuarios(data) {
    const tabla = document.getElementById("tabla");
    tabla.innerHTML = "";

    data.forEach(user => {
        tabla.innerHTML += `
        <tr>
            <td>${user.name}</td>
            <td>${user.email}</td>
            <td>${user.address.city}</td>
        </tr>`;
    });
}

// 3. Cargar filtro de ciudades
function cargarCiudades(data) {
    const filtro = document.getElementById("filtro");

    const ciudades = [...new Set(data.map(u => u.address.city))];

    ciudades.forEach(ciudad => {
        filtro.innerHTML += `<option value="${ciudad}">${ciudad}</option>`;
    });
}

// 4. Buscar por nombre
document.getElementById("buscar").addEventListener("keyup", function () {
    const texto = this.value.toLowerCase();

    const filtrados = usuariosOriginal.filter(u =>
        u.name.toLowerCase().includes(texto)
    );

    mostrarUsuarios(filtrados);
});

// 5. Filtrar por ciudad
document.getElementById("filtro").addEventListener("change", function () {
    const ciudad = this.value;

    let filtrados = usuariosOriginal;

    if (ciudad !== "") {
        filtrados = usuariosOriginal.filter(u =>
            u.address.city === ciudad
        );
    }

    mostrarUsuarios(filtrados);
});