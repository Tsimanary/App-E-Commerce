<!DOCTYPE html>
<html>
<head>
    <title>Facture</title>
</head>
<body>
    <h1>Facture pour {{ $details['client']->name }}</h1>
    <p>Date: {{ $details['date'] }}</p>
    <table>
        <thead>
            <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($details['ventes'] as $vente)
                <tr>
                    <td>{{ $vente->produit->name }}</td>
                    <td>{{ $vente->quantity }}</td>
                    <td>{{ $vente->amount }}$</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <p>Merci pour votre achat !</p>
</body>
</html>
