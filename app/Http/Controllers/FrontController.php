<?php

namespace App\Http\Controllers;

use Stripe\Stripe;
use App\Models\Category;
use App\Models\Device;
use App\Models\Product;
use App\Models\Achat;
use App\Models\Stock;
use App\Models\User;
use App\Models\Client;
use App\Models\Vendeur;
use App\Models\Type;
use App\Models\Vente;
use Darryldecode\Cart\Facades\CartFacade as Cart;
use Stripe\Checkout\Session;
use Stripe\Charge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontController extends Controller {

    public function index()
{
    $categories = Category::all();
    $products = Product::all();
    $recommendedProducts = Product::inRandomOrder()->take(9)->get();
    $types = Type::withCount('products')->get();
    $categories = Category::withCount('products')->get();

    // Pour chaque produit, récupérer le stock associé
    foreach ($products as $product) {
        $product->stock = Stock::where('product_id', $product->id)->first();
    }

    // Récupérer l'utilisateur connecté
    $user = Auth::user();

    // Initialiser recommendedProductsByCategory
    $recommendedProductsByCategory = collect();

    // Vérifier si l'utilisateur a un client associé et des catégories
    if ($user && $user->client && $user->client->categories_id) {
        $categories_id = $user->client->categories_id;

        // Si $categories_id est une chaîne de caractères JSON, le décoder en tableau
        if (is_string($categories_id)) {
            $categories_id = json_decode($categories_id, true);
        }

        // S'assurer que $categories_id est un tableau
        if (!is_array($categories_id)) {
            $categories_id = [];
        }

        // Récupérer les produits qui correspondent aux catégories de l'utilisateur
        $recommendedProductsByCategory = Product::whereIn('category_id', $categories_id)->get();
    }

    $devises = Device::all();
    return view('front', compact('categories', 'products', 'devises', 'recommendedProducts', 'types', 'recommendedProductsByCategory'));
}


public function profil(Request $request, $id)
{
    // Vérifiez si le paiement a réussi
    if ($request->query('success') == 'true') {
        $cart = session('saved_cart', []);
        $stripeSessionId = $request->query('session_id');


        if ($stripeSessionId) {
            try {
                // Appel à l'API pour récupérer les informations de la session
                \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
                $session = \Stripe\Checkout\Session::retrieve($stripeSessionId);

                foreach ($cart as $productId => $quantity) {
                    $product = Product::find($productId);
                    $totalPrice = $product->prix_unit * $quantity;

                    // Créer un enregistrement dans la table achats
                    Achat::create([
                        'products_id' => $productId,
                        'clients_id' => $id,
                        'quantity' => $quantity,
                        'payment_date' => now(),
                        'stripe_payment_id' => $stripeSessionId,
                        'amount_paid' => $totalPrice
                    ]);

                    // Créer un enregistrement dans la table ventes en utilisant l'ID du vendeur
                    if ($product->vendeurs) {
                        Vente::create([
                            'clients_id' => $id,
                            'products_id' => $productId,
                            'vendeur_id' => $product->vendeurs->id,
                            'quantity' => $quantity,
                            'amount' => $totalPrice
                        ]);
                    } else {
                        return redirect()->back()->withErrors(['error' => 'Produit non associé à un vendeur.']);
                    }
                }

                // Vider le panier
                $request->session()->forget('cart');
                $request->session()->forget('totalPrice');
                $request->session()->forget('saved_cart');
            } catch (\Exception $e) {
                return redirect()->back()->withErrors(['error' => 'Erreur lors de la récupération de la session Stripe : ' . $e->getMessage()]);
            }
        } else {
            return redirect()->back()->withErrors(['error' => 'Identifiant de session Stripe non trouvé.']);
        }
    }

    // Récupérer l'utilisateur avec son rôle
    $user = User::findOrFail($id);
    $role = $user->role->role;

    // Récupérer le profil en fonction du rôle
    if ($role == 'Clients') {
        $profile = Client::where('roles_id', $user->role_id)->first();
    } elseif ($role == 'Vendeur') {
        $profile = Vendeur::where('roles_id', $user->role_id)->first();
    } else {
        $profile = $user;
    }

    // Récupérer les achats de l'utilisateur
    $achats = Achat::where('clients_id', $id)->with('produit')->get();

    // Grouper les achats par stripe_payment_id et calculer le total
    $groupedAchats = $achats->groupBy('stripe_payment_id')->map(function ($group) {
        $totalAmount = $group->sum('amount_paid');
        $products = $group->map(function ($achat) {
            return $achat->produit->name . ' (x' . $achat->quantity . ')';
        })->join(', ');

        return [
            'payment_date' => $group->first()->payment_date,
            'total_amount' => $totalAmount,
            'products' => $products
        ];
    });

    $userId = Auth::id();

    // Initialiser les variables pour les ventes
    $ventes = collect();
    $totalDebited = 0;

    // Vérifier si l'utilisateur est un vendeur
    if ($user->role->role == 'Vendeur') {
        $vendeur = $user->vendeur;
        if ($vendeur) {
            $vendeurId = $vendeur->id;
            $ventes = Vente::where('vendeur_id', $vendeurId)->with('produit', 'client')->get();
            $totalDebited = $ventes->sum('amount');
        }
    } else {
        $soldetotal = Achat::where('clients_id', $userId)->with('produit')->get();
        $totalDebited = $soldetotal->sum('amount_paid');
    }

    $vendeurId = auth()->user()->id;
    $produits = Product::with(['category', 'type', 'devise', 'vendeurs'])->where('vendeur_id', $vendeurId)->get();
    $stocks = Stock::with(['produit', 'vendeurs'])->where('vendeur_id', $vendeurId)->get();


        // dd($stocks);

        $categories = Category::all();
        // Récupérer toutes les catégories
        $types = Type::all();
        // Récupérer tous les types
        $devices = Device::all();

        $productss = Product::all();

    return view('account.profil', compact('user', 'profile', 'groupedAchats', 'totalDebited', 'ventes', 'produits', 'categories', 'types', 'devices','stocks', 'productss'));
}


    public function getProductsByDevise(Request $request) {
        $deviseId = $request->get('devise_id');
        $products = Product::with('devise', 'stock')->where('devise_id', $deviseId)->get();

        return response()->json(['products' => $products]);
    }


    public function productsFront()
    {
        $categories = Category::all();
        $products = Product::all();
        $recommendedProducts = Product::inRandomOrder()->take(9)->get();
        $types = Type::withCount('products')->get();
        $categories = Category::withCount('products')->get();
        // Pour chaque produit, récupérer le stock associé
        foreach ($products as $product) {
            $product->stock = Stock::where('product_id', $product->id)->first();
        }

        $devises = Device::all();
        return view('products', compact('categories', 'products', 'devises', 'recommendedProducts', 'types'));

    }


    

    public function charge(Request $request) {


        Stripe::setApiKey(env('STRIPE_SECRET'));

        $charge = Charge::create([
            'amount' => 2000, // Amount in cents
            'currency' => 'usd',
            'source' => $request->stripeToken,
        ]);

        return response()->json(['status' => 'success']);
    }

    public function processPayment(Request $request)
    {
        // Valider la requête
        $request->validate([
            'stripeToken' => 'required',
        ]);

        // Configurer Stripe
        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            // Créer une charge
            $charge = Charge::create([
                'amount' => Cart::getTotal() * 100, // Le montant total du panier en centimes
                'currency' => 'usd',
                'description' => 'Description de la commande',
                'source' => $request->stripeToken,
            ]);

            // Logique supplémentaire (ex : sauvegarder la commande dans la base de données)

            return back()->with('success', 'Paiement réussi!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }



public function checkout(Request $request)
{
    Stripe::setApiKey(env('STRIPE_SECRET'));

    $cart = $request->session()->get('cart', []);
    $lineItems = [];

    foreach ($cart as $id => $quantity) {
        if ($quantity > 0) {
            $product = Product::find($id);
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => $product->name,
                    ],
                    'unit_amount' => $product->prix_unit * 100, // Montant en centimes
                ],
                'quantity' => $quantity,
            ];
        }
    }

    if (empty($lineItems)) {
        return redirect()->back()->withErrors(['error' => 'Votre panier est vide.']);
    }

    $userId = Auth::id();

    // Sauvegarder le panier actuel dans une variable de session
    session()->put('saved_cart', $cart);

    $session = \Stripe\Checkout\Session::create([
        'payment_method_types' => ['card'],
        'line_items' => $lineItems,
        'mode' => 'payment',
        'success_url' => url('/profile/' . $userId . '?success=true&session_id={CHECKOUT_SESSION_ID}'),
        'cancel_url' => url('/cancel'),
    ]);

    return redirect()->away($session->url);
}



        public function success(Request $request) {
            return view('success'); // Affiche la page de confirmation
        }

        public function cancel(Request $request) {
            return view('cancel'); // Affiche la page d'annulation
        }

        public function produitsVentes(Request $request) {
            // Valider les données du formulaire
            $request->validate([
                'description' => 'required|unique:products|max:255',
                'name' => 'required|unique:products|max:255',
                'prix_unit' => 'required|numeric',
                'category_id' => 'required|exists:categories,id',
                'type_id' => 'required|exists:types,id',
                'devise_id' => 'required|exists:devices,id',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048'
            ]);

            // Vérifier si un fichier image a été téléchargé
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $path = $file->store('image/products', 'public');

                // Obtenir l'ID du vendeur connecté
                $vendeurId = auth()->user()->Vendeur->id;

                // Créer le produit avec le vendeur_id du vendeur connecté
                Product::create([
                    'description' => $request->description,
                    'name' => $request->name,
                    'prix_unit' => $request->prix_unit,
                    'category_id' => $request->category_id,
                    'type_id' => $request->type_id,
                    'devise_id' => $request->devise_id,
                    'image' => $path,
                    'vendeur_id' => $vendeurId // Assigner l'ID du vendeur connecté
                ]);
            }

            $profileId = auth()->user()->id;

            return redirect()->route('profile.show',['id' => $profileId])->with('success', 'Produit créé avec succès.');
        }
        public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'description' => 'nullable|unique:products,description,' . $id,
        'name' => 'nullable|unique:products,name,' . $id,
        'prix_unit' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'type_id' => 'required|exists:types,id',
        'devise_id' => 'required|exists:devices,id',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
    ]);

    $data = $request->only(['description', 'name', 'prix_unit', 'category_id', 'type_id', 'devise_id']);

    if ($request->hasFile('image')) {
        // Vérifier si un fichier image a été téléchargé
        $file = $request->file('image');
        $path = $file->store('image/products', 'public');

        // Supprimer l'ancienne image si elle existe
        // if ($product->image) {
        //     Storage::disk('public')->delete($product->image);
        // }

        $data['image'] = $path;
    }

    $product->update($data);



    // Supposons que l'ID du profil de l'utilisateur connecté soit obtenu de cette manière
        $profileId = auth()->user()->id; // ou auth()->user()->profile->id si vous avez une relation profil

return redirect()->route('profile.show', ['id' => $profileId])->with('success', 'Produit mis à jour avec succès.');

}



        // Supprimer un produit
    public function destroyFront($id)
    {
    $product = Product::findOrFail($id);

    // Supprimer les ventes associées
    foreach ($product->vente as $ventes) {
        $ventes->delete();
    }

    // // Supprimer l'image du produit si elle existe
    // if ($product->image) {
    //     Storage::disk('public')->delete($product->image);
    // }

    // Supprimer le produit
    $product->delete();

    $profileId = auth()->user()->id;

    return redirect()->route('profile.show', ['id' => $profileId])->with('success', 'Produit supprimé avec succès.');
}


public function storeStock(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric',
            'date_entry' => 'required|date',
        ]);

        $vendeurId = auth()->user()->id;

        Stock::create([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'date_entry' => $request->date_entry,
            'vendeur_id' => $vendeurId,
        ]);

        return redirect()->route('stocks.index')->with('success', 'Stock ajouté avec succès.');
    }

    // Afficher le formulaire de modification
    public function editStock($id)
    {
        $stock = Stock::findOrFail($id);
        $products = Product::all();
        return view('stocks.edit', compact('stock', 'products'));
    }

    // Mettre à jour un stock
    public function updateStock(Request $request, $id)
    {
        $stock = Stock::findOrFail($id);

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric',
            'date_entry' => 'required|date',
        ]);

        $data = $request->only(['product_id', 'quantity', 'date_entry']);

        $stock->update($data);

        return redirect()->route('stocks.index')->with('success', 'Stock mis à jour avec succès.');
    }

    // Supprimer un stock
    public function destroyStock($id)
    {
        $stock = Stock::findOrFail($id);
        $stock->delete();

        return redirect()->route('stocks.index')->with('success', 'Stock supprimé avec succès.');
    }



    }
