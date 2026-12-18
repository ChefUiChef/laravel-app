@extends('layouts.app')

@section('title', 'Accueil')
@section('styles')
    @vite('resources/css/home.css')
@endsection
@section('content')
      @if ($featured)
        <section class="hero wishflix-hero" aria-labelledby="hero-title">
          <figure class="wishflix-hero__backdrop">
            <img
              src="https://via.assets.so/game.png?id=1&q=95&w=1600&h=900&fit=cover"
              alt="Image de couverture de The Witcher 3"
              width="1600"
              height="900"
            />
          </figure>
          <div class="wishflix-hero__veil" aria-hidden="true"></div>

          <div class="hero-content wishflix-hero__content">
            <div class="wishflix-hero__text">
              <p class="wishflix-hero__kicker">Nouveauté WishFlix</p>
              <div class="wishflix-hero__meta">
                <span class="badge badge-primary">A la une</span>
                <span class="badge badge-ghost">{{$featured->category->name}}</span>
                <span class="badge badge-outline">{{$featured->platforms->pluck('name')->join(', ') }}</span>
              </div>

              <h1 id="hero-title" class="wishflix-hero__title">
                {{$featured->title}}
              </h1>
              <p class="wishflix-hero__description">
                {{$featured->synopsis}}
              </p>
              <p class="wishflix-hero__details">{{$featured->release_year}} | {{$featured->rating}}/5 | {{$featured->playtime_hours}}h de jeu</p>

              <div class="wishflix-hero__actions">
                <a class="btn btn-primary btn-lg" href="game/{{$featured->id}}"
                  >Voir la fiche</a
                >
                <button class="btn btn-outline btn-lg">
                  Ajouter à la wishlist
                </button>
              </div>
            </div>
          </div>
        </section>
      @endif
      @if ($topRated)
        <section class="wish-section" aria-labelledby="catalogue-title">
          <header class="wish-section__header">
            <div>
              <h2 class="wish-section__title" id="catalogue-title">
                Mieux notés
              </h2>
              <p class="wish-section__subtitle">
                Les jeux les mieux notés du moment
              </p>
            </div>
          </header>

          <div class="wish-section__content">
            <div class="wish-home__grid">
                @forelse ($topRated as $game)
                    @include('partials.game-card', ['game' => $game])
                @empty
                    <p>Aucun jeu pour le moment.</p>
                @endforelse
            </div>
            </div>
          </div>
        </section>
      @endif
        <section id="main-catalog" class="wish-section" aria-labelledby="catalogue-title">
          <header class="wish-section__header">
            <div>
              <h2 class="wish-section__title" id="catalogue-title">
                Catalogue
              </h2>
              <p class="wish-section__subtitle">
                Filtres, navigation et cards dynamiques
              </p>
            </div>
            <div class="wish-section__actions">
    <form method="GET" action="{{ route('home') }}" class="wish-home__filters">

            <label class="form-control wish-home__search" for="game-search">
                <span class="label-text">Rechercher</span>
                <input
                    id="game-search"
                    type="search"
                    name="search"
                    class="input input-bordered"
                    placeholder="Titre ou mot-clé"
                    value="{{ request('search') }}"
                />
            </label>

            <label class="form-control" for="game-category">
                <span class="label-text">Catégorie</span>
                <select
                    id="game-category"
                    name="category"
                    class="select select-bordered"
                >
                    <option value="all" {{ request('category', 'all') == 'all' ? 'selected' : '' }}>
                        Toutes
                    </option>
                    @foreach($categories as $category)
                        <option value="{{ $category->name }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{$category->name}}
                        </option>
                    @endforeach
                    <option value="RPG" {{ request('category') == 'RPG' ? 'selected' : '' }}>
                        RPG
                    </option>
                    <option value="Action" {{ request('category') == 'Action' ? 'selected' : '' }}>
                        Action
                    </option>
                    <option value="Aventure" {{ request('category') == 'Aventure' ? 'selected' : '' }}>
                        Aventure
                    </option>
                </select>
            </label>

            <label class="form-control">
                <span class="label-text">Disponibilité</span>
                <input
                    type="checkbox"
                    name="available"
                    value="1"
                    class="checkbox"
                    {{ request('available') ? 'checked' : '' }}
                />
                Disponibles uniquement
            </label>

            <button type="submit" class="btn btn-secondary">
                Filtrer
            </button>

    </form>
</div>

          </header>

          <div class="wish-section__stats">
            <div
              class="stats shadow wish-home__stats"
              role="group"
              aria-label="Statistiques catalogue"
            >
              <div class="stat">
                <div class="stat-title">Jeux disponibles</div>
                <div class="stat-value text-primary">12</div>
              </div>

              <div class="stat">
                <div class="stat-title">Resultats filtres</div>
                <div class="stat-value text-secondary">12</div>
              </div>

              <div class="stat">
                <div class="stat-title">Ma wishlist</div>
                <div class="stat-value text-accent">3</div>
              </div>
            </div>
          </div>

          <div class="wish-section__content">
            <div class="wish-home__grid">
                @forelse ($games as $game)
                    <article class="card movie-card game-card" aria-label="Jeu {{ $game->title }}">
                        <figure class="game-card__cover">
                            <img src="{{ $game->cover_url }}"
                                alt="Affiche de {{ $game->title }}"
                                width="300" height="450" />
                        </figure>

                        <div class="card-body game-card__body">
                            <div class="game-card__badges">
                                <span class="badge badge-secondary">{{ $game->category->name }}</span>
                                <span class="badge badge-success">Disponible</span>
                            </div>

                            <h3 class="card-title game-card__title">{{ $game->title }}</h3>
                            <p class="game-card__meta">
                                {{ $game->release_year }} - {{ $game->platforms->pluck('name')->join(', ') }}
                            </p>

                            <div class="game-card__rating" aria-label="Note moyenne">
                                <span class="game-card__rating-value">{{ $game->rating }}</span>
                                <span class="game-card__rating-max">/5</span>
                            </div>

                            <p class="game-card__synopsis">{{ $game->synopsis }}</p>

                            <div class="card-actions game-card__actions">
                                <a class="btn btn-sm btn-ghost"
                                href="{{ route('games.show', $game->id) }}"
                                aria-label="Voir les details de {{ $game->title }}">
                                    Details
                                </a>
                                <button class="btn btn-sm btn-outline">Wishlist</button>
                            </div>
                        </div>
                    </article>
                @empty
                    <p>Aucun jeu pour le moment.</p>
                @endforelse
            </div>
            </div>
          </div>
        </section>
@endsection
