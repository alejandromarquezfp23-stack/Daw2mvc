<?php
class InformacionController {
    public function index() {
        $this->soporte();
    }

    public function soporte() {
        $this->mostrar('soporte');
    }

    public function privacidad() {
        $this->mostrar('privacidad');
    }

    public function cookies() {
        $this->mostrar('cookies');
    }

    public function legal() {
        $this->mostrar('legal');
    }

    public function terminos() {
        $this->mostrar('terminos');
    }

    private function mostrar($clave) {
        $paginas = [
            'soporte' => [
                'titulo' => 'Soporte',
                'introduccion' => 'Resuelve dudas sobre tu cuenta, la carta y los pedidos de Appletito.',
                'secciones' => [
                    [
                        'titulo' => 'Preguntas frecuentes',
                        'parrafos' => [
                            'Para añadir un producto, abre la carta, entra en su ficha y selecciona las opciones disponibles.',
                            'Puedes revisar los productos añadidos desde la bolsa de compra. Para confirmar un pedido, inicia sesión y completa los pasos de confirmación.',
                            'La gestión de pedidos y pagos de esta demo es limitada; no la uses para realizar compras reales.'
                        ]
                    ],
                    [
                        'titulo' => 'Contacto',
                        'parrafos' => [
                            'Correo de soporte: [pendiente de definir].',
                            'Horario y teléfono de atención: [pendientes de definir].'
                        ]
                    ],
                    [
                        'titulo' => '¿Has encontrado un problema?',
                        'parrafos' => [
                            'Al comunicar una incidencia, indica qué estabas haciendo y el mensaje de error. No envíes contraseñas ni datos completos de pago.'
                        ]
                    ]
                ]
            ],
            'privacidad' => [
                'titulo' => 'Política de privacidad',
                'introduccion' => 'Este texto es un borrador académico basado en las funciones presentes en la demo. Debe revisarse y completarse antes de tratar datos de clientes reales.',
                'secciones' => [
                    [
                        'titulo' => 'Responsable',
                        'parrafos' => [
                            'Titular o responsable: [razón social o persona responsable pendiente].',
                            'NIF, domicilio y correo para asuntos de privacidad: [pendientes de definir].'
                        ]
                    ],
                    [
                        'titulo' => 'Datos que puede gestionar la aplicación',
                        'lista' => [
                            'Datos de cuenta: nombre, correo electrónico y contraseña almacenada mediante hash.',
                            'Datos de perfil opcionales: teléfono, dirección y fecha de nacimiento.',
                            'Datos necesarios para gestionar pedidos, productos, personalizaciones y favoritos.',
                            'Datos técnicos de sesión necesarios para mantener el acceso y el carrito.'
                        ]
                    ],
                    [
                        'titulo' => 'Finalidad y base jurídica',
                        'parrafos' => [
                            'La demo utiliza los datos de cuenta para permitir el registro, el inicio de sesión y la gestión del perfil; y los datos de pedido para mostrar y guardar pedidos.',
                            'La base jurídica, los destinatarios y los proveedores que intervendrían en un servicio real deben determinarse antes de poner la aplicación en producción.'
                        ]
                    ],
                    [
                        'titulo' => 'Conservación y derechos',
                        'parrafos' => [
                            'Los plazos de conservación y el procedimiento para borrar o exportar datos están pendientes de definir para un despliegue real.',
                            'Para ejercer derechos de acceso, rectificación, supresión u otros, el responsable deberá habilitar un canal de contacto válido: [correo de privacidad pendiente].'
                        ]
                    ]
                ]
            ],
            'cookies' => [
                'titulo' => 'Política de cookies',
                'introduccion' => 'Resumen orientativo del almacenamiento que usa esta demo. Comprueba la configuración del servidor y los servicios externos antes de publicarla.',
                'secciones' => [
                    [
                        'titulo' => 'Almacenamiento técnico',
                        'parrafos' => [
                            'La aplicación usa sesiones de PHP para mantener el acceso y el carrito durante la navegación. El navegador puede recibir una cookie técnica de sesión.',
                            'El panel de administración guarda preferencias de interfaz en el almacenamiento local y de sesión del navegador.'
                        ]
                    ],
                    [
                        'titulo' => 'Servicios de terceros',
                        'parrafos' => [
                            'La interfaz carga recursos de Bootstrap y SweetAlert desde CDN. Revisa las condiciones y el comportamiento de esos proveedores antes de utilizar la web con usuarios reales.',
                            'No se ha configurado en esta demo una herramienta propia de analítica o publicidad. Esta información debe actualizarse si se añaden otros servicios.'
                        ]
                    ],
                    [
                        'titulo' => 'Cómo gestionar el almacenamiento',
                        'parrafos' => [
                            'Puedes borrar o bloquear cookies desde la configuración del navegador. Si bloqueas la cookie de sesión, algunas funciones, como el acceso o el carrito, pueden dejar de funcionar.'
                        ]
                    ]
                ]
            ],
            'legal' => [
                'titulo' => 'Aviso legal',
                'introduccion' => 'Appletito es una demo académica. Los datos siguientes son campos pendientes, no identifican a una empresa real.',
                'secciones' => [
                    [
                        'titulo' => 'Titular del sitio',
                        'parrafos' => [
                            'Titular: [nombre o razón social pendiente].',
                            'NIF: [pendiente]. Domicilio: [pendiente]. Correo de contacto: [pendiente].',
                            'Datos registrales y autoridad supervisora, si proceden: [pendientes de definir].'
                        ]
                    ],
                    [
                        'titulo' => 'Uso de la web',
                        'parrafos' => [
                            'El sitio se ofrece como demostración de un proyecto web de restaurante. Su contenido y sus operaciones no constituyen una oferta comercial real.',
                            'Antes de un uso comercial deben completarse los datos del titular, las condiciones del servicio y la información legal que corresponda.'
                        ]
                    ]
                ]
            ],
            'terminos' => [
                'titulo' => 'Términos y condiciones',
                'introduccion' => 'Borrador para la demo académica de Appletito. No sustituye unas condiciones revisadas para un servicio comercial.',
                'secciones' => [
                    [
                        'titulo' => 'Funcionamiento de la demo',
                        'parrafos' => [
                            'La aplicación permite crear una cuenta, explorar productos, personalizar algunos ingredientes y preparar un pedido de demostración.',
                            'No se ofrece aquí un medio de pago real ni se confirma una compra comercial. Los nombres, precios, disponibilidad y promociones deben comprobarse antes de cualquier uso real.'
                        ]
                    ],
                    [
                        'titulo' => 'Pedidos, cancelaciones y reclamaciones',
                        'parrafos' => [
                            'Las reglas de entrega o recogida, pago, cancelación, reembolso, alérgenos y atención de reclamaciones están pendientes de definición por el titular del negocio.',
                            'Contacto para consultas: [correo de soporte pendiente].'
                        ]
                    ],
                    [
                        'titulo' => 'Condiciones definitivas',
                        'parrafos' => [
                            'Antes de publicar un servicio real, el titular debe completar y revisar estas condiciones, indicar la fecha de entrada en vigor y facilitar un canal efectivo de atención al cliente.'
                        ]
                    ]
                ]
            ]
        ];

        if (!isset($paginas[$clave])) {
            showError(404, 'No se ha encontrado la página de información solicitada.');
        }

        $pagina = $paginas[$clave];
        $titulo = $pagina['titulo'] . ' | Appletito';
        $view = __DIR__ . '/../views/informacion.php';
        $css = 'informacion.css';

        require __DIR__ . '/../views/main3.php';
    }
}
?>
