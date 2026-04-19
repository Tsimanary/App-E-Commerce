<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Home | E-Shop</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/prettyPhoto.css') }}" rel="stylesheet">
    <link href="{{ asset('css/price-range.css') }}" rel="stylesheet">
    <link href="{{ asset('css/animate.css') }}" rel="stylesheet">
    <link href="{{ asset('css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('css/responsive.css') }}" rel="stylesheet">
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
    <script src="js/respond.min.js"></script>
    <![endif]-->
    <link rel="shortcut icon" href="images/ico/favicon.ico">
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="images/ico/apple-touch-icon-144-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="images/ico/apple-touch-icon-114-precomposed.png">
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="images/ico/apple-touch-icon-72-precomposed.png">
    <link rel="apple-touch-icon-precomposed" href="images/ico/apple-touch-icon-57-precomposed.png">
    <style>
        .product-card {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 16px;
            text-align: center;
            background-color: #f9f9f9;
            transition: box-shadow 0.3s ease;
        }

        .product-card:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .btn-primary {
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #7ab159;
            /* Une nuance plus sombre pour l'effet de survol */
        }

        .account-circle {
            display: inline-block;
            width: 15px;
            height: 15px;
            line-height: 15px;
            border-radius: 50%;
            background-color: #7ab159;
            /* Changez cette couleur si nécessaire */
            color: white;
            text-align: center;
            font-size: 18px;
            font-weight: bold;
        }

        .modal-footer .btn {
            margin-right: 10px;
        }

        .modal-footer .btn:last-child {
            margin-right: 0;
        }

        .card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.3s ease;
            padding: 20px;
            margin-bottom: 20px;
        }

        .card:hover {
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            background: #7ab159;
            color: #fff;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            padding: 10px 20px;
            font-size: 1.25rem;
            font-weight: 500;
        }

        .card-body {
            padding: 20px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #333;
        }

        .card-text {
            font-size: 15px;
            color: #666;
        }

        /* Styles pour moderniser le tableau */
        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            margin-bottom: 20px;
        }

        .table thead {
            background-color: #7ab159;
            color: #fff;
        }

        .table th,
        .table td {
            padding: 12px 15px;
            text-align: left;
        }

        .table th {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .table tbody tr {
            background-color: #f9f9f9;
            border-bottom: 1px solid #ddd;
            transition: background-color 0.3s;
        }

        .table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .table tbody tr:last-child {
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .table tbody td {
            border-top: 1px solid #ddd;
        }

        .avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
        }

        .file-upload {
            margin-top: 10px;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .client-section,
        .date-section {
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
        }

        .date-section {
            background-color: #f9f9f9;
        }

        .table-container {
            max-height: 300px;
            overflow-y: auto;
            margin-top: 15px;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .table thead {
            position: sticky;
            top: 0;
            background-color: #343a40;
            /* Bootstrap dark color */
            color: white;
        }
    </style>
</head><!--/head-->

<body>
    @include('header')

    <section>
        <div class="container">
            <div class="container bootstrap snippet">
                <div class="row">
                    <div class="col-sm-10">
                        <h1>Mon profil</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-3"><!--left col-->
                        <div class="text-center">
                            @if ($user->image)
                                <img src="{{ asset('storage/' . $user->image) }}"
                                    class="avatar img-circle img-thumbnail" alt="avatar">
                            @else
                                <img src="http://ssl.gstatic.com/accounts/ui/avatar_2x.png"
                                    class="avatar img-circle img-thumbnail" alt="avatar">
                                <h6>Upload a different photo...</h6>
                                <form action="{{ route('profile.update', $user->id) }}" method="post"
                                    enctype="multipart/form-data" id="updateProfileForm"> @csrf @method('PUT') <input
                                        type="file" class="text-center center-block file-upload" name="image">
                                    <button type="submit" class="btn btn-primary mt-2">Enregistrer</button>
                                </form>
                            @endif
                        </div>

                        </hr><br>


                        @if (Auth::check() && Auth::user()->role->role === 'Vendeur')
                            <div class="panel panel-default">
                                <div class="panel-heading">Website <i class="fa fa-link fa-1x"></i></div>
                                <div class="panel-body"><a href="http://bootnipets.com">bootnipets.com</a></div>
                            </div>
                            {{-- <ul class="list-group">
                                <li class="list-group-item text-muted">Activity <i class="fa fa-dashboard fa-1x"></i>
                                </li>
                                <li class="list-group-item text-right"><span
                                        class="pull-left"><strong>Produits</strong></span> 125</li>
                                <li class="list-group-item text-right"><span
                                        class="pull-left"><strong>Ventes</strong></span> 37</li>
                                <li class="list-group-item text-right"><span
                                        class="pull-left"><strong>Payements</strong></span> 78</li>
                            </ul> --}}
                        @endif
                        <div class="panel panel-default">
                            <div class="panel-heading">Social Media</div>
                            <div class="panel-body">
                                <i class="fa fa-facebook fa-2x"></i> <i class="fa fa-github fa-2x"></i> <i
                                    class="fa fa-twitter fa-2x"></i>
                                <i class="fa fa-pinterest fa-2x"></i> <i class="fa fa-google-plus fa-2x"></i>
                            </div>
                        </div>


                    </div><!--/col-3-->

                    <div class="col-sm-9">
                        <ul class="nav nav-tabs">
                            <li class="active"><a data-toggle="tab" href="#home">Profile</a></li>
                            @if (auth()->user()->role->role == 'Vendeur')
                                <li><a data-toggle="tab" href="#encheres">Ventes</a></li>
                                <li><a data-toggle="tab" href="#payements">Solde</a></li>
                            @elseif (auth()->user()->role->role == 'Clients')
                                <li><a data-toggle="tab" href="#achats">Achats</a></li>
                                <li><a data-toggle="tab" href="#payements">Solde débité</a></li>
                            @endif
                            @if (Auth::check() && Auth::user()->role->role === 'Vendeur')
                                <li><a data-toggle="tab" href="#produits">Produits</a></li>
                                <li><a data-toggle="tab" href="#stocks">Stock</a></li>
                                {{-- <li><a data-toggle="tab" href="#payements">Livraisons</a></li> --}}
                            @endif
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane active" id="home">
                                <hr>
                                <div class="d-flex justify-content-center mt-4">
                                    <div class="card"
                                        style="max-width: 400px; width: 100%; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 10px;">
                                        <div class="card-header text-center bg-primary text-white"
                                            style="border-top-left-radius: 10px; border-top-right-radius: 10px;">
                                            <h3>{{ $user->name }}</h3>
                                        </div>
                                        <div class="card-body text-center">
                                            <p><strong>Email:</strong> {{ $user->email }}</p>
                                            <p><strong>Téléphone:</strong> {{ $profile->numero ?? 'N/A' }}</p>
                                            <p><strong>Adresse:</strong> {{ $profile->adresse ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                </div>


                            </div><!--/tab-pane-->

                            @if (auth()->user()->role->role == 'Vendeur')

                                <div class="tab-pane" id="encheres">
                                    <hr>
                                    <h2 class="text-center text-primary">Mes ventes</h2>

                                    @if ($ventes->isEmpty())
                                        <p class="text-center text-muted">Vous n'avez effectué aucune vente pour le
                                            moment.</p>
                                    @else
                                        @foreach ($ventes->groupBy('clients_id') as $clientId => $ventesParClient)
                                            <div class="client-section">
                                                <h3 class="text-success">Client :
                                                    {{ $ventesParClient->first()->client->name }}</h3>
                                                @foreach ($ventesParClient->groupBy(function ($vente) {
        return $vente->created_at->format('Y-m-d'); // Group by date (formatted as Y-m-d)
    }) as $date => $ventesParDate)
                                                    <div class="date-section">
                                                        <h4 class="text-info">Date : {{ $date }}</h4>
                                                        <form action="{{ route('factures.generate') }}"
                                                            method="POST" class="mb-3 d-inline-block">
                                                            @csrf
                                                            <input type="hidden" name="client_id"
                                                                value="{{ $clientId }}">
                                                            <input type="hidden" name="date"
                                                                value="{{ $date }}">
                                                            <button type="submit"
                                                                class="btn btn-primary btn-sm">Envoyer Mail</button>
                                                        </form>
                                                        <div class="table-container">
                                                            <table class="table table-hover">
                                                                <thead class="thead-dark">
                                                                    <tr>
                                                                        <th scope="col">Produit</th>
                                                                        <th scope="col">Quantité</th>
                                                                        <th scope="col">Prix</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    @foreach ($ventesParDate as $vente)
                                                                        <tr>
                                                                            <td>{{ $vente->produit->name }}</td>
                                                                            <td>{{ $vente->quantity }}</td>
                                                                            <td>{{ $vente->amount }}$</td>
                                                                        </tr>
                                                                    @endforeach
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    @endif
                                </div><!--/tab-pane-->
                            @elseif (auth()->user()->role->role == 'Clients')
                                <div class="tab-pane" id="achats">
                                    <hr>
                                    <h2>Mes achats</h2>
                                    @if ($groupedAchats->isEmpty())
                                        <p>Vous n'avez effectué aucun achat pour le moment.</p>
                                    @else
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>Produits</th>
                                                    <th>Date de paiement</th>
                                                    <th>Montant total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($groupedAchats as $achat)
                                                    <tr>
                                                        <td>{{ $achat['products'] }}</td>
                                                        <td>{{ $achat['payment_date'] }}</td>
                                                        <td>${{ $achat['total_amount'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div><!--/tab-pane-->


                            @endif

                            <div class="tab-pane" id="payements">
                                <hr>
                                <h2>Solde débité</h2>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="card">
                                            <div class="card-header"> Solde débité </div>
                                            <div class="card-body">
                                                <h5 class="card-title">Montant total débité</h5>
                                                <p class="card-text">${{ $totalDebited }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!--/tab-pane-->
                            <div class="tab-pane" id="produits">
                                <hr>
                                <h2>Produits</h2>

                                <!-- Bouton pour ouvrir la modal -->
                                <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                                    data-target="#addProductModal">
                                    Ajouter un Produit
                                </button>

                                <!-- Modal pour ajouter un produit -->
                                <div class="modal fade" id="addProductModal" tabindex="-1"
                                    aria-labelledby="addProductModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="addProductModalLabel">Ajouter un Produit
                                                </h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <form class="form-sample" action="{{ route('produits.ventes') }}" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="form-group">
                                                        <label for="image">Image du produit</label>
                                                        <input type="file" class="form-control" name="image" id="image" required>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Nom du produit</label>
                                                        <input type="text" name="name" class="form-control" required />
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Catégorie</label>
                                                        <select name="category_id" class="form-control" required>
                                                            <option value="">--Sélectionnez--</option>
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->id }}">{{ $category->designation }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Type</label>
                                                        <select name="type_id" class="form-control" required>
                                                            <option value="">--Sélectionnez--</option>
                                                            @foreach ($types as $type)
                                                                <option value="{{ $type->id }}">{{ $type->type }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Description</label>
                                                        <input type="text" name="description" class="form-control" required />
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Prix unitaire</label>
                                                        <input type="number" name="prix_unit" class="form-control" required />
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Devise</label>
                                                        <select name="devise_id" class="form-control" required>
                                                            @foreach ($devices as $device)
                                                                <option value="{{ $device->id }}">{{ $device->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Ajouter</button>
                                                </form>

                                            </div>
                                        </div>
                                    </div>
                                </div>



                                @foreach ($categories as $category)
                                    @foreach ($category->products as $produit)
                                        <!-- Modal pour la modification -->
                                        <div class="modal fade" id="editProductModal{{ $produit->id }}"
                                            tabindex="-1" aria-labelledby="editProductModalLabel{{ $produit->id }}"
                                            aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title"
                                                            id="editProductModalLabel{{ $produit->id }}">Modifier le
                                                            Produit</h5>
                                                        <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form class="form-sample" action="{{ route('front.produits.update', $produit->id) }}" method="POST" enctype="multipart/form-data">
                                                            @csrf
                                                            @method('PUT')
                                                            <div class="form-group">
                                                                <label>Nom du produit</label>
                                                                <input type="text" name="name" class="form-control" value="{{ $produit->name }}" required />
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Description</label>
                                                                <input type="text" name="description" class="form-control" value="{{ $produit->description }}" required />
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Prix unitaire</label>
                                                                <input type="number" name="prix_unit" class="form-control" value="{{ $produit->prix_unit }}" required />
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Catégorie</label>
                                                                <select name="category_id" class="form-control" required>
                                                                    @foreach ($categories as $cat)
                                                                        <option value="{{ $cat->id }}" {{ $produit->category_id == $cat->id ? 'selected' : '' }}>
                                                                            {{ $cat->designation }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Type</label>
                                                                <select name="type_id" class="form-control" required>
                                                                    @foreach ($types as $type)
                                                                        <option value="{{ $type->id }}" {{ $produit->type_id == $type->id ? 'selected' : '' }}>
                                                                            {{ $type->type }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Devise</label>
                                                                <select name="devise_id" class="form-control" required>
                                                                    @foreach ($devices as $device)
                                                                        <option value="{{ $device->id }}" {{ $produit->devise_id == $device->id ? 'selected' : '' }}>
                                                                            {{ $device->name }}
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                                        </form>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endforeach

                                <!-- Liste des produits -->
                                @foreach ($categories as $category)
                                    <h2>{{ $category->designation }}</h2>
                                    <table class="table table-striped mt-4">
                                        <thead>
                                            <tr>
                                                <th scope="col">Nom</th>
                                                <th scope="col">Description</th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Prix Unitaire</th>
                                                <th scope="col">Image</th>
                                                <th scope="col">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($category->products as $produit)
                                                <tr>
                                                    <td>{{ $produit->name }}</td>
                                                    <td>{{ $produit->description }}</td>
                                                    <td>{{ $produit->type->type }}</td>
                                                    <td>{{ $produit->prix_unit }} {{ $produit->devise?->name }}</td>

                                                    <td><img src="{{ asset('storage/' . $produit->image) }}"
                                                            alt="{{ $produit->name }}" width="50"></td>
                                                    <td>
                                                        <button type="button" class="btn btn-warning btn-sm"
                                                            data-toggle="modal"
                                                            data-target="#editProductModal{{ $produit->id }}">Modifier</button>
                                                        <form action="{{ route('front.produits.delete', $produit->id) }}"
                                                            method="POST" style="display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-danger btn-sm">Supprimer</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                @endforeach



                            </div><!--/tab-pane-->

                            <div class="tab-pane" id="stocks">
                                <hr>
                                <div class="card">
                                    <button type="button" class="btn btn-primary mb-3" data-toggle="modal"
                                    data-target="#addStockModal">
                                    Ajouter
                                   </button>

                                    <div class="card-body">
                                        <h4 class="card-title">Liste des stocks</h4>
                                        <div class="table-responsive">
                                            <table class="table table-striped" id="stockTable">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Produit</th>
                                                        <th>Quantité</th>
                                                        <th>Date d'entrée</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($stocks as $stock)
                                                        <tr>
                                                            <td>{{ $stock->id }}</td>
                                                            <td>{{ $stock->produit ? $stock->produit->name : 'Produit introuvable' }}</td>
                                                            <td>{{ $stock->quantity }}</td>
                                                            <td>{{ $stock->date_entry }}</td>
                                                            <td>
                                                                <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editStockModal{{ $stock->id }}">
                                                                    Modifier le Stock
                                                                </button>
                                                                <form action="{{ route('stocks.destroy', $stock->id) }}" method="POST" style="display:inline;">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce stock ?')">Supprimer</button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--/tab-pane-->
                        </div><!--/tab-content-->
                    </div><!--/col-9-->
                </div><!--/row-->
            </div><!--/container-->
            <!--/tab-content-->

        </div><!--/col-9-->
        </div><!--/row-->
        </div>
    </section>
    <br>
    <footer id="footer"><!--Footer-->

        <div class="footer-bottom">
            <div class="container">
                <div class="row">
                    <p class="pull-left">Copyright © 2024 E-WorkPro. All rights reserved.</p>
                    <p class="pull-right">Designed by <span><a target="_blank" href="#">Tsimanary</a></span>
                    </p>
                </div>
            </div>
        </div>

    </footer><!--/Footer-->

    <script src="{{ asset('js/jquery.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/jquery.scrollUp.min.js') }}"></script>
    <script src="{{ asset('js/price-range.js') }}"></script>
    <script src="{{ asset('js/jquery.prettyPhoto.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <div class="modal fade" id="addStockModal" tabindex="-1" aria-labelledby="addStockModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addStockModalLabel">Ajouter un Stock</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Contenu de la modale -->
                    <form action="{{ route('stocks.add.front') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="product_id">Produit</label>
                            <select name="product_id" class="form-control" required>
                                <option value="">--Sélectionnez--</option>
                                @foreach ($productss as $product)
                                    <option value="{{ $product->id }}">{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="quantity">Quantité</label>
                            <input type="number" name="quantity" class="form-control" required />
                        </div>
                        <div class="form-group">
                            <label for="date_entry">Date d'entrée</label>
                            <input type="date" name="date_entry" class="form-control" required />
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary">Ajouter</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @foreach ($stocks as $stock)

    <!-- Modal pour la modification du stock -->
    <div class="modal fade" id="editStockModal{{ $stock->id }}" tabindex="-1" aria-labelledby="editStockModalLabel{{ $stock->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editStockModalLabel{{ $stock->id }}">Modifier le Stock</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('stocks.update', $stock->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label for="product_id">Produit</label>
                            <select name="product_id" class="form-control" required>
                                @foreach ($productss as $product)
                                    <option value="{{ $product->id }}" {{ $stock->product_id == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="quantity">Quantité</label>
                            <input type="number" name="quantity" class="form-control" value="{{ $stock->quantity }}" required />
                        </div>
                        <div class="form-group">
                            <label for="date_entry">Date d'entrée</label>
                            <input type="date" name="date_entry" class="form-control" value="{{ $stock->date_entry }}" required />
                        </div>
                        <br>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach



   <script>
        // Gestion de l'upload d'image (sécurisé)
        const fileUpload = document.querySelector('.file-upload');
        if (fileUpload) {
            fileUpload.addEventListener('change', function(e) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const avatar = document.querySelector('.avatar');
                    if (avatar) {
                        avatar.src = e.target.result;
                    }
                };
                reader.readAsDataURL(this.files[0]);
            });
        }

        // Gestion des modals dynamiques pour édition de produit
        $('.editProductModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);   // bouton qui a déclenché la modal
            var product = button.data('product'); // données envoyées via data-product
            var modal = $(this);

            // Remplir les champs de la modal
            modal.find('#edit_name').val(product.name);
            modal.find('#edit_description').val(product.description);
            modal.find('#edit_category_id').val(product.category_id);
            modal.find('#edit_type_id').val(product.type_id);
            modal.find('#edit_prix_unit').val(product.prix_unit);
            modal.find('#edit_devise_id').val(product.devise_id);

            // Mettre à jour l'action du formulaire
            modal.find('form').attr('action', '/produits/' + product.id);
        });
    </script>


</body>

</html>
