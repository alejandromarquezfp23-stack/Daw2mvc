// Coordina las secciones del panel y la ordenacion compartida por sus tablas.
class AdminVista {
    static claveUltimaTabla = "admin:ultima-tabla";
    static prefijoOrden = "admin:orden:";

    constructor() {
        this.productos = new Productos();
        this.categorias = new Categorias();
        this.ingredientes = new Ingredientes();
        this.ofertas = new Ofertas();
        this.pedidos = new Pedidos();
        this.usuarios = new Usuarios();

        this.inicializar();
    }

    // Ordena las filas ya creadas usando los valores guardados en sus atributos data.
    static ordenarFilas(tabla, criterio) {
        const cuerpo = document.getElementById(tabla);
        // Traduce el criterio del boton al atributo de cada fila que se debe comparar.
        const propiedades = {
            id: "sortId",
            nombre: "sortNombre",
            valor: "sortValor"
        };
        const propiedad = propiedades[criterio];

        if (!cuerpo || !propiedad) {
            return;
        }

        const filas = Array.from(cuerpo.querySelectorAll("tr[data-sort-id]"));

        filas.sort((filaA, filaB) => {
            const valorA = filaA.dataset[propiedad] ?? "";
            const valorB = filaB.dataset[propiedad] ?? "";

            if (valorA === "" && valorB === "") {
                return Number(filaA.dataset.sortId) - Number(filaB.dataset.sortId);
            }
            if (valorA === "") {
                return 1;
            }
            if (valorB === "") {
                return -1;
            }

            const numeroA = Number(valorA);
            const numeroB = Number(valorB);
            // Compara como numero cuando puede; si no, compara texto en orden alfabetico.
            const sonNumeros = Number.isFinite(numeroA) && Number.isFinite(numeroB);
            const comparacion = sonNumeros
                ? numeroA - numeroB
                : valorA.localeCompare(valorB, "es", { sensitivity: "base" });

            return comparacion || Number(filaA.dataset.sortId) - Number(filaB.dataset.sortId);
        });

        filas.forEach(fila => cuerpo.append(fila));
    }

    // Recupera el criterio, actualiza el boton activo y lo aplica a la tabla.
    static aplicarOrden(tabla) {
        const clave = `${AdminVista.prefijoOrden}${tabla}`;
        const grupo = document.querySelector(`[data-sort-group="${tabla}"]`);
        const botones = grupo ? Array.from(grupo.querySelectorAll("[data-sort-by]")) : [];
        const guardado = sessionStorage.getItem(clave);
        const criterio = botones.some(boton => boton.dataset.sortBy === guardado)
            ? guardado
            : "id";

        botones.forEach(boton => {
            const seleccionado = boton.dataset.sortBy === criterio;
            boton.classList.toggle("btn-dark", seleccionado);
            boton.classList.toggle("btn-outline-dark", !seleccionado);
            boton.setAttribute("aria-pressed", String(seleccionado));
        });

        AdminVista.ordenarFilas(tabla, criterio);
    }

    // Conecta las secciones, tablas y formularios al cargar el panel.
    inicializar() {
        this.configurarPestanas();
        this.configurarOrdenacion();

        this.productos.cargarProductos();
        this.categorias.cargarCategorias();
        this.ingredientes.cargarIngredientes();
        this.ofertas.cargarOfertas();
        this.pedidos.cargarPedidos();
        this.usuarios.cargarUsuarios();

        this.productos.configurarModalProducto();
        this.categorias.configurarModalCategoria();
        this.ingredientes.configurarModalIngrediente();
        this.ofertas.configurarModalOferta();
        this.pedidos.configurarModalPedido();
        this.usuarios.configurarModalUsuario();
    }

    // Permite cambiar de tabla sin recargar la pagina y recuerda la ultima elegida.
    configurarPestanas() {
        const botones = document.querySelectorAll('[data-table-target]');
        const paneles = document.querySelectorAll('[data-table-panel]');

        const seleccionarTabla = (tablaSeleccionada, guardarPreferencia) => {
            paneles.forEach(panel => {
                panel.hidden = panel.id !== `tabla-${tablaSeleccionada}`;
            });

            botones.forEach(boton => {
                const seleccionado = boton.dataset.tableTarget === tablaSeleccionada;

                boton.classList.toggle('btn-dark', seleccionado);
                boton.classList.toggle('btn-outline-dark', !seleccionado);
                boton.setAttribute('aria-pressed', String(seleccionado));
            });

            if (guardarPreferencia) {
                localStorage.setItem(AdminVista.claveUltimaTabla, tablaSeleccionada);
            }
        };

        botones.forEach(boton => {
            boton.addEventListener('click', () => {
                seleccionarTabla(boton.dataset.tableTarget, true);
            });
        });

        const tablaGuardada = localStorage.getItem(AdminVista.claveUltimaTabla);
        const tablaExiste = Array.from(botones).some(
            boton => boton.dataset.tableTarget === tablaGuardada
        );
        const tablaInicial = tablaExiste
            ? tablaGuardada
            : (botones.length > 0 ? botones[0].dataset.tableTarget : null);

        if (tablaInicial) {
            seleccionarTabla(tablaInicial, false);
        }
    }

    // Conecta los botones de orden y guarda su seleccion solo durante esta pestana.
    configurarOrdenacion() {
        document.querySelectorAll("[data-sort-group]").forEach(grupo => {
            const tabla = grupo.dataset.sortGroup;
            const clave = `${AdminVista.prefijoOrden}${tabla}`;

            grupo.querySelectorAll("[data-sort-by]").forEach(boton => {
                boton.addEventListener("click", () => {
                    sessionStorage.setItem(clave, boton.dataset.sortBy);
                    AdminVista.aplicarOrden(tabla);
                });
            });

            AdminVista.aplicarOrden(tabla);
        });
    }
}

// Carga y administra los productos mediante el endpoint JSON correspondiente.
class Productos {
    constructor() {
    }

    // Pide los productos a la API y construye sus filas y botones de accion.
    cargarProductos() {
        fetch("index.php?controller=admin&action=apiProducto")
        .then(respuesta => respuesta.json())
        .then(r => {
            this.productos = r;
            const tablaProductos = document.getElementById("productos");
            tablaProductos.innerHTML = "";

            this.productos.forEach(producto => {
                const tr = document.createElement("tr");
                tr.dataset.sortId = producto.id;
                tr.dataset.sortNombre = producto.nombre ?? "";
                tr.dataset.sortValor = producto.precio ?? "";

                const productoTd = document.createElement("td");
                productoTd.className = "fw-semibold";
                productoTd.textContent = producto.nombre;

                const categoriaTd = document.createElement("td");
                categoriaTd.textContent = producto.categoria_id;

                const precioTd = document.createElement("td");
                precioTd.textContent = `${Number(producto.precio).toFixed(2)} €`;

                const estadoTd = document.createElement("td");
                const estado = document.createElement("span");
                const activo = Number(producto.activo) === 1;

                estado.textContent = activo ? "Activo" : "Inactivo";
                estadoTd.append(estado);

                const accionesTd = document.createElement("td");
                accionesTd.className = "text-end";

                const modificarBtn = document.createElement("button");
                modificarBtn.type = "button";
                modificarBtn.className = "btn btn-sm btn-outline-dark rounded-pill";
                modificarBtn.classList.add("me-2");
                modificarBtn.textContent = "Modificar";

                modificarBtn.addEventListener("click", () => {
                    document.getElementById("productoId").value = producto.id;
                    document.getElementById("nombreProducto").value = producto.nombre;
                    document.getElementById("precioProducto").value = producto.precio;
                    document.getElementById("descripcionProducto").value = producto.descripcion;
                    document.getElementById("categoriaProducto").value = producto.categoria_id;
                    document.getElementById("imagenProducto").value = producto.imagen;
                    document.getElementById("activoProducto").checked = Number(producto.activo) === 1;

                    document.getElementById("tituloModalProducto").textContent = "Modificar producto";

                    this.modalProducto.show();
                });

                const eliminarBtn = document.createElement("button");
                eliminarBtn.type = "button";
                eliminarBtn.className = "btn btn-sm btn-outline-danger rounded-pill";
                eliminarBtn.textContent = "Eliminar";

                eliminarBtn.addEventListener("click", () => {
                    const datos = { id: producto.id };

                    fetch("index.php?controller=admin&action=apiProducto", {
                        method: "DELETE",
                        headers: {"Content-Type": "application/json"},
                        body: JSON.stringify(datos)
                    })
                    .then(respuesta => respuesta.json())
                    .then(r => {
                        if (r.success) {
                            this.cargarProductos();
                            console.log(r);
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                    });
                });

                accionesTd.append(modificarBtn, eliminarBtn);
                tr.append(productoTd, categoriaTd, precioTd, estadoTd, accionesTd);
                tablaProductos.append(tr);
            });
            AdminVista.aplicarOrden("productos");
        })
        .catch(error => console.error("Error:", error));
    }

    // Usa el mismo formulario para crear productos y modificar uno existente.
    configurarModalProducto() {
        this.modalProducto = new bootstrap.Modal(document.getElementById("modalProducto"));

        const formulario = document.getElementById("formProducto");

        document.getElementById("btnAnadirProducto").addEventListener("click", () => {
            formulario.reset();
            document.getElementById("productoId").value = "";
            document.getElementById("tituloModalProducto").textContent = "Añadir producto";
            this.modalProducto.show();
        });

        formulario.addEventListener("submit", (evento) => {
            evento.preventDefault();

            const datos = {
                id: Number(document.getElementById("productoId").value),
                categoria_id: Number(document.getElementById("categoriaProducto").value),
                nombre: document.getElementById("nombreProducto").value,
                descripcion: document.getElementById("descripcionProducto").value,
                precio: Number(document.getElementById("precioProducto").value),
                imagen: document.getElementById("imagenProducto").value,
                activo: document.getElementById("activoProducto").checked ? 1 : 0
            };

            const id = document.getElementById("productoId").value;
            const metodo = id !== "" ? "PUT" : "POST";

            fetch("index.php?controller=admin&action=apiProducto", {
                method: metodo,
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(datos)
            })
            .then(respuesta => respuesta.json())
            .then(r => {
                if (r.success) {
                    this.modalProducto.hide();
                    formulario.reset();
                    this.cargarProductos();
                    console.log(r);
                }
            })
            .catch(error => {
                console.error("Error:", error);
            });
        });
    }
}

// Carga categorias y mantiene actualizado el selector usado por los productos.
class Categorias {
    constructor() {
    }

    // Obtiene las categorias, rellena el selector y crea las filas de la tabla.
    cargarCategorias() {
        fetch("index.php?controller=admin&action=apiCategoria")
        .then(respuesta => respuesta.json())
        .then(r => {
            this.categorias = r;

            const selector = document.getElementById("categoriaProducto");
            selector.innerHTML = '<option value="">Selecciona una categoría</option>';

            this.categorias.forEach(categoria => {
                if (Number(categoria.activa) === 1) {
                    const opcion = document.createElement("option");

                    opcion.value = categoria.id;
                    opcion.textContent = categoria.nombre;

                    selector.append(opcion);
                }
            });

            const tablaCategorias = document.getElementById("categorias");
            tablaCategorias.innerHTML = "";

            this.categorias.forEach(categoria => {
                const tr = document.createElement("tr");
                tr.dataset.sortId = categoria.id;
                tr.dataset.sortNombre = categoria.nombre ?? "";
                tr.dataset.sortValor = categoria.descripcion ?? "";

                const categoriaTd = document.createElement("td");
                categoriaTd.className = "fw-semibold";
                categoriaTd.textContent = categoria.nombre;

                const descripcionTd = document.createElement("td");
                descripcionTd.textContent = categoria.descripcion;

                const estadoTd = document.createElement("td");
                const estado = document.createElement("span");
                const activa = Number(categoria.activa) === 1;

                estado.textContent = activa ? "Activa" : "Inactiva";
                estadoTd.append(estado);

                const accionesTd = document.createElement("td");
                accionesTd.className = "text-end pe-4";

                const modificarBtn = document.createElement("button");
                modificarBtn.type = "button";
                modificarBtn.className = "btn btn-sm btn-outline-dark rounded-pill";
                modificarBtn.classList.add("me-2");
                modificarBtn.textContent = "Modificar";

                modificarBtn.addEventListener("click", () => {
                    document.getElementById("categoriaId").value = categoria.id;
                    document.getElementById("nombreCategoria").value = categoria.nombre;
                    document.getElementById("descripcionCategoria").value = categoria.descripcion;
                    document.getElementById("imagenCategoria").value = categoria.imagen;
                    document.getElementById("activoCategoria").checked = Number(categoria.activa) === 1;

                    document.getElementById("tituloModalCategoria").textContent = "Modificar categoria";

                    this.modalCategoria.show();
                });

                const eliminarBtn = document.createElement("button");
                eliminarBtn.type = "button";
                eliminarBtn.className = "btn btn-sm btn-outline-danger rounded-pill";
                eliminarBtn.textContent = "Eliminar";

                eliminarBtn.addEventListener("click", () => {
                    const datos = { id: categoria.id };

                    fetch("index.php?controller=admin&action=apiCategoria", {
                        method: "DELETE",
                        headers: {"Content-Type": "application/json"},
                        body: JSON.stringify(datos)
                    })
                    .then(respuesta => respuesta.json())
                    .then(r => {
                        if (r.success) {
                            this.cargarCategorias();
                            console.log(r);
                        }
                    })
                    .catch(error => {
                        console.error("Error:", error);
                    });
                });

                accionesTd.append(modificarBtn, eliminarBtn);
                tr.append(categoriaTd, descripcionTd, estadoTd, accionesTd);

                tablaCategorias.append(tr);
            });
            AdminVista.aplicarOrden("categorias");
        })
        .catch(error => console.error("Error:", error));
    }

    // Prepara el formulario de alta y edicion de categorias.
    configurarModalCategoria() {
        this.modalCategoria = new bootstrap.Modal(document.getElementById("modalCategoria"));

        const formulario = document.getElementById("formCategoria");

        document.getElementById("btnAnadirCategoria").addEventListener("click", () => {
            formulario.reset();
            document.getElementById("categoriaId").value = "";
            document.getElementById("tituloModalCategoria").textContent = "Añadir categoria";
            this.modalCategoria.show();
        });

        formulario.addEventListener("submit", (evento) => {
            evento.preventDefault();

            const datos = {
                id: Number(document.getElementById("categoriaId").value),
                nombre: document.getElementById("nombreCategoria").value,
                descripcion: document.getElementById("descripcionCategoria").value,
                imagen: document.getElementById("imagenCategoria").value,
                activa: document.getElementById("activoCategoria").checked ? 1 : 0
            };

            const id = document.getElementById("categoriaId").value;
            const metodo = id !== "" ? "PUT" : "POST";

            fetch("index.php?controller=admin&action=apiCategoria", {
                method: metodo,
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(datos)
            })
            .then(respuesta => respuesta.json())
            .then(r => {
                if (r.success) {
                    this.modalCategoria.hide();
                    formulario.reset();
                    this.cargarCategorias();
                    console.log(r);
                }
            })
            .catch(error => {
                console.error("Error:", error);
            });
        });
    }
}

// Carga y administra los ingredientes disponibles para personalizar productos.
class Ingredientes {
    constructor() {
    }

    // Obtiene los ingredientes y crea sus filas con acciones de edicion y borrado.
    cargarIngredientes() {
        fetch("index.php?controller=admin&action=apiIngrediente")
        .then(respuesta => respuesta.json())
        .then(r => {
            this.ingredientes = r;

            const tablaIngredientes = document.getElementById("ingredientes");
            tablaIngredientes.innerHTML = "";

            this.ingredientes.forEach(ingrediente => {
                const tr = document.createElement("tr");
                tr.dataset.sortId = ingrediente.id;
                tr.dataset.sortNombre = ingrediente.nombre ?? "";
                tr.dataset.sortValor = ingrediente.precio_extra ?? "";

                const nombreTd = document.createElement("td");
                nombreTd.className = "fw-semibold";
                nombreTd.textContent = ingrediente.nombre;

                const precioTd = document.createElement("td");
                precioTd.textContent = `${Number(ingrediente.precio_extra).toFixed(2)} €`;

                const estadoTd = document.createElement("td");
                const estado = document.createElement("span");
                const activo = Number(ingrediente.activo) === 1;

                estado.textContent = activo ? "Activo" : "Inactivo";
                estadoTd.append(estado);

                const accionesTd = document.createElement("td");
                accionesTd.className = "text-end pe-4";

                const modificarBtn = document.createElement("button");
                modificarBtn.type = "button";
                modificarBtn.className = "btn btn-sm btn-outline-dark rounded-pill";
                modificarBtn.classList.add("me-2");
                modificarBtn.textContent = "Modificar";

                modificarBtn.addEventListener("click", () => {
                    document.getElementById("ingredienteId").value = ingrediente.id;
                    document.getElementById("nombreIngrediente").value = ingrediente.nombre;
                    document.getElementById("precioIngrediente").value = ingrediente.precio_extra;
                    document.getElementById("imagenIngrediente").value = ingrediente.imagen;
                    document.getElementById("activoIngrediente").checked = Number(ingrediente.activo) === 1;

                    document.getElementById("tituloModalIngrediente").textContent = "Modificar ingrediente";

                    this.modalIngrediente.show();
                });

                const eliminarBtn = document.createElement("button");
                eliminarBtn.type = "button";
                eliminarBtn.className = "btn btn-sm btn-outline-danger rounded-pill";
                eliminarBtn.textContent = "Eliminar";

                eliminarBtn.addEventListener("click", () => {
                    const datos = { id: ingrediente.id };

                    fetch("index.php?controller=admin&action=apiIngrediente", {
                        method: "DELETE",
                        headers: {"Content-Type": "application/json"},
                        body: JSON.stringify(datos)
                    })
                    .then(respuesta => respuesta.json())
                    .then(r => {
                        if (r.success) {
                            this.cargarIngredientes();
                        }
                    })
                    .catch(error => console.error("Error:", error));
                });

                accionesTd.append(modificarBtn, eliminarBtn);
                tr.append(nombreTd, precioTd, estadoTd, accionesTd);

                tablaIngredientes.append(tr);
            });
            AdminVista.aplicarOrden("ingredientes");
        })
        .catch(error => console.error("Error:", error));
    }

    // Prepara el formulario para crear o modificar un ingrediente.
    configurarModalIngrediente() {
        this.modalIngrediente = new bootstrap.Modal(document.getElementById("modalIngrediente"));

        const formulario = document.getElementById("formIngrediente");

        document.getElementById("btnAnadirIngrediente").addEventListener("click", () => {
            formulario.reset();
            document.getElementById("ingredienteId").value = "";
            document.getElementById("tituloModalIngrediente").textContent = "Añadir ingrediente";

            this.modalIngrediente.show();
        });

        formulario.addEventListener("submit", (evento) => {
            evento.preventDefault();

            const datos = {
                id: Number(document.getElementById("ingredienteId").value),
                nombre: document.getElementById("nombreIngrediente").value,
                precio_extra: Number(document.getElementById("precioIngrediente").value),
                imagen: document.getElementById("imagenIngrediente").value,
                activo: document.getElementById("activoIngrediente").checked ? 1 : 0
            };

            const id = document.getElementById("ingredienteId").value;
            const metodo = id !== "" ? "PUT" : "POST";

            fetch("index.php?controller=admin&action=apiIngrediente", {
                method: metodo,
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(datos)
            })
            .then(respuesta => respuesta.json())
            .then(r => {
                if (r.success) {
                    this.modalIngrediente.hide();
                    formulario.reset();
                    this.cargarIngredientes();
                }
            })
            .catch(error => console.error("Error:", error));
        });
    }
}

// Carga y administra los cupones y promociones del restaurante.
class Ofertas {
    constructor() {
    }

    // Obtiene las ofertas y muestra sus datos principales en la tabla.
    cargarOfertas() {
        fetch("index.php?controller=admin&action=apiOferta")
        .then(respuesta => respuesta.json())
        .then(r => {
            this.ofertas = r;

            const tablaOfertas = document.getElementById("ofertas");
            tablaOfertas.innerHTML = "";

            this.ofertas.forEach(oferta => {
                const tr = document.createElement("tr");
                tr.dataset.sortId = oferta.id;
                tr.dataset.sortNombre = oferta.nombre ?? "";
                tr.dataset.sortValor = oferta.valor ?? "";

                const nombreTd = document.createElement("td");
                nombreTd.className = "fw-semibold";
                nombreTd.textContent = oferta.nombre;

                const tipoTd = document.createElement("td");
                tipoTd.textContent = oferta.tipo;

                const codigoTd = document.createElement("td");
                codigoTd.textContent = oferta.codigo ?? "-";

                const estadoTd = document.createElement("td");
                const estado = document.createElement("span");
                const activa = Number(oferta.activa) === 1;

                estado.textContent = activa ? "Activa" : "Inactiva";
                estadoTd.append(estado);

                const accionesTd = document.createElement("td");
                accionesTd.className = "text-end pe-4";

                const modificarBtn = document.createElement("button");
                modificarBtn.type = "button";
                modificarBtn.className = "btn btn-sm btn-outline-dark rounded-pill";
                modificarBtn.classList.add("me-2");
                modificarBtn.textContent = "Modificar";

                modificarBtn.addEventListener("click", () => {
                    document.getElementById("ofertaId").value = oferta.id;
                    document.getElementById("nombreOferta").value = oferta.nombre;
                    document.getElementById("descripcionOferta").value = oferta.descripcion ?? "";
                    document.getElementById("tipoOferta").value = oferta.tipo;
                    document.getElementById("valorOferta").value = oferta.valor ?? "";
                    document.getElementById("codigoOferta").value = oferta.codigo ?? "";
                    document.getElementById("fechaInicioOferta").value = oferta.fecha_inicio ? oferta.fecha_inicio.replace(" ", "T") : "";
                    document.getElementById("fechaFinOferta").value = oferta.fecha_fin ? oferta.fecha_fin.replace(" ", "T") : "";
                    document.getElementById("activaOferta").checked = Number(oferta.activa) === 1;

                    document.getElementById("tituloModalOferta").textContent = "Modificar oferta";

                    this.modalOferta.show();
                });

                const eliminarBtn = document.createElement("button");
                eliminarBtn.type = "button";
                eliminarBtn.className = "btn btn-sm btn-outline-danger rounded-pill";
                eliminarBtn.textContent = "Eliminar";

                eliminarBtn.addEventListener("click", () => {
                    const datos = { id: oferta.id };

                    fetch("index.php?controller=admin&action=apiOferta", {
                        method: "DELETE",
                        headers: {"Content-Type": "application/json"},
                        body: JSON.stringify(datos)
                    })
                    .then(respuesta => respuesta.json())
                    .then(r => {
                        if (r.success) {
                            this.cargarOfertas();
                        }
                    })
                    .catch(error => console.error("Error:", error));
                });

                accionesTd.append(modificarBtn, eliminarBtn);
                tr.append(nombreTd, tipoTd, codigoTd, estadoTd, accionesTd);

                tablaOfertas.append(tr);
            });
            AdminVista.aplicarOrden("ofertas");
        })
        .catch(error => console.error("Error:", error));
    }

    // Convierte las fechas del formulario y envia el alta o la modificacion a la API.
    configurarModalOferta() {
        this.modalOferta = new bootstrap.Modal(document.getElementById("modalOferta"));

        const formulario = document.getElementById("formOferta");

        document.getElementById("btnAnadirOferta").addEventListener("click", () => {
            formulario.reset();
            document.getElementById("ofertaId").value = "";
            document.getElementById("tituloModalOferta").textContent = "Añadir oferta";

            this.modalOferta.show();
        });

        formulario.addEventListener("submit", (evento) => {
            evento.preventDefault();

            const datos = {
                id: Number(document.getElementById("ofertaId").value),
                nombre: document.getElementById("nombreOferta").value,
                descripcion: document.getElementById("descripcionOferta").value,
                tipo: document.getElementById("tipoOferta").value,
                valor: document.getElementById("valorOferta").value !== ""
                    ? Number(document.getElementById("valorOferta").value)
                    : null,
                codigo: document.getElementById("codigoOferta").value,
                fecha_inicio: document.getElementById("fechaInicioOferta").value.replace("T", " "),
                fecha_fin: document.getElementById("fechaFinOferta").value !== ""
                    ? document.getElementById("fechaFinOferta").value.replace("T", " ")
                    : null,
                activa: document.getElementById("activaOferta").checked ? 1 : 0
            };

            const id = document.getElementById("ofertaId").value;
            const metodo = id !== "" ? "PUT" : "POST";

            fetch("index.php?controller=admin&action=apiOferta", {
                method: metodo,
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(datos)
            })
            .then(respuesta => respuesta.json())
            .then(r => {
                if (r.success) {
                    this.modalOferta.hide();
                    formulario.reset();
                    this.cargarOfertas();
                }
            })
            .catch(error => console.error("Error:", error));
        });
    }
}

// Permite consultar los pedidos y cambiar sus estados desde el panel.
class Pedidos {
    constructor() {
    }

    // Obtiene los pedidos y prepara el acceso a sus datos de detalle.
    cargarPedidos() {
        fetch("index.php?controller=admin&action=apiPedido")
        .then(respuesta => respuesta.json())
        .then(r => {
            this.pedidos = r;

            const tablaPedidos = document.getElementById("pedidos");
            tablaPedidos.innerHTML = "";

            this.pedidos.forEach(pedido => {
                const tr = document.createElement("tr");
                tr.dataset.sortId = pedido.id;
                tr.dataset.sortNombre = pedido.usuario_id ?? "";
                tr.dataset.sortValor = pedido.total ?? "";

                const pedidoTd = document.createElement("td");
                pedidoTd.textContent = `#${pedido.id}`;

                const usuarioTd = document.createElement("td");
                usuarioTd.textContent = `Usuario #${pedido.usuario_id}`;

                const fechaTd = document.createElement("td");
                fechaTd.textContent = pedido.fecha_pedido;

                const totalTd = document.createElement("td");
                totalTd.textContent = `${Number(pedido.total).toFixed(2)} €`;

                const estadoTd = document.createElement("td");
                const estado = document.createElement("span");

                estado.textContent = pedido.estado;
                estadoTd.append(estado);

                const accionesTd = document.createElement("td");
                accionesTd.className = "text-end pe-4";

                const modificarBtn = document.createElement("button");
                modificarBtn.type = "button";
                modificarBtn.className = "btn btn-sm btn-outline-dark rounded-pill";
                modificarBtn.textContent = "Modificar";

                modificarBtn.addEventListener("click", () => {
                    document.getElementById("pedidoId").value = pedido.id;
                    document.getElementById("usuarioPedido").value = `Usuario #${pedido.usuario_id}`;
                    document.getElementById("fechaPedido").value = pedido.fecha_pedido;
                    document.getElementById("subtotalPedido").value = `${Number(pedido.subtotal).toFixed(2)} €`;
                    document.getElementById("descuentoPedido").value = `${Number(pedido.descuento).toFixed(2)} €`;
                    document.getElementById("totalPedido").value = `${Number(pedido.total).toFixed(2)} €`;
                    document.getElementById("estadoPedido").value = pedido.estado;
                    document.getElementById("estadoPagoPedido").value = pedido.estado_pago;
                    document.getElementById("metodoPagoPedido").value = pedido.metodo_pago;

                    this.modalPedido.show();
                });

                accionesTd.append(modificarBtn);
                tr.append(pedidoTd, usuarioTd, fechaTd, totalTd, estadoTd, accionesTd);

                tablaPedidos.append(tr);
            });
            AdminVista.aplicarOrden("pedidos");
        })
        .catch(error => console.error("Error:", error));
    }

    // Envia a la API los nuevos estados del pedido y de su pago.
    configurarModalPedido() {
        this.modalPedido = new bootstrap.Modal(document.getElementById("modalPedido"));

        const formulario = document.getElementById("formPedido");

        formulario.addEventListener("submit", (evento) => {
            evento.preventDefault();

            const datos = {
                id: Number(document.getElementById("pedidoId").value),
                estado: document.getElementById("estadoPedido").value,
                estado_pago: document.getElementById("estadoPagoPedido").value
            };

            fetch("index.php?controller=admin&action=apiPedido", {
                method: "PUT",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(datos)
            })
            .then(respuesta => respuesta.json())
            .then(r => {
                if (r.success) {
                    this.modalPedido.hide();
                    this.cargarPedidos();
                }
            })
            .catch(error => console.error("Error:", error));
        });
    }
}

// Permite consultar y modificar los datos de las cuentas registradas.
class Usuarios {
    constructor() {
    }

    // Obtiene los usuarios y crea una fila editable para cada cuenta.
    cargarUsuarios() {
        fetch("index.php?controller=admin&action=apiUsuario")
        .then(respuesta => respuesta.json())
        .then(r => {
            this.usuarios = r;

            const tablaUsuarios = document.getElementById("usuarios");
            tablaUsuarios.innerHTML = "";

            this.usuarios.forEach(usuario => {
                const tr = document.createElement("tr");
                tr.dataset.sortId = usuario.id;
                tr.dataset.sortNombre = usuario.nombre ?? "";
                tr.dataset.sortValor = usuario.fecha_registro ?? "";

                const nombreTd = document.createElement("td");
                nombreTd.className = "fw-semibold";
                nombreTd.textContent = usuario.nombre;

                const emailTd = document.createElement("td");
                emailTd.textContent = usuario.email;

                const rolTd = document.createElement("td");
                rolTd.textContent = usuario.rol;

                const registroTd = document.createElement("td");
                registroTd.textContent = usuario.fecha_registro;

                const accionesTd = document.createElement("td");
                accionesTd.className = "text-end pe-4";

                const modificarBtn = document.createElement("button");
                modificarBtn.type = "button";
                modificarBtn.className = "btn btn-sm btn-outline-dark rounded-pill";
                modificarBtn.textContent = "Modificar";

                modificarBtn.addEventListener("click", () => {
                    document.getElementById("usuarioId").value = usuario.id;
                    document.getElementById("nombreUsuario").value = usuario.nombre;
                    document.getElementById("emailUsuario").value = usuario.email;
                    document.getElementById("telefonoUsuario").value = usuario.telefono ?? "";
                    document.getElementById("direccionUsuario").value = usuario.direccion ?? "";
                    document.getElementById("fechaNacimientoUsuario").value = usuario.fecha_nacimiento ?? "";
                    document.getElementById("rolUsuario").value = usuario.rol;

                    this.modalUsuario.show();
                });

                accionesTd.append(modificarBtn);
                tr.append(nombreTd, emailTd, rolTd, registroTd, accionesTd);

                tablaUsuarios.append(tr);
            });
            AdminVista.aplicarOrden("usuarios");
        })
        .catch(error => console.error("Error:", error));
    }

    // Envia a la API los cambios realizados en el perfil y rol del usuario.
    configurarModalUsuario() {
        this.modalUsuario = new bootstrap.Modal(document.getElementById("modalUsuario"));

        const formulario = document.getElementById("formUsuario");

        formulario.addEventListener("submit", (evento) => {
            evento.preventDefault();

            const datos = {
                id: Number(document.getElementById("usuarioId").value),
                nombre: document.getElementById("nombreUsuario").value,
                email: document.getElementById("emailUsuario").value,
                telefono: document.getElementById("telefonoUsuario").value,
                direccion: document.getElementById("direccionUsuario").value,
                fecha_nacimiento: document.getElementById("fechaNacimientoUsuario").value || null,
                rol: document.getElementById("rolUsuario").value
            };

            fetch("index.php?controller=admin&action=apiUsuario", {
                method: "PUT",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify(datos)
            })
            .then(respuesta => respuesta.json())
            .then(r => {
                if (r.success) {
                    this.modalUsuario.hide();
                    this.cargarUsuarios();
                }
            })
            .catch(error => console.error("Error:", error));
        });
    }
}

// Crea la instancia principal para conectar eventos y cargar los datos del panel.
new AdminVista();