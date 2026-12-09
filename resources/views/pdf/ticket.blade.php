
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Comprobante de venta</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .section {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 9px;
            text-align: left;
        }

        th {
            background-color: #eeeeee;
        }

        .total {
            text-align: right;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>COMPROBANTE DE VENTA</h1>
        <p>Folio: {{ $sale->id }}</p>
        <p>Fecha: {{ $sale->updated_at->format('d/m/Y H:i') }}</p>
    </div>

    <div class="section">
        <h3>Información del comprador</h3>
        <p>
            <strong>Nombre:</strong>
            {{ $sale->buyer->name }}
        </p>
        <p>
            <strong>Correo:</strong>
            {{ $sale->buyer->email }}
        </p>
    </div>

    <div class="section">
        <h3>Información del vendedor</h3>
        <p>
            <strong>Nombre:</strong>
            {{ $sale->seller->name }}
        </p>
    </div>

    <div class="section">
        <h3>Productos adquiridos</h3>

        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unitario</th>
                    <th>Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($sale->details as $detail)
                    <tr>
                        <td>{{ $detail->product->name }}</td>
                        <td>{{ $detail->quantity }}</td>
                        <td>
                            ${{ number_format($detail->unit_price, 2) }}
                        </td>
                        <td>
                            ${{ number_format(
                                $detail->quantity * $detail->unit_price,
                                2
                            ) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="total">
        Total: ${{ number_format($sale->total, 2) }}
    </div>

    <div class="footer">
        <p>Gracias por tu compra.</p>
        <p>Este documento es un comprobante interno de la venta.</p>
    </div>

</body>
</html>
