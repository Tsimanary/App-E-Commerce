<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Cart | E-Shopper</title>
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

        .add-to-cart {
            color: #fff;
            background-color: #7ab159;
            border-radius: 50%;
            padding: 10px;
            display: inline-block;
            transition: background-color 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            /* Effet ombre */
        }

        .add-to-cart:hover {
            background-color: #7ab159;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            /* Effet ombre plus prononcé lors du survol */
        }

        .more-products {
            color: #fff;
            /* Couleur de l'icône */
            background-color: #7ab159;
            /* Couleur de fond de l'icône */
            border-radius: 50%;
            /* Forme ronde */
            padding: 10px;
            /* Espacement autour de l'icône */
            display: inline-block;
            /* Affichage en ligne */
            transition: background-color 0.3s ease;
            /* Transition douce pour l'effet de survol */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            /* Effet ombre */
        }

        .more-products:hover {
            background-color: #7ab159;
            /* Couleur de fond lors du survol */
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
            /* Effet ombre plus prononcé lors du survol */
        }

        /* Styles pour moderniser le tableau de panier */
        .table-responsive.cart_info {
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .table {
            border-collapse: separate;
            border-spacing: 0;
            width: 100%;
            margin-bottom: 20px;
        }

        .table thead {
            background-color: #007bff;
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

        .cart_product img {
            border-radius: 10px;
            width: 100px;
        }

        .cart_quantity_button .btn {
            transition: background-color 0.3s;
        }

        .cart_quantity_button .btn:hover {
            background-color: #007bff;
            color: #fff;
        }

        .cart_quantity_delete .btn {
            transition: background-color 0.3s;
        }

        .cart_quantity_delete .btn:hover {
            background-color: #dc3545;
            color: #fff;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            transition: background-color 0.3s;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        h2 {
            font-size: 1.75rem;
            color: #333;
            margin-bottom: 20px;
        }
    </style>

</head><!--/head-->

<body>

    @include('header')

    <section id="cart_items">
        <div class="container">
            <h2> Bienvenue, {{ Auth::user()->name }}! Voici votre panier <i class="fa fa-shopping-cart"></i> </h2>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-responsive cart_info">
                <table class="table">
                    <thead>
                        <tr class="cart_menu">
                            <td class="image">Produits</td>
                            <td class="description"></td>
                            <td class="price">Prix</td>
                            <td class="quantity">Quantité</td>
                            <td class="total">Total</td>
                            <td></td>
                        </tr>
                    </thead>
                    <tbody id="cart-body">
                        @foreach ($cartItems as $id => $quantity)
                            <tr data-id="{{ $id }}">
                                <td class="cart_product">
                                    <a href="#"><img src="{{ asset('storage/' . $products[$id]->image) }}"
                                            alt=""></a>
                                </td>
                                <td class="cart_description">
                                    <h4><a href="#">{{ $products[$id]->name }}</a></h4>
                                    <p>{{ $products[$id]->web_id }}</p>
                                </td>
                                <td class="cart_price">
                                    <p>${{ $products[$id]->prixUnit }}</p>
                                </td>
                                <td class="cart_quantity">
                                    <div class="cart_quantity_button d-flex">
                                        <button class="cart_quantity_up btn btn-sm btn-outline-secondary"
                                            data-id="{{ $id }}">+</button>
                                        <input class="cart_quantity_input" type="text" name="quantity"
                                            value="{{ $quantity }}" autocomplete="off" size="2"
                                            style="margin: 0 5px; width: 40px; text-align: center;">
                                        <button class="cart_quantity_down btn btn-sm btn-outline-secondary"
                                            data-id="{{ $id }}">-</button>
                                    </div>
                                </td>
                                <td class="cart_total">
                                    <p class="cart_total_price">${{ $products[$id]->prixUnit * $quantity }}</p>
                                </td>
                                <td class="cart_delete">
                                    <button class="cart_quantity_delete btn btn-sm btn-outline-danger"
                                        data-id="{{ $id }}"><i class="fa fa-times"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4">Total:</td>
                            <td id="total-price">${{ $totalPrice }}</td>
                            <td>
                                @auth
                                    <form action="{{ route('checkout') }}" method="POST" id="checkout-form">
                                        @csrf
                                        <button type="submit" class="btn btn-success">Payer</button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary">Se Connecter pour Payer</a>
                                @endauth
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </section>

    <footer id="footer"><!--Footer-->
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-sm-2">
                        <div class="companyinfo">
                            <h2><span>e</span>-shopper</h2>
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit,sed do eiusmod tempor</p>
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="col-sm-3">
                            <div class="video-gallery text-center">
                                <a href="#">
                                    <div class="iframe-img">
                                        <img src="images/home/iframe1.png" alt="" />
                                    </div>
                                    <div class="overlay-icon">
                                        <i class="fa fa-play-circle-o"></i>
                                    </div>
                                </a>
                                <p>Circle of Hands</p>
                                <h2>24 DEC 2014</h2>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="video-gallery text-center">
                                <a href="#">
                                    <div class="iframe-img">
                                        <img src="images/home/iframe2.png" alt="" />
                                    </div>
                                    <div class="overlay-icon">
                                        <i class="fa fa-play-circle-o"></i>
                                    </div>
                                </a>
                                <p>Circle of Hands</p>
                                <h2>24 DEC 2014</h2>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="video-gallery text-center">
                                <a href="#">
                                    <div class="iframe-img">
                                        <img src="images/home/iframe3.png" alt="" />
                                    </div>
                                    <div class="overlay-icon">
                                        <i class="fa fa-play-circle-o"></i>
                                    </div>
                                </a>
                                <p>Circle of Hands</p>
                                <h2>24 DEC 2014</h2>
                            </div>
                        </div>

                        <div class="col-sm-3">
                            <div class="video-gallery text-center">
                                <a href="#">
                                    <div class="iframe-img">
                                        <img src="images/home/iframe4.png" alt="" />
                                    </div>
                                    <div class="overlay-icon">
                                        <i class="fa fa-play-circle-o"></i>
                                    </div>
                                </a>
                                <p>Circle of Hands</p>
                                <h2>24 DEC 2014</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="address">
                            <img src="images/home/map.png" alt="" />
                            <p>505 S Atlantic Ave Virginia Beach, VA(Virginia)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-widget">
            <div class="container">
                <div class="row">
                    <div class="col-sm-2">
                        <div class="single-widget">
                            <h2>Service</h2>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a href="">Online Help</a></li>
                                <li><a href="">Contact Us</a></li>
                                <li><a href="">Order Status</a></li>
                                <li><a href="">Change Location</a></li>
                                <li><a href="">FAQ’s</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="single-widget">
                            <h2>Quock Shop</h2>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a href="">T-Shirt</a></li>
                                <li><a href="">Mens</a></li>
                                <li><a href="">Womens</a></li>
                                <li><a href="">Gift Cards</a></li>
                                <li><a href="">Shoes</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="single-widget">
                            <h2>Policies</h2>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a href="">Terms of Use</a></li>
                                <li><a href="">Privecy Policy</a></li>
                                <li><a href="">Refund Policy</a></li>
                                <li><a href="">Billing System</a></li>
                                <li><a href="">Ticket System</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="single-widget">
                            <h2>About Shopper</h2>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a href="">Company Information</a></li>
                                <li><a href="">Careers</a></li>
                                <li><a href="">Store Location</a></li>
                                <li><a href="">Affillate Program</a></li>
                                <li><a href="">Copyright</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-3 col-sm-offset-1">
                        <div class="single-widget">
                            <h2>About Shopper</h2>
                            <form action="#" class="searchform">
                                <input type="text" placeholder="Your email address" />
                                <button type="submit" class="btn btn-default"><i
                                        class="fa fa-arrow-circle-o-right"></i></button>
                                <p>Get the most recent updates from <br />our site and be updated your self...</p>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>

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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion des boutons "+"
            document.querySelectorAll('.cart_quantity_up').forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault();
                    const id = this.getAttribute('data-id');
                    fetch(`{{ route('cart.increase', ['id' => ':id']) }}`.replace(
                            ':id', id), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute(
                                    'content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            updateCartItem(id, data.newQuantity, data.newTotal);
                            updateTotalPrice();
                            document.getElementById('cart-count').innerText = data
                                .nb;
                        })
                        .catch(error => console.error('Erreur:', error));
                });
            });

            // Gestion des boutons "-"
            document.querySelectorAll('.cart_quantity_down').forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault();
                    const id = this.getAttribute('data-id');
                    fetch(`{{ route('cart.decrease', ['id' => ':id']) }}`.replace(
                            ':id', id), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute(
                                    'content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            updateCartItem(id, data.newQuantity, data.newTotal);
                            updateTotalPrice();
                            document.getElementById('cart-count').innerText = data
                                .nb;
                        })
                        .catch(error => console.error('Erreur:', error));
                });
            });

            // Gestion des boutons de suppression d'article
            document.querySelectorAll('.cart_quantity_delete').forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault();
                    const id = this.getAttribute('data-id');
                    fetch(`{{ route('cart.remove', ['id' => ':id']) }}`.replace(':id', id), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            document.querySelector(`tr[data-id="${id}"]`).remove();
                            updateTotalPrice();
                            document.getElementById('cart-count').innerText = data.nb;
                        })
                        .catch(error => console.error('Erreur:', error));
                });
            });


            function updateCartItem(id, newQuantity, newTotal) {
                const row = document.querySelector(`tr[data-id="${id}"]`);
                if (row) {
                    row.querySelector('.cart_quantity_input').value = newQuantity;
                    row.querySelector('.cart_total_price').innerText = `$${newTotal}`;
                }
            }

            function updateTotalPrice() {
                let totalPrice = 0;
                document.querySelectorAll('.cart_total_price').forEach(item => {
                    totalPrice += parseFloat(item.innerText.replace('$', ''));
                });
                document.getElementById('total-price').innerText = '$' + totalPrice.toFixed(2);
            }
        });
    </script>

</body>

</html>
