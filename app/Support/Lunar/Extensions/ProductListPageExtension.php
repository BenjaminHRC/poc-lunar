<?php

namespace App\Support\Lunar\Extensions;

use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Lunar\Admin\Support\Extending\ListPageExtension;
use Lunar\Models\Attribute;
use Lunar\Models\Currency;
use Lunar\Models\Product;
use Lunar\Models\TaxClass;

class ProductListPageExtension extends ListPageExtension
{
    public function headerActions(array $actions): array
    {
        $actions[] = Actions\Action::make('import_csv')
            ->label('Importer CSV')
            ->icon('lucide-import')
            ->modalHeading('Importer des produits depuis un CSV')
            ->form([
                FileUpload::make('csv')
                    ->label('Fichier CSV')
                    ->acceptedFileTypes(['text/csv', 'text/plain', 'application/vnd.ms-excel'])
                    ->required()
                    ->storeFiles(false),
            ])
            ->action(function (array $data): void {
                if (! isset($data['csv'])) {
                    return;
                }

                $uploaded = $data['csv'];

                $path = $uploaded->getRealPath();
                if (! $path) {
                    return;
                }

                $handle = fopen($path, 'r');
                if (! $handle) {
                    return;
                }

                $header = null;
                while (($row = fgetcsv($handle, 0, ',')) !== false) {
                    if ($header === null) {
                        $header = array_map('trim', $row);
                        continue;
                    }
                    $item = [];
                    foreach ($row as $index => $value) {
                        $item[$header[$index] ?? $index] = trim((string) $value);
                    }

                    $this->upsertProductFromCsvRow($item);
                }

                fclose($handle);
            });

        return $actions;
    }

    protected function upsertProductFromCsvRow(array $item): void
    {
        // Expected columns: sku, name, product_type_id, base_price(optional), status(optional)
        $sku = $item['sku'] ?? null;
        $name = $item['name'] ?? null;
        $productTypeId = $item['product_type_id'] ?? null;
        if (! $sku || ! $name || ! $productTypeId) {
            return;
        }

        $currency = Currency::getDefault();
        $nameAttributeType = Attribute::whereAttributeType(Product::morphName())
            ->whereHandle('name')
            ->first()
            ->type;

        $product = Product::firstOrCreate(
            [ 'status' => $item['status'] ?? 'draft', 'product_type_id' => (int) $productTypeId, ],
            [ 'attribute_data' => [ 'name' => new $nameAttributeType($name), ], ],
        );

        $variant = $product->variants()->firstOrCreate(
            [ 'sku' => $sku ],
            [ 'tax_class_id' => TaxClass::getDefault()->id ],
        );

        if (isset($item['base_price']) && $item['base_price'] !== '') {
            $variant->prices()->updateOrCreate(
                [ 'min_quantity' => 1, 'currency_id' => $currency->id ],
                [ 'price' => (int) bcmul($item['base_price'], $currency->factor) ],
            );
        }
    }
}


