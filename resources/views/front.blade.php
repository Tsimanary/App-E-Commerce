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
    <link href="https://fonts.googleapis.com/css2?family=Muli:wght@400;500;700&display=swap" rel="stylesheet">
    <!--[if lt IE 9]>
    <script src="js/html5shiv.js"></script>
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
    </style>
</head><!--/head-->

<body>
    @include('header')

    <section id="slider"><!--slider-->
        <div class="container">
            <div class="row">
                <div class="col-sm-12">
                    <div id="slider-carousel" class="carousel slide" data-ride="carousel">
                        <ol class="carousel-indicators">
                            <li data-target="#slider-carousel" data-slide-to="0" class="active"></li>
                            <li data-target="#slider-carousel" data-slide-to="1"></li>
                            <li data-target="#slider-carousel" data-slide-to="2"></li>
                            <li data-target="#slider-carousel" data-slide-to="3"></li>
                            <li data-target="#slider-carousel" data-slide-to="4"></li>
                        </ol>

                        <div class="carousel-inner">
                            <div class="item active">
                                <div class="col-sm-6">
                                    <h1><span>E</span>-SHOPPER</h1>
                                    <p>Bonjour le Monde ! Bienvenue dans votre supermarché préféré, le plus populaire
                                        grâce à la qualité exceptionnelle de nos produits de marque. </p>
                                    <button type="button" class="btn btn-default get">Get it now</button>
                                </div>
                                <div class="col-sm-6">
                                    <img src="images/home/Keep shopping for.jpg" class="img-fluid girl"
                                        alt="" />
                                    <img src="images/home/new.png" class="img-fluid pricing" alt="" />
                                </div>
                                <style>
                                    .position-relative {
                                        position: relative;
                                    }

                                    .girl {
                                        width: 100%;
                                        /* Assurez-vous que l'image principale occupe toute la largeur du conteneur */
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        position: absolute;
                                        top: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        right: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>

                                <style>
                                    .girl {
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>

                            </div>
                            <div class="item">
                                <div class="col-sm-6">
                                    <h1><span>E</span>-SHOPPER</h1>
                                    <p>Bonjour le Monde ! Bienvenue dans votre supermarché préféré, le plus populaire
                                        grâce à la qualité exceptionnelle de nos produits de marque. </p>
                                    <button type="button" class="btn btn-default get">Get it now</button>
                                </div>
                                <div class="col-sm-6">
                                    <img src="images/home/Tuk Shop UK.jpg" class="girl img-responsive" alt="" />
                                    <img src="images/home/new.png" class="pricing" alt="" />
                                </div>
                                <style>
                                    .position-relative {
                                        position: relative;
                                    }

                                    .girl {
                                        width: 100%;
                                        /* Assurez-vous que l'image principale occupe toute la largeur du conteneur */
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        position: absolute;
                                        top: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        right: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>
                                <style>
                                    .girl {
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>
                            </div>

                            <div class="item">
                                <div class="col-sm-6">
                                    <h1><span>E</span>-SHOPPER</h1>
                                    <p>Bonjour le Monde ! Bienvenue dans votre supermarché préféré, le plus populaire
                                        grâce à la qualité exceptionnelle de nos produits de marque. </p>
                                    <button type="button" class="btn btn-default get">Get it now</button>
                                </div>
                                <div class="col-sm-6">
                                    <img src="images/home/Black.jpg" class="girl img-responsive" alt="" />
                                    <img src="images/home/new.png" class="pricing" alt="" />
                                </div>
                                <style>
                                    .position-relative {
                                        position: relative;
                                    }

                                    .girl {
                                        width: 100%;
                                        /* Assurez-vous que l'image principale occupe toute la largeur du conteneur */
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        position: absolute;
                                        top: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        right: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>
                                <style>
                                    .girl {
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>
                            </div>

                            <div class="item">
                                <div class="col-sm-6">
                                    <h1><span>E</span>-SHOPPER</h1>
                                    <p>Bonjour le Monde ! Bienvenue dans votre supermarché préféré, le plus populaire
                                        grâce à la qualité exceptionnelle de nos produits de marque. </p>
                                    <button type="button" class="btn btn-default get">Get it now</button>
                                </div>
                                <div class="col-sm-6">
                                    <img src="images/home/JORDAN.jpg" class="girl img-responsive" alt="" />
                                    <img src="images/home/new.png" class="pricing" alt="" />
                                </div>
                                <style>
                                    .position-relative {
                                        position: relative;
                                    }

                                    .girl {
                                        width: 100%;
                                        /* Assurez-vous que l'image principale occupe toute la largeur du conteneur */
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        position: absolute;
                                        top: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        right: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>
                                <style>
                                    .girl {
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>
                            </div>

                            <div class="item">
                                <div class="col-sm-6">
                                    <h1><span>E</span>-SHOPPER</h1>
                                    <p>Bonjour le Monde ! Bienvenue dans votre supermarché préféré, le plus populaire
                                        grâce à la qualité exceptionnelle de nos produits de marque. </p>
                                    <button type="button" class="btn btn-default get">Get it now</button>
                                </div>
                                <div class="col-sm-6">
                                    <img src="images/home/TTTT.jpg" class="girl img-responsive" alt="" />
                                    <img src="images/home/new.png" class="pricing" alt="" />
                                </div>
                                <style>
                                    .position-relative {
                                        position: relative;
                                    }

                                    .girl {
                                        width: 100%;
                                        /* Assurez-vous que l'image principale occupe toute la largeur du conteneur */
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        position: absolute;
                                        top: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        right: 10px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>
                                <style>
                                    .girl {
                                        max-width: 200px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }

                                    .pricing {
                                        max-width: 150px;
                                        /* Ajustez cette valeur selon vos besoins */
                                        height: auto;
                                        /* Conserve le ratio d'aspect */
                                    }
                                </style>
                            </div>


                        </div>

                        <a href="#slider-carousel" class="left control-carousel hidden-xs" data-slide="prev">
                            <i class="fa fa-angle-left"></i>
                        </a>
                        <a href="#slider-carousel" class="right control-carousel hidden-xs" data-slide="next">
                            <i class="fa fa-angle-right"></i>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </section><!--/slider-->

    <section>
        <div class="container">
            <div class="row">
                <div class="col-sm-3">
                    <div class="left-sidebar">
                        <h2>Categories de produits</h2>

                        <div class="panel-group category-products" id="accordian"><!--category-products-->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <ul class="nav nav-pills nav-stacked">
                                        @foreach ($categories as $category)
                                            <li>
                                                <a href="#" style="color: black;">
                                                    <!-- Ajoutez ici le style pour la couleur -->
                                                    {{ $category->designation }}
                                                    <span class="pull-right">({{ $category->products_count }})</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div><!--/category-products-->


                        <div class="brands_products"><!--brands_products-->
                            <h2>Types de produits</h2>
                            <div class="brands-name">
                                <ul class="nav nav-pills nav-stacked">
                                    @foreach ($types as $type)
                                        <li><a href="#"> <span
                                                    class="pull-right">({{ $type->products_count }})</span>{{ $type->type }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div><!--/brands_products-->


                        {{-- <div class="price-range"><!--price-range-->
                            <h2>Price Range</h2>
                            <div class="well text-center">
                                <input type="text" class="span2" value="" data-slider-min="0"
                                    data-slider-max="600" data-slider-step="5" data-slider-value="[250,450]"
                                    id="sl2"><br />
                                <b class="pull-left">$ 0</b> <b class="pull-right">$ 600</b>
                            </div>
                        </div><!--/price-range--> --}}

                        <div class="shipping text-center">
                            <img src="images/home/Headphone Template Ads.jpg" alt=""
                                class="img-fluid shipping-img" />

                        </div>

                        <br>
                        <br>

                        <div class="shipping text-center">
                            <img src="images/home/Speacial offer 🔥.jpg" alt=""
                                class="img-fluid shipping-img" />

                        </div>


                        <style>
                            .shipping-img {
                                max-width: 100%;
                                /* L'image prendra jusqu'à 100% de la largeur de son conteneur */
                                height: auto;
                                /* Conserve le ratio d'aspect */
                                border-radius: 10px;
                                /* Ajoute des bordures arrondies */
                                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                /* Ajoute une ombre pour un effet visuel agréable */
                            }
                        </style>


                    </div>

                </div>

                <!-- Modal -->
                <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="imageModalLabel">Image du produit</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <img src="" id="modalImage" class="img-fluid" alt="Image du produit"
                                    width="150px">
                                <h4 id="modalProductName"></h4>
                                <p id="modalProductDesc"></p>
                                <p><strong>Prix: </strong><span id="modalProductPrice"></span></p>
                                <p><strong>Stock: </strong><span id="modalProductStock"></span></p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-sm-9 padding-right">
                    <div class="features_items">
                        <h2 class="title text-center">NOS PRODUITS</h2>
                        <div class="row">
                            

                            @foreach ($products->take(3) as $product)  
                                    <!-- valeur random-->
                            
                                <div class="col-sm-4 mb-4">
                                    
                                    <div class="product-image-wrapper position-relative {{ $product->stock ? '' : 'out-of-stock' }}"
                                        style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                                        <img src="images/home/sale.png" class="img-fluid pricing" alt="Promo" />
                                        <div class="single-products">
                                            <div class="productinfo text-center" style="padding: 15px;">
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                    alt="Image du produit" class="img-fluid girl"
                                                    style="border-radius: 15px; cursor: pointer;" data-toggle="modal"
                                                    data-target="#imageModal"
                                                    data-src="{{ asset('storage/' . $product->image) }}"
                                                    data-name="{{ $product->name }}"
                                                    data-desc="{{ $product->desc }}"
                                                    data-price="{{ $product->prixUnit }} $"
                                                    data-stock="{{ $product->stock ? $product->stock->quantity : 'Non disponible' }}">
                                                <hr style="border: 1px solid #17b439; width: 80%;">
                                                <p class="product-name">{{ $product->name }}</p>
                                                <p class="product-description">{{ $product->description }}</p>
                                                <p class="product-price">{{ $product->prix_unit }} $</p>
                                                <div class="product-card d-flex justify-content-between align-items-center"
                                                    style="margin-top: 15px;">
                                                    @unless (auth()->user() && auth()->user()->role === 'Vendeur')
                                                        <a href="#" class="btn btn-primary btn-commander"
                                                            style="border-radius: 15px; font-size: 0.9em; margin-left: auto; padding: 10px 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);"
                                                            data-id="{{ $product->id }}">
                                                            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                            Commander
                                                        </a>
                                                    @endunless
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <div class="modal fade" id="stockAlertModal" tabindex="-1"
                            aria-labelledby="stockAlertModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="stockAlertModalLabel">
                                            <i class="fa fa-times-circle text-danger"></i> Stock non disponible
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <center>
                                            <h5>Ce produit est actuellement en rupture de stock.</h5>
                                            <p>Veuillez patienter...</p>
                                        </center>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <style>
                    .position-relative {
                        position: relative;
                    }

                    .girl {
                        width: 100%;
                        /* Assurez-vous que l'image principale occupe toute la largeur du conteneur */
                        height: auto;
                        /* Conserve le ratio d'aspect */
                    }

                    .pricing {
                        position: absolute;
                        top: 10px;
                        /* Ajustez cette valeur selon vos besoins */
                        right: 10px;
                        /* Ajustez cette valeur selon vos besoins */
                        width: 50px;
                        /* Ajustez cette valeur selon vos besoins */
                        height: auto;
                        /* Conserve le ratio d'aspect */
                    }

                    .product-image-wrapper {
                        border: 1px solid #ddd;
                        margin-bottom: 20px;
                        padding: 10px;
                        border-radius: 5px;
                    }
                </style>


                <div class="text-center mt-4">
                    <a href="{{ route('all.products') }}" class="btn btn-primary more-products"
                        style="border-radius: 50px; padding: 10px 20px; font-size: 1.2em; display: inline-flex; align-items: center;">
                        <i class="fa fa-plus mr-2" aria-hidden="true"></i> Voir plus de produits
                    </a>
                </div>


                <br>
                <br>
                <div class="category-tab "><!--category-tab-->
                    <div class="col-sm-12">
                        <ul class="nav nav-tabs">
                            @foreach ($categories as $index => $category)
                                <li class="{{ $index == 0 ? 'active' : '' }}">
                                    <a href="#{{ Str::slug($category->designation) }}"
                                        data-toggle="tab">{{ $category->designation }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="tab-content">
                        @foreach ($categories as $index => $category)
                            <div class="tab-pane fade {{ $index == 0 ? 'active in' : '' }}"
                                id="{{ Str::slug($category->designation) }}">
                                @if ($category->products->isEmpty())
                                    <center>
                                        <p>Pas de produits dans cette catégorie</p>
                                    </center>
                                @else
                                    @foreach ($category->products as $product)
                                        <div class="col-sm-4 mb-4">
                                            <div class="product-image-wrapper position-relative {{ $product->stock ? '' : 'out-of-stock' }}"
                                                style="border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);">
                                                <img src="images/home/sale.png" class="img-fluid pricing"
                                                    alt="" />
                                                <div class="single-products">
                                                    <div class="productinfo text-center" style="padding: 15px;">
                                                        <img src="{{ asset('storage/' . $product->image) }}"
                                                            alt="Image du produit" class="img-fluid girl"
                                                            style="border-radius: 15px; cursor: pointer;"
                                                            data-toggle="modal" data-target="#imageModal"
                                                            data-src="{{ asset('storage/' . $product->image) }}"
                                                            data-name="{{ $product->name }}"
                                                            data-desc="{{ $product->description }}"
                                                            data-price="{{ $product->prix_unit }}$ "
                                                            data-stock="{{ $product->stock ? $product->stock->quantity : 'Non disponible' }}">
                                                        <hr style="border: 1px solid #17b439; width: 80%;">
                                                        <p class="product-name">{{ $product->name }}</p>
                                                        <p class="product-description">{{ $product->description }}</p>
                                                        <p class="product-price">{{ $product->prix_unit }} $</p>
                                                        {{-- <p class="product-stock">
                                                            {{ $product->stock ? $product->stock->quantity : 'Non disponible' }}
                                                        </p> --}}
                                                        <div class="product-card d-flex justify-content-between align-items-center"
                                                            style="margin-top: 15px;">
                                                            @unless (auth()->user() && auth()->user()->role === 'Vendeur')
                                                                <a href="#" class="btn btn-primary btn-commander"
                                                                    style="border-radius: 15px; font-size: 0.9em; margin-left: auto; padding: 10px 20px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);"
                                                                    data-id="{{ $product->id }}">
                                                                    <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                                    Commander
                                                                </a>
                                                            @endunless
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div><!--/category-tab-->

                <style>
                    .position-relative {
                        position: relative;
                    }

                    .girl {
                        width: 100%;
                        height: auto;
                    }

                    .pricing {
                        position: absolute;
                        top: 10px;
                        right: 10px;
                        width: 50px;
                        /* Ajustez cette valeur selon vos besoins */
                        height: auto;
                        /* Conserve le ratio d'aspect */
                    }

                    .product-image-wrapper {
                        border: 1px solid #ddd;
                        margin-bottom: 20px;
                        padding: 10px;
                        border-radius: 5px;
                    }
                </style>

                <div class="recommended_items"><!--recommended_items-->
                    <h2 class="title text-center">Produits recommandés</h2>

                    <div id="recommended-item-carousel" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            @foreach ($recommendedProducts->chunk(3) as $chunk)
                                <div class="item {{ $loop->first ? 'active' : '' }}">
                                    @foreach ($chunk as $product)
                                        <div class="col-sm-4">
                                            <div class="product-image-wrapper position-relative">
                                                <img src="images/home/sale.png" class="img-fluid pricing"
                                                    alt="" />
                                                <div class="single-products">
                                                    <div class="productinfo text-center">
                                                        <img src="{{ asset('storage/' . $product->image) }}"
                                                            alt="Image du produit" class="img-fluid girl" />
                                                        <h2>{{ $product->prixUnit }}
                                                            {{ $product->devise ? ($product->devise->name == 'Ariary' ? 'Ar' : ($product->devise->name == 'Euro' ? '€' : ($product->devise->name == 'Dollars' ? '$' : $product->devise->name))) : 'Pas de devise' }}
                                                        </h2>
                                                        <p>{{ $product->name }}</p>
                                                        {{-- <a href="#" class="add-to-cart"
                                                            data-id="{{ $product->id }}">
                                                            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                        </a> --}}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        <a class="left recommended-item-control" href="#recommended-item-carousel" data-slide="prev">
                            <i class="fa fa-angle-left"></i>
                        </a>
                        <a class="right recommended-item-control" href="#recommended-item-carousel"
                            data-slide="next">
                            <i class="fa fa-angle-right"></i>
                        </a>
                    </div>
                </div><!--/recommended_items-->

                {{-- <div class="recommended_items"><!--recommended_items-->
                    <h2 class="title text-center">Vos preferences</h2>

                    <div id="recommended-category-item-carousel" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            @foreach ($recommendedProductsByCategory->chunk(2) as $chunk)
                                <div class="item {{ $loop->first ? 'active' : '' }}">
                                    @foreach ($chunk as $product)
                                        <div class="col-sm-4">
                                            <div class="product-image-wrapper position-relative">
                                                <img src="images/home/sale.png" class="img-fluid pricing"
                                                    alt="" />
                                                <div class="single-products">
                                                    <div class="productinfo text-center">
                                                        <img src="{{ asset('storage/' . $product->image) }}"
                                                            alt="Image du produit" class="img-fluid girl" />
                                                        <h2>{{ $product->prixUnit }}
                                                            {{ $product->devise ? ($product->devise->name == 'Ariary' ? 'Ar' : ($product->devise->name == 'Euro' ? '€' : ($product->devise->name == 'Dollars' ? '$' : $product->devise->name))) : 'Pas de devise' }}
                                                        </h2>
                                                        <p>{{ $product->name }}</p>
                                                        <a href="#" class="add-to-cart"
                                                            data-id="{{ $product->id }}">
                                                            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                        <a class="left recommended-item-control" href="#recommended-category-item-carousel"
                            data-slide="prev">
                            <i class="fa fa-angle-left"></i>
                        </a>
                        <a class="right recommended-item-control" href="#recommended-category-item-carousel"
                            data-slide="next">
                            <i class="fa fa-angle-right"></i>
                        </a>
                    </div>
                </div><!--/recommended_items--> --}}


                <style>
                    .position-relative {
                        position: relative;
                    }

                    .girl {
                        width: 100%;
                        height: auto;
                    }

                    .pricing {
                        position: absolute;
                        top: 10px;
                        right: 10px;
                        width: 50px;
                        /* Ajustez cette valeur selon vos besoins */
                        height: auto;
                        /* Conserve le ratio d'aspect */
                    }

                    .product-image-wrapper {
                        border: 1px solid #ddd;
                        margin-bottom: 20px;
                        padding: 10px;
                        border-radius: 5px;
                    }

                    .recommended_items {
                        margin-left: 50px;
                    }
                </style>

            </div><!--features_items-->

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
                                <li><a href="#">Online Help</a></li>
                                <li><a href="#">Contact Us</a></li>
                                <li><a href="#">Order Status</a></li>
                                <li><a href="#">Change Location</a></li>
                                <li><a href="#">FAQ’s</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="single-widget">
                            <h2>Quock Shop</h2>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a href="#">T-Shirt</a></li>
                                <li><a href="#">Mens</a></li>
                                <li><a href="#">Womens</a></li>
                                <li><a href="#">Gift Cards</a></li>
                                <li><a href="#">Shoes</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="single-widget">
                            <h2>Policies</h2>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a href="#">Terms of Use</a></li>
                                <li><a href="#">Privecy Policy</a></li>
                                <li><a href="#">Refund Policy</a></li>
                                <li><a href="#">Billing System</a></li>
                                <li><a href="#">Ticket System</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="single-widget">
                            <h2>About Shopper</h2>
                            <ul class="nav nav-pills nav-stacked">
                                <li><a href="#">Company Information</a></li>
                                <li><a href="#">Careers</a></li>
                                <li><a href="#">Store Location</a></li>
                                <li><a href="#">Affillate Program</a></li>
                                <li><a href="#">Copyright</a></li>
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
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>
        $('#imageModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var imageSrc = button.data('src');
            var productName = button.data('name');
            var productDesc = button.data('desc');
            var productPrice = button.data('price');
            var productStock = button.data('stock');

            var modal = $(this);
            modal.find('#modalImage').attr('src', imageSrc);
            modal.find('#modalProductName').text(productName);
            modal.find('#modalProductDesc').text(productDesc);
            modal.find('#modalProductPrice').text(productPrice);
            modal.find('#modalProductStock').text(productStock);
        });
    </script>


    <script>
        var stripe = Stripe(
            'pk_test_51QAtv8KbAB1O0df1mZqno9FLPvS9V9YDVcWO379ZeNfUr0Hc6A6P9skFXVSoXhG4D8PcaT5R0W5UQ3oaZ7Nicu7c00XkNl75I8'
        );
        var elements = stripe.elements();
        var card = elements.create('card');
        card.mount('#card-button');

        card.addEventListener('change', function(event) {
            var elements = stripe.elements();
            var card = elements.create('card');
            card.mount('#card-button');
            document.querySelector('input[name=stripeToken]').value = card.id;
        });
    </script>

    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadCartCount();

            // Fonction pour charger le compteur du panier au chargement de la page
            function loadCartCount() {
                fetch(`{{ route('cart.totalQuantity') }}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('cart-count').innerText = data.totalQuantity;
                    })
                    .catch(error => console.error('Erreur lors du chargement du panier:', error));
            }

            // Gestion des boutons "Commander"
            document.querySelectorAll('.btn-commander').forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault();
                    const id = this.getAttribute('data-id');
                    fetch(`{{ route('cart.add', ['id' => ':id']) }}`.replace(':id', id), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content')
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            document.getElementById('cart-count').innerText = data.nb;
                        })
                        .catch(error => console.error('Erreur:', error));
                });
            });


        });
    </script> --}}


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadCartCount();

            // Fonction pour charger le compteur du panier au chargement de la page
            function loadCartCount() {
                fetch(`{{ route('cart.totalQuantity') }}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('cart-count').innerText = data.totalQuantity;
                    })
                    .catch(error => console.error('Erreur lors du chargement du panier:', error));
            }

            // Gestion des boutons "Commander"
            document.querySelectorAll('.btn-commander').forEach(button => {
                button.addEventListener('click', function(event) {
                    event.preventDefault();

                    @if (auth()->check())
                        const id = this.getAttribute('data-id');
                        fetch(`{{ route('cart.add', ['id' => ':id']) }}`.replace(':id', id), {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector(
                                        'meta[name="csrf-token"]').getAttribute('content')
                                }
                            })
                            .then(response => response.json())
                            .then(data => {
                                document.getElementById('cart-count').innerText = data.nb;
                            })
                            .catch(error => console.error('Erreur:', error));
                    @else
                        Swal.fire({
                            icon: 'warning',
                            title: 'Non connecté',
                            text: 'Vous devez être connecté pour commander.',
                            showConfirmButton: true,
                            confirmButtonText: 'Se Connecter'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = '{{ route('login') }}';
                            }
                        });
                    @endif
                });
            });
        });
    </script>


</body>

</html>
