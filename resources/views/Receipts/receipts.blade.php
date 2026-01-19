<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>I Nostri Chefs</title>

    {{-- BOOTSTRAP LINK --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg custom-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img class="custom-logo-icon" src="./cook-icon.png" alt="icona logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('chefs') }}"">Chefs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('receipts') }}">Ricette</a>
                    </li>
                </ul>

            </div>
        </div>
    </nav>
    {{-- NAVBAR END --}}

    {{-- SEZIONE RECEIPT CARDS --}}
    <section name="Chefs" class="container-fluid background-img">
        <div class="container vh-100">
            <div class="row h-100">

                <div class="col-12 d-flex justify-content-center align-items-center">
                    <h2 class="custom-title-chef"> Ricette</h2>
                </div>

                @foreach ($receipts as $receipt)
                    <div class="col-12 col-md-3 d-flex align-items-start">
                        {{-- RECIPT CARD --}}
                        <div class="card mb-3" style="max-width: 540px;">
                            <div class="row g-0">
                                <div class="col-md-4">
                                    <img src="https://picsum.photos/200" class="img-fluid rounded-start" alt="...">
                                </div>
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <a class="card-title "href="{{route('receipt.detail', $receipt['nome'])}}"> {{$receipt['nome']}} </a>
                                        <p class="card-text"><small class="text-body-secondary">{{$receipt['tipo-piatto']}} </small></p>
                                        <p class="card-text">{{$receipt['descrizione']}} 
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- RECEIPT CARD END --}}
                    </div>
                @endforeach

            </div>
        </div>
    </section>
    {{-- SEZIONE RECEIPT CARDS END --}}




    {{-- BOOTSTRAP JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
