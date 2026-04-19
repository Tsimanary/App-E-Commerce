<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement</title>
</head>
<body>
    <h2>Votre panier</h2>

    <!-- Affichage du montant total, vous pouvez le personnaliser -->
    <p>Total : ${{ $totalPrice }}</p>

    <!-- Bouton pour effectuer le paiement -->
    <form action="{{ route('processPayment') }}" method="POST">
        @csrf
        <input type="hidden" name="amount" value="{{ $totalPrice }}">
        <button type="submit" class="btn btn-success">Payer avec Stripe</button>
    </form>
</body>
</html>
