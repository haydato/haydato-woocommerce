<img src="assets/haydato-icon.svg" width="64" height="64" alt="Logo de Haydato">

# Haydato RUC para WooCommerce

Añade un acceso a la consulta fiscal de Haydato desde la dirección de facturación de un pedido. Los administradores de tienda pueden revisar la razón social, el estado y la condición del RUC antes de gestionar la facturación.

1. Instala y activa WooCommerce y [Haydato RUC para WordPress](https://github.com/haydato/haydato-wordpress).
2. Configura la clave de Haydato siguiendo las instrucciones del plugin de WordPress.
3. Instala el ZIP de [Releases](https://github.com/haydato/haydato-woocommerce/releases) y activa **Haydato RUC para WooCommerce**.
4. Usa **WooCommerce → Consulta RUC** o el enlace **Consultar RUC con Haydato** desde un pedido.

La consulta la inicia el operador. El complemento no escribe datos en pedidos, no cambia el checkout y no gestiona pagos. La extensión usa el acceso administrativo que WooCommerce exige para administrar pedidos.

Pruebas de la extensión: `php tests/woocommerce_test.php`.
