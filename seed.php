<?php
update_option('blog_public', 0);
update_option('woocommerce_default_country', 'PY');
update_option('woocommerce_currency', 'USD');
update_option('woocommerce_coming_soon', 'no');
update_option('woocommerce_enable_guest_checkout', 'yes');

$gateway = new WC_Gateway_BACS();
$gateway->update_option('enabled', 'yes');
$gateway->update_option('title', 'Transferencia de prueba');
$gateway->update_option('description', 'Método ficticio para registrar pedidos en el entorno local.');
$gateway->update_option('instructions', 'Pedido de laboratorio. No realices ninguna transferencia.');

$products = [
    ['LAB-GUIDE', 'Guía digital de WordPress', '9.00', 'Producto virtual para probar un pedido de importe bajo.'],
    ['LAB-TEMPLATE', 'Pack de plantillas', '19.00', 'Producto virtual para probar cantidades y subtotales.'],
    ['LAB-KIT', 'Kit de tienda demo', '49.00', 'Producto virtual para probar el importe usado en la landing de TRON Checkout.'],
];

foreach ($products as [$sku, $name, $price, $description]) {
    $id = wc_get_product_id_by_sku($sku);
    $product = $id ? wc_get_product($id) : new WC_Product_Simple();
    $product->set_sku($sku);
    $product->set_name($name);
    $product->set_description($description);
    $product->set_regular_price($price);
    $product->set_virtual(true);
    $product->set_status('publish');
    printf("%d %s %s USD\n", $product->save(), $sku, $price);
}
