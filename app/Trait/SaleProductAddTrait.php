<?php

namespace App\Trait;

use App\Models\Product;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

trait SaleProductAddTrait
{
    public function addProduct(string $barcode, Get $get, Set $set): void
    {
        $barcode = trim($barcode);
        if (empty($barcode)) {
            return; // Salida temprana si el código está vacío
        }

        $product = $this->findProductByBarcode($barcode);
        if (! $product) {
            $this->notifyNotFound($barcode);
            $this->resetBarcode($set);

            return; // Salida si el producto no existe
        }

        if (! $this->hasAvailableStock($product)) {
            $this->notifyOutOfStock($product);
            $this->resetBarcode($set);

            return; // Salida si no hay stock disponible
        }

        $saleDetails = $get('saleDetail') ?? [];
        [$saleDetails, $message] = $this->updateCart($product, $saleDetails);

        // Si updateCart retorna null en $saleDetails, significa que hubo un error (ej: stock insuficiente)
        if (is_null($saleDetails)) {
            $this->resetBarcode($set);

            return;
        }

        $set('saleDetail', $saleDetails);
        $this->calculateTotals($saleDetails, $set);
        $this->resetBarcode($set);
        $this->notifySuccess($product, $message);
    }

    private function findProductByBarcode(string $barcode): ?Product
    {
        return Product::where('barcode', $barcode)->first();
    }

    private function hasAvailableStock(Product $product): bool
    {
        return $product->stock > 0;
    }

    private function updateCart(Product $product, array $saleDetails): array
    {
        foreach ($saleDetails as $key => $detail) {
            if (($detail['product_id'] ?? null) === $product->id) {
                return $this->updateExistingProduct($key, $detail, $product, $saleDetails);
            }
        }

        return $this->addNewProduct($product, $saleDetails);
    }

    private function updateExistingProduct(int $key, array $detail, Product $product, array $saleDetails): array
    {
        $currentQuantity = $detail['quantity'] ?? 0;
        $newQuantity = $currentQuantity + 1;

        // validacion critica: no permitir superar el stock disponible
        if ($newQuantity > $product->stock) {
            $this->notifyInsufficientStock($product);

            return [null, '']; // flag para indicar error al flujo principal
        }
        // actualización atomica de cantidad y total
        $saleDetails[$key]['quantity'] = $newQuantity;
        $saleDetails[$key]['total_price'] = $newQuantity * ($detail['price_unit'] ?? 0);

        return [$saleDetails, "Cantidad actualizado: {$newQuantity} Unidad(es)"];
    }

    private function addNewProduct(Product $product, array $saleDetails): array
    {
        $saleDetails[] = [
            'product_id' => $product->id,
            'quantity' => 1, // Inicia con 1 unidad
            'price_unit' => $product->sale_price, // Precio actual de venta
            'total_price' => $product->sale_price, // = cantidad * precio_unit
            'discount' => 0, // Descuento inicial (0%)
        ];

        return [$saleDetails, 'Producto agregado al carrito'];
    }

    private function notifyNotFound(string $barcode): void
    {
        $this->sendNotification(
            'Producto no encontrado',
            "No existe un producto con el código: {$barcode}",
            'danger',
            5000
        );
    }

    private function notifyOutOfStock(Product $product): void
    {
        $this->sendNotification(
            'Sin stock',
            "El producto '{$product->name}' no tiene stock disponible",
            'warning',
            5000
        );
    }

    private function notifyInsufficientStock(Product $product): void
    {
        $this->sendNotification(
            'Stock insuficiente',
            "Solo hay {$product->stock} unidades disponibles de '{$product->name}'",
            'warning',
            5000
        );
    }

    private function notifySuccess(Product $product, string $message): void
    {
        $this->sendNotification(
            $product->name,
            $message,
            'success',
            3000
        );
    }

    private function sendNotification(string $title, string $body, string $type, int $duration): void
    {
        $notification = Notification::make()
            ->title($title)
            ->body($body)
            ->duration($duration);

        // Aplicar estilo según el tipo usando match expression (PHP 8.0+)
        match ($type) {
            'danger' => $notification->danger(),
            'warning' => $notification->warning(),
            default => $notification->success(), // 'success' como valor por defecto
        };

        $notification->send();
    }

    private function resetBarcode(Set $set): void
    {
        $set('barcode', '');
    }

    private function calculateTotals(array $saleDetails, Set $set): void
    {
        $subtotal = 0;
        $totalDiscount = 0;

        // Calcular subtotal y descuentos
        foreach ($saleDetails as $detail) {
            if (isset($detail['total_price'])) {
                $subtotal += (float) $detail['total_price'];
            }
            if (isset($detail['discount'])) {
                $totalDiscount += (float) $detail['discount'];
            }
        }

        // El subtotal ya tiene los descuentos aplicados
        $subtotalAfterDiscount = $subtotal;

        // Calcular impuesto (18% IGV - ajusta según tu país)
        $taxRate = 0.18;
        $tax = $subtotalAfterDiscount * $taxRate;

        // Calcular total final
        $total = $subtotalAfterDiscount + $tax;

        // Actualizar los campos del formulario con valores redondeados
        $set('subtotal', round($subtotalAfterDiscount, 2));
        $set('tax', round($tax, 2));
        $set('total', round($total, 2));
    }

    public function recalculateTotals(Get $get, Set $set): void
    {
        $saleDetails = $get('saleDetail') ?? [];
        $this->calculateTotals($saleDetails, $set);
    }

    public function recalculateTotalsFromLivewire($livewire): void
    {
        // Obtener los datos del formulario directamente del estado de Livewire
        $formData = $livewire->data ?? [];
        $saleDetails = $formData['saleDetail'] ?? [];

        $subtotal = 0;

        // Calcular subtotal
        foreach ($saleDetails as $detail) {
            if (isset($detail['total_price']) && is_numeric($detail['total_price'])) {
                $subtotal += (float) $detail['total_price'];
            }
        }

        // Calcular impuesto (18% IGV)
        $taxRate = 0.18;
        $tax = $subtotal * $taxRate;

        // Calcular total final
        $total = $subtotal + $tax;

        // Actualizar los campos directamente en el estado de Livewire
        data_set($livewire, 'data.subtotal', round($subtotal, 2));
        data_set($livewire, 'data.tax', round($tax, 2));
        data_set($livewire, 'data.total', round($total, 2));
    }

    public function updateItemTotal($state, Get $get, Set $set): void
    {
        $quantity = (float) ($get('quantity') ?? 1);
        $priceUnit = (float) ($get('price_unit') ?? 0);
        $discount = (float) ($get('discount') ?? 0);

        $totalPrice = ($quantity * $priceUnit) - $discount;
        $set('total_price', round($totalPrice, 2));
    }
}
