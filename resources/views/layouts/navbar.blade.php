        <header class="market-header header">
            <div class="container-fluid">
                <nav class="navbar navbar-toggleable-md navbar-inverse fixed-top bg-inverse">
                    <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <a class="navbar-brand" href="{{ route('home') }}"><img src="{{ asset('assets/front/images/version/market-logo.png') }}" alt=""></a>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <ul class="navbar-nav mr-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('home') }}">Главная</a>
                            </li>
                            {{-- страницы, которых пока нет (заглушки) --}}
                            <li class="nav-item">
                                <a class="nav-link" href="#">Хронология</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Календарь заседаний</a>
                            </li>
                        </ul>
                        {{-- ссылки входа/выхода (добавлено для проекта; в шаблоне их нет) --}}
                        <ul class="navbar-nav ml-auto">
                            @auth
                                @if (auth()->user()->is_admin)
                                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.index') }}">Админка</a></li>
                                @endif
                                <li class="nav-item"><a class="nav-link" href="{{ route('logout') }}">Выйти</a></li>
                            @else
                                <li class="nav-item"><a class="nav-link" href="{{ route('login.create') }}">Войти</a></li>
                                <li class="nav-item"><a class="nav-link" href="{{ route('register.create') }}">Регистрация</a></li>
                            @endauth
                        </ul>
                        <form class="form-inline" method="get" action="{{ route('search') }}">
                            <input name="s" class="form-control mr-sm-2 @error('s') is-invalid @enderror" type="text" placeholder="How may I help?">
                            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
                        </form>

                        <style>
                            .market-header .form-inline .form-control.is-invalid {
                                border: 2px solid red;
                            }
                            /* пункты меню и поиск не переносятся на вторую строку (на широких экранах) */
                            @media (min-width: 768px) {
                                .market-header .navbar-collapse { flex-wrap: nowrap; }
                                .market-header .nav-link { white-space: nowrap; }
                                .market-header .form-inline { flex-wrap: nowrap; }
                                .market-header .form-inline .form-control { width: 160px; min-width: 0; }
                                .market-header .form-inline .btn { white-space: nowrap; }
                            }
                        </style>
                    </div>
                </nav>
            </div><!-- end container-fluid -->
        </header><!-- end market-header -->
