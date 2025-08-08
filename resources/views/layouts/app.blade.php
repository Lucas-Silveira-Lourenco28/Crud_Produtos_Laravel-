<!DOCTYPE html>
<html lang="pt-BR" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Produtos' }}</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <header class="nav">
    <div class="container nav__inner">
      <a href="{{ route('produtos.index') }}" class="brand">
        <span class="brand__logo">P</span>
        <span class="brand__name">Produtos</span>
      </a>
      <nav class="menu">
        <a class="menu__link" href="{{ route('produtos.index') }}">Ativos</a>
        <a class="menu__link" href="{{ route('produtos.desativados') }}">Desativados</a>
        <a class="btn btn--primary" href="{{ route('produtos.create') }}">Novo</a>
      </nav>
    </div>
  </header>

  <main class="container page">
    @yield('content')
  </main>

  <footer class="container footer">
    <small>CRUD de Produtos • Laravel • {{ date('Y') }}</small>
  </footer>

  @if (session('success'))
    <div id="toast" class="toast is-visible">
      <div class="toast__dot"></div>
      <div class="toast__msg">{{ session('success') }}</div>
    </div>
  @endif

  <!-- Modal genérico -->
<div id="modal" class="modal">
  <div class="modal__backdrop" data-close-modal></div>
  <div class="modal__card">
    <div class="modal__header">
      <h3 class="modal__title">Confirmar ação</h3>
      <button class="icon-btn" data-close-modal aria-label="Fechar">
        <svg viewBox="0 0 24 24" width="18" height="18"><path d="M18 6L6 18M6 6l12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
      </button>
    </div>
    <p class="modal__text" id="modal-text">Tem certeza?</p>
    <div class="modal__actions">
      <button class="btn" data-close-modal>Cancelar</button>
      <form id="modal-form" method="POST">
        @csrf
        <input type="hidden" name="_method" id="modal-method" value="DELETE">
        <button type="submit" id="modal-confirm-btn" class="btn btn--danger">Desativar</button>
      </form>
    </div>
  </div>
</div>

<script id="session-success" type="application/json">@json(session('success') ?? '')</script>

<script src="/js/app.js" defer></script>
