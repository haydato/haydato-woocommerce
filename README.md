<img src="assets/haydato-icon.svg" width="64" height="64" alt="Logo de Haydato">

# Haydato RUC para WooCommerce

Añade un acceso a la consulta fiscal de Haydato desde la dirección de facturación de un pedido. Los administradores de tienda pueden revisar la razón social, el estado y la condición del RUC antes de gestionar la facturación.

1. Instala y activa WooCommerce y [Haydato RUC para WordPress](https://github.com/haydato/haydato-wordpress).
2. Configura la clave de Haydato siguiendo las instrucciones del plugin de WordPress.
3. Instala el ZIP de [Releases](https://github.com/haydato/haydato-woocommerce/releases) y activa **Haydato RUC para WooCommerce**.
4. Usa **WooCommerce → Consulta RUC** o el enlace **Consultar RUC con Haydato** desde un pedido.

La consulta la inicia el operador. El complemento no escribe datos en pedidos, no cambia el checkout y no gestiona pagos. La extensión usa el acceso administrativo que WooCommerce exige para administrar pedidos.

Pruebas de la extensión: `php tests/woocommerce_test.php`.

## Guía para desarrolladores

### Requisitos

WordPress 6.5 o superior, PHP 7.4 o superior, WooCommerce y Haydato RUC para WordPress activos.

### Flujo de consulta

La extensión reutiliza el formulario y el cliente HTTP del plugin base. El operador necesita manage_woocommerce. La extensión declara compatibilidad con HPOS y la consulta se realiza bajo demanda, sin guardar datos en el pedido ni intervenir en el checkout.

Todos los conectores consultan `GET https://haydato.com/api/ruc/{ruc}` desde el servidor. Mantén la clave fuera del repositorio y usa un RUC autorizado. Consulta los parámetros y la respuesta en la [referencia de RUC](https://haydato.com/documentacion#endpoint-ruc).

### Diagnóstico

Si no aparece el menú o el enlace del pedido, revisa que ambos plugins estén activos y que el usuario tenga el permiso manage_woocommerce.

### Verificación

Ejecuta php tests/woocommerce_test.php. En una tienda de prueba, verifica el menú, el enlace en un pedido y el formulario con un usuario autorizado.

[Guía en Haydato](https://haydato.com/documentacion#woocommerce)
