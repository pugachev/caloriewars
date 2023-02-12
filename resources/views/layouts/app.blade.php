<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    {{-- <script src="{{ asset('js/app.js') }}" defer></script> --}}

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
    {{-- 追加する --}}
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    {{-- <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <script src="{{ asset('js/bootstrap.min.js') }}" defer></script> --}}

    <!-- Styles -->
    {{-- <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="{{ asset('css/forum.css') }}" rel="stylesheet"> --}}
    {{-- <link href="{{ asset('css/footer.css') }}" rel="stylesheet"> --}}
    <style>
        html {
            position: relative;
            min-height: 100%;
        }
        body {
            /* Margin bottom by footer height */
            margin-bottom: 60px;
        }
        .container{
          width: 100%;
        }
        .datepicker {
          /* z-index: 9999 !important; */
        }

        .footer {
            position: absolute;
            bottom: 0;
            width: 100%;
            /* Set the fixed height of the footer here */
            height: 60px;
            text-align:center;
            background-color: #f5f5f5;
        }

        .footer > .container {
            width: auto;
            max-width: 680px;
            padding: 0 15px;
        }
        .footer >.container .text-muted {
            margin: 20px 0;
        }
      </style>
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <a class="navbar-brand" href="#">Navbar</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav mr-auto">
                <li class="nav-item active">
                  <a class="nav-link" href="#" data-toggle="modal" data-target="#dataCreate">新規作成<span class="sr-only">(current)</span></a>
                </li>
              </ul>
              <form class="form-inline my-2 my-lg-0" action="index.php" method="post">
                <span class="mx-1" style="color:#fff;">開始日付</span>
                <?php if(isset($seracharray["from"]) && $seracharray["from"]) : ?>
                <input type="text" class="input-sm form-control datepicker" name="from" value='<?php echo $seracharray["from"]; ?>'>
                <?php else : ?>
                <input type="text" class="input-sm form-control datepicker" name="from">
                <?php endif; ?>
                <span class="mx-1" style="color:#fff;">終了日付</span>
                <?php if(isset($seracharray["to"]) && $seracharray["to"]) : ?>
                <input type="text" class="input-sm form-control datepicker" name="to" value='<?php echo $seracharray["to"]; ?>'>
                <?php else : ?>
                <input type="text" class="input-sm form-control datepicker" name="to">
                <?php endif; ?>
                <?php if(isset($seracharray["searchword"]) && $seracharray["searchword"]) : ?>
                  <input class="form-control mr-sm-2 ml-1" type="search" placeholder="検索" name="searchword" aria-label="検索" value='<?php echo $seracharray["searchword"]; ?>'>
                <?php else : ?>
                  <input class="form-control mr-sm-2 ml-1" type="search" placeholder="検索" name="searchword" aria-label="検索">
                <?php endif; ?>
                <input type="hidden" name="hSearch" value="hSearch">
                <button class="btn btn-info my-2 my-sm-0" style="color:#fff;" type="submit">検索</button>
              </form>
            </div>
          </nav>

        <main class="py-4">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-8  col-lg-9">
                    @yield('content')
                    </div>
                </div>
            </div>
        </main>
    </div>
    <footer class="footer">
        <div class="container">
          <p class="text-muted">Place sticky footer content here.</p>
        </div>
    </footer>
</body>
</html>
